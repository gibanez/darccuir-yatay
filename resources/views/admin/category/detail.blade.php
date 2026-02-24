<table class="table">
    <tbody><tr>
        <th style="width:50%">ID</th>
        <td>{{$category->id}}</td>
    </tr>
    <tr>
        <th>Nombre</th>
        <td>{{$category->descripcion}}</td>
    </tr>
    <tr>
        <th>Pagina</th>
        <td>{{$category->tipoPagina()}}</td>
    </tr>

    </tbody></table>