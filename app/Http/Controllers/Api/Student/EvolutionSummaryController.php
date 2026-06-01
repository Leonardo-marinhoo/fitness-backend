<?php

namespace App\Http\Controllers\Api\Student;

use App\Enums\WorkoutSessionStatus;
use App\Http\Controllers\Controller;
use App\Models\Student as StudentModel;
use App\Models\WorkoutSession;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class EvolutionSummaryController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        /** @var StudentModel $student */
        $student = $request->user()->student;

        $peers = StudentModel::query()
            ->where('trainer_id', $student->trainer_id)
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get();

        $completedSessions = WorkoutSession::query()
            ->whereIn('student_id', $peers->pluck('id'))
            ->where('status', WorkoutSessionStatus::Completed->value)
            ->whereNotNull('finished_at')
            ->select(['student_id', 'started_at', 'finished_at'])
            ->orderBy('finished_at')
            ->get()
            ->groupBy('student_id');

        $today = CarbonImmutable::today();
        $last30Start = $today->subDays(29)->startOfDay();
        $heatmapStart = $today->startOfWeek(CarbonInterface::MONDAY)->subWeeks(11);
        $weeklyStart = $today->startOfWeek(CarbonInterface::MONDAY)->subWeeks(7);

        $leaderboard = $peers
            ->map(function (StudentModel $peer) use ($completedSessions, $student, $today, $last30Start): array {
                $peerSessions = $completedSessions->get($peer->id, collect());
                $stats = $this->buildStudentStats($peerSessions, $today, $last30Start);

                return [
                    'student_id' => $peer->id,
                    'name' => $this->displayName($peer->name),
                    'is_current_user' => $peer->id === $student->id,
                    ...$stats,
                ];
            })
            ->sort(function (array $left, array $right): int {
                return
                    ($right['active_days_last_30'] <=> $left['active_days_last_30']) ?:
                    ($right['current_streak_days'] <=> $left['current_streak_days']) ?:
                    ($right['completed_sessions_last_30'] <=> $left['completed_sessions_last_30']) ?:
                    ($right['total_completed'] <=> $left['total_completed']) ?:
                    strcmp($left['name'], $right['name']);
            })
            ->values()
            ->map(function (array $entry, int $index): array {
                $entry['rank'] = $index + 1;

                return $entry;
            })
            ->values();

        $currentEntry = $leaderboard->firstWhere('is_current_user', true);
        $mySessions = $completedSessions->get($student->id, collect());

        return response()->json([
            'data' => [
                'leaderboard' => [
                    'basis' => 'constancia_30_dias',
                    'total_students' => $leaderboard->count(),
                    'me' => $currentEntry,
                    'top' => $leaderboard->take(5)->values(),
                ],
                'streak' => [
                    'current_days' => $currentEntry['current_streak_days'] ?? 0,
                    'best_days' => $currentEntry['longest_streak_days'] ?? 0,
                    'active_days_last_30' => $currentEntry['active_days_last_30'] ?? 0,
                    'sessions_last_30' => $currentEntry['completed_sessions_last_30'] ?? 0,
                    'total_completed' => $currentEntry['total_completed'] ?? 0,
                ],
                'activity_grid' => $this->buildActivityGrid($mySessions, $heatmapStart, $today),
                'weekday_totals' => $this->buildWeekdayTotals($mySessions),
                'weekly_totals' => $this->buildWeeklyTotals($mySessions, $weeklyStart, $today),
            ],
        ]);
    }

    /**
     * @param  Collection<int, WorkoutSession>  $sessions
     * @return array{
     *   active_days_last_30: int,
     *   completed_sessions_last_30: int,
     *   current_streak_days: int,
     *   longest_streak_days: int,
     *   total_completed: int
     * }
     */
    private function buildStudentStats(
        Collection $sessions,
        CarbonImmutable $today,
        CarbonImmutable $last30Start,
    ): array {
        $dailyCounts = $this->buildDailyCounts($sessions);
        $last30Keys = array_filter(
            array_keys($dailyCounts),
            fn (string $date): bool => CarbonImmutable::parse($date)->greaterThanOrEqualTo($last30Start),
        );

        $completedSessionsLast30 = $sessions->filter(function (WorkoutSession $session) use ($last30Start): bool {
            $finishedAt = $session->finished_at;

            return $finishedAt !== null && $finishedAt->greaterThanOrEqualTo($last30Start);
        })->count();

        return [
            'active_days_last_30' => count($last30Keys),
            'completed_sessions_last_30' => $completedSessionsLast30,
            'current_streak_days' => $this->calculateCurrentStreak($dailyCounts, $today),
            'longest_streak_days' => $this->calculateLongestStreak($dailyCounts),
            'total_completed' => $sessions->count(),
        ];
    }

    /**
     * @param  Collection<int, WorkoutSession>  $sessions
     * @return array<int, array{
     *   date: string,
     *   day_label: string,
     *   count: int,
     *   level: int,
     *   is_today: bool,
     *   is_future: bool
     * }>
     */
    private function buildActivityGrid(
        Collection $sessions,
        CarbonImmutable $gridStart,
        CarbonImmutable $today,
    ): array {
        $dailyCounts = $this->buildDailyCounts($sessions);
        $days = [];

        foreach (range(0, 83) as $offset) {
            $date = $gridStart->addDays($offset);
            $key = $date->toDateString();
            $count = $dailyCounts[$key] ?? 0;

            $days[] = [
                'date' => $key,
                'day_label' => $this->weekdayLabel($date),
                'count' => $count,
                'level' => min(4, $count),
                'is_today' => $date->equalTo($today),
                'is_future' => $date->greaterThan($today),
            ];
        }

        return $days;
    }

    /**
     * @param  Collection<int, WorkoutSession>  $sessions
     * @return array<int, array{
     *   day: string,
     *   active_days: int,
     *   session_count: int
     * }>
     */
    private function buildWeekdayTotals(Collection $sessions): array
    {
        $dailyCounts = $this->buildDailyCounts($sessions);
        $activeDays = array_fill(0, 7, 0);
        $sessionTotals = array_fill(0, 7, 0);

        foreach ($dailyCounts as $date => $count) {
            $index = CarbonImmutable::parse($date)->dayOfWeekIso - 1;
            $activeDays[$index] += 1;
            $sessionTotals[$index] += $count;
        }

        return collect(range(0, 6))
            ->map(fn (int $index): array => [
                'day' => $this->weekdayLabelFromIndex($index),
                'active_days' => $activeDays[$index],
                'session_count' => $sessionTotals[$index],
            ])
            ->all();
    }

    /**
     * @param  Collection<int, WorkoutSession>  $sessions
     * @return array<int, array{
     *   week_label: string,
     *   active_days: int,
     *   session_count: int
     * }>
     */
    private function buildWeeklyTotals(
        Collection $sessions,
        CarbonImmutable $start,
        CarbonImmutable $today,
    ): array {
        $dailyCounts = $this->buildDailyCounts($sessions);
        $weeks = [];

        foreach (range(0, 7) as $offset) {
            $weekStart = $start->addWeeks($offset);
            $weekEnd = $weekStart->addDays(6);
            $activeDays = 0;
            $sessionCount = 0;

            foreach ($dailyCounts as $date => $count) {
                $parsed = CarbonImmutable::parse($date);
                if ($parsed->betweenIncluded($weekStart, $weekEnd)) {
                    $activeDays += 1;
                    $sessionCount += $count;
                }
            }

            $weeks[] = [
                'week_label' => $weekStart->format('d/m'),
                'active_days' => $activeDays,
                'session_count' => $sessionCount,
                'is_current_week' => $today->betweenIncluded($weekStart, $weekEnd),
            ];
        }

        return $weeks;
    }

    /**
     * @param  Collection<int, WorkoutSession>  $sessions
     * @return array<string, int>
     */
    private function buildDailyCounts(Collection $sessions): array
    {
        return $sessions
            ->map(function (WorkoutSession $session): ?string {
                $finishedAt = $session->finished_at;

                return $finishedAt?->toDateString();
            })
            ->filter()
            ->countBy()
            ->all();
    }

    /**
     * @param  array<string, int>  $dailyCounts
     */
    private function calculateCurrentStreak(array $dailyCounts, CarbonImmutable $today): int
    {
        if ($dailyCounts === []) {
            return 0;
        }

        $cursor = array_key_exists($today->toDateString(), $dailyCounts)
            ? $today
            : (array_key_exists($today->subDay()->toDateString(), $dailyCounts) ? $today->subDay() : null);

        if ($cursor === null) {
            return 0;
        }

        $streak = 0;
        while (array_key_exists($cursor->toDateString(), $dailyCounts)) {
            $streak += 1;
            $cursor = $cursor->subDay();
        }

        return $streak;
    }

    /**
     * @param  array<string, int>  $dailyCounts
     */
    private function calculateLongestStreak(array $dailyCounts): int
    {
        if ($dailyCounts === []) {
            return 0;
        }

        $dates = array_keys($dailyCounts);
        sort($dates);

        $best = 0;
        $current = 0;
        $previous = null;

        foreach ($dates as $date) {
            $parsed = CarbonImmutable::parse($date);
            if ($previous !== null && $previous->addDay()->equalTo($parsed)) {
                $current += 1;
            } else {
                $current = 1;
            }

            $best = max($best, $current);
            $previous = $parsed;
        }

        return $best;
    }

    private function displayName(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];

        return collect($parts)->take(2)->implode(' ');
    }

    private function weekdayLabel(CarbonImmutable $date): string
    {
        return $this->weekdayLabelFromIndex($date->dayOfWeekIso - 1);
    }

    private function weekdayLabelFromIndex(int $index): string
    {
        return ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sab', 'Dom'][$index] ?? 'Dia';
    }
}
