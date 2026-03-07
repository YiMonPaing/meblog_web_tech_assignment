<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Usercontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', [Usercontroller::class, 'showDataInHome'])->name('home');
Route::get('/fullpost/{id}',[Usercontroller::class, 'showFullPost'])->name('fullpost');
Route::get('/dashboard',[Usercontroller::class,'home'])
->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix('admin')->middleware(['auth','admin'])->group(function(){
    Route::get('/dashboard', [Usercontroller::class,'index'])
    ->name('admin.dashboard');
   Route::get('/dashboard/addpost', [AdminController::class,'addpost'])
   ->name('admin.addpost');
   Route::post('/dashboard/addpost', [AdminController::class,'createpost'])
   ->name('admin.create post');
   Route::get('/dashboard/allpost', [AdminController::class,'allpost'])
   ->name('admin.allpost');
   Route::get('/dashboard/allpost/{id}', [AdminController::class,'updatePost'])
   ->name('admin.update');
   Route::post('/dashboard/allpost/', [AdminController::class,'postupdate'])
   ->name('admin.postupdate');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
