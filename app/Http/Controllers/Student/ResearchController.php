<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ResearchPaper;
use App\Models\PaperDownload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResearchController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        $user = Auth::user();
        
        $query = ResearchPaper::query();

        if ($user->isCivilEngineeringStudent()) {
            $query->where(function($q) {
                $q->where('department', 'like', '%civil%')
                  ->orWhere('title', 'like', '%civil%')
                  ->orWhere('keywords', 'like', '%civil%')
                  ->orWhere('keywords', 'like', '%survey%')
                  ->orWhere('keywords', 'like', '%structure%');
            });
        }
        
        if ($type !== 'all') {
            $query->where('paper_type', $type);
        }
        
        $papers = $query->orderBy('publication_year', 'desc')->paginate(10);

        
        return view('student.research.index', compact('papers', 'type'));
    }
    
    public function show(ResearchPaper $paper)
    {
        $paper->increment('view_count');
        return view('student.research.show', compact('paper'));
    }
    
    public function download(ResearchPaper $paper)
    {
        if (!$paper->pdf_path) {
            return back()->with('error', 'No PDF available for this paper.');
        }
        
        // Log the download
        PaperDownload::create([
            'user_id' => Auth::id(),
            'research_paper_id' => $paper->id,
            'download_date' => now(),
        ]);
        
        $paper->increment('download_count');
        
        return response()->download(storage_path('app/public/' . $paper->pdf_path));
    }
}
