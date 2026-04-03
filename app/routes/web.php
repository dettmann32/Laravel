<?php

use Illuminate\Support\Facades\Route;

Route::get('/hello-world', function () {
    return [
        'message' => 'Hello World',
    ];
});


Route::get('/', function(){
    return view('welcome');
});