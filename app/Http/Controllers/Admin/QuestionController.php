<?php

namespace App\Http\Controllers\Admin;

use App\Models\Question;
use App\Models\Package;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuestionController
{
    public function index()
    {
        $questions = Question::with(['package', 'category'])->paginate(20);
        return view('admin.questions.index', compact('questions'));
    }

    public function create()
    {
        $packages = Package::all();
        $categories = Category::all();
        return view('admin.questions.create', compact('packages', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'category_id' => 'required|exists:categories,id',
            'question_text' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'explanation' => 'nullable|string',
            'number' => 'required|integer|min:1',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('questions', 'public');
        }

        Question::create($validated);

        return redirect()->route('admin.questions.index')->with('success', 'Soal berhasil ditambahkan');
    }

    public function edit(Question $question)
    {
        $packages = Package::all();
        $categories = Category::all();
        return view('admin.questions.edit', compact('question', 'packages', 'categories'));
    }

    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'category_id' => 'required|exists:categories,id',
            'question_text' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'nullable|boolean',
            'explanation' => 'nullable|string',
            'number' => 'required|integer|min:1',
        ]);

        if ($request->boolean('remove_image') && $question->image_path) {
            Storage::disk('public')->delete($question->image_path);
            $validated['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            if ($question->image_path) {
                Storage::disk('public')->delete($question->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('questions', 'public');
        }

        $question->update($validated);

        return redirect()->route('admin.questions.index')->with('success', 'Soal berhasil diperbarui');
    }

    public function destroy(Question $question)
    {
        if ($question->image_path) {
            Storage::disk('public')->delete($question->image_path);
        }

        foreach ($question->answers as $answer) {
            if ($answer->image_path) {
                Storage::disk('public')->delete($answer->image_path);
            }
        }

        $question->delete();
        return redirect()->route('admin.questions.index')->with('success', 'Soal berhasil dihapus');
    }
}
