<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class NoteController extends Controller
{
    // Property atau atribut
    // Method

    // nampilin data ke view
    public function index()
    {
        $notes = [
            ['id' => 1, 'title' => 'Note 1', 'content' => 'Content of Note 1'],
            ['id' => 2, 'title' => 'Note 2', 'content' => 'Content of Note 2'],
            ['id' => 3, 'title' => 'Note 3', 'content' => 'Content of Note 3'],
        ];
        return Inertia::render('Notes/Index', [
            'data' => $notes,
        ]);
    }



    // nampilin form create note
    public function store(Request $request)
    {
        // Validasi data yang dikirimkan
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Simpan data ke database (contoh, belum ada model Note)
        // Note::create($validated);

        return redirect()->back()->with('success', 'Note created successfully!');
    }

    // Get detail note berdasarkan ID
    public function show($id)
    {
        // Ambil data note berdasarkan ID (contoh, belum ada model Note)
        // $note = Note::findOrFail($id);

        // return Inertia::render('Notes/Show', [
        //     'note' => $note,
        // ]);

        return Inertia::render('Notes/Show', [
            'note' => [
                'id' => $id,
                'title' => 'Note ' . $id,
                'content' => 'Content of Note ' . $id,
            ],
        ]);
    }

    // Update note berdasarkan ID
    public function update($id)
    {
        // Ambil data note berdasarkan ID (contoh, belum ada model Note)
        // $note = Note::findOrFail($id);

        // return Inertia::render('Notes/Edit', [
        //     'note' => $note,
        // ]);

        return Inertia::render('Notes/Edit', [
            'note' => [
                'id' => $id,
                'title' => 'Note ' . $id,
                'content' => 'Content of Note ' . $id,
            ],
        ]);
    }

    // Hapus note berdasarkan ID
    public function destroy($id)
    {
        // Hapus data note berdasarkan ID (contoh, belum ada model Note)
        // $note = Note::findOrFail($id);
        // $note->delete();

        return redirect()->back()->with('success', 'Note deleted successfully!');
    }

}
