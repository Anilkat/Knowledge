<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Course;
use App\Models\ResearchPaper;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class RecommendationService
{
    /**
     * Map of semester curriculum priorities for Computer Engineering.
     */
    protected static array $computerEngineeringCurriculum = [
        1 => [
            'subjects' => ['Algorithms & Data Structures', 'Software Engineering', 'Mathematics', 'Basic Electronics'],
            'keywords' => ['programming', 'c', 'logic', 'fundamentals', 'math', 'discrete', 'algorithms'],
            'label' => 'Semester 1 Core: Programming & Mathematical Foundations',
        ],
        2 => [
            'subjects' => ['Algorithms & Data Structures', 'Software Engineering', 'Discrete Mathematics'],
            'keywords' => ['c++', 'data structures', 'object oriented', 'logic', 'algorithms', 'clean code'],
            'label' => 'Semester 2 Core: Object-Oriented Principles & Algorithms',
        ],
        3 => [
            'subjects' => ['Algorithms & Data Structures', 'Database Systems', 'Computer Architecture'],
            'keywords' => ['algorithms', 'data structures', 'sorting', 'graphs', 'trees', 'search', 'sql', 'databases'],
            'label' => 'Semester 3 Core: Data Structures, Search/Sorting & Database Foundations',
        ],
        4 => [
            'subjects' => ['Database Systems', 'Algorithms & Data Structures', 'Software Engineering'],
            'keywords' => ['databases', 'distributed systems', 'replication', 'sql', 'nosql', 'big data', 'scalability', 'clean code'],
            'label' => 'Semester 4 Requirement: Database Systems, Data-Intensive Applications & System Design',
        ],
        5 => [
            'subjects' => ['Software Engineering', 'Artificial Intelligence', 'Operating Systems', 'Database Systems'],
            'keywords' => ['software engineering', 'ai', 'machine learning', 'neural networks', 'clean architecture', 'design patterns'],
            'label' => 'Semester 5 Specialization: AI Foundations, Software Engineering & Systems',
        ],
        6 => [
            'subjects' => ['Artificial Intelligence', 'Blockchain & Cryptography', 'Quantum Computing', 'Software Engineering'],
            'keywords' => ['ai', 'machine learning', 'blockchain', 'cryptography', 'quantum', 'bitcoin', 'smart contracts', 'security'],
            'label' => 'Semester 6 Advanced Track: Advanced AI, Blockchain Security & Emerging Tech',
        ],
    ];

    /**
     * Map of semester curriculum priorities for Civil Engineering.
     */
    protected static array $civilEngineeringCurriculum = [
        1 => [
            'subjects' => ['Civil Engineering', 'Engineering Drawing', 'Basic Surveying', 'Building Materials'],
            'keywords' => ['civil', 'surveying', 'drawing', 'cad', 'materials', 'construction', 'concrete', 'stone', 'cement'],
            'label' => 'Semester 1 Core: Engineering Drawing, Surveying & Building Materials',
        ],
        2 => [
            'subjects' => ['Civil Engineering', 'Applied Mechanics', 'Surveying', 'Fluid Mechanics'],
            'keywords' => ['mechanics', 'fluid', 'hydraulics', 'surveying', 'theodolite', 'levelling', 'civil'],
            'label' => 'Semester 2 Core: Applied Mechanics, Surveying II & Hydraulics',
        ],
        3 => [
            'subjects' => ['Civil Engineering', 'Structural Engineering', 'Concrete Technology', 'Soil Mechanics'],
            'keywords' => ['structures', 'concrete', 'soil', 'geotechnical', 'strength of materials', 'testing', 'civil'],
            'label' => 'Semester 3 Core: Structural Mechanics, Concrete Mix & Soil Testing',
        ],
        4 => [
            'subjects' => ['Civil Engineering', 'RCC Design', 'Highway Engineering', 'Water Supply'],
            'keywords' => ['rcc', 'reinforced concrete', 'highway', 'transportation', 'water supply', 'sanitary', 'pavement'],
            'label' => 'Semester 4 Core: RCC Design, Transportation & Sanitary Engineering',
        ],
        5 => [
            'subjects' => ['Civil Engineering', 'Estimating & Costing', 'Irrigation Engineering', 'Environmental Engineering'],
            'keywords' => ['estimating', 'costing', 'valuation', 'irrigation', 'hydrology', 'dams', 'canals', 'environment'],
            'label' => 'Semester 5 Specialization: Estimating, Irrigation & Environmental Engineering',
        ],
        6 => [
            'subjects' => ['Civil Engineering', 'Construction Management', 'Earthquake Engineering', 'Steel Design'],
            'keywords' => ['management', 'safety', 'earthquake', 'seismic', 'steel structures', 'bridge', 'project'],
            'label' => 'Semester 6 Advanced Track: Project Management, Seismic Design & Capstone',
        ],
    ];

    /**
     * Map of semester curriculum priorities for Electrical Engineering.
     */
    protected static array $electricalEngineeringCurriculum = [
        1 => [
            'subjects' => ['Electrical Engineering', 'Fundamentals of Electrical Engineering', 'Electrical Circuit & Network Analysis', 'Basic Electronics'],
            'keywords' => ['electrical', 'circuit', 'network', 'electronics', 'semiconductor', 'current', 'voltage'],
            'label' => 'Semester 1 Core: Circuit Analysis & Electrical Fundamentals',
        ],
        2 => [
            'subjects' => ['Electrical Engineering', 'DC Machines & Transformers', 'Analog Electronics & Amplifiers', 'Electrical Wiring'],
            'keywords' => ['transformer', 'dc machines', 'analog', 'amplifiers', 'wiring', 'induction'],
            'label' => 'Semester 2 Core: DC Machines & Analog Electronics',
        ],
        3 => [
            'subjects' => ['Electrical Engineering', 'AC Synchronous & Induction Machines', 'Electrical Measurements & Instrumentation', 'Digital Logic'],
            'keywords' => ['synchronous', 'induction', 'measurements', 'instrumentation', 'digital logic', 'meters'],
            'label' => 'Semester 3 Core: AC Machines & Electrical Measurements',
        ],
        4 => [
            'subjects' => ['Electrical Engineering', 'Electrical Power Generation & Transmission', 'Power Electronics', 'Renewable Energy'],
            'keywords' => ['power generation', 'transmission', 'grid', 'power electronics', 'solar', 'renewable energy'],
            'label' => 'Semester 4 Core: Power Systems, Generation & Power Electronics',
        ],
        5 => [
            'subjects' => ['Electrical Engineering', 'Switchgear, Relay & Power Protection', 'Industrial Automation, PLC & SCADA', 'Energy Audit'],
            'keywords' => ['switchgear', 'protection', 'relay', 'plc', 'scada', 'automation', 'energy conservation'],
            'label' => 'Semester 5 Specialization: Switchgear Protection, SCADA & Automation',
        ],
        6 => [
            'subjects' => ['Electrical Engineering', 'Substation Design & Grid Distribution', 'Electrical Safety Regulations', 'High Voltage'],
            'keywords' => ['substation', 'grid', 'distribution', 'high voltage', 'safety regulations', 'capstone'],
            'label' => 'Semester 6 Advanced Track: Substation Grid Distribution & Capstone Project',
        ],
    ];

    /**
     * Map of semester curriculum priorities for Electronics Engineering.
     */
    protected static array $electronicsEngineeringCurriculum = [
        1 => [
            'subjects' => ['Electronics Engineering', 'Basic Electronics', 'Semiconductor Devices', 'Digital Logic'],
            'keywords' => ['semiconductor', 'diode', 'transistor', 'digital logic', 'boolean', 'circuit design'],
            'label' => 'Semester 1 Core: Electronic Devices & Digital Logic',
        ],
        2 => [
            'subjects' => ['Electronics Engineering', 'Analog Circuits', 'Operational Amplifiers', 'Signals and Systems'],
            'keywords' => ['op-amp', 'analog', 'amplifiers', 'signals', 'waveforms', 'pcb'],
            'label' => 'Semester 2 Core: Analog Integrated Circuits & Op-Amps',
        ],
        3 => [
            'subjects' => ['Electronics Engineering', 'Microprocessors', 'Communication Systems', 'Electronic Measurements'],
            'keywords' => ['microprocessor', '8085', '8086', 'communication', 'modulation', 'instrumentation'],
            'label' => 'Semester 3 Core: Microprocessor Architecture & Communications',
        ],
        4 => [
            'subjects' => ['Electronics Engineering', 'Embedded Systems', 'Microcontrollers', 'DSP', 'Electromagnetic Waves'],
            'keywords' => ['embedded', 'microcontroller', 'arm', 'dsp', 'filters', 'electromagnetic'],
            'label' => 'Semester 4 Core: Embedded Systems & Digital Signal Processing',
        ],
        5 => [
            'subjects' => ['Electronics Engineering', 'Wireless Communication', 'VLSI Design', 'Power Electronics'],
            'keywords' => ['wireless', 'vlsi', 'verilog', 'rf', 'microwave', 'power electronics'],
            'label' => 'Semester 5 Specialization: VLSI Design & Wireless Networks',
        ],
        6 => [
            'subjects' => ['Electronics Engineering', 'Optical Fiber', 'IoT', 'Robotics', 'Capstone Project'],
            'keywords' => ['optical fiber', 'iot', 'sensors', 'robotics', 'capstone'],
            'label' => 'Semester 6 Advanced Track: Optical Networks, IoT & Capstone Project',
        ],
    ];

    /**
     * Map of semester curriculum priorities for Mechanical Engineering.
     */
    protected static array $mechanicalEngineeringCurriculum = [
        1 => [
            'subjects' => ['Mechanical Engineering', 'Workshop Technology', 'Engineering Drawing', 'Basic Thermodynamics'],
            'keywords' => ['workshop', 'fitting', 'drawing', 'drafting', 'thermodynamics', 'heat transfer'],
            'label' => 'Semester 1 Core: Workshop Technology, CAD & Thermodynamics',
        ],
        2 => [
            'subjects' => ['Mechanical Engineering', 'Strength of Materials', 'Fluid Mechanics', 'Manufacturing Processes'],
            'keywords' => ['strength', 'materials', 'fluid', 'hydraulics', 'machining', 'manufacturing', 'lathe'],
            'label' => 'Semester 2 Core: Strength of Materials & Hydraulic Machinery',
        ],
        3 => [
            'subjects' => ['Mechanical Engineering', 'Theory of Machines', 'Machine Drawing', 'Applied Thermal Engineering'],
            'keywords' => ['mechanisms', 'solidworks', 'machine drawing', 'thermal', 'engines', 'ic engines'],
            'label' => 'Semester 3 Core: Theory of Machines & Thermal Engineering',
        ],
        4 => [
            'subjects' => ['Mechanical Engineering', 'Automobile Engineering', 'Industrial Hydraulics', 'Refrigeration & Air Conditioning'],
            'keywords' => ['automobile', 'transmission', 'hydraulics', 'pneumatics', 'refrigeration', 'air conditioning', 'rac'],
            'label' => 'Semester 4 Core: Automobile Engineering & RAC Systems',
        ],
        5 => [
            'subjects' => ['Mechanical Engineering', 'Design of Machine Elements', 'Industrial Engineering', 'CNC Machining & Robotics'],
            'keywords' => ['machine design', 'elements', 'operations', 'cnc', 'robotics', 'automation'],
            'label' => 'Semester 5 Specialization: Machine Design, CNC & Robotics Automation',
        ],
        6 => [
            'subjects' => ['Mechanical Engineering', 'Power Plant Engineering', 'Plant Maintenance', 'Mechanical Capstone Project'],
            'keywords' => ['power plant', 'energy auditing', 'maintenance', 'safety', 'capstone'],
            'label' => 'Semester 6 Advanced Track: Power Plants, Maintenance & Capstone Project',
        ],
    ];

    /**
     * Map of semester curriculum priorities for Pharmacy.
     */
    protected static array $pharmacyCurriculum = [
        1 => [
            'subjects' => ['Pharmacy', 'Pharmaceutics I', 'Pharmaceutical Chemistry I', 'Pharmacognosy', 'Human Anatomy & Physiology'],
            'keywords' => ['pharmaceutics', 'chemistry', 'pharmacognosy', 'phytochemistry', 'anatomy', 'physiology', 'dispensing'],
            'label' => 'Year 1 / Semester 1 Core: Dispensing Pharmaceutics & Pharmacognosy',
        ],
        2 => [
            'subjects' => ['Pharmacy', 'Pharmaceutics II', 'Pharmaceutical Chemistry II', 'Pharmacology & Toxicology', 'Drug Laws'],
            'keywords' => ['dosage', 'formulation', 'pharmacology', 'toxicology', 'drug laws', 'jurisprudence'],
            'label' => 'Year 2 / Semester 2 Core: Formulations, Pharmacology & Drug Laws',
        ],
        3 => [
            'subjects' => ['Pharmacy', 'Hospital & Clinical Pharmacy', 'Drug Store Management', 'Biopharmaceutics & Pharmacokinetics'],
            'keywords' => ['clinical pharmacy', 'hospital', 'community pharmacy', 'biopharmaceutics', 'pharmacokinetics', 'patient care'],
            'label' => 'Year 3 / Semester 3 Specialization: Clinical Pharmacy & Biopharmaceutics',
        ],
    ];

    /**
     * Map of semester curriculum priorities for Radiology.
     */
    protected static array $radiologyCurriculum = [
        1 => [
            'subjects' => ['Radiology', 'Radiological Physics', 'Radiographic Anatomy', 'Darkroom Techniques'],
            'keywords' => ['physics', 'radiation', 'radiographic', 'anatomy', 'darkroom', 'processing', 'digital film'],
            'label' => 'Year 1 / Semester 1 Core: Radiation Physics & Darkroom Processing',
        ],
        2 => [
            'subjects' => ['Radiology', 'Radiographic Imaging & Positioning', 'Special Radiographic Procedures', 'Radiation Protection'],
            'keywords' => ['imaging', 'positioning', 'procedures', 'contrast media', 'dosimetry', 'safety protocol', 'protection'],
            'label' => 'Year 2 / Semester 2 Core: Radiographic Positioning & Radiation Protection',
        ],
        3 => [
            'subjects' => ['Radiology', 'Modern Medical Imaging: CT & MRI', 'Diagnostic Ultrasonography', 'Clinical Radiography'],
            'keywords' => ['ct scan', 'mri', 'ultrasonography', 'mammography', 'medical imaging', 'clinical radiography'],
            'label' => 'Year 3 / Semester 3 Specialization: Advanced CT/MRI Modalities & Ultrasonography',
        ],
    ];

    /**
     * Get tailored book recommendations for a user (staff or student) based on enrolled program, semester, and borrowing history.
     */
    public function getRecommendedBooks(User $user, int $limit = 4): array
    {
        // Ensure catalog structure and all program books are seeded and mapped
        \App\Support\AcademicProgramManager::ensureAllAcademicStructure();
        \App\Support\AcademicProgramManager::ensureAllProgramBooks();

        // Resolve user's enrolled academic program strictly
        $student = $user->student;
        $facultyDept = \App\Support\AcademicProgramManager::getStudentProgram($user);
        if (empty($facultyDept)) {
            $facultyDept = 'Computer Science & Engineering';
        }

        $semesterNumber = $this->extractSemesterNumber($student ? $student->semester : null);

        // For staff members, inspect assigned courses or created assignments to infer semester focus if available
        if (!$student) {
            try {
                $staffCourse = Course::whereHas('staff', fn($q) => $q->where('users.id', $user->id))->first();
                if ($staffCourse && $staffCourse->semester) {
                    $semesterNumber = $staffCourse->semester->order_index;
                } else {
                    $staffAssign = \App\Models\Assignment::where('created_by', $user->id)->whereNotNull('semester_id')->first();
                    if ($staffAssign && $staffAssign->semester) {
                        $semesterNumber = $staffAssign->semester->order_index;
                    }
                }
            } catch (\Throwable $e) {}
        }

        $cacheKey = "recommendations:books:{$user->id}:" . md5($facultyDept . ':' . $semesterNumber);
        $cached = Cache::get($cacheKey);
        if (!empty($cached) && is_array($cached)) {
            return array_slice($cached, 0, $limit);
        }

        // Fetch user's past borrowing history
        $userBorrowings = Borrowing::with(['bookCopy.book.subject', 'bookCopy.book.author'])
            ->where('user_id', $user->id)
            ->get();

        $borrowedBookIds = [];
        $subjectCounts = [];
        $authorCounts = [];

        foreach ($userBorrowings as $b) {
            $book = $b->bookCopy?->book;
            if (!$book) {
                continue;
            }
            $borrowedBookIds[] = $book->id;

            $subjName = $book->subject?->name;
            if ($subjName) {
                $subjectCounts[$subjName] = ($subjectCounts[$subjName] ?? 0) + 1;
            }

            $authName = $book->author?->name;
            if ($authName) {
                $authorCounts[$authName] = ($authorCounts[$authName] ?? 0) + 1;
            }
        }
        $borrowedBookIds = array_unique($borrowedBookIds);

        // Collaborative peer filtering: find what books other users with similar reading interests read
        $peerBookIds = [];
        if (!empty($borrowedBookIds)) {
            $peerUserIds = Borrowing::whereIn('book_copy_id', function ($q) use ($borrowedBookIds) {
                $q->select('id')->from('book_copies')->whereIn('book_id', $borrowedBookIds);
            })
            ->where('user_id', '!=', $user->id)
            ->limit(20)
            ->pluck('user_id');

            if ($peerUserIds->isNotEmpty()) {
                $peerBookIds = Borrowing::whereIn('user_id', $peerUserIds)
                    ->join('book_copies', 'borrowings.book_copy_id', '=', 'book_copies.id')
                    ->pluck('book_copies.book_id')
                    ->unique()
                    ->toArray();
            }
        }

        // Fetch books strictly scoped to user's enrolled academic program (both students and staff)
        $booksQuery = Book::with(['author', 'subject', 'category', 'copies']);
        if (!$user->hasRole(['admin', 'librarian'])) {
            \App\Support\AcademicProgramManager::applyBookProgramFilter($booksQuery, $user);
        }
        $books = $booksQuery->get();

        $isCivilFaculty = $this->isCivilEngineering($facultyDept);
        $isElectronicsFaculty = $this->isElectronicsEngineering($facultyDept);
        $isElectricalFaculty = $this->isElectricalEngineering($facultyDept);
        $isMechanicalFaculty = $this->isMechanicalEngineering($facultyDept);
        $isPharmacyFaculty = $this->isPharmacy($facultyDept);
        $isRadiologyFaculty = $this->isRadiology($facultyDept);
        $isComputerFaculty = $this->isComputerEngineering($facultyDept);

        if ($isCivilFaculty) {
            $curriculum = static::$civilEngineeringCurriculum[$semesterNumber] ?? static::$civilEngineeringCurriculum[1];
            $programLabel = "Diploma in Civil Engineering";
        } elseif ($isElectronicsFaculty) {
            $curriculum = static::$electronicsEngineeringCurriculum[$semesterNumber] ?? static::$electronicsEngineeringCurriculum[1];
            $programLabel = "Diploma in Electronics Engineering";
        } elseif ($isElectricalFaculty) {
            $curriculum = static::$electricalEngineeringCurriculum[$semesterNumber] ?? static::$electricalEngineeringCurriculum[1];
            $programLabel = "Diploma in Electrical Engineering";
        } elseif ($isMechanicalFaculty) {
            $curriculum = static::$mechanicalEngineeringCurriculum[$semesterNumber] ?? static::$mechanicalEngineeringCurriculum[1];
            $programLabel = "Diploma in Mechanical Engineering";
        } elseif ($isPharmacyFaculty) {
            $curriculum = static::$pharmacyCurriculum[min(3, $semesterNumber)] ?? static::$pharmacyCurriculum[1];
            $programLabel = "Pharmacy";
        } elseif ($isRadiologyFaculty) {
            $curriculum = static::$radiologyCurriculum[min(3, $semesterNumber)] ?? static::$radiologyCurriculum[1];
            $programLabel = "Radiology";
        } else {
            $curriculum = static::$computerEngineeringCurriculum[$semesterNumber] ?? static::$computerEngineeringCurriculum[4];
            $programLabel = "Computer Science & Engineering";
        }

        if ($books->isEmpty()) {
            $books = Book::with(['author', 'subject', 'category', 'copies'])
                ->where(function ($q) use ($facultyDept, $programLabel) {
                    $q->whereHas('program', fn($p) => $p->where('name', 'like', "%{$programLabel}%"))
                      ->orWhere('keywords', 'like', "%{$programLabel}%")
                      ->orWhere('title', 'like', "%{$programLabel}%")
                      ->orWhere('book_code', 'like', 'BK-CE-%');
                })
                ->get();
        }

        if ($books->isEmpty()) {
            return [];
        }

        $scoredRecommendations = [];

        foreach ($books as $book) {
            $score = 64.0;
            $explanations = [];

            $subjName = $book->subject?->name ?? '';
            $authorName = $book->author?->name ?? '';
            $keywords = strtolower(($book->keywords ?? '') . ' ' . $book->title . ' ' . ($book->description ?? ''));

            // Factor 1: Curriculum & Coursework Match
            $targetSubjects = array_map('strtolower', $curriculum['subjects'] ?? []);
            $targetKeywords = $curriculum['keywords'] ?? [];

            $subjectMatches = false;
            foreach ($targetSubjects as $ts) {
                if (str_contains(strtolower($subjName), $ts) || str_contains($ts, strtolower($subjName))) {
                    $subjectMatches = true;
                    break;
                }
            }

            if ($subjectMatches) {
                $score += 26;
                $explanations[] = "Prescribed for {$programLabel}" . ($student ? " (Semester {$semesterNumber})" : "");
            }

            $matchedKwCount = 0;
            foreach ($targetKeywords as $kw) {
                if (str_contains($keywords, $kw)) {
                    $matchedKwCount++;
                }
            }
            if ($matchedKwCount > 0) {
                $score += min(18, $matchedKwCount * 5);
                if (!$subjectMatches) {
                    $explanations[] = "Relevant to {$programLabel} curriculum";
                }
            }

            // General discipline & program alignment check
            if (str_contains($keywords, strtolower($programLabel)) || str_contains(strtolower($subjName), strtolower($programLabel))) {
                $score += 15;
                if (empty($explanations)) {
                    $explanations[] = "Core discipline text in {$programLabel}";
                }
            }

            // Factor 2: User Past Record & Reading Affinity
            $hasBorrowedBefore = in_array($book->id, $borrowedBookIds);
            if (!empty($subjectCounts[$subjName])) {
                $score += 14;
                $explanations[] = "Builds on your past reading in {$subjName}";
            }

            if (!empty($authorCounts[$authorName])) {
                $score += 8;
                $explanations[] = "By author {$authorName} (previously read)";
            }

            if (in_array($book->id, $peerBookIds)) {
                $score += 8;
                if (empty($explanations)) {
                    $explanations[] = "Highly borrowed by peers with similar reading history";
                }
            }

            // If user already borrowed this exact book, reduce slightly to prioritize fresh discovery
            if ($hasBorrowedBefore) {
                $score -= 10;
            } else {
                $score += 4;
            }

            // Factor 3: Availability Bonus
            if ($book->available_copies > 0) {
                $score += 5;
            }

            // Bound score between 78% and 98%
            $finalScore = (int) round(max(78, min(98, $score)));

            // Compose human-readable personalized explanation
            $explanationText = !empty($explanations)
                ? implode(' • ', array_slice($explanations, 0, 2))
                : "Curriculum reference for {$facultyDept}";

            $scoredRecommendations[] = [
                'book_id'     => $book->id,
                'id'          => $book->id,
                'title'       => $book->title,
                'author'      => $authorName ?: 'Unknown Author',
                'subject'     => $subjName ?: 'General',
                'category'    => $book->category?->name ?? 'Reference',
                'score'       => $finalScore,
                'explanation' => $explanationText,
                'available'   => $book->available_copies > 0,
            ];
        }

        // Sort by score descending and take limit
        usort($scoredRecommendations, fn ($a, $b) => $b['score'] <=> $a['score']);
        $finalRecs = array_slice($scoredRecommendations, 0, $limit);

        Cache::put($cacheKey, $finalRecs, now()->addMinutes(10));

        return $finalRecs;
    }

    /**
     * Get tailored research paper recommendations for a user (staff or student).
     */
    public function getRecommendedPapers(User $user, int $limit = 3): array
    {
        $student = $user->student;
        $facultyDept = \App\Support\AcademicProgramManager::getStudentProgram($user);
        if (empty($facultyDept)) {
            $facultyDept = 'Computer Science & Engineering';
        }
        $semesterNumber = $this->extractSemesterNumber($student ? $student->semester : null);

        $cacheKey = "recommendations:papers:{$user->id}:" . md5($facultyDept . ':' . $semesterNumber);
        $cached = Cache::get($cacheKey);
        if (!empty($cached) && is_array($cached)) {
            return array_slice($cached, 0, $limit);
        }

        $papersQuery = ResearchPaper::query();
        if (!$user->hasRole(['admin', 'librarian'])) {
            \App\Support\AcademicProgramManager::applyPaperProgramFilter($papersQuery, $user);
        }
        $papers = $papersQuery->get();
        if ($papers->isEmpty()) {
            return [];
        }

        $isCivil = $this->isCivilEngineering($facultyDept);
        $isElectrical = $this->isElectricalEngineering($facultyDept);
        $isMechanical = $this->isMechanicalEngineering($facultyDept);
        $isPharmacy = $this->isPharmacy($facultyDept);
        $isRadiology = $this->isRadiology($facultyDept);
        $isComputer = $this->isComputerEngineering($facultyDept);

        $scored = [];
        foreach ($papers as $paper) {
            $score = 75;
            $deptMatch = false;

            $paperText = strtolower(($paper->department ?? '') . ' ' . ($paper->title ?? '') . ' ' . ($paper->keywords ?? ''));

            if ($isCivil && str_contains($paperText, 'civil')) {
                $score += 20;
                $deptMatch = true;
            } elseif ($isElectrical && (str_contains($paperText, 'electr') || str_contains($paperText, 'circuit') || str_contains($paperText, 'power'))) {
                $score += 20;
                $deptMatch = true;
            } elseif ($isMechanical && (str_contains($paperText, 'mech') || str_contains($paperText, 'thermo') || str_contains($paperText, 'automobile'))) {
                $score += 20;
                $deptMatch = true;
            } elseif ($isPharmacy && (str_contains($paperText, 'pharm') || str_contains($paperText, 'drug') || str_contains($paperText, 'dosage'))) {
                $score += 20;
                $deptMatch = true;
            } elseif ($isRadiology && (str_contains($paperText, 'radio') || str_contains($paperText, 'imaging') || str_contains($paperText, 'x-ray'))) {
                $score += 20;
                $deptMatch = true;
            } elseif ($isComputer && (str_contains($paperText, 'comp') || str_contains($paperText, 'soft') || str_contains($paperText, 'ai') || str_contains($paperText, 'data'))) {
                $score += 15;
                $deptMatch = true;
            }

            if ($paper->citation_count > 0) {
                $score += min(6, (int) ($paper->citation_count / 5));
            }

            $finalScore = (int) round(max(80, min(97, $score)));
            $explanation = $deptMatch
                ? ($student ? "Recommended for Semester {$semesterNumber} {$facultyDept} research" : "Recommended for {$facultyDept} research")
                : "Top academic paper in {$paper->department}";

            $scored[] = [
                'paper_id'    => $paper->id,
                'id'          => $paper->id,
                'title'       => $paper->title,
                'authors'     => $paper->authors ?: 'Faculty Research Group',
                'department'  => $paper->department ?: $facultyDept,
                'published_at'=> $paper->published_at ? $paper->published_at->format('M Y') : 'Recent',
                'citations'   => $paper->citation_count ?: 0,
                'score'       => $finalScore,
                'explanation' => $explanation,
                'abstract'    => $paper->abstract,
                'file_path'   => $paper->file_path,
            ];
        }

        usort($scored, fn ($a, $b) => $b['score'] <=> $a['score']);
        $finalPapers = array_slice($scored, 0, $limit);

        Cache::put($cacheKey, $finalPapers, now()->addHours(6));

        return $finalPapers;
    }

    /**
     * Extract integer semester from strings like "1st", "Semester 4", "4th Semester".
     */
    protected function extractSemesterNumber(?string $sem): int
    {
        if (!$sem) {
            return 1;
        }

        if (preg_match('/(\d+)/', $sem, $matches)) {
            $num = (int) $matches[1];
            if ($num >= 1 && $num <= 8) {
                return min(6, $num);
            }
        }

        return 1;
    }

    /**
     * Check if the department or program is Computer Engineering / IT related.
     */
    protected function isComputerEngineering(string $dept): bool
    {
        $normalized = strtolower($dept);
        $keywords = ['computer', 'software', 'it', 'information technology', 'application', 'data', 'secretarial'];

        foreach ($keywords as $kw) {
            if (str_contains($normalized, $kw)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the department or program is Civil Engineering related.
     */
    protected function isCivilEngineering(string $dept): bool
    {
        $normalized = strtolower($dept);
        $keywords = ['civil', 'surveying', 'construction', 'structural', 'infrastructure'];

        foreach ($keywords as $kw) {
            if (str_contains($normalized, $kw)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the department or program is Electronics Engineering related.
     */
    protected function isElectronicsEngineering(string $dept): bool
    {
        $normalized = strtolower($dept);
        $keywords = ['electronics', 'electronic', 'microprocessor', 'embedded', 'vlsi', 'telecommunication'];

        foreach ($keywords as $kw) {
            if (str_contains($normalized, $kw)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the department or program is Electrical Engineering related.
     */
    protected function isElectricalEngineering(string $dept): bool
    {
        $normalized = strtolower($dept);
        $keywords = ['electrical', 'power system', 'substation', 'switchgear', 'transmission', 'grid'];

        foreach ($keywords as $kw) {
            if (str_contains($normalized, $kw)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the department or program is Mechanical Engineering related.
     */
    protected function isMechanicalEngineering(string $dept): bool
    {
        $normalized = strtolower($dept);
        $keywords = ['mechanical', 'automobile', 'rac', 'refrigeration', 'thermodynamics'];

        foreach ($keywords as $kw) {
            if (str_contains($normalized, $kw)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the department or program is Pharmacy related.
     */
    protected function isPharmacy(string $dept): bool
    {
        $normalized = strtolower($dept);
        $keywords = ['pharmacy', 'pharm', 'pharmacology', 'pharmaceutics'];

        foreach ($keywords as $kw) {
            if (str_contains($normalized, $kw)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the department or program is Radiology related.
     */
    protected function isRadiology(string $dept): bool
    {
        $normalized = strtolower($dept);
        $keywords = ['radiology', 'radiography', 'x-ray', 'xray', 'imaging'];

        foreach ($keywords as $kw) {
            if (str_contains($normalized, $kw)) {
                return true;
            }
        }

        return false;
    }
}
