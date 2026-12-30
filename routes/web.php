<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Category;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/test', function(){

    // user ke ander 1 id wale user ka object a raha ha 
    $user = User::find(1);

    $categories = $user->categories->type;

    return $categories;


});

Route::get('/test2', function(){

    // user ke ander 1 id wale user ka object a raha ha 
    $category = Category::find(6);

    $user = $category->user->name;

    return $user;


});