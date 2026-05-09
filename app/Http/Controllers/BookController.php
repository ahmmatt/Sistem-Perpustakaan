<?php
namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index() {
        $arsipBuku = Book::with('genre')->get();
        return response()->json(['status' => 'sukses', 'daftar_buku' => $arsipBuku], 200);
    }

    public function store(Request $request) {
        $validasi = $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'year' => 'required|integer',
            'genre_id' => 'required|exists:genres,id'
        ]);
        $bukuBaru = Book::create($validasi);
        return response()->json(['pesan' => 'Buku diregistrasi', 'data' => $bukuBaru], 201);
    }

    public function show($id) {
        $buku = Book::with('genre')->findOrFail($id);
        return response()->json(['detail_buku' => $buku], 200);
    }

    public function update(Request $request, $id) {
        $buku = Book::findOrFail($id);
        $buku->update($request->all());
        return response()->json(['pesan' => 'Data buku diperbarui', 'data' => $buku], 200);
    }

    public function destroy($id) {
        Book::destroy($id);
        return response()->json(['pesan' => 'Buku dihapus dari arsip'], 200);
    }
}