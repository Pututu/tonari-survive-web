<?php

use Illuminate\Http\Request;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StatusController;
use App\Models\Status;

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
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/status', [StatusController::class, 'store'])
    ->middleware(['auth'])
    ->name('status.store');

Route::get('/dashboard', function (Request $request) {
    
    $query = Status::with('user')->latest();

    if ($request->has('filter')) {
        // ၁။ Safe လား Help လား စစ်မယ်
        if ($request->filter == 'safe' || $request->filter == 'help') {
            $query->where('type', $request->filter);
        }
        // ၂။ "My Posts" ဆိုရင် ကိုယ့် ID နဲ့ တူတာပဲ ယူမယ် (ဒါလေး ထပ်ထည့်ပါ)
        elseif ($request->filter == 'mine') {
            $query->where('user_id', auth()->id());
        }
    }

    $statuses = $query->get();
    
    return view('dashboard', ['statuses' => $statuses]);

})->middleware(['auth', 'verified'])->name('dashboard');
Route::delete('/status/{id}', [StatusController::class, 'destroy'])
    ->middleware(['auth'])
    ->name('status.destroy'); // delete route



require __DIR__.'/auth.php';
