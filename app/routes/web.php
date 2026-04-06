<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use \App\Models\User;
use \Illuminate\Http\Request;


Route::get('user/{user}', [UserController::class, 'show']);

Route::get('/' , function (){
    return view('welcome');
});
