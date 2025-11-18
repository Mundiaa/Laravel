<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller as BaseController;

class NoteController extends BaseController
{
    /**
     * Show all user notes (dashboard)
     */
    public function index()
    {
        // Get the authenticated user's notes
        $notes = Note::where('user_id', Auth::id())->paginate(10);
        
        // Get unique categories from the user's notes
        $categories = Note::where('user_id', Auth::id())
            ->whereNotNull('category')
            ->select('category')
            ->distinct()
            ->pluck('category')
            ->map(function ($category) {
                return (object)['id' => $category, 'name' => $category];
            });
            
        return view('notes.index', [
            'notes' => $notes,
            'categories' => $categories
        ]);
    }

    /**
     * Show note creation form
     */
    public function create()
    {
        return view('notes.create');
    }
    /**
     * Store a new note
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'nullable|string|max:100',
        ]);

        // Create the note and associate it with the current user by setting user_id
        $note = new Note($request->only(['title', 'content', 'category']));
        $note->user_id = Auth::id();
        $note->save();

        return redirect('/dashboard')->with('success', 'Note created successfully!');
    }

    /**
     * Show note edit form
     */
    public function edit(Note $note)
    {
        return view('notes.edit', ['note' => $note]);
    }

    /**
     * Update a note
     */
    public function update(Request $request, Note $note)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'nullable|string|max:100',
        ]);

        $note->update($request->only(['title', 'content', 'category']));

        return redirect('/dashboard')->with('success', 'Note updated successfully!');
    }
    /**
     * Delete a note
     */
    public function destroy(Note $note)
    {
        // Track deletion interaction
        DB::table('interactions')->insert([
            'user_id' => Auth::id(),
            'interaction_type' => 'delete_note',
            'interaction_details' => "Note '{$note->title}' deleted",
            'page_url' => url()->previous(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $note->delete();

        return redirect('/dashboard')->with('success', 'Note deleted successfully!');
    }

    /**
     * View a single note
     */
    public function show(Note $note)
    {
        // Track view interaction
        DB::table('interactions')->insert([
            'user_id' => Auth::id(),
            'interaction_type' => 'view_note',
            'interaction_details' => "Note '{$note->title}' viewed",
            'page_url' => url()->current(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return view('notes.show', ['note' => $note]);
    }
}
