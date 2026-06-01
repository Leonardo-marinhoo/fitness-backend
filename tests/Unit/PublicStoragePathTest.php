<?php

namespace Tests\Unit;

use App\Support\Storage\PublicStoragePath;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PublicStoragePathTest extends TestCase
{
    #[Test]
    public function it_normalizes_absolute_storage_urls_to_relative_paths(): void
    {
        $normalized = PublicStoragePath::normalizeForDatabase(
            'http://localhost:8000/storage/exercise-photos/sample.webp',
        );

        $this->assertSame('exercise-photos/sample.webp', $normalized);
    }

    #[Test]
    public function it_builds_api_relative_urls_from_stored_paths(): void
    {
        $url = PublicStoragePath::urlForApi('exercise-photos/sample.webp');

        $this->assertSame('/storage/exercise-photos/sample.webp', $url);
    }

    #[Test]
    public function it_keeps_external_urls_intact(): void
    {
        $external = 'https://images.unsplash.com/photo-123';

        $this->assertSame($external, PublicStoragePath::normalizeForDatabase($external));
        $this->assertSame($external, PublicStoragePath::urlForApi($external));
    }
}
