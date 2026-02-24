<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryListController extends Controller
{
    public function __invoke()
    {

        $categorias = Categoria::all();
        $data = $this->formatToTable($categorias);
        return view('admin.category.list', ['data' => $data]);
    }

    private function formatToTable(Collection $categorias)
    {



        return $categorias->map(function(Categoria $categoria) {

            $btnEdit = '
                <a href="' . route('admin.categoria.edit', $categoria->id) . '" 
                  class="btn btn-xs btn-default text-primary mx-1 shadow btnEdit" 
                  data-id="' . $categoria->id . '"
                  title="Editar">
                   <i class="fa fa-lg fa-fw fa-pen"></i>
               </a>
                
                ';
            $btnDelete = '<button class="btn btn-xs btn-default text-danger mx-1 shadow" title="Eliminar">
                      <i class="fa fa-lg fa-fw fa-trash"></i>
                  </button>
                  
                  
                  ';

            $btnDetails = '<a href="' . route('admin.categoria.detail', $categoria->id) . '" 
                  class="btn btn-xs btn-default text-teal mx-1 shadow btnDetail" 
                  data-id="' . $categoria->id . '"
                  title="Detalle">
                   <i class="fa fa-lg fa-fw fa-eye"></i>
               </a>';

            $result = [];
            $result[] = $categoria->descripcion;
            $result[] = $categoria->tipoPagina();
            $result[] = '<nobr>'.$btnDetails.$btnEdit.$btnDelete.'</nobr>';
            return $result;
        });



    }
}
