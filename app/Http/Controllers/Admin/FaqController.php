<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        $this->middleware('permission:view-faqs')->only(['index', 'show']);
        $this->middleware('permission:create-faqs')->only(['create', 'store']);
        $this->middleware('permission:edit-faqs')->only(['edit', 'update']);
        $this->middleware('permission:delete-faqs')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faqs = Faq::orderBy('order')->orderBy('created_at', 'desc')->get();
        return view('admin.faqs.index', compact('faqs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.faqs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:1000',
            'answer' => 'required|string|max:5000',
            'status' => 'required|in:active,inactive',
            'order' => 'nullable|integer|min:0',
        ], [
            'question.required' => 'Question is required.',
            'answer.required' => 'Answer is required.',
            'status.required' => 'Status is required.',
        ]);

        $data = [
            'question' => trim($request->question),
            'answer' => trim($request->answer),
            'status' => $request->status,
            'order' => (int)($request->order ?? 0),
        ];

        try {
            Faq::create($data);
            return redirect()->route('admin.faqs.index')->with('success', 'FAQ created successfully.');
        } catch (\Exception $e) {
            \Log::error('FAQ creation error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to create FAQ. Please check the logs for details.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $faq = Faq::findOrFail($id);
        return view('admin.faqs.show', compact('faq'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $faq = Faq::findOrFail($id);
        return view('admin.faqs.edit', compact('faq'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $faq = Faq::findOrFail($id);

        $request->validate([
            'question' => 'required|string|max:1000',
            'answer' => 'required|string|max:5000',
            'status' => 'required|in:active,inactive',
            'order' => 'nullable|integer|min:0',
        ]);

        $data = [
            'question' => trim($request->question),
            'answer' => trim($request->answer),
            'status' => $request->status,
            'order' => (int)($request->order ?? 0),
        ];

        $faq->update($data);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ deleted successfully.');
    }
}
