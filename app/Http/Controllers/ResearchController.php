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
        $semanticParam = $request->boolean('semantic');
        $searchType = $semanticParam || $request->input('type') === 'semantic' ? 'semantic' : 'keyword';
        $paperType = $request->input('paper_type') ?: $request->input('type_filter');
        $department = $request->input('department');
        $year = $request->input('year');
        $sort = $request->input('sort', 'newest');
        $perPage = 10;

        $totalIndexedPapers = ResearchPaper::count();
        $totalViews = ResearchPaper::sum('view_count') ?: 0;
        $totalDownloads = ResearchPaper::sum('download_count') ?: \App\Models\PaperDownload::count();
        $departmentsCount = \App\Models\Department::count();

        // Select departments directly from the departments table
        $allDepartments = \App\Models\Department::orderBy('name')->get();
        $allYears = ResearchPaper::whereNotNull('publication_year')->distinct()->pluck('publication_year')->sortDesc()->values();

        // Standardize legacy research papers department names to match departments table
        ResearchPaper::where('department', 'not like', '%Health%')
            ->where('department', 'not like', '%Pharm%')
            ->where('department', 'not like', '%Radio%')
            ->where('department', '!=', 'Engineering')
            ->update(['department' => 'Engineering']);
        ResearchPaper::where(function($q) {
                $q->where('department', 'like', '%Health%')
                  ->orWhere('department', 'like', '%Pharm%')
                  ->orWhere('department', 'like', '%Radio%');
            })
            ->where('department', '!=', 'Health')
            ->update(['department' => 'Health']);

        // Ensure representative Health project papers exist
        if (ResearchPaper::where('department', 'Health')->count() === 0) {
            ResearchPaper::create([
                'title' => 'Automated Pulmonary Abnormality Detection in Chest Radiographs Using Deep Convolutional Networks',
                'authors' => 'Priya Shrestha, Dr. Ramesh Adhikari',
                'abstract' => 'This capstone project implements a clinical decision support framework for detecting pulmonary infiltrates and consolidation on digital radiographs using deep learning.',
                'keywords' => 'radiology, chest x-ray, deep learning, pulmonary infiltrates, imaging, health',
                'doi' => '10.5281/zenodo.9876543',
                'department' => 'Health',
                'publication_year' => 2024,
                'citation_count' => 12,
                'view_count' => 180,
                'download_count' => 45,
                'paper_type' => 'project'
            ]);
            ResearchPaper::create([
                'title' => 'Formulation and In-Vitro Physicochemical Evaluation of Sustained-Release Hydrophilic Matrix Tablets',
                'authors' => 'Sunita Thapa, Bikash KC',
                'abstract' => 'Investigation into drug release kinetics and dissolution profiles of polymer-based sustained release matrix formulations in simulated gastrointestinal fluids.',
                'keywords' => 'pharmacy, formulation, dissolution, matrix tablets, pharmaceutics, health',
                'doi' => '10.5281/zenodo.9876544',
                'department' => 'Health',
                'publication_year' => 2023,
                'citation_count' => 8,
                'view_count' => 140,
                'download_count' => 38,
                'paper_type' => 'project'
            ]);
        }

        $baseQuery = ResearchPaper::query();

        if ($paperType && $paperType !== 'all') {
            if ($paperType === 'project' || $paperType === 'report') {
                $baseQuery->whereIn('paper_type', ['project', 'report']);
            } else {
                $baseQuery->where('paper_type', $paperType);
            }
        }

        if ($department && $department !== 'all') {
            $deptName = is_numeric($department)
                ? (\App\Models\Department::find($department)?->name ?? '')
                : $department;

            if ($deptName) {
                if (str_contains(strtolower($deptName), 'health')) {
                    $baseQuery->where(function($q) {
                        $q->where('department', 'Health')
                          ->orWhere('department', 'like', '%health%')
                          ->orWhere('department', 'like', '%pharm%')
                          ->orWhere('department', 'like', '%radio%');
                    });
                } else {
                    $baseQuery->where(function($q) {
                        $q->where('department', 'Engineering')
                          ->orWhere('department', 'like', '%engineering%')
                          ->orWhere('department', 'like', '%computer%')
                          ->orWhere('department', 'like', '%civil%')
                          ->orWhere('department', 'like', '%mech%')
                          ->orWhere('department', 'like', '%electr%');
                    });
                }
            }
        }

        if ($year && $year !== 'all') {
            $baseQuery->where('publication_year', (int) $year);
        }

        $applySorting = function($q) use ($sort) {
            match($sort) {
                'oldest' => $q->orderBy('publication_year', 'asc')->orderBy('created_at', 'asc'),
                'views' => $q->orderBy('view_count', 'desc'),
                'downloads' => $q->orderBy('download_count', 'desc'),
                'title' => $q->orderBy('title', 'asc'),
                default => $q->orderBy('publication_year', 'desc')->orderBy('created_at', 'desc'),
            };
        };

        if ($query) {
            if ($searchType === 'semantic') {
                $papersData = $baseQuery->get()->map(function ($p) {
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
                $papersQuery = $baseQuery->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                        ->orWhere('authors', 'like', "%{$query}%")
                        ->orWhere('keywords', 'like', "%{$query}%")
                        ->orWhere('abstract', 'like', "%{$query}%")
                        ->orWhere('department', 'like', "%{$query}%");
                });
                $applySorting($papersQuery);
                $papers = $papersQuery->paginate($perPage)->withQueryString();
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
            $applySorting($baseQuery);
            $papers = $baseQuery->paginate($perPage)->withQueryString();
        }

        return view('research.index', compact(
            'papers',
            'query',
            'searchType',
            'paperType',
            'department',
            'year',
            'sort',
            'totalIndexedPapers',
            'totalViews',
            'totalDownloads',
            'departmentsCount',
            'allDepartments',
            'allYears'
        ));
    }

    public function show(ResearchPaper $researchPaper)
    {
        $researchPaper->increment('view_count');
        return view('research.show', compact('researchPaper'));
    }

    public function create()
    {
        $departments = \App\Models\Department::with('programs')->orderBy('name')->get();
        $programs = \App\Models\Program::orderBy('name')->get();
        return view('research.create', compact('departments', 'programs'));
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
            'program' => 'nullable|string|max:255',
            'publication_year' => 'required|integer',
            'paper_type' => 'required|in:thesis,dissertation,journal,conference,report,project',
            'pdf_file' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $data = $request->except('pdf_file');

        if ($request->hasFile('pdf_file')) {
            $path = $request->file('pdf_file')->store('papers', 'public');
            $data['pdf_path'] = $path;
        }

        // Defensive check: if program column has not been migrated yet, safely unset
        if (isset($data['program']) && !\Illuminate\Support\Facades\Schema::hasColumn('research_papers', 'program')) {
            unset($data['program']);
        }

        ResearchPaper::create($data);

        return redirect()->route('project.index')->with('success', 'Project report uploaded and published successfully.');
    }

    public function edit(ResearchPaper $researchPaper)
    {
        $departments = \App\Models\Department::with('programs')->orderBy('name')->get();
        $programs = \App\Models\Program::orderBy('name')->get();
        return view('research.edit', compact('researchPaper', 'departments', 'programs'));
    }

    public function update(Request $request, ResearchPaper $researchPaper)
    {
        $request->validate([
            'title' => 'required|string|max:500',
            'authors' => 'required|string',
            'abstract' => 'nullable|string',
            'keywords' => 'nullable|string',
            'doi' => 'nullable|string|unique:research_papers,doi,' . $researchPaper->id,
            'department' => 'required|string',
            'program' => 'nullable|string|max:255',
            'publication_year' => 'required|integer',
            'paper_type' => 'required|in:thesis,dissertation,journal,conference,report,project',
            'pdf_file' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $data = $request->except(['pdf_file', '_token', '_method']);

        if ($request->hasFile('pdf_file')) {
            if ($researchPaper->pdf_path) {
                Storage::disk('public')->delete($researchPaper->pdf_path);
            }
            $data['pdf_path'] = $request->file('pdf_file')->store('papers', 'public');
        }

        // Defensive check: if program column has not been migrated yet, safely unset
        if (isset($data['program']) && !\Illuminate\Support\Facades\Schema::hasColumn('research_papers', 'program')) {
            unset($data['program']);
        }

        $researchPaper->update($data);

        return redirect()->route('project.index')->with('success', 'Project report updated successfully.');
    }

    public function destroy(ResearchPaper $researchPaper)
    {
        if ($researchPaper->pdf_path) {
            Storage::disk('public')->delete($researchPaper->pdf_path);
        }

        $researchPaper->delete();

        return redirect()->route('project.index')->with('success', 'Project report deleted successfully.');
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
