<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    public function tipoPagina()
    {
        return $this->pagina == 'Y'?'Yatay':'Darccuir';
    }
}
