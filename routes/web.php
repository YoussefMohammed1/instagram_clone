<?php

use App\Http\Controllers\admin\CommentController as AdminCommentController;
use App\Http\Controllers\admin\MembersController;
use App\Http\Controllers\admin\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\users\CommentController;
use App\Http\Controllers\users\FriendController;
use App\Http\Controllers\users\HomeController;
use App\Http\Controllers\users\NotificationController;
use App\Http\Controllers\users\RequestController;
use App\Http\Controllers\users\SavedPostController;
use App\Http\Controllers\users\UserPostController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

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


Route::get('/', function () {
    return view('auth.login_sign');
})->name("auth.login_sign");

Route::get('/redirect-after-login', function () {
    $user = auth()->user();
    if ($user->role === 'admin') {
        return redirect('/admin/dashboard');
    }
    return redirect('/dashboard');
});


Route::prefix('admin')->middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource("/members", MembersController::class, [
        'names' => [
            'index' => 'admin.members.index',
            'create' => 'admin.members.create',
            'store' => 'admin.members.store',
            'edit' => 'admin.members.edit',
            'update' => 'admin.members.update',
            'destroy' => 'admin.members.destroy',
            'show' => 'admin.members.show',
        ]
    ]);

    Route::resource("/posts", PostController::class, [
        'names' => [
            'index' => 'admin.posts.index',
            'create' => 'admin.posts.create',
            'store' => 'admin.posts.store',
            'edit' => 'admin.posts.edit',
            'update' => 'admin.posts.update',
            'destroy' => 'admin.posts.destroy',
            'show' => 'admin.posts.show',
        ]
    ]);

    Route::resource("/comments", AdminCommentController::class, [
        'names' => [
            'index' => 'admin.comments.index',
            'create' => 'admin.comments.create',
            'store' => 'admin.comments.store',
            'edit' => 'admin.comments.edit',
            'update' => 'admin.comments.update',
            'destroy' => 'admin.comments.destroy',
            'show' => 'admin.comments.show',
        ]
    ]);
});


Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('users.dashboard');
    })->name('dashboard');


    Route::get("/all_users", function () {
        $all_users = User::with("userProfile:user_id,profile_img")->where("role", "user")->select("id", "fullname", "name")->get();
        return response()->json($all_users);
    })->name("all_users");

    Route::get("/chat", function () {
        return view("users.chat");
    })->name("chat");

    Route::get('/user/{username}', [UserProfileController::class, 'profile'])
        ->name('user.profile');

    Route::controller(HomeController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');
    });

    Route::controller(UserPostController::class)->group(function () {
        Route::post("users/posts", "store")->name("posts.store");
        Route::post("users/posts/pinned/{id}", "pinned")->name("posts.pinned");
        Route::post("users/posts/like/{id}", "likes")->name("posts.like");
        Route::get("users/posts/show_like", "show_likes")->name("posts.show_like");
        Route::delete('users/posts/{id}/delete', 'destroy')->name('users.posts.delete');

        Route::post("users/posts/save/{id}", "saved")->name("posts.save");

    });


    Route::controller(FriendController::class)->group(function () {
        Route::post('/friend-request/{id}', 'store')->name('friend.store');
        Route::get('/friends/{name}', 'show')->name('friend.show');
        Route::get('/mutuals/{name}', 'index')->name('friend.mutuals');
        Route::get('/all_friends/{id}', 'all_friends')->name('friend.all');
    });

    Route::controller(RequestController::class)->group(function () {
        Route::get('/requests/{name}', 'show')->name('request.show');
        Route::post('/accept_cancel_request/{id}', 'store')->name('request.store');
    });

    Route::controller(NotificationController::class)->group(function () {
        Route::get('/notification', 'show')->name('notification.show');
        Route::get('/notification/fetch/{id}', 'fetch_notification')->name('notification.fetch');
        Route::get('/notification/read/{id}', 'read')->name('notification.read');
        Route::get('/notification/mark_all_as_read', 'mark_all_as_read')->name('notification.mark_all_as_read');
    });

    Route::controller(CommentController::class)->group(function () {
        Route::post('/comment/{id}', 'make_comment')->name('comment.make');
        Route::get('/comment/show', 'show_comment')->name('comment.show');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/image', [ProfileController::class, 'updateImage'])->name('profile.image.update');
    Route::patch('/profile/info', [ProfileController::class, 'updateInfo'])->name('profile.info');
    Route::get('/profile/{name}', [ProfileController::class, 'index'])->name('profile');
    Route::get('/profile/{name}/posts', [ProfileController::class, 'posts'])->name('profile.posts');
    Route::get('/profile/{name}/saved', [ProfileController::class, 'saved_posts'])->name('profile.saved');
    Route::get('/profile', [ProfileController::class, 'user_profile'])->name('user.profile');
});



require __DIR__ . '/auth.php';
