<?php

namespace App\Http\Controllers\Admin;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnswerController
{
    public function index()
    {
        $answers = Answer::with('question')->paginate(20);
        return view('admin.answers.index', compact('answers'));
    }

    public function create()
    {
        $questions = Question::all();
        return view('admin.answers.create', compact('questions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_id' => 'required|exists:questions,id',
            'option' => 'required|in:A,B,C,D,E',
            'answer_text' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_correct' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('answers', 'public');
        }

        $validated['is_correct'] = $request->boolean('is_correct');

        Answer::create($validated);

        return redirect()->route('admin.answers.index')->with('success', 'Jawaban berhasil ditambahkan');
    }

    public function edit(Answer $answer)
    {
        $questions = Question::all();
        return view('admin.answers.edit', compact('answer', 'questions'));
    }

    public function update(Request $request, Answer $answer)
    {
        $validated = $request->validate([
            'question_id' => 'required|exists:questions,id',
            'option' => 'required|in:A,B,C,D,E',
            'answer_text' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'nullable|boolean',
            'is_correct' => 'nullable|boolean',
        ]);

        if ($request->boolean('remove_image') && $answer->image_path) {
            Storage::disk('public')->delete($answer->image_path);
            $validated['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            if ($answer->image_path) {
                Storage::disk('public')->delete($answer->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('answers', 'public');
        }

        $validated['is_correct'] = $request->boolean('is_correct');

        $answer->update($validated);

        return redirect()->route('admin.answers.index')->with('success', 'Jawaban berhasil diperbarui');
    }

    public function destroy(Answer $answer)
    {
        if ($answer->image_path) {
            Storage::disk('public')->delete($answer->image_path);
        }

        $answer->delete();
        return redirect()->route('admin.answers.index')->with('success', 'Jawaban berhasil dihapus');
    }
}
