<?php

use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('master');
});


Route::get('/home', function () {
    return view('content.upload');
})->name('upload');

Route::get('/mindmapping', function () {
    return view('content.mindmapping');
})->name('mindmapping');

Route::get('/leaderboard', function () {
    $leaderboard = [
        ['id' => 1, 'name' => 'Ahmad Budi', 'points' => 9500],
        ['id' => 2, 'name' => 'Siti Aminah', 'points' => 8800],
        ['id' => 3, 'name' => 'Rizky Putra', 'points' => 7500],
        // ... data lainnya
        ['id' => auth()->id(), 'name' => 'Jack Piastri', 'points' => 6000], // Contoh pengguna saat ini
    ];
    return view('content.leaderboard', compact('leaderboard'));
})->name('leaderboard');

Route::get('/file-uploaded', function () {
    return view('content.fileupload');
})->name('file-uploaded');
