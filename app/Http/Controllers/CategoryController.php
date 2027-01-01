<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\User;

class CategoryController extends Controller
{

    public function index(){
        
        $categories = Category::all();
        
        return $categories;

    }


    public function show($id){

        $category = Category::find($id); 

        return $category;

    }


    // Create Category Form 
    public function create(){

    return view('category.category-form');

    }

    // Store Category in DB
    public function store(Request $req){

        // Data validation
        $validatedData = $req->validate([
                    'category_name'=> ['required'],
                    'category_type'=> ['required', 'in:income,expense']
        ]);

        $user = User::find(1);

        $user->categories()->create([
            'name' => $validatedData['category_name'],
            'type' => $validatedData['category_type']
        ]);

        return redirect('/all-categories');
    }


}