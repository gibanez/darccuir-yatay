@extends('admin.layout')

@section('content_header')

@stop
@section('content')
    {{-- Card con formulario --}}
    <x-adminlte-card title="Nueva categoria" theme="primary" icon="fas fa-box" style="width: 600px">

        <form action="" method="POST">
            @csrf

            {{-- Campo: Código --}}
            <x-adminlte-input name="codigo" label="Código" placeholder="Ej: A123" fgroup-class="col-md-6" />

            {{-- Campo: Título --}}
            <x-adminlte-input name="titulo" label="Título" placeholder="Nombre del producto" fgroup-class="col-md-12" />

            {{-- Campo: Descripción --}}
            <x-adminlte-textarea name="descripcion" label="Descripción" rows=4
                                 placeholder="Escriba una breve descripción del producto" fgroup-class="col-md-12">
            </x-adminlte-textarea>

            {{-- Campo: Categoría --}}
            <x-adminlte-select name="categoria" label="Categoría" fgroup-class="col-md-6">
                <option value="">Seleccione...</option>
                <option value="1">Bolsos</option>
                <option value="2">Carteras</option>
                <option value="3">Accesorios</option>
            </x-adminlte-select>

            {{-- Campo: Precio --}}
            <x-adminlte-input name="precio_minorista" type="number" step="0.01"
                              label="Precio Minorista" placeholder="0.00" fgroup-class="col-md-6" />

            {{-- Botón --}}
            <x-adminlte-button class="btn-flat" type="submit" label="Guardar" theme="success" icon="fas fa-save"/>

        </form>

    </x-adminlte-card>


@stop

@section('js')

@stop
