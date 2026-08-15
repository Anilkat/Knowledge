<?php

namespace App\Http\Controllers;

use App\Models\ResearchPaper;
use App\Models\PaperDownload;
use App\Models\SearchHistory;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class ResearchController extends Controller
{
    protected AIService $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index(Request $request)
    {
        $query = $request->input('search');
        $searchType = $request->input('type', 'keyword');
        $perPage = 8;

        $totalIndexedPapers = ResearchPaper::count();
        $totalViews = ResearchPaper::sum('view_count');
        $departmentsCount = ResearchPaper::whereNotNull('department')->where('department', '!=', '')->distinct()->count('department');

        if ($query) {
            if ($searchType === 'semantic') {
                $papersData = ResearchPaper::all()->map(function ($p) {
                    return [
                        'id' => $p->id,
                        'title' => $p->title,
                        'authors' => $p->authors,
                        'abstract' => $p->abstract,
                        'keywords' => $p->keywords,
                        'department' => $p->department,
                    ];
                })->toArray();

                $searchResults = $this->aiService->semanticSearchPapers($query, $papersData);
                $paperIds = collect($searchResults)->pluck('id')->toArray();

                if (!empty($paperIds)) {
                    $papersCollection = ResearchPaper::whereIn('id', $paperIds)->get()
                        ->sortBy(fn($p) => array_search($p->id, $paperIds))
                        ->values();

                    foreach ($papersCollection as $p) {
                        $match = collect($searchResults)->firstWhere('id', $p->id);
                        $p->search_score = $match ? $match['score'] : null;
                    }
                } else {
                    $papersCollection = collect();
                }

                $currentPage = Paginator::resolveCurrentPage() ?: 1;
                $currentItems = $papersCollection->slice(($currentPage - 1) * $perPage, $perPage)->values();
                $papers = new LengthAwarePaginator(
                    $currentItems,
                    $papersCollection->count(),
                    $perPage,
                    $currentPage,
                    [
                        'path' => Paginator::resolveCurrentPath(),
                        'query' => $request->query(),
                    ]
                );
            } else {
                $papers = ResearchPaper::where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                        ->orWhere('authors', 'like', "%{$query}%")
                        ->orWhere('keywords', 'like', "%{$query}%")
                        ->orWhere('abstract', 'like', "%{$query}%")
                        ->orWhere('department', 'like', "%{$query}%");
                })
                ->orderBy('publication_year', 'desc')
                ->paginate($perPage)
                ->withQueryString();
            }

            if (Auth::check()) {
                SearchHistory::create([
                    'user_id' => Auth::id(),
                    'query' => $query,
                    'search_type' => 'paper',
                    'result_count' => $papers->total(),
                ]);
            }
        } else {
            $papers = ResearchPaper::orderBy('publication_year', 'desc')
                ->paginate($perPage)
                ->withQueryString();
        }

        return view('research.index', compact('papers', 'query', 'searchType', 'totalIndexedPapers', 'totalViews', 'departmentsCount'));
    }

    public function show(ResearchPaper $researchPaper)
    {
        $researchPaper->increment('view_count');
        return view('research.show', compact('researchPaper'));
    }

    public function create()
    {
        return view('research.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:500',
            'authors' => 'required|string',
            'abstract' => 'nullable|string',
            'keywords' => 'nullable|string',
            'doi' => 'nullable|string|unique:research_papers,doi',
            'department' => 'required|string',
            'publication_year' => 'required|integer',
            'paper_type' => 'required|in:thesis,dissertation,journal,conference,report',
            'pdf_file' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $data = $request->except('pdf_file');

        if ($request->hasFile('pdf_file')) {
            $path = $request->file('pdf_file')->store('papers', 'public');
            $data['pdf_path'] = $path;
        }

        ResearchPaper::create($data);

        return redirect()->route('research.index')->with('success', 'Research paper added successfully.');
    }

    public function download(ResearchPaper $researchPaper)
    {
        if (!$researchPaper->pdf_path) {
            return back()->with('error', 'No PDF available for this paper.');
        }

        $researchPaper->increment('download_count');

        if (Auth::check()) {
            PaperDownload::create([
                'research_paper_id' => $researchPaper->id,
                'user_id' => Auth::id(),
            ]);
        }

        return Storage::disk('public')->download($researchPaper->pdf_path);
    }
}
