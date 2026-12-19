<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'book_code', 'isbn', 'title', 'subtitle', 'author_id', 'publisher_id',
        'subject_id', 'category_id', 'edition', 'language', 'publication_year',
        'description', 'keywords', 'cover_image', 'total_copies', 'available_copies',
        'location_id', 'status',
        'faculty_id', 'department_id', 'program_id', 'semester_id'
    ];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function copies()
    {
        return $this->hasMany(BookCopy::class);
    }

    public function academicFaculty()
    {
        return $this->belongsTo(AcademicFaculty::class, 'faculty_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }

    public function getDepartmentNameAttribute()
    {
        if ($this->relationLoaded('department') && $this->department) {
            return $this->department->name;
        }
        if ($this->department_id && $this->department) {
            return $this->department->name;
        }
        $code = strtoupper($this->book_code ?? '');
        $title = strtolower($this->title ?? '');
        $subj = strtolower($this->subject?->name ?? '');
        $keywords = strtolower($this->keywords ?? '');

        if (str_starts_with($code, 'BK-CE-') || 
            str_contains($title, 'civil') || str_contains($title, 'structural') || str_contains($title, 'surveying') || str_contains($title, 'geotechnical') || str_contains($title, 'concrete') || str_contains($title, 'mechanics of materials') ||
            str_contains($subj, 'civil') || str_contains($subj, 'structural') || str_contains($subj, 'geotechnical') || str_contains($subj, 'soil') ||
            str_contains($keywords, 'civil')) {
            return 'Civil Engineering';
        }
        if (str_starts_with($code, 'BK-EE-') || str_contains($title, 'electrical') || str_contains($subj, 'electrical') || str_contains($keywords, 'electrical')) {
            return 'Electrical Engineering';
        }
        if (str_starts_with($code, 'BK-ME-') || str_contains($title, 'mechanical') || str_contains($title, 'thermodynamics') || str_contains($title, 'automobile') || str_contains($subj, 'mechanical')) {
            return 'Mechanical Engineering';
        }
        if (str_starts_with($code, 'BK-PH-') || str_contains($title, 'pharmacy') || str_contains($title, 'pharmacology') || str_contains($subj, 'pharmacy')) {
            return 'Pharmacy & Health Sciences';
        }
        return 'Computer Science & Engineering';
    }

    public function getSemesterNameAttribute()
    {
        if ($this->relationLoaded('semester') && $this->semester && $this->semester->order_index <= 6) {
            return $this->semester->name;
        }
        if ($this->semester_id && $this->semester && $this->semester->order_index <= 6) {
            return $this->semester->name;
        }
        $code = strtoupper($this->book_code ?? '');
        $title = strtolower($this->title ?? '');
        
        if (str_contains($code, '101') || str_contains($code, '102') || str_contains($title, 'surveying') || str_contains($title, 'drawing') || str_contains($title, 'operating system')) return '1st Semester';
        if (str_contains($code, '103') || str_contains($code, '201') || str_contains($title, 'mechanics of materials') || str_contains($title, 'fluid mechanics') || str_contains($title, 'applied mechanics') || str_contains($title, 'algorithms')) return '2nd Semester';
        if (str_contains($code, '202') || str_contains($code, '301') || str_contains($code, '1006') || str_contains($title, 'structural analysis') || str_contains($title, 'concrete technology') || str_contains($title, 'clean code')) return '3rd Semester';
        if (str_contains($code, '302') || str_contains($code, '401') || str_contains($code, '402') || str_contains($code, '1003') || str_contains($title, 'soil mechanics') || str_contains($title, 'geotechnical') || str_contains($title, 'rcc') || str_contains($title, 'highway')) return '4th Semester';
        if (str_contains($code, '501') || str_contains($code, '502') || str_contains($code, '1002') || str_contains($title, 'estimating') || str_contains($title, 'irrigation') || str_contains($title, 'artificial intelligence')) return '5th Semester';
        if (str_contains($code, '601') || str_contains($code, '602') || str_contains($code, '1004') || str_contains($title, 'construction management') || str_contains($title, 'earthquake') || str_contains($title, 'bitcoin') || str_contains($title, 'blockchain')) return '6th Semester';
        
        return '1st Semester';
    }

    public function getFacultyNameAttribute()
    {
        if ($this->relationLoaded('academicFaculty') && $this->academicFaculty) {
            return $this->academicFaculty->name;
        }
        if ($this->faculty_id && $this->academicFaculty) {
            return $this->academicFaculty->name;
        }
        $code = strtoupper($this->book_code ?? '');
        if (str_starts_with($code, 'BK-PH-')) return 'Health & Medical Sciences';
        return 'Science and Technology';
    }
}
