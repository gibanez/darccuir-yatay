@extends('admin.layout')

@section('content_header')
    <h1>Categorias</h1>
@stop
@section('content')
    <p>Welcome to this beautiful admin panel.</p>

@php
    $heads = [
        'Nombre',
        ['label' => 'Pagina', 'width' => 40],
        ['label' => 'Actions', 'no-export' => true, 'width' => 5],
    ];

    $btnEdit = '<button class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
                    <i class="fa fa-lg fa-fw fa-pen"></i>
                </button>';
    $btnDelete = '<button class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
                      <i class="fa fa-lg fa-fw fa-trash"></i>
                  </button>';
    $btnDetails = '<button class="btn btn-xs btn-default text-teal mx-1 shadow" title="Details">
                       <i class="fa fa-lg fa-fw fa-eye"></i>
                   </button>';

    $config = [
        'data' => [
            [22, 'John Bender', '+02 (123) 123456789', '<nobr>'.$btnEdit.$btnDelete.$btnDetails.'</nobr>'],
            [19, 'Sophia Clemens', '+99 (987) 987654321', '<nobr>'.$btnEdit.$btnDelete.$btnDetails.'</nobr>'],
            [3, 'Peter Sousa', '+69 (555) 12367345243', '<nobr>'.$btnEdit.$btnDelete.$btnDetails.'</nobr>'],
        ],
        'order' => [[1, 'asc']],
        'columns' => [null, null, null, ['orderable' => false]],
    ];
@endphp

    {{-- Custom --}}
    <x-adminlte-modal id="modalCustom" title="Detalle" size="lg"
                      icon="fas fa-info" v-centered static-backdrop scrollable>
        <div id="modal-content">Read the account policies...</div>
        <x-slot name="footerSlot">
            <x-adminlte-button label="Cerrar" data-dismiss="modal"/>
        </x-slot>
    </x-adminlte-modal>
    {{-- Example button to open modal --}}
    <x-adminlte-button label="Open Modal" data-toggle="modal" data-target="#modalCustom" class="bg-teal"/>

{{-- Minimal example / fill data using the component slot --}}
<x-adminlte-datatable id="table1" :heads="$heads" hoverable bordered compressed>
    @foreach($data as $row)
        <tr>
            @foreach($row as $cell)
                <td>{!! $cell !!}</td>
            @endforeach
        </tr>
    @endforeach
</x-adminlte-datatable>

@stop

@section('js')
    <script>
        $(document).on('click', '.btnDetail', function (e) {
            e.preventDefault()
            let id = $(this).data('id');
            let url = 'categoria/detalle/' + id; // tu ruta detail
            $('#modalCustom').modal('show');
            // Opcional: poner "Cargando..." mientras trae datos
            $('#modal-content').html('Cargando...');

            // Llamar a la URL y meter la respuesta en el modal
            $.get(url, function (data) {
                $('#modal-content').html(data);
            });
        });
    </script>
@stop
