@extends('layouts.master')

@section('title', $title)

@section('content')
    <div class="text-center">
        <h1>{{ $title }}</h1>
        <p class="display-1 font-weight-bold text-primary">{{ $total }}</p>
        <p class="lead">películas en el catálogo</p>
        <a href="{{ url('/') }}" class="btn btn-outline-secondary">Volver al inicio</a>
    </div>
@endsection
