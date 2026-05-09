<?php
namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index() {
        $kategoriPustaka = Genre::all();
        return response()->json(['status' => 'sukses', 'koleksi_genre' => $kategoriPustaka], 200);
    }

    public function store(Request $request) {
        $validasiData = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string'
        ]);
        $genreBaru = Genre::create($validasiData);
        return response()->json(['pesan' => 'Genre ditambahkan', 'data' => $genreBaru], 201);
    }

    public function show($id) {
        $genre = Genre::with('books')->findOrFail($id);
        return response()->json(['detail_genre' => $genre], 200);
    }

    public function update(Request $request, $id) {
        $genre = Genre::findOrFail($id);
        $genre->update($request->all());
        return response()->json(['pesan' => 'Update sukses', 'data' => $genre], 200);
    }

    public function destroy($id) {
        Genre::destroy($id);
        return response()->json(['pesan' => 'Data genre dimusnahkan'], 200);
    }
}