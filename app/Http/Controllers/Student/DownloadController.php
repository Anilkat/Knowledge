<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\PaperDownload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DownloadController extends Controller
{
    public function index()
    {
        $downloads = PaperDownload::with('researchPaper')
            ->where('user_id', Auth::id())
            ->orderBy('download_date', 'desc')
            ->paginate(15);
            
        return view('student.downloads.index', compact('downloads'));
    }
}
