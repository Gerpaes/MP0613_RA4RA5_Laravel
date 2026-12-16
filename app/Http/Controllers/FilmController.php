<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class FilmController extends Controller
{

    /**
     * Read films from storage
     */
    public static function readFilms(): array
    {
        $films = Storage::json('/public/films.json');
        return $films;
    }
    /**
     * List films older than input year 
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listOldFilms($year = null)
    {
        $old_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Antiguas (Antes de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            //foreach ($this->datasource as $film) {
            if ($film['year'] < $year)
                $old_films[] = $film;
        }
        return view('films.list', ["films" => $old_films, "title" => $title]);
    }
    /**
     * List films younger than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listNewFilms($year = null)
    {
        $new_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Nuevas (Después de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ($film['year'] >= $year)
                $new_films[] = $film;
        }
        return view('films.list', ["films" => $new_films, "title" => $title]);
    }
    /**
     * Lista TODAS las películas o filtra x año o categoría.
     */
    public function listFilmsByYear($year = null)
    {
        $films = self::readFilms();

        if (is_null($year)) {
            return view('films.list', ["films" => $films, "title" => "Listado de todas las pelis"]);
        }

        $title = "Listado de pelis del año $year";
        $films_filtered = [];

        foreach ($films as $film) {
            if ($film['year'] == $year) {
                $films_filtered[] = $film;
            }
        }

        return view('films.list', ["films" => $films_filtered, "title" => $title]);
    }
    public function listFilmsByGenre($genre = null)
    {
        $films = self::readFilms();

        if (is_null($genre)) {
            return view('films.list', ["films" => $films, "title" => "Listado de todas las pelis"]);
        }

        $title = "Listado de pelis del género $genre";
        $films_filtered = [];

        foreach ($films as $film) {
            if (strtolower($film['genre']) == strtolower($genre)) {
                $films_filtered[] = $film;
            }
        }

        return view('films.list', ["films" => $films_filtered, "title" => $title]);
    }

    /**
     * List all films sorted by year, from newest to oldest.
     */
    public function listSortFilms(){

        $films = self::readFilms();

        usort($films, function ($a, $b) {
            return $b['year'] <=> $a['year'];
        });

        $title = "Listado de pelis ordenadas por año (de más reciente a más antigua)";

        return view('films.list', ["films" => $films, "title" => $title]);
    }
    public function countFilms()
    {
        $films = self::readFilms();

        $total = count($films);      // función de PHP que cuenta elementos de un array

        $title = "Número total de películas";

        return view('films.counter', ["title" => $title, "total" => $total]);
    }

     public function createFilm(Request $request)
    {
        $name = $request->input('name');

        // 1. ¿Ya existe?
        if ($this->isFilm($name)) {
            return redirect('/')->with('error', "La película '$name' ya existe");
        }

        // 2. Montar la película nueva con las mismas claves que el JSON
        $film = [
            'name'     => $name,
            'year'     => (int) $request->input('year'),
            'genre'    => $request->input('genre'),
            'country'  => $request->input('country'),
            'duration' => (int)$request->input('duration'),
            'img_url'  => $request->input('img_url'),
        ];

        // 3. Añadirla y guardar
        $films = self::readFilms();
        $films[] = $film;
        Storage::put('/public/films.json', json_encode($films, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // 4. Mostrar todas las películas
        return $this->listFilmsByYear();
    }

    public function isFilm(string $name): bool
    {
        $films = self::readFilms();
        foreach ($films as $film) {
            if (strtolower($film['name']) == strtolower($name)) {
                return true;
            }
        }       
        return false;
    }
}
