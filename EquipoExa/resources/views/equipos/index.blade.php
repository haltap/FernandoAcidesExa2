@extends('layouts.app')
@section('contenido')
<table>
<thead>
    <h1>Registro Personas</h1>
    <tr>
        <th>ID</th>
        <th>CODIGO</th>
        <th>NOMBRE</th>
        <th>MARCA</th>
        <th>FECHAABQUISICION</th>
        <th>ESTADO</th>
    </tr>
</thead>
<tbody>
    <form method="POST" action="{{(equipos.index)}}">
        @csrf

        @forelse ($Equipos as $equipo)
        <tr>
            <td>{{'$equipo.id'}}</td>
            <td>{{'$equipo.codigo'}}</td>
            <td>{{'$equipo.nombre'}}</td>
            <td>{{'$equipo.marca'}}</td>
            <td>{{'$equipo.fecha_adquisicion'}}</td>
            <td>{{'$equipo.estado'}}</td>
        </tr>
        @endforelse
</form>
</tbody>
</table>
@endsection