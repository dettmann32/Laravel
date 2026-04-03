<?php

use Illuminate\Support\Facades\Route;
use \App\Models\User;
use \Illuminate\Http\Request;

Route::get('/request', function(Request $request){
    dd($request->all());
    return '';

});

Route::get('user/{user:id}', function(User $user){
    return $user;
});

Route::get('user/{user:email}', function(User $user){
    return $user;
});

Route::prefix('usuarios')->group(function(){
    Route::get('', function(){
        return 'usuario';
    });

    Route::get('/{id}', function($id){
        return 'usuario: '.$id;
    });
});


Route::get('/hello-world', function () {
    return [
        'message' => 'Hello World',
    ];
});


Route::get('/', function(){
    return view('welcome');
});

Route::get('/users/{id}/{paramB}', function($id, $paramB){
    return $id .' - '.$paramB;
});

Route::get('/empresa/{id}/{paramB?}', function($id, $paramB = null){
    return $id .' - '.$paramB;
});