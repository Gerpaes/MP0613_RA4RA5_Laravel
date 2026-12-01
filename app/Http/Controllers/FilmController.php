<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{

    /**
     * Read films from storage
     */
    public static function readFilms(): array {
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
    public function sortFilms()
    {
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
}

