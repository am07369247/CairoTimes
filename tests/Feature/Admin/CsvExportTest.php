<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CsvExportTest extends TestCase
{
    use RefreshDatabase;

    private function csvRows(string $csv): array
    {
        $csv = ltrim($csv, "\xEF\xBB\xBF");
        $lines = preg_split('/\r\n|\n|\r/', trim($csv));

        return array_map(fn (string $line) => str_getcsv($line), $lines);
    }

    public function test_admin_can_export_articles_with_filters(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Politics']);
        Article::factory()->published()->create([
            'title' => 'Exported Article',
            'category_id' => $category->id,
        ]);
        Article::factory()->create(['title' => 'Hidden Draft', 'status' => 'draft']);

        $response = $this->actingAs($admin)
            ->get(route('admin.articles.export', ['status' => 'published']));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));

        $csv = $response->streamedContent();
        $rows = $this->csvRows($csv);

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertSame(['ID', 'Title', 'Slug', 'Author', 'Category', 'Status', 'Created'], $rows[0]);
        $this->assertCount(2, $rows);
        $this->assertSame('Exported Article', $rows[1][1]);
        $this->assertSame('Politics', $rows[1][4]);
        $this->assertSame('published', $rows[1][5]);
        $this->assertStringNotContainsString('Hidden Draft', $csv);
    }

    public function test_admin_can_export_comments(): void
    {
        $admin = User::factory()->admin()->create();
        $comment = Comment::factory()->create(['content' => 'Comment to export']);

        $rows = $this->csvRows(
            $this->actingAs($admin)
                ->get(route('admin.comments.export'))
                ->assertOk()
                ->streamedContent()
        );

        $this->assertSame(['ID', 'Article', 'Author', 'Email', 'Content', 'Reply To', 'Created'], $rows[0]);
        $this->assertSame('Comment to export', $rows[1][4]);
        $this->assertSame($comment->user->email, $rows[1][3]);
        $this->assertSame('Top level', $rows[1][5]);
    }

    public function test_admin_can_export_media_with_type_filter(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        Media::factory()->image()->create(['original_name' => 'photo.jpg']);
        Media::factory()->video()->create(['original_name' => 'clip.mp4']);

        $csv = $this->actingAs($admin)
            ->get(route('admin.media.export', ['type' => 'image']))
            ->assertOk()
            ->streamedContent();

        $rows = $this->csvRows($csv);

        $this->assertSame(['ID', 'Filename', 'Type', 'Size (KB)', 'Uploader', 'Article', 'URL', 'Uploaded'], $rows[0]);
        $this->assertCount(2, $rows);
        $this->assertSame('photo.jpg', $rows[1][1]);
        $this->assertSame('image', $rows[1][2]);
        $this->assertStringNotContainsString('clip.mp4', $csv);
    }

    public function test_admin_can_export_users_with_role_filter(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create([
            'firstname' => 'Target',
            'email' => 'target-export@example.com',
            'role' => 'user',
        ]);

        $csv = $this->actingAs($admin)
            ->get(route('admin.users.export', ['role' => 'user']))
            ->assertOk()
            ->streamedContent();

        $rows = $this->csvRows($csv);

        $this->assertSame(
            ['ID', 'First Name', 'Last Name', 'Username', 'Email', 'Phone', 'Role', 'Status', 'Articles', 'Comments', 'Registered'],
            $rows[0]
        );
        $this->assertCount(2, $rows);
        $this->assertSame('target-export@example.com', $rows[1][4]);
        $this->assertSame('user', $rows[1][6]);
        $this->assertStringNotContainsString($admin->email, $csv);
    }

    public function test_regular_user_cannot_export(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.articles.export'))->assertForbidden();
    }

    public function test_guest_cannot_export(): void
    {
        $this->get(route('admin.articles.export'))->assertRedirect('/login');
    }
}
