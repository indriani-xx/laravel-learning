<?php
use App\Http\Controllers\CobaController;
use Illuminate\Support\Facades\Route;
use App\Models\IndriModel;
use App\Http\Controllers\BookController;


Route::get('/', function () {
    $IndriModels = IndriModel::all();
    return view('welcome', ['IndriModels' => $IndriModels]);
});

Route::get('/profile', [CobaController::class, 'hello']);
Route::get('/profile', [CobaController::class, 'keluhkesah']);
Route::get('/musicpage', array(CobaController::class, 'index'))->name('Aplikasi');
Route::get('/mobilepage', array(CobaController::class, 'mobilepage'))->name('MobilePage');
Route::get('/moviepage', array(CobaController::class, 'moviepage'))->name('MoviePage');
Route::resource('books', BookController::class); 


