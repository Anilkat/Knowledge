<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AiAssistantController extends Controller
{
    public function askAi()
    {
        return view('student.ai.ask-ai');
    }
    
    public function summarizer()
    {
        return view('student.ai.summarizer');
    }
    
    public function citationGenerator()
    {
        return view('student.ai.citation-generator');
    }
    
    public function translator()
    {
        return view('student.ai.translator');
    }
    
    public function writingAssistant()
    {
        return view('student.ai.writing-assistant');
    }
}
