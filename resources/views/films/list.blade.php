@extends('layouts.master')

@section('title', $title)

@section('content')
    <h1>{{ $title }}</h1>

    @if (empty($films))
        <div class="alert alert-warning">No se ha encontrado ninguna película</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-dark">
                    <tr>
                        <th>Nombre</th>
                        <th>Año</th>
                        <th>Género</th>
                        <th>País</th>
                        <th>Duración</th>
                        <th>Imagen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($films as $film)
                        <tr>
                            <td>{{ $film['name'] }}</td>
                            <td>{{ $film['year'] }}</td>
                            <td>{{ $film['genre'] }}</td>
                            <td>{{ $film['country'] }}</td>
                            <td>{{ $film['duration'] }}</td>
                            <td>
                                <img src="{{ $film['img_url'] }}" alt="{{ $film['name'] }}"
                                    style="width: 100px; height: 120px; object-fit: cover;">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
