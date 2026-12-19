<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{
    public function borrowed()
    {
        $borrowings = Borrowing::with(['bookCopy.book.author'])
            ->where('user_id', Auth::id())
            ->orderBy('id', 'desc')
            ->get();
            
        return view('student.library.borrowed', compact('borrowings'));
    }
    
    public function reserved()
    {
        $reservations = Reservation::with(['book.author', 'bookCopy'])
            ->where('user_id', Auth::id())
            ->orderBy('id', 'desc')
            ->get();
            
        return view('student.library.reserved', compact('reservations'));
    }
    
    public function favorites()
    {
        // Placeholder for favorites since favorites table doesn't exist yet
        $favorites = collect([]);
        return view('student.library.favorites', compact('favorites'));
    }
}
