<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MediaFactory extends Factory
{
    protected $model = Media::class;

    public function definition(): array
    {
        $type = fake()->randomElement(['image', 'video', 'audio']);

        return [
            'article_id'    => Article::factory(),
            'type'          => $type,
            'disk'          => 'public',
            // UUIDs ->  universally unique identifiers
            // fake()->uuid() — a random unique identifier (matches how you'd actually store files in production — UUIDs prevent collisions)
            'path'          => 'media/' . fake()->uuid() . '.' . $this->extensionFor($type),
            'original_name' => fake()->word() . '.' . $this->extensionFor($type),
            // MIME stands for Multipurpose Internet Mail Extensions. In computing and web development, a MIME type (now officially called a media type) is a label that tells software—like a web browser or email client—what format a file or piece of data is in.
            'mime_type'     => $this->mimeFor($type),
            // Generates: a random number 1KB–5MB, in bytes.
            'size'          => fake()->numberBetween(1000, 5000000),
            'alt_text'      => $type === 'image' ? fake()->sentence() : null,
        ];
    }

    public function image(): static
    {
        return $this->state(fn () => [
            'type'      => 'image',
            'mime_type' => 'image/jpeg',
            'alt_text'  => fake()->sentence(),
        ]);
    }

    public function video(): static
    {
        return $this->state(fn () => [
            'type'      => 'video',
            'mime_type' => 'video/mp4',
            'alt_text'  => null,
        ]);
    }

    public function audio(): static
    {
        return $this->state(fn () => [
            'type'      => 'audio',
            'mime_type' => 'audio/mpeg',
            'alt_text'  => null,
        ]);
    }

    private function extensionFor(string $type): string
    {
        return match ($type) {
            'image' => 'jpg',
            'video' => 'mp4',
            'audio' => 'mp3',
        };
    }

    private function mimeFor(string $type): string
    {
        return match ($type) {
            'image' => 'image/jpeg',
            'video' => 'video/mp4',
            'audio' => 'audio/mpeg',
        };
    }
}
