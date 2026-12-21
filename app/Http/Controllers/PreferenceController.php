<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PreferenceController extends Controller
{
    public function showGenres(Request $request): View
    {
        $genres = Genre::visibles()->orderBy('libelle')->get();
        $selectedGenres = $request->user()
            ->genresChoisis()
            ->pluck('GENRE.id_genre')
            ->all();

        return view('preferences.choisir-genre', compact('genres', 'selectedGenres'));
    }

    public function saveGenres(Request $request): RedirectResponse
    {
        $visibleGenreIds = Genre::visibles()->pluck('id_genre')->all();

        $data = $request->validate([
            'genres' => ['required', 'array', 'min:1'],
            'genres.*' => ['integer', Rule::in($visibleGenreIds)],
        ], [
            'genres.required' => 'Veuillez sélectionner au moins un genre.',
            'genres.min' => 'Veuillez sélectionner au moins un genre.',
            'genres.*.in' => 'Un des genres sélectionnés n’est pas disponible.',
        ]);

        // Met à jour la table pivot CHOISIR
        $request->user()->genresChoisis()->sync($data['genres']);

        return redirect()->route('livres.index')->with('successMsg', 'Vos genres préférés ont été enregistrés.');
    }
}