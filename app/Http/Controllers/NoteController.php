<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return Note::orderBy('id', 'desc')->offset($request->start)->limit($request->limit)->get();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNoteRequest $request)
    {
        if ($request->has('action') && $request->action == 'update') {
            $note = Note::whereId($request->id)->firstOrFail();
            $note->update([
                'note' => $request->note,
                'user_id' => auth()->id()
            ]);

            $note = Note::whereId($request->id)->firstOrFail();
            return response()->json([
                'message' => 'Qeyd redaktə edildi',
                'note' => [
                    'id' => $note->id,
                    'note' => $note->note,
                    'created_at' => Carbon::parse($note->created_at)->format('d-m-Y H:i'),
                ],
            ]);
        } elseif ($request->has('action') && $request->action == 'delete') {
            Note::whereId($request->id)->delete();
            return response()->json([
                'message' => 'Qeyd uğurla silindi',
            ]);
        } else {
            $note = Note::create([
                'note' => $request->note,
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'message' => 'Qeyd yadda saxlanıldı',
                'note' => [
                    'id' => $note->id,
                    'note' => $note->note,
                    'created_at' => Carbon::parse($note->created_at)->format('d-m-Y H:i'),
                ],
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Note $note)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Note $note)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNoteRequest $request, Note $note)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        //
    }
}
