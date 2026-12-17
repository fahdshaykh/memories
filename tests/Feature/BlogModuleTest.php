<?php

namespace Tests\Feature;

use App\Jobs\SendNewsletterJob;
use App\Models\Blog;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class BlogModuleTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_create_edit_and_delete_seo_blog_post(): void
    {
        Storage::fake('public');
        Queue::fake();

        $admin = User::factory()->create([
            'email' => 'blog_admin_' . strtolower(Str::random(6)) . '@example.com',
        ]);
        $this->actingAs($admin);

        $this->get(route('blogs.index'))->assertStatus(200);
        $this->get(route('blogs.create'))->assertStatus(200);

        $image = UploadedFile::fake()->image('cover.jpg', 1200, 630);
        $suffix = strtolower(Str::random(6));
        $slug = 'morning-mindfulness-habits-' . $suffix;

        $response = $this->post(route('blogs.store'), [
            'title'              => 'Morning Mindfulness Habits ' . $suffix,
            'slug'               => $slug,
            'excerpt'            => 'Discover morning mindfulness habits to build lasting focus and peace.',
            'content'            => '<h2>Why Morning Mindfulness Matters</h2><p>' . str_repeat('Mindful breathing daily helps clarity. ', 40) . '</p><h3>Start Small</h3><p>Take five calm minutes.</p>',
            'image'              => $image,
            'image_alt'          => 'Morning mindfulness habits journal on desk',
            'author_name'        => 'Sarah Noor',
            'status'             => 'published',
            'tags'               => 'mindfulness, productivity',
            'focus_keyword'      => 'morning mindfulness habits',
            'meta_title'         => 'Morning Mindfulness Habits for Daily Clarity',
            'meta_description'   => 'Learn practical morning mindfulness habits that boost focus, calm anxiety, and transform your productivity every single day.',
            'meta_keywords'      => 'morning mindfulness habits, mindfulness, clarity',
            'meta_robots'        => 'index, follow',
            'notify_subscribers' => '1',
        ]);

        $response->assertRedirect(route('blogs.index'));

        $blog = Blog::where('slug', $slug)->first();
        $this->assertNotNull($blog);
        $this->assertSame('Sarah Noor', $blog->author_name);
        $this->assertGreaterThanOrEqual(80, $blog->seo_score);
        $this->assertNotNull($blog->image);
        Storage::disk('public')->assertExists($blog->image);
        Queue::assertPushed(SendNewsletterJob::class);

        $this->get(route('blogs.edit', $blog->id))
            ->assertStatus(200)
            ->assertSee('Morning Mindfulness Habits ' . $suffix);

        $updateResponse = $this->put(route('blogs.update', $blog->id), [
            'title'            => 'Updated Morning Mindfulness Guide',
            'slug'             => $slug,
            'excerpt'          => 'Updated summary.',
            'content'          => '<h2>Updated Section</h2><p>Updated body content.</p>',
            'status'           => 'published',
            'meta_robots'      => 'index, follow',
            'tags'             => 'mindfulness',
        ]);

        $updateResponse->assertRedirect(route('blogs.index'));
        $this->assertDatabaseHas('blogs', [
            'id'    => $blog->id,
            'title' => 'Updated Morning Mindfulness Guide',
        ]);

        $storedImage = $blog->fresh()->image;
        $this->delete(route('blogs.destroy', $blog->id))
            ->assertRedirect(route('blogs.index'));

        $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
        Storage::disk('public')->assertMissing($storedImage);
    }

    public function test_public_blog_index_and_detail_respect_publish_status_and_seo_tags(): void
    {
        $suffix = strtolower(Str::random(6));

        $published = Blog::create([
            'title'            => 'Published SEO Article ' . $suffix,
            'slug'             => 'published-seo-article-' . $suffix,
            'excerpt'          => 'Short published excerpt.',
            'content'          => '<h2>First Section</h2><p>Body paragraph one.</p><h3>Sub Section</h3><p>Body paragraph two.</p>',
            'status'           => 'published',
            'published_at'     => now()->subHour(),
            'focus_keyword'    => 'published seo',
            'meta_title'       => 'Custom SEO Title For Article',
            'meta_description' => 'Custom SEO meta description for testing published blog rendering.',
            'meta_robots'      => 'index, follow',
        ]);

        $draft = Blog::create([
            'title'       => 'Hidden Draft Article ' . $suffix,
            'slug'        => 'hidden-draft-article-' . $suffix,
            'content'     => '<p>Should remain private.</p>',
            'status'      => 'draft',
            'meta_robots' => 'index, follow',
        ]);

        $noindex = Blog::create([
            'title'        => 'Noindex Published Article ' . $suffix,
            'slug'         => 'noindex-published-article-' . $suffix,
            'content'      => '<p>Published but excluded from sitemap.</p>',
            'status'       => 'published',
            'published_at' => now()->subMinutes(10),
            'meta_robots'  => 'noindex, follow',
        ]);

        try {
            $this->get(route('blog.index'))
                ->assertStatus(200)
                ->assertSee('Published SEO Article ' . $suffix)
                ->assertDontSee('Hidden Draft Article ' . $suffix);

            $this->get(route('blog.show', $published->slug))
                ->assertStatus(200)
                ->assertSee('Custom SEO Title For Article')
                ->assertSee('Table of Contents')
                ->assertSee('First Section')
                ->assertSee('BlogPosting');

            $this->get(route('blog.show', $draft->slug))
                ->assertStatus(404);

            $this->get(route('seo.sitemap'))
                ->assertStatus(200)
                ->assertSee(route('blog.show', $published->slug))
                ->assertDontSee(route('blog.show', $noindex->slug))
                ->assertDontSee(route('blog.show', $draft->slug));

            $this->get(route('seo.feed'))
                ->assertStatus(200)
                ->assertSee(route('blog.show', $published->slug))
                ->assertDontSee(route('blog.show', $draft->slug));

            $this->get(route('search.posts', ['search' => 'Published SEO Article ' . $suffix, 'type' => 'blogs']))
                ->assertStatus(200)
                ->assertSee('Published SEO Article ' . $suffix);
        } finally {
            Blog::whereIn('id', [$published->id, $draft->id, $noindex->id])->delete();
        }
    }
}
