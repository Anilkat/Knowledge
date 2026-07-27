<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KnowledgeDocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = KnowledgeDocument::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('keywords', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('resource_type', $request->input('type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        } else {
            $query->where('status', 'active');
        }

        $documents = $query->orderBy('created_at', 'desc')->paginate(20);
        $types = KnowledgeDocument::resourceTypes();

        return view('admin.documents.index', compact('documents', 'types'));
    }

    public function create()
    {
        $types = KnowledgeDocument::resourceTypes();
        return view('admin.documents.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'author' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'keywords' => 'nullable|string',
            'resource_type' => 'required|in:book,ebook,thesis,research_paper,project_report,lecture_notes,journal,conference_proceedings',
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt|max:51200',
            'isbn' => 'nullable|string|max:50',
            'doi' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'department' => 'nullable|string|max:255',
            'language' => 'nullable|string|max:50',
        ]);

        $data = $request->except('file');
        $data['uploaded_by'] = Auth::id();

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('knowledge_documents', 'public');
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        KnowledgeDocument::create($data);

        return redirect()->route('admin.documents.index')
            ->with('success', 'Document uploaded successfully.');
    }

    public function show(KnowledgeDocument $document)
    {
        $document->incrementViewCount();
        return view('admin.documents.show', compact('document'));
    }

    public function edit(KnowledgeDocument $document)
    {
        $types = KnowledgeDocument::resourceTypes();
        return view('admin.documents.edit', compact('document', 'types'));
    }

    public function update(Request $request, KnowledgeDocument $document)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'author' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'keywords' => 'nullable|string',
            'resource_type' => 'required|in:book,ebook,thesis,research_paper,project_report,lecture_notes,journal,conference_proceedings',
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt|max:51200',
            'isbn' => 'nullable|string|max:50',
            'doi' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'department' => 'nullable|string|max:255',
            'language' => 'nullable|string|max:50',
        ]);

        $data = $request->except('file');

        if ($request->hasFile('file')) {
            if ($document->file_path) {
                Storage::disk('public')->delete($document->file_path);
            }
            $file = $request->file('file');
            $path = $file->store('knowledge_documents', 'public');
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        $document->update($data);

        return redirect()->route('admin.documents.index')
            ->with('success', 'Document updated successfully.');
    }

    public function archive(KnowledgeDocument $document)
    {
        $document->archive();
        return redirect()->route('admin.documents.index')
            ->with('success', 'Document archived successfully.');
    }

    public function restore(KnowledgeDocument $document)
    {
        $document->restore();
        return redirect()->route('admin.documents.index')
            ->with('success', 'Document restored successfully.');
    }

    public function destroy(KnowledgeDocument $document)
    {
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();
        return redirect()->route('admin.documents.index')
            ->with('success', 'Document deleted successfully.');
    }

    public function download(KnowledgeDocument $document)
    {
        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'File not found.');
        }

        $document->incrementDownloadCount();

        return Storage::disk('public')->download(
            $document->file_path,
            $document->file_name
        );
    }

    public function archived(Request $request)
    {
        $query = KnowledgeDocument::where('status', 'archived');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $documents = $query->orderBy('updated_at', 'desc')->paginate(20);
        $types = KnowledgeDocument::resourceTypes();

        return view('admin.documents.archived', compact('documents', 'types'));
    }

    public function updateMetadata(Request $request, KnowledgeDocument $document)
    {
        $validated = $request->validate([
            'keywords' => 'nullable|string',
            'description' => 'nullable|string',
            'department' => 'nullable|string|max:255',
            'language' => 'nullable|string|max:50',
            'isbn' => 'nullable|string|max:50',
            'doi' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1900|max:' . date('Y'),
        ]);

        $document->update($validated);

        return response()->json(['success' => true, 'message' => 'Metadata updated.']);
    }
}
