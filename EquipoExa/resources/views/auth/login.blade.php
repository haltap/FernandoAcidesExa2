@extends('layouts.app')
@section('contenido')
<h1>Iniciar Ssesion</h1>

<form method="POST" action="{{route('login.store')}}">
@csrf
<label for="email">Usuario</label>
<input id="email" name="email" type="Text" value="{{old('email')}}">

<label for="password">Contraseña</label>
<input id="password" name="password" type="password">

<button type="Submit">Ingresar</button>
</form>
@endsection