<?php

use App\Http\Controllers\Dashboard\PostCategoryController;
use App\Http\Controllers\Dashboard\GalleryCategoryController;
use App\Http\Controllers\Dashboard\VideoCategoryController;
use App\Http\Controllers\Dashboard\AdminBlogController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SeoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// SEO & Crawling Routes
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/feed', [SeoController::class, 'feed'])->name('seo.feed');

Route::get('/', [WelcomeController::class, 'welcome'])->name('welcome');
Route::get('/search', [WelcomeController::class, 'search'])->name('search.posts');
Route::get('/tags/{tag}', [TagController::class, 'show'])->name('tags.show');

Route::get('/post/{slug?}', [WelcomeController::class, 'postDetail'])->name('welcome.show');
Route::get('/category/{slug?}', [WelcomeController::class, 'categoryPosts'])->name('category.posts');

//this is gallery module sectio
Route::get('/galleries/all', [WelcomeController::class, 'categories'])->name('categories.user');
Route::get('/galleries/{slug?}', [WelcomeController::class, 'gallery'])->name('gallery.show');

Route::get('/videos/all', [WelcomeController::class, 'videos'])->name('videos.user');
Route::get('/videos/{slug?}', [WelcomeController::class, 'video'])->name('video.show');

// Blog Module Routes
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::view('/about-us', 'about')->name('about.index');

/*
|--------------------------------------------------------------------------
| Pages Routes
|--------------------------------------------------------------------------
*/
Route::get('/faq', [WelcomeController::class, 'faq'])->name('faq');
Route::get('/user-guide', [WelcomeController::class, 'userGuide'])->name('user-guide');
Route::get('/terms', [WelcomeController::class, 'terms'])->name('terms');
Route::get('/contact', [WelcomeController::class, 'contact'])->name('contact');
Route::post('/contact', [WelcomeController::class, 'submitContact'])
    ->middleware('throttle:10,1')
    ->name('contact.submit');
Route::get('/privacy-policy', [WelcomeController::class, 'privacyPolicy'])->name('privacy-policy');

Route::prefix('admin')->group(function () {
    // Guest Admin Auth Routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthenticatedSessionController::class, 'create'])
            ->name('admin.login');
        Route::post('/login', [AuthenticatedSessionController::class, 'store'])
            ->middleware('throttle:10,1');
    });

    // Protected Admin Panel Routes
    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
            ->name('logout');

        // Dashboard Route
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        // Post Categories
        Route::resource('posts/categories', PostCategoryController::class, ['as' => 'posts']);
        Route::get('posts/category-status', [PostCategoryController::class, 'categoryStatus'])->name('posts.categories.status');

        // Gallery Categories
        Route::resource('galleries/categories', GalleryCategoryController::class, ['as' => 'galleries']);
        Route::get('galleries/category-status', [GalleryCategoryController::class, 'categoryStatus'])->name('galleries.categories.status');

        // Video Categories
        Route::resource('videos/categories', VideoCategoryController::class, ['as' => 'videos']);
        Route::get('videos/category-status', [VideoCategoryController::class, 'categoryStatus'])->name('videos.categories.status');

        // Fallback for legacy categories route
        Route::resource('categories', PostCategoryController::class);
        Route::get('category-status', [PostCategoryController::class, 'categoryStatus']);

        Route::resource('posts', PostController::class);

        Route::resource('galleries', GalleryController::class);

        Route::resource('videos', VideoController::class);

        // Blog Management Routes
        Route::resource('blogs', AdminBlogController::class)->except(['show']);

        // Contact Routes
        Route::resource('contacts', ContactController::class)->only(['index', 'show', 'destroy']);
        Route::put('contacts/{contact}/mark-read', [ContactController::class, 'markAsRead'])->name('contacts.mark-read');
        Route::put('contacts/{contact}/mark-unread', [ContactController::class, 'markAsUnread'])->name('contacts.mark-unread');
    });
});
// require __DIR__.'/auth.php';

use App\Http\Controllers\SubscriberController;

/*
|--------------------------------------------------------------------------
| Newsletter Routes
|--------------------------------------------------------------------------
*/
Route::post('/subscribe', [SubscriberController::class, 'subscribe'])
    ->middleware('throttle:10,1')
    ->name('subscribe');
Route::get('/unsubscribe/{token}', [SubscriberController::class, 'unsubscribe'])->name('unsubscribe');

