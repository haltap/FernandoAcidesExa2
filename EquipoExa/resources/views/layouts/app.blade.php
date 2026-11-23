<!DOCTYPE html>
<html lang="es">
<head>
<title>Equipo</title>
<meta charset="UTF-8">
</head>

<body>
<main>
    @auth
    <p>Sesion de {{auth()->user()->name}}</p>
    <form method="POST" action="{{route('logout')}}">
        @csrf
        <button type="Submit">Cerrar Sesion</button>
</form>
@endauth

@if(session('exito'))
<p>{{session('exito')}}</p>
@endif

@if($errors->any())
<ul>
@foreach($errors->all() as $error)
    <li>{{$error}}</li>
@endforeach
</ul>
@endif

@yield('contenido')
</main>
</body>
</html>