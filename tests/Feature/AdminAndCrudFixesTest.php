<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\User;
use App\Models\Video;
use App\Models\VideoCategory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminAndCrudFixesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_unauthenticated_users_are_redirected_from_admin_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('posts.index'))->assertRedirect(route('admin.login'));
        $this->get(route('blogs.index'))->assertRedirect(route('admin.login'));
        $this->get(route('galleries.index'))->assertRedirect(route('admin.login'));
        $this->get(route('videos.index'))->assertRedirect(route('admin.login'));
        $this->get(route('contacts.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.login'))->assertStatus(200);
    }

    public function test_authenticated_admin_can_update_video_and_gallery_without_reuploading_media(): void
    {
        Storage::fake('public');
        Queue::fake();

        $suffix = strtolower(Str::random(6));
        $admin = User::factory()->create([
            'email' => 'admin_' . $suffix . '@example.com',
        ]);
        $this->actingAs($admin);

        $videoCat = VideoCategory::create([
            'title'  => 'Status Clips ' . $suffix,
            'slug'   => 'status-clips-' . $suffix,
            'status' => 1,
        ]);

        $video = Video::create([
            'category_id' => $videoCat->id,
            'title'       => 'Initial Video Title',
            'slug'        => 'initial-video-' . $suffix,
            'video_file'  => 'gallery_videos/sample.mp4',
            'status'      => 1,
        ]);

        $this->get(route('videos.edit', $video->id))
            ->assertStatus(200)
            ->assertSee('name="video_file"', false);

        $this->put(route('videos.update', $video->id), [
            'category_id' => $videoCat->id,
            'title'       => 'Updated Video Title',
            'slug'        => 'updated-video-' . $suffix,
            'content'     => 'Updated description',
            'status'      => 1,
        ])->assertRedirect(route('videos.index'));

        $this->assertDatabaseHas('videos', [
            'id'    => $video->id,
            'title' => 'Updated Video Title',
            'slug'  => 'updated-video-' . $suffix,
        ]);

        $galleryCat = GalleryCategory::create([
            'title'  => 'Wallpapers ' . $suffix,
            'slug'   => 'wallpapers-' . $suffix,
            'status' => 1,
        ]);

        $storeGallery = $this->post(route('galleries.store'), [
            'category_id' => $galleryCat->id,
            'title'       => 'Sunrise Photo ' . $suffix,
            'slug'        => 'sunrise-photo-' . $suffix,
            'image'       => UploadedFile::fake()->image('sunrise.jpg', 1200, 700),
        ]);
        $storeGallery->assertRedirect(route('galleries.index'));

        $gallery = Gallery::where('slug', 'sunrise-photo-' . $suffix)->firstOrFail();

        $this->put(route('galleries.update', $gallery->id), [
            'category_id' => $galleryCat->id,
            'title'       => 'Updated Sunrise Photo',
            'slug'        => 'sunrise-photo-' . $suffix,
        ])->assertRedirect(route('galleries.index'));

        $this->assertDatabaseHas('galleries', [
            'id'    => $gallery->id,
            'title' => 'Updated Sunrise Photo',
        ]);
    }

    public function test_missing_post_detail_returns_404_instead_of_crashing(): void
    {
        $this->get(route('welcome.show', 'this-slug-does-not-exist-xyz'))
            ->assertStatus(404);
    }
}
