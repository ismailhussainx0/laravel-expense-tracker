<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;



Route::get('/', function () {
    return view('welcome');
});


// Route::get('/test', function(){

//     // user ke ander 1 id wale user ka object a raha ha 
//     $user = User::find(1);

//     $categories = $user->categories->type;

//     return $categories;


// });

// Route::get('/test2', function(){

//     // user ke ander 1 id wale user ka object a raha ha 
//     $category = Category::find(6);

//     $user = $category->user->name;

//     return $user;


// });


// Route::get('/transactions', function(){
    
//     $user = User::find(1);
//     $transactions = $user->transactions;

//     return $transactions;

// });


// Route::get('/category', function(){

//     $category = Category::find(2);

//     $transactions = $category->transactions;

//     return $transactions;

// });


// Route::get('transaction-user', function(){
//     $transaction = Transaction::find(1);
    
//     $user = $transaction->user->name;

//     return $user;
// });


// Route::get('/transaction/category', function(){

//     $transaction = Transaction::find(1);

//     $category = $transaction->category->name;

//     return $category;

// });

// Category Routes

// All Categories
Route::get('/all-categories', [CategoryController::class, 'index']);

// 1 Category by id
Route::get('/category/{id}', [CategoryController::class, 'show']);

// Add Category form
Route::get('add-category', [CategoryController::class, 'create']);

// Add Category Store
Route::post('category/store', [CategoryController::class, 'store']);
