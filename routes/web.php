<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasjidController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\QAController;
use App\Http\Controllers\NamazController;
use App\Http\Controllers\RegistrationRequestController;
use App\Http\Controllers\AIController;
use Illuminate\Support\Facades\Auth;




Route::get('/', function(){
    return redirect()->route('home');
});


// Dashboards
Route::get('/admin/dashboard', fn() => 'Welcome Admin')->middleware('auth');
Route::get('/imam/dashboard', fn() => 'Welcome Imam')->middleware('auth');
Route::get('/user/dashboard', fn() => 'Welcome User')->middleware('auth');

Route::get('/home', [DashboardController::class,'index'])->name('home')->middleware('auth');

Route::middleware(['auth','role'])->group(function(){
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

    // Masjids
    Route::resource('masjids', MasjidController::class);

    // Notices
    Route::resource('notices', NoticeController::class);

    // Q&A
    Route::get('qas',[QAController::class,'index'])->name('qas.index');
    Route::get('qas/create',[QAController::class,'create'])->name('qas.create');
    Route::post('qas',[QAController::class,'store'])->name('qas.store');
    Route::get('qas/{qa}',[QAController::class,'show'])->name('qas.show');
    Route::post('qas/{qa}/answer',[QAController::class,'answer'])->name('qas.answer');

    // Namaz pages
    Route::get('namaz',[NamazController::class,'index'])->name('namaz.index');
    Route::get('api/namaz/{country}', [NamazController::class,'apiTimings']);

    // Role request (must be logged in)
    Route::get('request-role',[RegistrationRequestController::class,'create'])->name('request.role');
    Route::post('request-role',[RegistrationRequestController::class,'store'])->name('request.role.store');

    // Admin review routes
    Route::middleware('role:admin')->group(function(){
        Route::get('admin/requests/{id}/review',[RegistrationRequestController::class,'review'])->name('admin.requests.review');
        Route::post('admin/requests/{id}/respond',[RegistrationRequestController::class,'respond'])->name('admin.requests.respond');
    });

    // AI route
    Route::post('ai/query',[AIController::class,'query'])->name('ai.query');
});

require __DIR__.'/auth.php';
