<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\FeedbackController as UserFeedbackController;
use App\Http\Controllers\MeditationController;
use App\Http\Controllers\MoodController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MeditationContentController;
use App\Http\Controllers\User\GuidedMeditationController;
use App\Http\Controllers\Admin\MeditationTypeController;
use App\Http\Controllers\Admin\ExpertController;
use App\Http\Controllers\Expert\ExpertDashboardController;
use App\Http\Controllers\Expert\ExpertProfileController;
use App\Http\Controllers\Expert\SessionController;
use App\Http\Controllers\Expert\CourseController;
use App\Http\Controllers\Expert\WebinarController;
use App\Http\Controllers\User\ExpertController as UserExpertController;
use App\Http\Controllers\User\MessageController;
use App\Http\Controllers\Expert\MessageController as ExpertMessageController;
use App\Http\Controllers\User\CourseController as UserExpertCourseController;
use App\Http\Controllers\Expert\BlogController;
use App\Http\Controllers\User\BlogController as UserBlogController;

Route::view('/', 'home');

Route::view('/about', 'about');

Route::view('/meditation-tips', 'meditation');

Route::get('/meditation', function () {
    return view('meditation');
});

Route::middleware(['auth', 'verified', 'user'])->group(function () {
    Route::get('/contact', function () {
        return view('contact');
    });

    Route::post('/feedback', [UserFeedbackController::class, 'store'])
        ->name('feedback.store');

    Route::resource('mood', MoodController::class)
        ->middleware('auth');

    Route::resource('meditation', MeditationController::class)
        ->middleware('auth');

    Route::resource('experts', UserExpertController::class)
        ->middleware('auth');

    Route::get('/u/message/{user}', [MessageController::class, 'show'])
        ->name('message.show');

    Route::post('/u/message', [MessageController::class, 'store'])
        ->name('message.store');

    Route::get('/progress', [ProgressController::class, 'index'])
        ->name('progress.index');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/guided-meditations', [GuidedMeditationController::class, 'index'])
        ->name('guided.meditations.index');

    Route::get('/guided-meditations/{id}',
        [GuidedMeditationController::class, 'show']
    )->name('guided.meditations.show');

    Route::get('/courses/{expert}', [UserExpertCourseController::class, 'show']
    )->name('user.expert.courses.show');
    Route::get('/courses/detail/{course}', [UserExpertCourseController::class, 'detail']
    )->name('user.expert.courses.detail');
    Route::get('/experts/{expert}/webinars',
        [UserExpertController::class, 'webinars'])
        ->name('user.expert.webinars');


    Route::get('/blogs', [UserBlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/{slug}', [UserBlogController::class, 'show'])->name('blogs.show');
    Route::post('/blogs/{blog}/like', [UserBlogController::class, 'toggleLike'])
        ->middleware('auth')
        ->name('blogs.like');
});

// Admin Group Code
Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::get('/users', [UserController::class, 'index'])
            ->name('admin.users');

        Route::get('/feedback', [FeedbackController::class, 'index'])
            ->name('admin.feedback');

        Route::delete('/feedback/{feedback}', [FeedbackController::class, 'destroy'])
            ->name('admin.feedback.delete');

        Route::resource('meditation-contents', MeditationContentController::class);

        Route::patch(
            'meditation-contents/{id}/toggle-status',
            [MeditationContentController::class, 'toggleStatus']
        )->name('meditation-contents.toggle-status');

        Route::resource('meditation-types', MeditationTypeController::class);

        Route::name('admin.')->group(function () {
            Route::resource('experts', ExpertController::class);
        });
    });

Route::middleware(['auth', 'expert'])
    ->prefix('expert')
    ->name('expert.')
    ->group(function () {

        Route::get('/dashboard',
            [ExpertDashboardController::class, 'index']
        )->name('dashboard');

        Route::get('/profile/edit',
            [ExpertProfileController::class, 'edit']
        )->name('profile.edit');

        Route::post('/profile/update',
            [ExpertProfileController::class, 'update']
        )->name('profile.update');

        Route::resource('sessions', SessionController::class);
        Route::resource('courses', CourseController::class);
        Route::resource('webinars', WebinarController::class);
        Route::resource('blogs', BlogController::class);

        // Messages list
        Route::get('messages', [ExpertMessageController::class, 'index'])
            ->name('messages.index');

        // Show chat
        Route::get('messages/{user}', [ExpertMessageController::class, 'showExpertChat'])
            ->name('messages.show');

        // Store message
        Route::post('messages', [ExpertMessageController::class, 'store'])
            ->name('messages.store');
    });

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';
