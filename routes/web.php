<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\ModalController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\Admin\OpenAiController;
use App\Http\Controllers\student\CartController;
use App\Http\Controllers\CourseController;

/*
|--------------------------------------------------------------------------
| Utility Routes
|--------------------------------------------------------------------------
*/

// Clear all caches (development use only)
Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Cache::flush();
    return 'Application cache cleared';
})->name('clear.cache');

/*
|--------------------------------------------------------------------------
| Student AI Assistant
|--------------------------------------------------------------------------
*/

Route::post('/student/ai/generate', [OpenAiController::class, 'generate'])->name('student.ai.generate');

/*
|--------------------------------------------------------------------------
| Home & Redirect Routes
|--------------------------------------------------------------------------
*/

// Home page view (custom view route)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/superadmin/dashboard', [SuperAdminController::class, 'index'])->name('superadmin.dashboard');


// Redirect users to their respective dashboards
Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role == 'super_admin') {
        return redirect(route('superadmin.dashboard')); // You need this route
    } elseif ($role == 'admin') {
        return redirect(route('admin.dashboard'));
    } elseif ($role == 'student') {
        return redirect(route('my.courses'));
    } else {
        return redirect(route('home'));
    }
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get(
    '/purchase-category/{id}',
    [CartController::class, 'purchaseCategory']
)
    ->name('purchase.category');

/*
|--------------------------------------------------------------------------
| Common Utility Routes
|--------------------------------------------------------------------------
*/

// Load reusable modals dynamically
Route::get('modal/{view_path}', [ModalController::class, 'common_view_function'])->name('modal');

// Get video details via AJAX
Route::any('get-video-details/{url?}', [CommonController::class, 'get_video_details'])->name('get.video.details');

Route::post('/enroll', [CourseController::class, 'enroll'])
    ->middleware('auth')
    ->name('enroll');

Route::get('/my-courses', [HomeController::class, 'my_courses'])
    ->middleware('auth')
    ->name('my.courses');

// Render dynamic views
Route::get('view/{path}', [CommonController::class, 'rendered_view'])->name('view');

// Mobile back button support (session cleanup)
Route::get('closed_back_to_mobile_ber', function () {
    session()->forget('app_url');
    return redirect()->back();
})->name('closed_back_to_mobile_ber');

/*
|--------------------------------------------------------------------------
| Payment Routes
|--------------------------------------------------------------------------
*/

// Redirect to payment gateway
Route::get('payment/web_redirect_to_pay_fee', [PaymentController::class, 'webRedirectToPayFee'])->name('payment.web_redirect_to_pay_fee');

/*
|--------------------------------------------------------------------------
| Installation Routes
|--------------------------------------------------------------------------
*/

Route::controller(InstallController::class)->group(function () {
    // Route::get('/', 'index');
    Route::get('install/step0', 'step0')->name('step0');
    Route::get('install/step1', 'step1')->name('step1');
    Route::get('install/step2', 'step2')->name('step2');
    Route::any('install/step3', 'step3')->name('step3');
    Route::get('install/step4', 'step4')->name('step4');
    Route::get('install/step4/{confirm_import}', 'confirmImport')->name('step4.confirm_import');
    Route::get('install/install', 'confirmInstall')->name('confirm_install');
    Route::post('install/validate', 'validatePurchaseCode')->name('install.validate');
    Route::any('install/finalizing_setup', 'finalizingSetup')->name('finalizing_setup');
    Route::get('install/success', 'success')->name('success');
});
