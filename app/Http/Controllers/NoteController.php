<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    /**
     * ყველა ნოუთი (მხოლოდ ამ user-ის)
     */
    public function index()
    {
        $notes = Note::where('user_id', Auth::id())->get();

        return response()->json($notes);
    }

    /**
     * ახალი ნოუთის შექმნა
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $note = Note::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Note created successfully',
            'note' => $note
        ], 201);
    }

    /**
     * კონკრეტული ნოუთის ნახვა (მხოლოდ თუ მისია)
     */
    public function show(Note $note)
    {
        if ($note->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($note);
    }

    /**
     * ნოუთის update
     */
    public function update(Request $request, Note $note)
    {
        if ($note->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'title' => 'sometimes|string',
            'description' => 'sometimes|string',
        ]);

        $note->update($request->only(['title', 'description']));

        return response()->json([
            'message' => 'Note updated successfully',
            'note' => $note
        ]);
    }

    /**
     * ნოუთის წაშლა
     */
    public function destroy(Note $note)
    {
        if ($note->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $note->delete();

        return response()->json([
            'message' => 'Note deleted successfully'
        ]);
    }
}