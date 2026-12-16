@extends('layouts.master')

@section('title', 'Inicio')

@section('content')
    <h1>Lista de Películas</h1>

    @if (session('error'))
        <div class="alert alert-danger mt-3">
            {{ session('error') }}
        </div>
    @endif

    <div class="card mt-4">
        <div class="card-header">
            <h2 class="h4 mb-0">Añadir película</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('film') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="name">Nombre</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="year">Año</label>
                        <input type="number" class="form-control" id="year" name="year" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="duration">Duración (min)</label>
                        <input type="number" class="form-control" id="duration" name="duration" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="genre">Género</label>
                        <input type="text" class="form-control" id="genre" name="genre" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="country">País</label>
                        <input type="text" class="form-control" id="country" name="country" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="img_url">URL de la imagen</label>
                    <input type="text" class="form-control" id="img_url" name="img_url" required>
                </div>

                <button type="submit" class="btn btn-primary">Crear</button>
            </form>
        </div>
    </div>
@endsection
