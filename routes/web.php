<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $name = "GIS Dashboard";
    $title = "GIS";
    return view('welcome',compact('name', 'title'));
});

Route::get('/about-us', function () {
    return view('/about-us/about');
});
Route::get('/contact-us', function () {
    $contacts=[
        '+9901982632',
        '+8801367138'
    ];
    return view('/contact-us/contact',compact('contacts'));
});
Route::get('/contact-us/{mobile}', function ($mobile) {
    return view('/contact-us/contact',compact('mobile'));
});

