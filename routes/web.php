<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/StudentHomepage', function () {
    return view('StudentHomepage');
})->name('student.home');

Route::get('/StallsInfo', function () {
    return view('StallsInfo');
})->name('stall-info');

Route::get('/', function () {
    return view('StudentHomepage');
})->name('StudentHomepage');

Route::get('/stalls', function () {
    return view('stalls'); // create stalls.blade.php too
})->name('stalls.index');

Route::get('/about-us', function () {
    return view('AboutUs'); // create about.blade.php too
})->name('about-us');

Route::get('/StallHomepage', function () {
    return view('StallHomepage'); // create about.blade.php too
})->name('about-us');

Route::get('/StudentLogInPage', function () {
    return view('StudentLogInPage'); // create about.blade.php too
})->name('about-us');

Route::get('/StallAddMenu', function () {
    return view('StallAddMenu'); // create about.blade.php too
})->name('StallAddMenu');



