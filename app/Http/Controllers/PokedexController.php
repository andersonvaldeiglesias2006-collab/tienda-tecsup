<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PokedexController extends Controller
{
    // Muestra la página principal de la Pokédex (vacía al inicio)
    public function index()
    {
        return view('pokedex.index');
    }

    // Recibe el nombre/id del pokémon, llama a la API y devuelve los datos
    public function buscar(Request $request)
    {
        $nombre = strtolower(trim($request->query('pokemon', '')));

        if (empty($nombre)) {
            return view('pokedex.index', ['error' => 'Escribe el nombre o número de un Pokémon.']);
        }

        $response = Http::get("https://pokeapi.co/api/v2/pokemon/{$nombre}");

        if ($response->failed()) {
            return view('pokedex.index', [
                'error'  => "No se encontró el Pokémon \"$nombre\". Verifica el nombre o número.",
                'busqueda' => $nombre,
            ]);
        }

        $data = $response->json();

        // Extraemos solo lo que necesitamos
        $pokemon = [
            'id'       => $data['id'],
            'nombre'   => ucfirst($data['name']),
            'imagen'   => $data['sprites']['other']['official-artwork']['front_default']
                          ?? $data['sprites']['front_default'],
            'altura'   => $data['height'] / 10 . ' m',   // viene en decímetros
            'peso'     => $data['weight'] / 10 . ' kg',  // viene en hectogramos
            'tipos'    => array_map(fn($t) => $t['type']['name'], $data['types']),
            'habilidades' => array_map(fn($a) => $a['ability']['name'], $data['abilities']),
            'stats'    => array_map(fn($s) => [
                'nombre' => $s['stat']['name'],
                'valor'  => $s['base_stat'],
            ], $data['stats']),
            'exp_base' => $data['base_experience'],
        ];

        return view('pokedex.index', compact('pokemon', 'nombre'));
    }
}