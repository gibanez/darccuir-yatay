<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryFormController extends Controller
{
    public function __invoke()
    {
        return view('admin.category.form');
    }
}
