<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all films from the database
        $films = Film::all();

        // Return the view with the films data
        return view('home', compact('films'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Show the form for creating a new film
        return view('add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate and store the film data
        $validated = $request->validate([
            'title' => 'required|string|max:50',
            'director' => 'string|max:50',
            'release_year' => 'integer|between:1900,' . date('Y'),
            'genre' => 'required|in:Action,Adventure,Horror,Romance,Sci-Fi,Thriller',
            'poster' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $filename = time() . '_' . $request->file('poster')->getClientOriginalName();
        // Handle the poster upload
        if ($request->hasFile('poster')) {
            // Move the uploaded file to the public/posters directory
            $request->file('poster')->move(public_path('posters'), $filename);
        }
        $validated['poster'] = $filename;

        // Store a new film to the database
        // Create a new Film instance and save it
        Film::create($validated);

        // Redirect to the home page with a success message
        return redirect('/')->with('success', 'Film added successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Find the film by ID
        $film = Film::findOrFail($id);

        // Show the form for editing the specified film
        return view('edit', compact('film'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validate and update the film data
        $validated = $request->validate([
            'title' => 'required|string|max:50',
            'director' => 'string|max:50',
            'release_year' => 'integer|between:1900,' . date('Y'),
            'genre' => 'required|in:Action,Adventure,Horror,Romance,Sci-Fi,Thriller',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        
        $film = Film::findOrFail($id);
        // Handle the poster upload if a new file is provided
        if ($request->hasFile('poster')) {
            // Delete old poster if it exists
            if ($film->poster && file_exists(public_path('posters/' . $film->poster))) {
                unlink(public_path('posters/' . $film->poster));
            }

            $filename = time() . '_' . $request->file('poster')->getClientOriginalName();
            $request->file('poster')->move(public_path('posters'), $filename);
            $validated['poster'] = $filename;
        } else {
            // If no new poster is uploaded, keep the existing one
            $validated['poster'] = $film->poster;
        }

        // Update the film in the database
        $film->update($validated);

        // Redirect to the home page with a success message
        return redirect('/')->with('success', 'Film updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Find the film by ID
        $film = Film::findOrFail($id);

        // Delete the film's poster if it exists
        if ($film->poster && file_exists(public_path('posters/' . $film->poster))) {
            unlink(public_path('posters/' . $film->poster));
        }

        // Delete the film from the database
        $film->delete();

        // Redirect to the home page with a success message
        return redirect('/')->with('success', 'Film deleted successfully!');
    }
}
