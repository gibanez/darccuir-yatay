<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoryDetailController extends Controller
{
    public function __invoke(Request $request, $id)
    {



        $category = Categoria::find($id);

        return view('admin.category.detail', compact('category'));
    }
}
