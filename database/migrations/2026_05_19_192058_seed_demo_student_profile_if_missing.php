<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $trainerId = DB::table('trainers')
            ->join('users', 'users.id', '=', 'trainers.user_id')
            ->where('users.email', 'trainer@fitness.com')
            ->value('trainers.id');

        if ($trainerId === null) {
            $trainerId = DB::table('trainers')->value('id');
        }

        if ($trainerId === null) {
            return;
        }

        $orphanStudentUsers = DB::table('users')
            ->where('role', 'student')
            ->whereNotIn('id', DB::table('students')->select('user_id'))
            ->get(['id', 'name', 'email']);

        foreach ($orphanStudentUsers as $user) {
            DB::table('students')->insert([
                'user_id' => $user->id,
                'trainer_id' => $trainerId,
                'name' => $user->name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $demoUserId = DB::table('users')->where('email', 'student@fitness.com')->value('id');

        if ($demoUserId === null) {
            return;
        }

        DB::table('students')->where('user_id', $demoUserId)->delete();
    }
};
