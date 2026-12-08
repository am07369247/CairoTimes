<?php

use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ReactionController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\BookmarkGroupController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AuthorsController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\MediaLibraryController;
use App\Http\Controllers\Admin\ReactionController as AdminReactionController;
use App\Http\Controllers\Admin\BookmarkController as AdminBookmarkController;

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'show'])->name('login');

    // throttle: Laravel's rate-limiting middleware.
    // login: The name of the limiter you registered in RateLimiter::for('login', ...).

    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');

    // Forgot Password
    Route::get('/forgot-password', [PasswordResetController::class, 'create'])
        ->name('password.request');


    // throttle:6,1, a named limiter lets you customize the limit and key, such as limiting attempts by email address and IP.
    // explicitly defines a static rate limit of 6 requests per 1 minute

    Route::post('/forgot-password', [PasswordResetController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('password.update');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', LogoutController::class)->name('logout');

    // Email Verification
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
        ->name('verification.notice');

    Route::post('/email/verification-notification', [
        EmailVerificationController::class,
        'send',
    ])->middleware('throttle:6,1')
      ->name('verification.send');

    Route::get('/email/verify/{user}/{token}', [
        EmailVerificationController::class,
        'verify',
    ])->middleware('throttle:6,1')
      ->name('verification.verify');

    // profile routes

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // articles routes
    Route::resource('articles', ArticleController::class)
        ->except(['index', 'show']);

    // comments routes
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::resource('comments', CommentController::class)
          ->only(['update', 'destroy']);

    // reactions routes
    Route::post('/articles/{article}/react', [ReactionController::class, 'toggle'])->name('reactions.toggle');

    // bookmarks routes

    Route::resource('bookmark-groups', BookmarkGroupController::class);

    Route::post('/articles/{article:slug}/bookmark', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');
    Route::patch('/bookmarks/{bookmark}/move', [BookmarkController::class, 'move'])->name('bookmarks.move');
    Route::delete('/bookmarks/{bookmark}', [BookmarkController::class, 'destroy'])->name('bookmarks.destroy');

    // follow routes
    Route::post('/users/{user}/follow', [FollowController::class, 'toggle'])->name('follows.toggle');

   // feed routes
   Route::get('/feed', [FeedController::class, 'forYou'])->name('feed.foryou');
   Route::get('/feed/following', [FeedController::class, 'following'])->name('feed.following');

    // notifications routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/dropdown', [NotificationController::class, 'dropdown'])->name('notifications.dropdown');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // media upload route
    Route::post('/media/upload', [MediaController::class, 'upload'])->name('media.upload');
    Route::delete('/media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except(['show']);

        Route::resource('tags', TagController::class)->except(['show']);

        Route::resource('articles', AdminArticleController::class)->only(['index', 'destroy']);
        Route::post('/articles/bulk', [AdminArticleController::class, 'bulk'])->name('articles.bulk');
        Route::get('/articles/export', [AdminArticleController::class, 'export'])->name('articles.export');



        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
        Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])->name('users.status');
        Route::post('/users/bulk', [UserController::class, 'bulk'])->name('users.bulk');
        Route::get('/users/export', [UserController::class, 'export'])->name('users.export');


        Route::resource('comments', AdminCommentController::class)->only(['index', 'destroy']);
        Route::post('/comments/bulk', [AdminCommentController::class, 'bulk'])->name('comments.bulk');
        Route::get('/comments/export', [AdminCommentController::class, 'export'])->name('comments.export');



        Route::resource('media', MediaLibraryController::class)->only(['index', 'destroy']);
        Route::get('/media/export', [MediaLibraryController::class, 'export'])->name('media.export');


        Route::get('/reactions', [AdminReactionController::class, 'index'])->name('reactions.index');

        Route::get('/bookmarks', [AdminBookmarkController::class, 'index'])->name('bookmarks.index');

});

// Public article routes
Route::resource('articles', ArticleController::class)
    ->only(['index', 'show']);

 // authors routes
Route::resource('authors', AuthorsController::class)
    ->only(['index', 'show']);
Route::get('/authors/{author:username}/articles', [AuthorsController::class, 'articles'])->name('authors.articles');


