<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index() {
        return Movie::with('genre')->get();
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|unique:movies',
            'poster' => 'nullable|string',
            'intro' => 'required|string',
            'release_date' => 'required|date',
            'genre_id' => 'required|exists:genres,id',
        ]);
        return Movie::create($validated);
    }

    public function show($id) {
        return Movie::with('genre')->findOrFail($id);
    }

    public function update(Request $request, $id) {
        $movie = Movie::findOrFail($id);
        $movie->update($request->all());
        return $movie;
    }

    public function destroy($id) {
        Movie::destroy($id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}
