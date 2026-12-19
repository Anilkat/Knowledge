<?php

namespace App\Support;

use App\Models\AcademicFaculty;
use App\Models\Department;
use App\Models\Program;
use App\Models\Semester;
use App\Models\Course;
use App\Models\LearningResource;
use App\Models\Assignment;
use App\Models\User;
use App\Models\Book;
use App\Models\Student;

class AcademicProgramManager
{
    /**
     * Ensure Civil Engineering department, program, semesters, and curriculum courses exist.
     */
    public static function ensureCivilEngineeringProgram(): Program
    {
        // 1. Ensure Academic Faculty
        $faculty = AcademicFaculty::firstOrCreate(
            ['name' => 'Science and Technology'],
            ['description' => 'Faculty of Science and Technology']
        );

        // 2. Ensure Engineering Department (There are strictly only two departments: Engineering and Health)
        $department = Department::firstOrCreate(
            ['name' => 'Engineering'],
            [
                'code' => 'ENG',
                'faculty_id' => $faculty->id,
                'description' => 'Department of Engineering'
            ]
        );

        // 3. Ensure Program: Diploma in Civil Engineering
        $program = Program::firstOrCreate(
            ['code' => 'DCE'],
            [
                'department_id' => $department->id,
                'name' => 'Diploma in Civil Engineering',
                'duration_years' => 3
            ]
        );

        // Pre Diploma as secondary if needed
        Program::firstOrCreate(
            ['code' => 'PDCE'],
            [
                'department_id' => $department->id,
                'name' => 'Pre Diploma in Civil Engineering',
                'duration_years' => 2
            ]
        );

        // 4. Ensure Semesters exist (1 to 6 for diploma)
        $semesters = [];
        $semesterNames = [
            1 => '1st Semester',
            2 => '2nd Semester',
            3 => '3rd Semester',
            4 => '4th Semester',
            5 => '5th Semester',
            6 => '6th Semester',
        ];

        foreach ($semesterNames as $index => $name) {
            $semesters[$index] = Semester::firstOrCreate(
                ['name' => $name],
                ['order_index' => $index]
            );
        }

        // 5. Representative Civil Engineering Courses
        $curriculum = [
            1 => [
                ['code' => 'CE-101', 'name' => 'Engineering Drawing & CAD', 'credits' => 3],
                ['code' => 'CE-102', 'name' => 'Basic Surveying & Levelling', 'credits' => 4],
                ['code' => 'CE-103', 'name' => 'Building Materials & Construction', 'credits' => 3],
            ],
            2 => [
                ['code' => 'CE-201', 'name' => 'Applied Mechanics & Strength of Materials', 'credits' => 4],
                ['code' => 'CE-202', 'name' => 'Advanced Surveying & Field Camp', 'credits' => 4],
                ['code' => 'CE-203', 'name' => 'Fluid Mechanics & Hydraulics', 'credits' => 3],
            ],
            3 => [
                ['code' => 'CE-301', 'name' => 'Mechanics of Structures', 'credits' => 4],
                ['code' => 'CE-302', 'name' => 'Concrete Technology & Mix Design', 'credits' => 3],
                ['code' => 'CE-303', 'name' => 'Soil Mechanics & Geotechnical Testing', 'credits' => 4],
            ],
            4 => [
                ['code' => 'CE-401', 'name' => 'Design of Reinforced Concrete (RCC) Structures', 'credits' => 4],
                ['code' => 'CE-402', 'name' => 'Highway & Transportation Engineering', 'credits' => 4],
                ['code' => 'CE-403', 'name' => 'Water Supply & Sanitary Systems', 'credits' => 3],
            ],
            5 => [
                ['code' => 'CE-501', 'name' => 'Estimating, Costing & Valuation', 'credits' => 3],
                ['code' => 'CE-502', 'name' => 'Irrigation Engineering & Hydrology', 'credits' => 4],
                ['code' => 'CE-503', 'name' => 'Environmental Engineering & Sanitation', 'credits' => 3],
            ],
            6 => [
                ['code' => 'CE-601', 'name' => 'Construction Project Management & Safety', 'credits' => 3],
                ['code' => 'CE-602', 'name' => 'Earthquake Resistant Structural Design', 'credits' => 4],
                ['code' => 'CE-603', 'name' => 'Civil Engineering Major Capstone Project', 'credits' => 6],
            ],
        ];

        foreach ($curriculum as $semIndex => $courses) {
            $sem = $semesters[$semIndex] ?? $semesters[1];
            foreach ($courses as $c) {
                Course::firstOrCreate(
                    ['code' => $c['code']],
                    [
                        'name' => $c['name'],
                        'credits' => $c['credits'],
                        'program_id' => $program->id,
                        'semester_id' => $sem->id,
                    ]
                );
            }
        }

        // 6. Ensure at least sample Civil Engineering learning resources exist
        $adminUser = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->first() ?? User::first();
        if ($adminUser && LearningResource::where('department_id', $department->id)->count() === 0) {
            $firstCourse = Course::where('program_id', $program->id)->first();

            LearningResource::firstOrCreate(
                ['resource_code' => 'CE-RES-101'],
                [
                    'title' => 'Civil Engineering Fundamentals & Building Materials Handbook',
                    'description' => 'Comprehensive laboratory manual and lecture notes on concrete, masonry, aggregates and testing standards.',
                    'type' => 'Notes',
                    'faculty_id' => $faculty->id,
                    'department_id' => $department->id,
                    'program_id' => $program->id,
                    'semester_id' => $semesters[1]->id,
                    'course_id' => $firstCourse?->id,
                    'subject' => 'Building Materials',
                    'visibility' => 'students',
                    'file_type' => 'pdf',
                    'file_size' => 4200,
                    'keywords' => 'civil, building materials, concrete, surveying, structures',
                    'uploaded_by' => $adminUser->id,
                    'publish_date' => now(),
                    'allow_download' => true,
                    'allow_preview' => true,
                ]
            );

            LearningResource::firstOrCreate(
                ['resource_code' => 'CE-RES-201'],
                [
                    'title' => 'Surveying Field Manual & Theodolite Lab Guidelines',
                    'description' => 'Standard operating procedures for chain surveying, total station traverse, and levelling field work.',
                    'type' => 'Lab Manuals',
                    'faculty_id' => $faculty->id,
                    'department_id' => $department->id,
                    'program_id' => $program->id,
                    'semester_id' => $semesters[1]->id,
                    'course_id' => $firstCourse?->id,
                    'subject' => 'Surveying',
                    'visibility' => 'students',
                    'file_type' => 'pdf',
                    'file_size' => 3100,
                    'keywords' => 'surveying, civil engineering, levelling, total station',
                    'uploaded_by' => $adminUser->id,
                    'publish_date' => now(),
                    'allow_download' => true,
                    'allow_preview' => true,
                ]
            );
        }

        // 7. Ensure at least sample Civil Engineering assignments exist with detailed questions
        if ($adminUser) {
            $surveyCourse = Course::where('code', 'CE-102')->first() ?? Course::where('program_id', $program->id)->first();
            if ($surveyCourse) {
                $surveyQuestions = "Q1. [Numerical Problem - 12 Marks]\nThe following consecutive readings were taken with a 4m levelling staff and a Dumpy Level on a continuously sloping ground at regular 20-meter intervals:\n0.855, 1.545, 2.335, 3.115, 0.415, 1.825, 2.765, 3.825, 0.525, 1.710, 2.585.\nThe instrument was shifted after the 4th and 8th readings. The initial bench mark (BM) reduced level (RL) is 100.000 m.\n(a) Tabulate the staff readings in a standard Level Field Book format.\n(b) Calculate the Reduced Levels (RL) of all stations using both the Height of Collimation (H.I.) method and Rise & Fall method.\n(c) Apply the standard arithmetic checks: [∑BS - ∑FS = ∑Rise - ∑Fall = Last RL - First RL].\n\nQ2. [Theory & Concept - 8 Marks]\nWhat is a contour line and contour interval? Enumerate five key characteristics of contour lines on a civil topographical survey map, explaining how contour lines depict:\n(a) A steep slope vs. a gentle slope\n(b) A uniform slope\n(c) A ridge line vs. a valley line\n\nQ3. [Practical Definitions - 5 Marks]\nDefine and distinguish with a simple diagram:\n(a) Back Sight (BS)\n(b) Fore Sight (FS)\n(c) Intermediate Sight (IS)\n(d) Change Point / Turning Point (CP)";

                $existingSurvey = Assignment::where('title', 'like', '%Field Surveying%')->first();
                if ($existingSurvey) {
                    $existingSurvey->update([
                        'program_id' => $program->id,
                        'department_id' => $department->id,
                        'semester_id' => $semesters[1]->id,
                        'course_id' => $surveyCourse->id,
                        'questions' => $surveyQuestions,
                        'description' => "Prepare a detailed profile levelling sheet and calculate reduced levels (RL) using the Collimation / Rise & Fall method.",
                    ]);
                } else {
                    Assignment::create([
                        'title' => 'Field Surveying & Topographic Contouring Assignment',
                        'description' => "Prepare a detailed profile levelling sheet and calculate reduced levels (RL) using the Collimation / Rise & Fall method.",
                        'questions' => $surveyQuestions,
                        'course_id' => $surveyCourse->id,
                        'program_id' => $program->id,
                        'department_id' => $department->id,
                        'semester_id' => $semesters[1]->id,
                        'total_marks' => 25,
                        'passing_marks' => 10,
                        'due_date' => now()->addDays(7),
                        'submission_deadline' => now()->addDays(10),
                        'allow_late_submission' => false,
                        'max_attempts' => 2,
                        'created_by' => $adminUser->id,
                    ]);
                }
            }
        }

        return $program;
    }

    /**
     * Ensure standard Civil Engineering textbooks and copies exist in library catalog.
     */
    public static function ensureCivilEngineeringBooks(): void
    {
        if (\App\Models\Book::where('book_code', 'like', 'BK-CE-%')->exists()) {
            return;
        }

        // 1. Authors
        $authorPunmia = \App\Models\Author::firstOrCreate(['name' => 'Dr. B.C. Punmia'], ['biography' => 'Former Professor & Head of Civil Engineering, Author of standard engineering texts.']);
        $authorDuggal = \App\Models\Author::firstOrCreate(['name' => 'Dr. S.K. Duggal'], ['biography' => 'Professor in Department of Civil Engineering at MNNIT Allahabad.']);
        $authorBansal = \App\Models\Author::firstOrCreate(['name' => 'Dr. R.K. Bansal'], ['biography' => 'Distinguished Professor and Author of Fluid Mechanics and Thermal Engineering.']);
        $authorRamamrutham = \App\Models\Author::firstOrCreate(['name' => 'S. Ramamrutham'], ['biography' => 'Eminent engineer and author of Structural Analysis and Strength of Materials.']);
        $authorArora = \App\Models\Author::firstOrCreate(['name' => 'Dr. K.R. Arora'], ['biography' => 'Renowned Geotechnical Engineering Professor and Author of Soil Mechanics.']);
        $authorKhanna = \App\Models\Author::firstOrCreate(['name' => 'S.K. Khanna & C.E.G. Justo'], ['biography' => 'Pioneering highway engineers and authors of Highway Engineering text.']);

        // 2. Publishers
        $pubLaxmi = \App\Models\Publisher::firstOrCreate(['name' => 'Laxmi Publications'], ['address' => 'New Delhi, India', 'contact_email' => 'contact@laxmipublications.com']);
        $pubStandard = \App\Models\Publisher::firstOrCreate(['name' => 'Standard Publishers Distributors'], ['address' => 'Delhi, India', 'contact_email' => 'info@standardpublishers.com']);
        $pubMcGraw = \App\Models\Publisher::firstOrCreate(['name' => 'McGraw Hill Education'], ['address' => 'Noida, India', 'contact_email' => 'support@mheducation.com']);

        // 3. Category
        $catTextbook = \App\Models\Category::firstOrCreate(['name' => 'Textbooks'], ['description' => 'Academic textbooks for undergraduate and diploma courses']);

        // 4. Subjects
        $subjSurvey = \App\Models\Subject::firstOrCreate(['name' => 'Surveying & Geomatics'], ['description' => 'Plane and geodetic surveying, levelling, total station and GPS.']);
        $subjMaterials = \App\Models\Subject::firstOrCreate(['name' => 'Building Materials & Construction'], ['description' => 'Properties and testing of concrete, cement, masonry and construction methodology.']);
        $subjStructures = \App\Models\Subject::firstOrCreate(['name' => 'Structural Analysis & Mechanics'], ['description' => 'Strength of materials, bending moments, trusses and structural deflections.']);
        $subjFluid = \App\Models\Subject::firstOrCreate(['name' => 'Fluid Mechanics & Hydraulics'], ['description' => 'Fluid statics, pipe flow, open channel flow, and hydraulic turbines.']);
        $subjRcc = \App\Models\Subject::firstOrCreate(['name' => 'RCC Structural Design'], ['description' => 'Design of reinforced cement concrete beams, slabs, columns, and foundations.']);
        $subjSoil = \App\Models\Subject::firstOrCreate(['name' => 'Geotechnical & Soil Engineering'], ['description' => 'Soil mechanics, bearing capacity, permeability, and foundation design.']);
        $subjHighway = \App\Models\Subject::firstOrCreate(['name' => 'Transportation & Highway Engineering'], ['description' => 'Highway alignment, geometric design, pavement materials, and traffic planning.']);

        // 5. Location
        $civilLocation = \App\Models\Location::firstOrCreate(
            ['shelf' => 'Shelf C', 'rack' => 'Rack 2', 'section' => 'Civil Engineering']
        );

        // 6. Books
        $civilBooks = [
            [
                'book_code' => 'BK-CE-101',
                'isbn' => '9788170088530',
                'title' => 'Surveying and Field Levelling (Volume I & II)',
                'subtitle' => 'Comprehensive Guide to Plane & Topographic Surveying',
                'author_id' => $authorPunmia->id,
                'publisher_id' => $pubLaxmi->id,
                'subject_id' => $subjSurvey->id,
                'category_id' => $catTextbook->id,
                'edition' => '16th Edition',
                'language' => 'English',
                'publication_year' => 2018,
                'description' => 'Standard textbook covering chain surveying, compass, theodolite, plane table, contouring, levelling, and digital surveying.',
                'keywords' => 'surveying, levelling, theodolite, civil engineering, contouring, total station, traverse',
                'location_id' => $civilLocation->id,
            ],
            [
                'book_code' => 'BK-CE-102',
                'isbn' => '9789389538359',
                'title' => 'Building Materials and Construction Technology',
                'subtitle' => 'Engineering Materials, Concrete & Site Construction',
                'author_id' => $authorDuggal->id,
                'publisher_id' => $pubMcGraw->id,
                'subject_id' => $subjMaterials->id,
                'category_id' => $catTextbook->id,
                'edition' => '5th Edition',
                'language' => 'English',
                'publication_year' => 2019,
                'description' => 'Covers properties, testing, and modern applications of stones, bricks, cement, concrete, structural steel, polymers, and timber.',
                'keywords' => 'building materials, civil engineering, concrete, stones, bricks, cement, timber, construction',
                'location_id' => $civilLocation->id,
            ],
            [
                'book_code' => 'BK-CE-103',
                'isbn' => '9789384378127',
                'title' => 'Strength of Materials and Structural Mechanics',
                'subtitle' => 'Analysis of Stresses, Strains, Beams and Trusses',
                'author_id' => $authorRamamrutham->id,
                'publisher_id' => $pubStandard->id,
                'subject_id' => $subjStructures->id,
                'category_id' => $catTextbook->id,
                'edition' => '18th Edition',
                'language' => 'English',
                'publication_year' => 2020,
                'description' => 'Fundamental textbook on stress-strain behavior, shear force & bending moment diagrams, torsion, column buckling, and deflection of beams.',
                'keywords' => 'strength of materials, structures, civil engineering, mechanics, shear force, bending moment, beams',
                'location_id' => $civilLocation->id,
            ],
            [
                'book_code' => 'BK-CE-104',
                'isbn' => '9788131808153',
                'title' => 'Fluid Mechanics and Hydraulic Machines',
                'subtitle' => 'SI Units Edition for Civil & Mechanical Engineering',
                'author_id' => $authorBansal->id,
                'publisher_id' => $pubLaxmi->id,
                'subject_id' => $subjFluid->id,
                'category_id' => $catTextbook->id,
                'edition' => '10th Edition',
                'language' => 'English',
                'publication_year' => 2019,
                'description' => 'Detailed treatise on fluid statics, pressure measurement, Bernoulli equation, viscous flow, flow through pipes, open channels, and hydraulic pumps.',
                'keywords' => 'fluid mechanics, hydraulics, civil engineering, pumps, turbines, open channel, pipe flow',
                'location_id' => $civilLocation->id,
            ],
            [
                'book_code' => 'BK-CE-105',
                'isbn' => '9788170080978',
                'title' => 'Reinforced Concrete (RCC) Structural Design',
                'subtitle' => 'Limit State Method conforming to IS Standards',
                'author_id' => $authorPunmia->id,
                'publisher_id' => $pubLaxmi->id,
                'subject_id' => $subjRcc->id,
                'category_id' => $catTextbook->id,
                'edition' => '10th Edition',
                'language' => 'English',
                'publication_year' => 2021,
                'description' => 'Step-by-step principles for the limit state design of reinforced concrete beams, one-way and two-way slabs, columns, footings, and retaining walls.',
                'keywords' => 'rcc, reinforced concrete, structural design, civil engineering, beams, slabs, columns, footings',
                'location_id' => $civilLocation->id,
            ],
            [
                'book_code' => 'BK-CE-106',
                'isbn' => '9788180141126',
                'title' => 'Soil Mechanics and Foundation Engineering',
                'subtitle' => 'Geotechnical Engineering Theory and Lab Practice',
                'author_id' => $authorArora->id,
                'publisher_id' => $pubStandard->id,
                'subject_id' => $subjSoil->id,
                'category_id' => $catTextbook->id,
                'edition' => '7th Edition',
                'language' => 'English',
                'publication_year' => 2020,
                'description' => 'Comprehensive guide on phase relations, soil classification, compaction, permeability, shear strength, bearing capacity, and shallow/deep foundations.',
                'keywords' => 'soil mechanics, geotechnical, civil engineering, foundation, bearing capacity, permeability',
                'location_id' => $civilLocation->id,
            ],
            [
                'book_code' => 'BK-CE-107',
                'isbn' => '9788185240435',
                'title' => 'Highway Engineering and Transportation Infrastructure',
                'subtitle' => 'Road Geometric Design, Pavements and Traffic Engineering',
                'author_id' => $authorKhanna->id,
                'publisher_id' => $pubNemChand ?? $pubStandard->id,
                'subject_id' => $subjHighway->id,
                'category_id' => $catTextbook->id,
                'edition' => '10th Edition',
                'language' => 'English',
                'publication_year' => 2021,
                'description' => 'Standard handbook covering highway planning, alignment surveys, geometric design, flexible & rigid pavements, bituminous materials, and traffic safety.',
                'keywords' => 'highway engineering, transportation, pavement design, traffic, civil engineering, roads',
                'location_id' => $civilLocation->id,
            ],
        ];

        foreach ($civilBooks as $bData) {
            $b = \App\Models\Book::firstOrCreate(
                ['book_code' => $bData['book_code']],
                array_merge($bData, [
                    'total_copies' => 3,
                    'available_copies' => 3,
                    'status' => 'available'
                ])
            );

            for ($i = 1; $i <= 3; $i++) {
                \App\Models\BookCopy::firstOrCreate(
                    ['copy_code' => $b->book_code . '-CP' . $i],
                    [
                        'book_id' => $b->id,
                        'status' => 'available'
                    ]
                );
            }
        }

        // Also ensure electrical, mechanical, and pharmacy books exist
        self::ensureAuxiliaryProgramBooks();
    }

    /**
     * Ensure standard books for Electrical, Mechanical, and Pharmacy programs exist.
     */
    public static function ensureAuxiliaryProgramBooks(): void
    {
        if (\App\Models\Book::where('book_code', 'like', 'BK-EE-%')->exists() &&
            \App\Models\Book::where('book_code', 'like', 'BK-ME-%')->exists() &&
            \App\Models\Book::where('book_code', 'like', 'BK-PH-%')->exists() &&
            \App\Models\Book::where('book_code', 'like', 'BK-RAD-%')->exists() &&
            \App\Models\Book::where('book_code', 'like', 'BK-EX-%')->exists()) {
            return;
        }

        $catTextbook = \App\Models\Category::firstOrCreate(['name' => 'Textbooks'], ['description' => 'Academic textbooks for undergraduate and diploma courses']);
        $pubPearson = \App\Models\Publisher::firstOrCreate(['name' => 'Pearson Education'], ['address' => 'London, UK']);
        $pubMcGraw = \App\Models\Publisher::firstOrCreate(['name' => 'McGraw Hill Education'], ['address' => 'Noida, India']);
        $pubStandard = \App\Models\Publisher::firstOrCreate(['name' => 'Standard Publishers Distributors'], ['address' => 'Delhi, India']);
        $pubOxford = \App\Models\Publisher::firstOrCreate(['name' => 'Oxford University Press'], ['address' => 'Oxford, UK']);

        // Authors
        $authTheraja = \App\Models\Author::firstOrCreate(['name' => 'B.L. Theraja'], ['biography' => 'Author of A Textbook of Electrical Technology']);
        $authBimbhra = \App\Models\Author::firstOrCreate(['name' => 'Dr. P.S. Bimbhra'], ['biography' => 'Author of Electrical Machinery and Power Electronics']);
        $authNag = \App\Models\Author::firstOrCreate(['name' => 'P.K. Nag'], ['biography' => 'Professor of Mechanical Engineering, author of Basic and Applied Thermodynamics']);
        $authSingh = \App\Models\Author::firstOrCreate(['name' => 'Dr. Kirpal Singh'], ['biography' => 'Author of Automobile Engineering Vol 1 & 2']);
        $authTripathi = \App\Models\Author::firstOrCreate(['name' => 'Dr. K.D. Tripathi'], ['biography' => 'Author of Essentials of Medical Pharmacology']);
        $authAulton = \App\Models\Author::firstOrCreate(['name' => 'Michael E. Aulton'], ['biography' => 'Author of Pharmaceutics: The Science of Dosage Form Design']);
        $authWhitley = \App\Models\Author::firstOrCreate(['name' => 'A. Stewart Whitley'], ['biography' => 'Author of Clark\'s Positioning in Radiography']);
        $authCurry = \App\Models\Author::firstOrCreate(['name' => 'Thomas S. Curry III'], ['biography' => 'Professor of Radiology and author of Christensen\'s Physics of Diagnostic Radiology']);
        $authSutton = \App\Models\Author::firstOrCreate(['name' => 'Dr. David Sutton'], ['biography' => 'Consultant Radiologist, Author of Textbook of Radiology and Imaging']);
        $authBoylestad = \App\Models\Author::firstOrCreate(['name' => 'Robert L. Boylestad'], ['biography' => 'Distinguished Professor Emeritus, Author of Electronic Devices and Circuit Theory']);
        $authFloyd = \App\Models\Author::firstOrCreate(['name' => 'Thomas L. Floyd'], ['biography' => 'Pioneer educator in digital technology, Author of Digital Fundamentals']);
        $authSedra = \App\Models\Author::firstOrCreate(['name' => 'Adel S. Sedra'], ['biography' => 'Professor of Electrical and Computer Engineering, Author of Microelectronic Circuits']);

        // Locations
        $locEE = \App\Models\Location::firstOrCreate(['shelf' => 'Shelf D', 'rack' => 'Rack 1', 'section' => 'Electrical Engineering']);
        $locME = \App\Models\Location::firstOrCreate(['shelf' => 'Shelf D', 'rack' => 'Rack 2', 'section' => 'Mechanical Engineering']);
        $locEX = \App\Models\Location::firstOrCreate(['shelf' => 'Shelf D', 'rack' => 'Rack 3', 'section' => 'Electronics Engineering']);
        $locPH = \App\Models\Location::firstOrCreate(['shelf' => 'Shelf E', 'rack' => 'Rack 1', 'section' => 'Pharmacy & Health Sciences']);
        $locRad = \App\Models\Location::firstOrCreate(['shelf' => 'Shelf E', 'rack' => 'Rack 2', 'section' => 'Radiology & Imaging Sciences']);

        // Subjects
        $subjEE1 = \App\Models\Subject::firstOrCreate(['name' => 'Electrical Circuits & Systems'], ['description' => 'Circuit analysis, AC and DC systems']);
        $subjEE2 = \App\Models\Subject::firstOrCreate(['name' => 'Electrical Machinery & Drives'], ['description' => 'Generators, motors, transformers and power electronics']);
        $subjME1 = \App\Models\Subject::firstOrCreate(['name' => 'Thermodynamics & Heat Engines'], ['description' => 'Applied thermodynamics, cycles, and heat transfer']);
        $subjME2 = \App\Models\Subject::firstOrCreate(['name' => 'Automotive Engineering & Powertrains'], ['description' => 'Internal combustion engines, chassis, and transmission']);
        $subjEX1 = \App\Models\Subject::firstOrCreate(['name' => 'Electronic Devices & Semiconductor Circuits'], ['description' => 'Diodes, BJTs, FETs, operational amplifiers and analog circuits']);
        $subjEX2 = \App\Models\Subject::firstOrCreate(['name' => 'Digital Logic & Microprocessors'], ['description' => 'Logic gates, boolean algebra, sequential logic, flip-flops, and microprocessors']);
        $subjEX3 = \App\Models\Subject::firstOrCreate(['name' => 'Microelectronic Circuits & Systems'], ['description' => 'Analog and digital integrated circuits, frequency response, and active filters']);
        $subjPH1 = \App\Models\Subject::firstOrCreate(['name' => 'Medical Pharmacology & Therapeutics'], ['description' => 'Pharmacodynamics, pharmacokinetics, and drug classes']);
        $subjPH2 = \App\Models\Subject::firstOrCreate(['name' => 'Pharmaceutics & Dosage Form Design'], ['description' => 'Formulation, drug delivery systems, and sterile dosage']);
        $subjRad1 = \App\Models\Subject::firstOrCreate(['name' => 'Radiographic Positioning & Procedures'], ['description' => 'Techniques of patient positioning, routine projections, and diagnostic radiographic procedures']);
        $subjRad2 = \App\Models\Subject::firstOrCreate(['name' => 'Radiological Physics & Radiation Protection'], ['description' => 'X-ray production, radiation physics, dosimetric safety and equipment design']);
        $subjRad3 = \App\Models\Subject::firstOrCreate(['name' => 'Diagnostic Imaging & Cross-Sectional Radiology'], ['description' => 'CT, MRI, Ultrasound and comprehensive diagnostic radiology']);

        $books = [
            // Electrical
            [
                'book_code' => 'BK-EE-101', 'isbn' => '9788121924405', 'title' => 'A Textbook of Electrical Technology: Basic Electrical Engineering',
                'subtitle' => 'Fundamentals of Circuits, Magnetic Circuits and DC Machines', 'author_id' => $authTheraja->id,
                'publisher_id' => $pubStandard->id, 'subject_id' => $subjEE1->id, 'category_id' => $catTextbook->id,
                'edition' => '24th Edition', 'language' => 'English', 'publication_year' => 2020,
                'description' => 'Standard textbook covering Kirchhoff laws, mesh and nodal analysis, AC sinusoidal steady state, and transformers.',
                'keywords' => 'electrical engineering, circuit analysis, ac circuits, dc machines, transformers, ohm law', 'location_id' => $locEE->id
            ],
            [
                'book_code' => 'BK-EE-102', 'isbn' => '9789350146521', 'title' => 'Electrical Machinery and Power System Drives',
                'subtitle' => 'Analysis of Transformers, Induction and Synchronous Machines', 'author_id' => $authBimbhra->id,
                'publisher_id' => $pubMcGraw->id, 'subject_id' => $subjEE2->id, 'category_id' => $catTextbook->id,
                'edition' => '7th Edition', 'language' => 'English', 'publication_year' => 2021,
                'description' => 'Principles of electro-mechanical energy conversion, three-phase transformers, synchronous machines, and induction motors.',
                'keywords' => 'electrical engineering, machines, induction motors, synchronous generators, transformers', 'location_id' => $locEE->id
            ],
            // Electronics Engineering
            [
                'book_code' => 'BK-EX-101', 'isbn' => '9780132628419', 'title' => 'Electronic Devices and Circuit Theory',
                'subtitle' => 'Semiconductor Diodes, BJT, Field Effect Transistors and Op-Amps', 'author_id' => $authBoylestad->id,
                'publisher_id' => $pubPearson->id, 'subject_id' => $subjEX1->id, 'category_id' => $catTextbook->id,
                'edition' => '11th Edition', 'language' => 'English', 'publication_year' => 2018,
                'description' => 'Classic and comprehensive standard reference covering semiconductor physics, diode applications, BJT dc biasing, FET amplifiers, and frequency response.',
                'keywords' => 'electronics engineering, semiconductor, diodes, bjt, fet, operational amplifiers, analog electronics', 'location_id' => $locEX->id
            ],
            [
                'book_code' => 'BK-EX-102', 'isbn' => '9780132737968', 'title' => 'Digital Fundamentals and Logic Design',
                'subtitle' => 'Logic Gates, Boolean Algebra, Combinational Logic and Flip-Flops', 'author_id' => $authFloyd->id,
                'publisher_id' => $pubPearson->id, 'subject_id' => $subjEX2->id, 'category_id' => $catTextbook->id,
                'edition' => '11th Edition', 'language' => 'English', 'publication_year' => 2020,
                'description' => 'Foundational textbook providing clear coverage of digital principles, logic gates, Karnaugh maps, counters, registers, memory, and microprocessors.',
                'keywords' => 'electronics engineering, digital electronics, logic gates, boolean algebra, flip-flops, counters, microprocessors', 'location_id' => $locEX->id
            ],
            [
                'book_code' => 'BK-EX-103', 'isbn' => '9780199339136', 'title' => 'Microelectronic Circuits: Analysis and Design',
                'subtitle' => 'Integrated Circuit Design, Differential Amplifiers and Filters', 'author_id' => $authSedra->id,
                'publisher_id' => $pubOxford->id, 'subject_id' => $subjEX3->id, 'category_id' => $catTextbook->id,
                'edition' => '7th Edition', 'language' => 'English', 'publication_year' => 2019,
                'description' => 'Authoritative master reference for analog and digital electronic circuits, integrated circuit amplifiers, feedback, and filters.',
                'keywords' => 'electronics engineering, microelectronics, integrated circuits, op-amps, feedback, filters', 'location_id' => $locEX->id
            ],
            // Mechanical
            [
                'book_code' => 'BK-ME-101', 'isbn' => '9789352606429', 'title' => 'Basic and Applied Engineering Thermodynamics',
                'subtitle' => 'Zeroth, First and Second Laws with Applications to Power Cycles', 'author_id' => $authNag->id,
                'publisher_id' => $pubMcGraw->id, 'subject_id' => $subjME1->id, 'category_id' => $catTextbook->id,
                'edition' => '6th Edition', 'language' => 'English', 'publication_year' => 2018,
                'description' => 'Authoritative text on thermodynamic systems, Carnot theorem, entropy, Rankine cycle, and refrigeration cycles.',
                'keywords' => 'mechanical engineering, thermodynamics, entropy, rankine cycle, heat engines, refrigeration', 'location_id' => $locME->id
            ],
            [
                'book_code' => 'BK-ME-102', 'isbn' => '9788180142420', 'title' => 'Automobile Engineering and Internal Combustion Engines',
                'subtitle' => 'Chassis, Suspension, Braking and Automotive Power Units', 'author_id' => $authSingh->id,
                'publisher_id' => $pubStandard->id, 'subject_id' => $subjME2->id, 'category_id' => $catTextbook->id,
                'edition' => '14th Edition', 'language' => 'English', 'publication_year' => 2020,
                'description' => 'Comprehensive manual on chassis design, clutch, transmission, steering geometry, suspension, and braking systems.',
                'keywords' => 'automobile engineering, mechanical engineering, ic engines, chassis, transmission, brakes', 'location_id' => $locME->id
            ],
            // Pharmacy
            [
                'book_code' => 'BK-PH-101', 'isbn' => '9789352704989', 'title' => 'Essentials of Medical Pharmacology',
                'subtitle' => 'Clinical Pharmacology, Drug Classifications and Pharmacokinetics', 'author_id' => $authTripathi->id,
                'publisher_id' => $pubPearson->id, 'subject_id' => $subjPH1->id, 'category_id' => $catTextbook->id,
                'edition' => '8th Edition', 'language' => 'English', 'publication_year' => 2019,
                'description' => 'Standard handbook covering autonomic nervous system, cardiovascular drugs, antimicrobials, and therapeutics.',
                'keywords' => 'pharmacy, pharmacology, therapeutics, drugs, pharmacokinetics, medicinal chemistry', 'location_id' => $locPH->id
            ],
            [
                'book_code' => 'BK-PH-102', 'isbn' => '9780702042904', 'title' => 'Pharmaceutics: The Science of Dosage Form Design',
                'subtitle' => 'Formulation, Bioavailability and Sterile Pharmaceutical Delivery', 'author_id' => $authAulton->id,
                'publisher_id' => $pubPearson->id, 'subject_id' => $subjPH2->id, 'category_id' => $catTextbook->id,
                'edition' => '5th Edition', 'language' => 'English', 'publication_year' => 2018,
                'description' => 'Covers scientific principles of drug formulation, tablets, capsules, sterile parenterals, and pharmacokinetics.',
                'keywords' => 'pharmacy, dosage form, pharmaceutics, formulation, tablets, sterile processing', 'location_id' => $locPH->id
            ],
            // Radiology
            [
                'book_code' => 'BK-RAD-101', 'isbn' => '9781444122350', 'title' => 'Clark\'s Positioning in Radiography',
                'subtitle' => 'Diagnostic Radiography, Projections and Clinical Imaging Positioning', 'author_id' => $authWhitley->id,
                'publisher_id' => $pubStandard->id, 'subject_id' => $subjRad1->id, 'category_id' => $catTextbook->id,
                'edition' => '13th Edition', 'language' => 'English', 'publication_year' => 2016,
                'description' => 'Essential handbook for radiographers covering comprehensive patient positioning and radiographic technique for all skeletal examinations.',
                'keywords' => 'radiology, radiography, x-ray, clark, positioning, imaging, health', 'location_id' => $locRad->id
            ],
            [
                'book_code' => 'BK-RAD-102', 'isbn' => '9780812113099', 'title' => 'Christensen\'s Physics of Diagnostic Radiology',
                'subtitle' => 'Radiation Physics, X-Ray Generation, Quality and Radiation Protection', 'author_id' => $authCurry->id,
                'publisher_id' => $pubStandard->id, 'subject_id' => $subjRad2->id, 'category_id' => $catTextbook->id,
                'edition' => '4th Edition', 'language' => 'English', 'publication_year' => 2018,
                'description' => 'Standard classic textbook covering x-ray physics, interaction with matter, radiation protection, fluoroscopy, and image quality.',
                'keywords' => 'radiology, physics, diagnostic radiology, x-ray beam, radiation safety, dosimeter', 'location_id' => $locRad->id
            ],
            [
                'book_code' => 'BK-RAD-103', 'isbn' => '9780443071089', 'title' => 'Textbook of Radiology and Imaging',
                'subtitle' => 'Clinical Imaging, Ultrasound, CT, MRI and Interventional Modalities', 'author_id' => $authSutton->id,
                'publisher_id' => $pubPearson->id, 'subject_id' => $subjRad3->id, 'category_id' => $catTextbook->id,
                'edition' => '7th Edition', 'language' => 'English', 'publication_year' => 2020,
                'description' => 'Comprehensive master clinical reference covering respiratory, cardiovascular, gastrointestinal and neuro-radiology imaging systems.',
                'keywords' => 'radiology, imaging, ct scan, mri, ultrasound, clinical radiology, health', 'location_id' => $locRad->id
            ],
        ];

        foreach ($books as $bData) {
            $b = \App\Models\Book::firstOrCreate(
                ['book_code' => $bData['book_code']],
                array_merge($bData, [
                    'total_copies' => 3,
                    'available_copies' => 3,
                    'status' => 'available'
                ])
            );

            for ($i = 1; $i <= 3; $i++) {
                \App\Models\BookCopy::firstOrCreate(
                    ['copy_code' => $b->book_code . '-CP' . $i],
                    [
                        'book_id' => $b->id,
                        'status' => 'available'
                    ]
                );
            }
        }
    }

    /**
     * Resolve student profile safely using user_id or email fallback.
     */
    public static function resolveStudentProfile(User $user): ?\App\Models\Student
    {
        return $user->student
            ?? \App\Models\Student::where('user_id', $user->id)->first()
            ?? \App\Models\Student::where('email', $user->email)->first();
    }

    /**
     * Get the enrolled program/department name for a user.
     */
    public static function getStudentProgram(User $user): string
    {
        // 1. Check assigned courses for staff/faculty
        try {
            $staffCourseProg = \App\Models\Program::whereHas('courses.staff', function ($q) use ($user) {
                $q->where('users.id', $user->id);
            })->first();
            if ($staffCourseProg && !empty($staffCourseProg->name)) {
                return $staffCourseProg->name;
            }
        } catch (\Throwable $e) {}

        // 1b. Check assignments created by this staff/faculty
        try {
            $staffAssignProg = \App\Models\Program::whereHas('assignments', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            })->first();
            if ($staffAssignProg && !empty($staffAssignProg->name)) {
                return $staffAssignProg->name;
            }
        } catch (\Throwable $e) {}

        // 1c. Check learning resources created by this staff/faculty
        try {
            $staffResProg = \App\Models\Program::whereHas('courses.learningResources', function ($q) use ($user) {
                $q->where('uploaded_by', $user->id);
            })->first();
            if ($staffResProg && !empty($staffResProg->name)) {
                return $staffResProg->name;
            }
        } catch (\Throwable $e) {}

        // 2. Check Civil / Computer specific checks
        if (method_exists($user, 'isCivilEngineeringStudent') && $user->isCivilEngineeringStudent()) {
            return 'Diploma in Civil Engineering';
        }
        if (method_exists($user, 'isComputerEngineeringStudent') && $user->isComputerEngineeringStudent()) {
            return 'Computer Science & Engineering';
        }

        // 3. Check student profile
        $student = self::resolveStudentProfile($user);
        $program = trim($student?->department ?: ($student?->faculty ?: ''));
        if (!empty($program)) {
            return $program;
        }

        // 4. Check faculty profile
        if ($user->faculty && !empty($user->faculty->department)) {
            return $user->faculty->department;
        }

        // 5. Check staff profile role
        if ($user->staff && !empty($user->staff->role)) {
            $roleStr = strtolower($user->staff->role);
            if (str_contains($roleStr, 'civil')) return 'Diploma in Civil Engineering';
            if (str_contains($roleStr, 'mech')) return 'Diploma in Mechanical Engineering';
            if (str_contains($roleStr, 'electronics') || str_contains($roleStr, 'electronic')) return 'Diploma in Electronics Engineering';
            if (str_contains($roleStr, 'electr')) return 'Diploma in Electrical Engineering';
            if (str_contains($roleStr, 'pharm')) return 'Diploma in Pharmacy';
            if (str_contains($roleStr, 'radio') || str_contains($roleStr, 'xray')) return 'Diploma in Diagnostic Radiography (X-RAy)';
            if (str_contains($roleStr, 'comp') || str_contains($roleStr, 'cs') || str_contains($roleStr, 'it')) return 'Computer Science & Engineering';
        }

        // 6. Check user email / name heuristics
        $userEmail = strtolower($user->email ?? '');
        $userName = strtolower($user->name ?? '');

        if (str_contains($userEmail, 'civil') || str_contains($userName, 'civil') || str_contains($userName, 'sita')) {
            return 'Diploma in Civil Engineering';
        }
        if (str_contains($userEmail, 'electronics') || str_contains($userName, 'electronics') || str_contains($userEmail, 'electronic') || str_contains($userName, 'electronic')) {
            return 'Diploma in Electronics Engineering';
        }
        if (str_contains($userEmail, 'electr') || str_contains($userName, 'deepa') || str_contains($userName, 'electr')) {
            return 'Diploma in Electrical Engineering';
        }
        if (str_contains($userEmail, 'mech') || str_contains($userName, 'mech') || str_contains($userName, 'auto')) {
            return 'Diploma in Mechanical Engineering';
        }
        if (str_contains($userEmail, 'pharm') || str_contains($userName, 'pharm')) {
            return 'Diploma in Pharmacy';
        }
        if (str_contains($userEmail, 'radio') || str_contains($userEmail, 'xray') || str_contains($userName, 'radio')) {
            return 'Diploma in Diagnostic Radiography (X-RAy)';
        }

        return 'Computer Science & Engineering';
    }

    /**
     * Ensure standard Computer Science textbooks exist in catalog.
     */
    public static function ensureComputerScienceBooks(): void
    {
        if (\App\Models\Book::where('book_code', 'like', 'BK-100%')->orWhere('book_code', 'like', 'BK-CS-%')->exists()) {
            return;
        }

        $catTextbook = \App\Models\Category::firstOrCreate(['name' => 'Textbooks'], ['description' => 'Academic textbooks for undergraduate and diploma courses']);
        $catRef = \App\Models\Category::firstOrCreate(['name' => 'Reference Books'], ['description' => 'Advanced reference manuals and technical guides']);

        $pubMIT = \App\Models\Publisher::firstOrCreate(['name' => 'MIT Press'], ['address' => 'Cambridge, Massachusetts']);
        $pubPearson = \App\Models\Publisher::firstOrCreate(['name' => 'Pearson Education'], ['address' => 'London, United Kingdom']);
        $pubOReilly = \App\Models\Publisher::firstOrCreate(['name' => 'O\'Reilly Media'], ['address' => 'Sebastopol, California']);
        $pubPrentice = \App\Models\Publisher::firstOrCreate(['name' => 'Prentice Hall'], ['address' => 'Upper Saddle River, New Jersey']);

        $authorCormen = \App\Models\Author::firstOrCreate(['name' => 'Thomas H. Cormen'], ['biography' => 'Author of Introduction to Algorithms, Professor at Dartmouth College.']);
        $authorRussell = \App\Models\Author::firstOrCreate(['name' => 'Stuart Russell'], ['biography' => 'Professor of Computer Science at UC Berkeley, author of AI: A Modern Approach.']);
        $authorKleppmann = \App\Models\Author::firstOrCreate(['name' => 'Martin Kleppmann'], ['biography' => 'Researcher in distributed systems at University of Cambridge, author of DDIA.']);
        $authorAntonopoulos = \App\Models\Author::firstOrCreate(['name' => 'Andreas M. Antonopoulos'], ['biography' => 'Author of Mastering Bitcoin and Mastering Ethereum.']);
        $authorMartin = \App\Models\Author::firstOrCreate(['name' => 'Robert C. Martin'], ['biography' => 'Famous software engineer, author of Clean Code.']);
        $authorTanenbaum = \App\Models\Author::firstOrCreate(['name' => 'Andrew S. Tanenbaum'], ['biography' => 'Author of Modern Operating Systems and Computer Networks.']);

        $subjAlgo = \App\Models\Subject::firstOrCreate(['name' => 'Algorithms & Data Structures'], ['description' => 'Topics in algorithms, complexity theory, and core data structures.']);
        $subjAI = \App\Models\Subject::firstOrCreate(['name' => 'Artificial Intelligence'], ['description' => 'Machine Learning, Deep Learning, NLP, and Robotics.']);
        $subjDB = \App\Models\Subject::firstOrCreate(['name' => 'Database Systems'], ['description' => 'Relational database designs, SQL, and Distributed databases.']);
        $subjBlock = \App\Models\Subject::firstOrCreate(['name' => 'Blockchain & Cryptography'], ['description' => 'Distributed ledgers, smart contracts, and cryptographic protocols.']);
        $subjSE = \App\Models\Subject::firstOrCreate(['name' => 'Software Engineering'], ['description' => 'Clean architecture, OOP design patterns, and programming methodology.']);
        $subjOS = \App\Models\Subject::firstOrCreate(['name' => 'Operating Systems & Architecture'], ['description' => 'Kernel architecture, memory virtualization, concurrency and processes.']);

        $locCS = \App\Models\Location::firstOrCreate(['shelf' => 'Shelf A', 'rack' => 'Rack 1', 'section' => 'Computer Science']);

        $csBooks = [
            [
                'book_code' => 'BK-1001', 'isbn' => '9780262033848', 'title' => 'Introduction to Algorithms', 'subtitle' => 'Third Edition',
                'author_id' => $authorCormen->id, 'publisher_id' => $pubMIT->id, 'subject_id' => $subjAlgo->id, 'category_id' => $catTextbook->id,
                'edition' => '3rd Edition', 'language' => 'English', 'publication_year' => 2009,
                'description' => 'The bible of algorithms. Covers sorting, search, graphs, dynamic programming, and advanced structures.',
                'keywords' => 'algorithms, data structures, sorting, graphs, trees, search, computer science', 'location_id' => $locCS->id
            ],
            [
                'book_code' => 'BK-1002', 'isbn' => '9780136042594', 'title' => 'Artificial Intelligence: A Modern Approach', 'subtitle' => 'Third Edition',
                'author_id' => $authorRussell->id, 'publisher_id' => $pubPearson->id, 'subject_id' => $subjAI->id, 'category_id' => $catTextbook->id,
                'edition' => '3rd Edition', 'language' => 'English', 'publication_year' => 2010,
                'description' => 'The standard reference for artificial intelligence. Covers agents, search, logic, planning, learning, NLP, and robotics.',
                'keywords' => 'ai, artificial intelligence, machine learning, neural networks, agents, logic, NLP', 'location_id' => $locCS->id
            ],
            [
                'book_code' => 'BK-1003', 'isbn' => '9781491973059', 'title' => 'Designing Data-Intensive Applications', 'subtitle' => 'The Big Ideas Behind Reliable, Scalable, and Maintainable Systems',
                'author_id' => $authorKleppmann->id, 'publisher_id' => $pubOReilly->id, 'subject_id' => $subjDB->id, 'category_id' => $catRef->id,
                'edition' => '1st Edition', 'language' => 'English', 'publication_year' => 2017,
                'description' => 'Comprehensive look at database storage engines, replication, partitioning, transactions, and distributed systems.',
                'keywords' => 'databases, distributed systems, replication, sql, nosql, big data, scalability', 'location_id' => $locCS->id
            ],
            [
                'book_code' => 'BK-1004', 'isbn' => '9781491954386', 'title' => 'Mastering Bitcoin', 'subtitle' => 'Programming the Open Blockchain',
                'author_id' => $authorAntonopoulos->id, 'publisher_id' => $pubOReilly->id, 'subject_id' => $subjBlock->id, 'category_id' => $catRef->id,
                'edition' => '2nd Edition', 'language' => 'English', 'publication_year' => 2017,
                'description' => 'Detailed guide on blockchain, cryptographic keys, bitcoin network mechanics, transactions, and script language.',
                'keywords' => 'blockchain, bitcoin, cryptocurrency, hashing, wallets, consensus, smart contracts', 'location_id' => $locCS->id
            ],
            [
                'book_code' => 'BK-1006', 'isbn' => '9780132350884', 'title' => 'Clean Code', 'subtitle' => 'A Handbook of Agile Software Craftsmanship',
                'author_id' => $authorMartin->id, 'publisher_id' => $pubPrentice->id, 'subject_id' => $subjSE->id, 'category_id' => $catRef->id,
                'edition' => '1st Edition', 'language' => 'English', 'publication_year' => 2008,
                'description' => 'A guide to writing readable, maintainable, and clean code. Covers naming, functions, classes, and refactoring.',
                'keywords' => 'software engineering, programming, clean code, design patterns, refactoring, agile', 'location_id' => $locCS->id
            ],
            [
                'book_code' => 'BK-CS-101', 'isbn' => '9780133591620', 'title' => 'Modern Operating Systems and Systems Architecture', 'subtitle' => 'Processes, Memory Management, File Systems and Security',
                'author_id' => $authorTanenbaum->id, 'publisher_id' => $pubPearson->id, 'subject_id' => $subjOS->id, 'category_id' => $catTextbook->id,
                'edition' => '4th Edition', 'language' => 'English', 'publication_year' => 2015,
                'description' => 'Fundamental concepts of operating systems including processes, threads, deadlocks, memory management, and I/O.',
                'keywords' => 'operating systems, computer architecture, kernel, threads, memory, unix, linux', 'location_id' => $locCS->id
            ]
        ];

        foreach ($csBooks as $bData) {
            $b = \App\Models\Book::firstOrCreate(
                ['book_code' => $bData['book_code']],
                array_merge($bData, [
                    'total_copies' => 3,
                    'available_copies' => 3,
                    'status' => 'available'
                ])
            );

            for ($i = 1; $i <= 3; $i++) {
                \App\Models\BookCopy::firstOrCreate(
                    ['copy_code' => $b->book_code . '-CP' . $i],
                    [
                        'book_id' => $b->id,
                        'status' => 'available'
                    ]
                );
            }
        }
    }

    /**
     * Ensure all program books exist across all faculties.
     */
    public static function ensureAllProgramBooks(): void
    {
        self::ensureComputerScienceBooks();
        self::ensureCivilEngineeringBooks();
        self::ensureAuxiliaryProgramBooks();
    }

    /**
     * Ensure all academic structure (faculties, departments, programs, semesters)
     * and associate books with these academic hierarchies.
     */
    public static function ensureAllAcademicStructure(): void
    {
        // 1. Ensure table columns on books if not present
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('books')) {
                \Illuminate\Support\Facades\Schema::table('books', function (\Illuminate\Database\Schema\Blueprint $table) {
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('books', 'faculty_id')) {
                        $table->foreignId('faculty_id')->nullable()->after('location_id');
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('books', 'department_id')) {
                        $table->foreignId('department_id')->nullable()->after('faculty_id');
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('books', 'program_id')) {
                        $table->foreignId('program_id')->nullable()->after('department_id');
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('books', 'semester_id')) {
                        $table->foreignId('semester_id')->nullable()->after('program_id');
                    }
                });
            }

            if (\Illuminate\Support\Facades\Schema::hasTable('assignments')) {
                \Illuminate\Support\Facades\Schema::table('assignments', function (\Illuminate\Database\Schema\Blueprint $table) {
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('assignments', 'program_id')) {
                        $table->foreignId('program_id')->nullable()->after('course_id');
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('assignments', 'assigned_student_ids')) {
                        $table->json('assigned_student_ids')->nullable()->after('created_by');
                    }
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('assignments', 'questions')) {
                        $table->longText('questions')->nullable()->after('description');
                    }
                });
            }
        } catch (\Throwable $e) {
            // Safe fallback if column check/add fails or is already committed
        }

        // 2. Ensure Faculties
        $facSciTech = AcademicFaculty::firstOrCreate(
            ['name' => 'Science and Technology'],
            ['description' => 'Faculty of Science and Technology']
        );
        $facHealth = AcademicFaculty::firstOrCreate(
            ['name' => 'Health & Medical Sciences'],
            ['description' => 'Faculty of Health, Allied & Medical Sciences']
        );

        // 3. Ensure Departments (STRICTLY ONLY TWO DEPARTMENTS: Engineering and Health)
        $deptEngineering = Department::firstOrCreate(
            ['name' => 'Engineering'],
            ['code' => 'ENG', 'faculty_id' => $facSciTech->id, 'description' => 'Department of Engineering']
        );
        $deptHealth = Department::firstOrCreate(
            ['name' => 'Health'],
            ['code' => 'HLT', 'faculty_id' => $facHealth->id, 'description' => 'Department of Health & Medical Sciences']
        );

        // Consolidate legacy departments into ONLY Engineering and Health
        try {
            $legacyEngineeringIds = Department::whereNotIn('name', ['Engineering', 'Health'])->where(function($q) {
                $q->where('name', 'not like', '%Health%')->where('name', 'not like', '%Pharm%');
            })->pluck('id');

            $legacyHealthIds = Department::whereNotIn('name', ['Engineering', 'Health'])->where(function($q) {
                $q->where('name', 'like', '%Health%')->orWhere('name', 'like', '%Pharm%');
            })->pluck('id');

            if ($legacyEngineeringIds->isNotEmpty()) {
                Program::whereIn('department_id', $legacyEngineeringIds)->update(['department_id' => $deptEngineering->id]);
                if (\Illuminate\Support\Facades\Schema::hasColumn('books', 'department_id')) {
                    Book::whereIn('department_id', $legacyEngineeringIds)->update(['department_id' => $deptEngineering->id]);
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('assignments', 'department_id')) {
                    Assignment::whereIn('department_id', $legacyEngineeringIds)->update(['department_id' => $deptEngineering->id]);
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('learning_resources', 'department_id')) {
                    LearningResource::whereIn('department_id', $legacyEngineeringIds)->update(['department_id' => $deptEngineering->id]);
                }
                Department::whereIn('id', $legacyEngineeringIds)->delete();
            }

            if ($legacyHealthIds->isNotEmpty()) {
                Program::whereIn('department_id', $legacyHealthIds)->update(['department_id' => $deptHealth->id]);
                if (\Illuminate\Support\Facades\Schema::hasColumn('books', 'department_id')) {
                    Book::whereIn('department_id', $legacyHealthIds)->update(['department_id' => $deptHealth->id]);
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('assignments', 'department_id')) {
                    Assignment::whereIn('department_id', $legacyHealthIds)->update(['department_id' => $deptHealth->id]);
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('learning_resources', 'department_id')) {
                    LearningResource::whereIn('department_id', $legacyHealthIds)->update(['department_id' => $deptHealth->id]);
                }
                Department::whereIn('id', $legacyHealthIds)->delete();
            }

            // Remove any other lingering departments
            $otherDepts = Department::whereNotIn('id', [$deptEngineering->id, $deptHealth->id])->get();
            foreach ($otherDepts as $other) {
                $targetId = (str_contains(strtolower($other->name), 'health') || str_contains(strtolower($other->name), 'pharm')) ? $deptHealth->id : $deptEngineering->id;
                Program::where('department_id', $other->id)->update(['department_id' => $targetId]);
                if (\Illuminate\Support\Facades\Schema::hasColumn('books', 'department_id')) {
                    Book::where('department_id', $other->id)->update(['department_id' => $targetId]);
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('assignments', 'department_id')) {
                    Assignment::where('department_id', $other->id)->update(['department_id' => $targetId]);
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('learning_resources', 'department_id')) {
                    LearningResource::where('department_id', $other->id)->update(['department_id' => $targetId]);
                }
                $other->delete();
            }
        } catch (\Throwable $e) {
            // Ignore during intermediate migration
        }

        // 4. Ensure Programs (linked to either Engineering or Health)
        $progDCE = Program::firstOrCreate(
            ['code' => 'DCE'],
            ['department_id' => $deptEngineering->id, 'name' => 'Diploma in Civil Engineering', 'duration_years' => 3]
        );
        $progDME = Program::firstOrCreate(
            ['code' => 'DME'],
            ['department_id' => $deptEngineering->id, 'name' => 'Diploma in Mechanical Engineering', 'duration_years' => 3]
        );
        $progDEE = Program::firstOrCreate(
            ['code' => 'DEE'],
            ['department_id' => $deptEngineering->id, 'name' => 'Diploma in Electrical Engineering', 'duration_years' => 3]
        );
        $progDEX = Program::firstOrCreate(
            ['code' => 'DEX'],
            ['department_id' => $deptEngineering->id, 'name' => 'Diploma in Electronics Engineering', 'duration_years' => 3]
        );

        $progPDEE = Program::where('name', 'Pre Diploma in Electrical Engineering')->first()
            ?? Program::firstOrCreate(
                ['code' => 'PDEE'],
                ['department_id' => $deptEngineering->id, 'name' => 'Pre Diploma in Electrical Engineering', 'duration_years' => 2]
            );
        if ($progPDEE->department_id !== $deptEngineering->id) {
            $progPDEE->update(['department_id' => $deptEngineering->id]);
        }

        $progPDEX = Program::where('name', 'Pre Diploma in Electronics Engineering')->first()
            ?? Program::firstOrCreate(
                ['code' => 'PDEX'],
                ['department_id' => $deptEngineering->id, 'name' => 'Pre Diploma in Electronics Engineering', 'duration_years' => 2]
            );
        if ($progPDEX->department_id !== $deptEngineering->id) {
            $progPDEX->update(['department_id' => $deptEngineering->id]);
        }

        $progPDME = Program::where('name', 'Pre Diploma in Mechanical Engineering')->first()
            ?? Program::firstOrCreate(
                ['code' => 'PDME'],
                ['department_id' => $deptEngineering->id, 'name' => 'Pre Diploma in Mechanical Engineering', 'duration_years' => 2]
            );
        if ($progPDME->department_id !== $deptEngineering->id) {
            $progPDME->update(['department_id' => $deptEngineering->id]);
        }

        $progPDRAC = Program::where('name', 'Pre Diploma in Refrigeration & Air-Conditioning Engineering')->first()
            ?? Program::where('name', 'Pre Diploma In Refrigeration & Air-Conditioning Engineering')->first()
            ?? Program::firstOrCreate(
                ['code' => 'PDRAC'],
                ['department_id' => $deptEngineering->id, 'name' => 'Pre Diploma in Refrigeration & Air-Conditioning Engineering', 'duration_years' => 2]
            );
        if ($progPDRAC->department_id !== $deptEngineering->id) {
            $progPDRAC->update(['department_id' => $deptEngineering->id]);
        }

        $progPDCASM = Program::where('name', 'Pre-Diploma in Computer Application & Secretarial Management')->first()
            ?? Program::where('code', 'PDCASM')->first()
            ?? Program::firstOrCreate(
                ['code' => 'PDCASM'],
                ['department_id' => $deptEngineering->id, 'name' => 'Pre-Diploma in Computer Application & Secretarial Management', 'duration_years' => 2]
            );
        if ($progPDCASM->department_id !== $deptEngineering->id) {
            $progPDCASM->update(['department_id' => $deptEngineering->id]);
        }

        // Clean up legacy typo program if present
        Program::withTrashed()
            ->where('code', 'PDCSM')
            ->orWhere('name', 'Pre-Diploma in Compuer Application & Secretarial Management')
            ->forceDelete();

        // Update/create Pharmacy and Radiology for Health
        $progPharm = Program::where('department_id', $deptHealth->id)
            ->where(function($q) {
                $q->where('name', 'Diploma in Pharmacy')
                  ->orWhere('name', 'like', '%pharm%')
                  ->orWhere('code', 'DPHARM')
                  ->orWhere('code', 'PHARM');
            })->first();
        if ($progPharm) {
            $progPharm->update(['name' => 'Diploma in Pharmacy', 'code' => 'DPHARM']);
        } else {
            $progPharm = Program::firstOrCreate(
                ['code' => 'DPHARM'],
                ['department_id' => $deptHealth->id, 'name' => 'Diploma in Pharmacy', 'duration_years' => 3]
            );
        }

        $progRadio = Program::where('department_id', $deptHealth->id)
            ->where(function($q) {
                $q->where('name', 'Diploma in Diagnostic Radiography (X-RAy)')
                  ->orWhere('name', 'like', '%radio%')
                  ->orWhere('name', 'like', '%x-ray%')
                  ->orWhere('name', 'like', '%xray%')
                  ->orWhere('code', 'DXRAY')
                  ->orWhere('code', 'RADIO');
            })->first();
        if ($progRadio) {
            $progRadio->update(['name' => 'Diploma in Diagnostic Radiography (X-RAy)', 'code' => 'DXRAY']);
        } else {
            $progRadio = Program::firstOrCreate(
                ['code' => 'DXRAY'],
                ['department_id' => $deptHealth->id, 'name' => 'Diploma in Diagnostic Radiography (X-RAy)', 'duration_years' => 3]
            );
        }

        // Consolidate legacy programs to strictly the specified programs:
        try {
            $allowedProgIds = [
                $progDCE->id, $progDME->id, $progDEE->id, $progDEX->id,
                $progPDEE->id, $progPDEX->id, $progPDME->id, $progPDRAC->id,
                $progPDCASM->id,
                $progPharm->id, $progRadio->id
            ];
            $preDiplomaProgIds = Program::where('name', 'like', '%Pre%Diploma%')->pluck('id')->toArray();
            $allowedProgIds = array_values(array_unique(array_merge($allowedProgIds, $preDiplomaProgIds)));
            $legacyProgs = Program::whereNotIn('id', $allowedProgIds)->get();
            foreach ($legacyProgs as $lp) {
                $targetProgId = $progDCE->id;
                $lpName = strtolower($lp->name);
                if (str_contains($lpName, 'mech') || str_contains($lpName, 'auto')) {
                    $targetProgId = $progDME->id;
                } elseif (str_contains($lpName, 'electronics') || str_contains($lpName, 'electronic')) {
                    $targetProgId = $progDEX->id;
                } elseif (str_contains($lpName, 'electr')) {
                    $targetProgId = $progDEE->id;
                } elseif (str_contains($lpName, 'pharm')) {
                    $targetProgId = $progPharm->id;
                } elseif (str_contains($lpName, 'radio')) {
                    $targetProgId = $progRadio->id;
                }

                \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
                if (\Illuminate\Support\Facades\Schema::hasColumn('books', 'program_id')) {
                    \App\Models\Book::where('program_id', $lp->id)->update(['program_id' => $targetProgId]);
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('courses', 'program_id')) {
                    \App\Models\Course::where('program_id', $lp->id)->update(['program_id' => $targetProgId]);
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('students', 'program_id')) {
                    \App\Models\Student::where('program_id', $lp->id)->update(['program_id' => $targetProgId]);
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('learning_resources', 'program_id')) {
                    \App\Models\LearningResource::where('program_id', $lp->id)->update(['program_id' => $targetProgId]);
                }
                $lp->forceDelete();
                \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            }

            // Ensure all courses have correct program_id based on standard code prefix
            Course::where('code', 'like', 'CE-%')->update(['program_id' => $progDCE->id]);
            Course::where('code', 'like', 'ME-%')->update(['program_id' => $progDME->id]);
            Course::where('code', 'like', 'EE-%')->update(['program_id' => $progDEE->id]);
            Course::where('code', 'like', 'EX-%')->update(['program_id' => $progDEX->id]);
            Course::where('code', 'like', 'PH-%')->update(['program_id' => $progPharm->id]);
            Course::where('code', 'like', 'RAD-%')->update(['program_id' => $progRadio->id]);

            // Sync all assignments to match their course program_id and semester_id
            foreach (Assignment::with('course')->get() as $assign) {
                if ($assign->course) {
                    $c = $assign->course;
                    $assign->update([
                        'program_id' => $c->program_id,
                        'semester_id' => $c->semester_id,
                        'department_id' => $c->program?->department_id,
                    ]);
                }
            }

            // Remove legacy dummy assignments attached to non-standard course codes
            Assignment::whereHas('course', function($c) {
                $c->where('code', 'like', 'BA-%')
                  ->orWhere('code', 'like', 'LS-%')
                  ->orWhere('code', 'like', 'NE-%')
                  ->orWhere('code', 'like', 'CSC%')
                  ->orWhere('code', 'like', 'AI-%')
                  ->orWhere('code', 'like', 'SE-%')
                  ->orWhere('code', 'like', 'IT-%')
                  ->orWhere('code', 'like', 'CS-%');
            })->delete();
        } catch (\Throwable $e) {}

        // Keep auxiliary references for backward compatibility
        $progPDCE = $progDCE;
        $progDCSE = $progDCE;
        $progBSCIT = $progDCE;
        $progDAE = $progDME;
        $progDPHARM = $progPharm;

        // 5. Clean up duplicate semesters in DB and ensure standard Semesters 1 to 6
        try {
            $existingSemesters = Semester::withTrashed()->orderBy('id')->get();
            $seenSemNumbers = [];
            foreach ($existingSemesters as $sem) {
                preg_match('/\d+/', $sem->name, $matches);
                $semNum = !empty($matches[0]) ? (int)$matches[0] : (int)$sem->order_index;
                if ($semNum < 1 || $semNum > 8) {
                    $words = [
                        'first' => 1, 'second' => 2, 'third' => 3, 'fourth' => 4,
                        'fifth' => 5, 'sixth' => 6, 'seventh' => 7, 'eighth' => 8
                    ];
                    $lower = strtolower($sem->name);
                    foreach ($words as $w => $num) {
                        if (str_contains($lower, $w)) {
                            $semNum = $num;
                            break;
                        }
                    }
                }

                // Delete 7th and 8th semester completely
                if ($semNum >= 7) {
                    \App\Models\Course::where('semester_id', $sem->id)->update(['semester_id' => null]);
                    \App\Models\LearningResource::where('semester_id', $sem->id)->update(['semester_id' => null]);
                    \App\Models\Book::where('semester_id', $sem->id)->update(['semester_id' => null]);
                    $sem->forceDelete();
                    continue;
                }

                if ($semNum >= 1 && $semNum <= 6) {
                    if (!isset($seenSemNumbers[$semNum])) {
                        if ($sem->trashed()) {
                            $sem->restore();
                        }
                        $seenSemNumbers[$semNum] = $sem->id;
                        $ordNames = [
                            1 => '1st Semester', 2 => '2nd Semester', 3 => '3rd Semester',
                            4 => '4th Semester', 5 => '5th Semester', 6 => '6th Semester'
                        ];
                        $sem->update([
                            'name' => $ordNames[$semNum] ?? $sem->name,
                            'order_index' => $semNum
                        ]);
                    } else {
                        // Re-point courses, learning resources, and books to canonical semester
                        $canonicalId = $seenSemNumbers[$semNum];
                        \App\Models\Course::where('semester_id', $sem->id)->update(['semester_id' => $canonicalId]);
                        \App\Models\LearningResource::where('semester_id', $sem->id)->update(['semester_id' => $canonicalId]);
                        \App\Models\Book::where('semester_id', $sem->id)->update(['semester_id' => $canonicalId]);
                        $sem->forceDelete();
                    }
                }
            }

            // Also delete any semester with name matching 7th or 8th or order_index >= 7
            Semester::withTrashed()
                ->where('order_index', '>=', 7)
                ->orWhere('name', 'like', '%7th%')
                ->orWhere('name', 'like', '%8th%')
                ->orWhere('name', 'like', '%seven%')
                ->orWhere('name', 'like', '%eight%')
                ->forceDelete();
        } catch (\Throwable $e) {
            // Ignore error during cleanup
        }

        $semesters = [];
        $semesterNames = [
            1 => '1st Semester',
            2 => '2nd Semester',
            3 => '3rd Semester',
            4 => '4th Semester',
            5 => '5th Semester',
            6 => '6th Semester',
        ];
        foreach ($semesterNames as $idx => $sName) {
            $semesters[$idx] = Semester::firstOrCreate(
                ['order_index' => $idx],
                ['name' => $sName]
            );
            if ($semesters[$idx]->name !== $sName) {
                $semesters[$idx]->update(['name' => $sName]);
            }
        }

        // 6. Ensure all curriculum courses exist for programs across semesters
        self::ensureAllCurriculumCourses($progDCE, $progDME, $progDEE, $progPharm, $progRadio, $semesters, $progDEX);

        // 7. Ensure Civil Engineering assignments & questions exist
        self::ensureCivilEngineeringProgram();

        // 8. Ensure all catalog books are created
        self::ensureAllProgramBooks();

        // 8. Map books to their respective academic program and semester
        $bookMappings = [
            // Civil Engineering (CE / DCE)
            'BK-CE-101' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCE->id, 'sem' => $semesters[1]->id],
            'BK-CE-102' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCE->id, 'sem' => $semesters[1]->id],
            'BK-CE-103' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCE->id, 'sem' => $semesters[2]->id],
            'BK-CE-201' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCE->id, 'sem' => $semesters[2]->id],
            'BK-CE-202' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCE->id, 'sem' => $semesters[3]->id],
            'BK-CE-301' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCE->id, 'sem' => $semesters[3]->id],
            'BK-CE-302' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCE->id, 'sem' => $semesters[4]->id],
            'BK-CE-401' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCE->id, 'sem' => $semesters[4]->id],
            'BK-CE-402' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCE->id, 'sem' => $semesters[4]->id],
            'BK-CE-501' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCE->id, 'sem' => $semesters[5]->id],
            'BK-CE-502' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCE->id, 'sem' => $semesters[5]->id],
            'BK-CE-601' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCE->id, 'sem' => $semesters[6]->id],
            'BK-CE-602' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCE->id, 'sem' => $semesters[6]->id],

            // Computer Science & Engineering (CSE / DCSE)
            'BK-CS-101' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCSE->id, 'sem' => $semesters[1]->id],
            'BK-1001'   => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCSE->id, 'sem' => $semesters[2]->id],
            'BK-1006'   => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCSE->id, 'sem' => $semesters[3]->id],
            'BK-1003'   => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCSE->id, 'sem' => $semesters[4]->id],
            'BK-1002'   => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCSE->id, 'sem' => $semesters[5]->id],
            'BK-1004'   => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDCSE->id, 'sem' => $semesters[6]->id],

            // Electrical Engineering (EE / DEE)
            'BK-EE-101' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDEE->id, 'sem' => $semesters[1]->id],
            'BK-EE-102' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDEE->id, 'sem' => $semesters[3]->id],

            // Electronics Engineering (EX / DEX)
            'BK-EX-101' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDEX->id, 'sem' => $semesters[2]->id],
            'BK-EX-102' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDEX->id, 'sem' => $semesters[3]->id],
            'BK-EX-103' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDEX->id, 'sem' => $semesters[4]->id],

            // Mechanical Engineering (ME / DME)
            'BK-ME-101' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDME->id, 'sem' => $semesters[2]->id],
            'BK-ME-102' => ['fac' => $facSciTech->id, 'dept' => $deptEngineering->id, 'prog' => $progDME->id, 'sem' => $semesters[4]->id],

            // Pharmacy & Health Sciences (PHARM / DPHARM)
            'BK-PH-102' => ['fac' => $facHealth->id, 'dept' => $deptHealth->id, 'prog' => $progPharm->id, 'sem' => $semesters[1]->id],
            'BK-PH-101' => ['fac' => $facHealth->id, 'dept' => $deptHealth->id, 'prog' => $progPharm->id, 'sem' => $semesters[2]->id],

            // Radiology & Medical Imaging
            'BK-RAD-101' => ['fac' => $facHealth->id, 'dept' => $deptHealth->id, 'prog' => $progRadio->id, 'sem' => $semesters[1]->id],
            'BK-RAD-102' => ['fac' => $facHealth->id, 'dept' => $deptHealth->id, 'prog' => $progRadio->id, 'sem' => $semesters[2]->id],
            'BK-RAD-103' => ['fac' => $facHealth->id, 'dept' => $deptHealth->id, 'prog' => $progRadio->id, 'sem' => $semesters[3]->id],
        ];

        try {
            foreach ($bookMappings as $code => $map) {
                Book::where('book_code', $code)
                    ->where(function($q) {
                        $q->whereNull('faculty_id')
                          ->orWhereNull('department_id')
                          ->orWhereNull('program_id')
                          ->orWhereNull('semester_id');
                    })
                    ->update([
                        'faculty_id' => $map['fac'],
                        'department_id' => $map['dept'],
                        'program_id' => $map['prog'],
                        'semester_id' => $map['sem'],
                    ]);
            }

            // Also synchronize any books to ensure correct department and semester
            $allCatalogBooks = Book::all();
            foreach ($allCatalogBooks as $unm) {
                $code = strtoupper($unm->book_code ?? '');
                $sec = strtolower($unm->location?->section ?? '');
                $title = strtolower($unm->title ?? '');
                $subj = strtolower($unm->subject?->name ?? '');

                if (str_starts_with($code, 'BK-EX-') || str_contains($sec, 'electronic') || str_contains($title, 'electronic') || str_contains($title, 'microelectronic') || str_contains($subj, 'electronic') || str_contains($subj, 'semiconductor') || in_array($code, ['BK-VAFXMQ', 'BK-HG5FFK', 'BK-8GHPAG', 'BK-08A420'])) {
                    $targetSemId = str_contains($title, 'microelectronic') ? $semesters[4]->id : (str_contains($title, 'digital') ? $semesters[3]->id : (str_contains($title, 'basic') ? $semesters[1]->id : $semesters[2]->id));
                    $unm->update([
                        'faculty_id' => $facSciTech->id,
                        'department_id' => $deptEngineering->id,
                        'program_id' => $progDEX->id,
                        'semester_id' => $unm->semester_id ?: $targetSemId,
                    ]);
                } elseif (str_starts_with($code, 'BK-CE-') || str_contains($sec, 'civil') || str_contains($title, 'civil') || str_contains($title, 'surveying') || str_contains($title, 'structural') || str_contains($title, 'geotechnical') || str_contains($title, 'mechanics of materials') || str_contains($subj, 'structural') || str_contains($subj, 'geotechnical')) {
                    $targetSemId = str_contains($title, 'geotechnical') ? $semesters[4]->id : (str_contains($title, 'structural') ? $semesters[3]->id : (str_contains($title, 'mechanics') ? $semesters[2]->id : $semesters[1]->id));
                    $unm->update([
                        'faculty_id' => $facSciTech->id,
                        'department_id' => $deptEngineering->id,
                        'program_id' => $progDCE->id,
                        'semester_id' => $targetSemId,
                    ]);
                } elseif (str_starts_with($code, 'BK-EE-') || str_contains($sec, 'electrical') || str_contains($title, 'electrical') || str_contains($subj, 'electrical')) {
                    $unm->update([
                        'faculty_id' => $facSciTech->id,
                        'department_id' => $deptEngineering->id,
                        'program_id' => $progDEE->id,
                        'semester_id' => $semesters[1]->id,
                    ]);
                } elseif (str_starts_with($code, 'BK-ME-') || str_contains($sec, 'mechanical') || str_contains($title, 'mechanical') || str_contains($title, 'thermodynamics') || str_contains($subj, 'thermodynamics')) {
                    $unm->update([
                        'faculty_id' => $facSciTech->id,
                        'department_id' => $deptEngineering->id,
                        'program_id' => $progDME->id,
                        'semester_id' => $semesters[2]->id,
                    ]);
                } elseif (str_starts_with($code, 'BK-RAD-') || str_contains($sec, 'radiology') || str_contains($sec, 'radiography') || str_contains($title, 'radiography') || str_contains($title, 'radiology') || str_contains($subj, 'radiology')) {
                    $targetSemId = str_contains($title, 'textbook') ? $semesters[3]->id : (str_contains($title, 'physics') ? $semesters[2]->id : $semesters[1]->id);
                    $unm->update([
                        'faculty_id' => $facHealth->id,
                        'department_id' => $deptHealth->id,
                        'program_id' => $progRadio->id,
                        'semester_id' => $targetSemId,
                    ]);
                } elseif (str_starts_with($code, 'BK-PH-') || str_contains($sec, 'pharmacy') || str_contains($title, 'pharmacology') || str_contains($title, 'pharmaceutics') || str_contains($subj, 'pharmacology')) {
                    $unm->update([
                        'faculty_id' => $facHealth->id,
                        'department_id' => $deptHealth->id,
                        'program_id' => $progPharm->id,
                        'semester_id' => (str_contains($title, 'pharmacology') ? $semesters[2]->id : $semesters[1]->id),
                    ]);
                } elseif ($unm->program_id && \App\Models\Program::where('id', $unm->program_id)->where('id', '!=', $progDCE->id)->exists()) {
                    // Retain previously assigned valid program (e.g. assigned manually or via create/edit)
                    $progRecord = \App\Models\Program::find($unm->program_id);
                    $unm->update([
                        'faculty_id' => $progRecord->department?->faculty_id ?: $facSciTech->id,
                        'department_id' => $progRecord->department_id ?: $deptEngineering->id,
                    ]);
                } else {
                    $unm->update([
                        'faculty_id' => $facSciTech->id,
                        'department_id' => $deptEngineering->id,
                        'program_id' => $progDCE->id,
                        'semester_id' => $unm->semester_id ?: $semesters[1]->id,
                    ]);
                }
            }

            // 9. Ensure realistic learning resources, assignments, and student enrollments exist in DB tables
            self::ensureAllCourseLmsData();
        } catch (\Throwable $e) {
            // Ignore if columns are missing during initial bootstrap
        }
    }

    /**
     * Ensure representative learning resources, assignments, and student enrollments
     * exist in the database tables for each course across all academic programs.
     */
    public static function ensureAllCourseLmsData(): void
    {
        try {
            $adminUser = User::whereHas('roles', fn($r) => $r->where('name', 'admin'))->first()
                ?? User::first();
            $facultyId = $adminUser?->id ?? 1;

            // 1. Ensure students exist in students table across all programs and semesters
            $programs = Program::with('department')->get();
            $semesters = Semester::where('order_index', '<=', 6)->orderBy('order_index')->get();

            $cohorts = [
                'civil' => [
                    1 => [
                        ['id' => 'STU-CE-101', 'name' => 'Bikash Thapa', 'email' => 'bikash.ce@student.edu'],
                        ['id' => 'STU-CE-102', 'name' => 'Aayush Adhikari', 'email' => 'aayush.ce@student.edu'],
                        ['id' => 'STU-CE-103', 'name' => 'Kritika Sharma', 'email' => 'kritika.ce@student.edu'],
                        ['id' => 'STU-CE-104', 'name' => 'Suman Gurung', 'email' => 'suman.ce@student.edu'],
                    ],
                    2 => [
                        ['id' => 'STU-CE-201', 'name' => 'Niraj KC', 'email' => 'niraj.ce@student.edu'],
                        ['id' => 'STU-CE-202', 'name' => 'Pooja Shrestha', 'email' => 'pooja.ce@student.edu'],
                        ['id' => 'STU-CE-203', 'name' => 'Bibek Tamang', 'email' => 'bibek.ce@student.edu'],
                    ],
                    3 => [
                        ['id' => 'STU-CE-301', 'name' => 'Barsha Chaudhary', 'email' => 'barshachaudhary707@gmail.com'],
                        ['id' => 'STU-CE-302', 'name' => 'Roshan Karki', 'email' => 'roshan.ce@student.edu'],
                        ['id' => 'STU-CE-303', 'name' => 'Sandesh Giri', 'email' => 'sandesh.ce@student.edu'],
                    ],
                    4 => [
                        ['id' => 'STU-CE-401', 'name' => 'Sunita Rai', 'email' => 'sunita.ce@student.edu'],
                        ['id' => 'STU-CE-402', 'name' => 'Dipendra Yadav', 'email' => 'dipendra.ce@student.edu'],
                    ],
                    5 => [
                        ['id' => 'STU-CE-501', 'name' => 'Manish Poudel', 'email' => 'manish.ce@student.edu'],
                        ['id' => 'STU-CE-502', 'name' => 'Sushila Magar', 'email' => 'sushila.ce@student.edu'],
                    ],
                    6 => [
                        ['id' => 'STU-CE-601', 'name' => 'Prabesh Neupane', 'email' => 'prabesh.ce@student.edu'],
                        ['id' => 'STU-CE-602', 'name' => 'Alisha Maharjan', 'email' => 'alisha.ce@student.edu'],
                    ],
                ],
                'electr' => [
                    1 => [
                        ['id' => 'STU-EE-101', 'name' => 'Aayush Shrestha', 'email' => 'aayush.ee@student.edu'],
                        ['id' => 'STU-EE-102', 'name' => 'Sunil Adhikari', 'email' => 'sunil.ee@student.edu'],
                        ['id' => 'STU-EE-103', 'name' => 'Pooja Thapa', 'email' => 'pooja.ee@student.edu'],
                        ['id' => 'STU-EE-104', 'name' => 'Bikash Gurung', 'email' => 'bikash.ee@student.edu'],
                    ],
                    2 => [
                        ['id' => 'STU-EE-201', 'name' => 'Kiran Sharma', 'email' => 'kiran.ee@student.edu'],
                        ['id' => 'STU-EE-202', 'name' => 'Manish KC', 'email' => 'manish.ee@student.edu'],
                        ['id' => 'STU-EE-203', 'name' => 'Sweta Pandey', 'email' => 'sweta.ee@student.edu'],
                    ],
                    3 => [
                        ['id' => 'STU-EE-301', 'name' => 'Deepa Pokharel', 'email' => 'deepa@library.com'],
                        ['id' => 'STU-EE-302', 'name' => 'Rohan Regmi', 'email' => 'rohan.ee@student.edu'],
                        ['id' => 'STU-EE-303', 'name' => 'Sushma Karki', 'email' => 'sushma.ee@student.edu'],
                    ],
                    4 => [
                        ['id' => 'STU-EE-401', 'name' => 'Nabin Bogati', 'email' => 'nabin.ee@student.edu'],
                        ['id' => 'STU-EE-402', 'name' => 'Anjana Giri', 'email' => 'anjana.ee@student.edu'],
                        ['id' => 'STU-EE-403', 'name' => 'Pravin Yadav', 'email' => 'pravin.ee@student.edu'],
                    ],
                    5 => [
                        ['id' => 'STU-EE-501', 'name' => 'Dipesh Tamang', 'email' => 'dipesh.ee@student.edu'],
                        ['id' => 'STU-EE-502', 'name' => 'Prakash Neupane', 'email' => 'prakash.ee@student.edu'],
                    ],
                    6 => [
                        ['id' => 'STU-EE-601', 'name' => 'Suman Maharjan', 'email' => 'suman.ee@student.edu'],
                        ['id' => 'STU-EE-602', 'name' => 'Gita Bhattarai', 'email' => 'gita.ee@student.edu'],
                        ['id' => 'STU-EE-603', 'name' => 'Saroj Poudel', 'email' => 'saroj.ee@student.edu'],
                    ],
                ],
                'mech' => [
                    1 => [
                        ['id' => 'STU-ME-101', 'name' => 'Rama Chaudhary', 'email' => 'ram@library.com'],
                        ['id' => 'STU-ME-102', 'name' => 'Suraj Shrestha', 'email' => 'suraj.me@student.edu'],
                        ['id' => 'STU-ME-103', 'name' => 'Kamal Thapa', 'email' => 'kamal.me@student.edu'],
                    ],
                    2 => [
                        ['id' => 'STU-ME-201', 'name' => 'Ashok Magar', 'email' => 'ashok.me@student.edu'],
                        ['id' => 'STU-ME-202', 'name' => 'Binod Gurung', 'email' => 'binod.me@student.edu'],
                    ],
                    3 => [
                        ['id' => 'STU-ME-301', 'name' => 'Dinesh Karki', 'email' => 'dinesh.me@student.edu'],
                        ['id' => 'STU-ME-302', 'name' => 'Milan Sharma', 'email' => 'milan.me@student.edu'],
                    ],
                    4 => [
                        ['id' => 'STU-ME-401', 'name' => 'Bhesh Bahadur Chaudhary', 'email' => 'bhesh.me@student.edu'],
                        ['id' => 'STU-ME-402', 'name' => 'Santosh Yadav', 'email' => 'santosh.me@student.edu'],
                    ],
                    5 => [
                        ['id' => 'STU-ME-501', 'name' => 'Ganesh Giri', 'email' => 'ganesh.me@student.edu'],
                        ['id' => 'STU-ME-502', 'name' => 'Kishor Tamang', 'email' => 'kishor.me@student.edu'],
                    ],
                    6 => [
                        ['id' => 'STU-ME-601', 'name' => 'Subash Rai', 'email' => 'subash.me@student.edu'],
                        ['id' => 'STU-ME-602', 'name' => 'Prabhat Poudel', 'email' => 'prabhat.me@student.edu'],
                    ],
                ],
                'pharm' => [
                    1 => [
                        ['id' => 'STU-PH-101', 'name' => 'Aarati Sharma', 'email' => 'aarati.ph@student.edu'],
                        ['id' => 'STU-PH-102', 'name' => 'Ramesh KC', 'email' => 'ramesh.ph@student.edu'],
                        ['id' => 'STU-PH-103', 'name' => 'Manita Thapa', 'email' => 'manita.ph@student.edu'],
                    ],
                    2 => [
                        ['id' => 'STU-PH-201', 'name' => 'Pramod Giri', 'email' => 'pramod.ph@student.edu'],
                        ['id' => 'STU-PH-202', 'name' => 'Sabina Shrestha', 'email' => 'sabina.ph@student.edu'],
                    ],
                    3 => [
                        ['id' => 'STU-PH-301', 'name' => 'Kabita Poudel', 'email' => 'kabita.ph@student.edu'],
                        ['id' => 'STU-PH-302', 'name' => 'Roshan Adhikari', 'email' => 'roshan.ph@student.edu'],
                    ],
                ],
                'radio' => [
                    1 => [
                        ['id' => 'STU-RAD-101', 'name' => 'Suman Tamang', 'email' => 'suman.rad@student.edu'],
                        ['id' => 'STU-RAD-102', 'name' => 'Nirmala Gurung', 'email' => 'nirmala.rad@student.edu'],
                        ['id' => 'STU-RAD-103', 'name' => 'Dipak Sharma', 'email' => 'dipak.rad@student.edu'],
                    ],
                    2 => [
                        ['id' => 'STU-RAD-201', 'name' => 'Anup KC', 'email' => 'anup.rad@student.edu'],
                        ['id' => 'STU-RAD-202', 'name' => 'Rekha Magar', 'email' => 'rekha.rad@student.edu'],
                    ],
                    3 => [
                        ['id' => 'STU-RAD-301', 'name' => 'Sunil Maharjan', 'email' => 'sunil.rad@student.edu'],
                        ['id' => 'STU-RAD-302', 'name' => 'Pooja Karki', 'email' => 'pooja.rad@student.edu'],
                    ],
                ],
            ];

            foreach ($cohorts as $progKey => $semData) {
                $targetProg = $programs->first(function($p) use ($progKey) {
                    $low = strtolower($p->name);
                    return str_contains($low, $progKey);
                });
                if (!$targetProg) continue;

                $facultyName = str_contains($progKey, 'pharm') || str_contains($progKey, 'radio')
                    ? 'Health'
                    : 'Science and Technology';

                foreach ($semData as $semOrder => $stuList) {
                    $semModel = $semesters->firstWhere('order_index', $semOrder) ?? Semester::where('order_index', $semOrder)->first();
                    $semName = $semModel ? $semModel->name : "{$semOrder}th Semester";

                    foreach ($stuList as $st) {
                        $existingStudent = Student::where('email', $st['email'])->first()
                            ?? Student::where('student_id', $st['id'])->first();

                        if ($existingStudent) {
                            $existingStudent->update([
                                'department' => $targetProg->name,
                                'faculty' => $facultyName,
                                'semester' => $semName,
                                'status' => 'active',
                            ]);
                        } else {
                            $user = User::firstOrCreate(
                                ['email' => $st['email']],
                                [
                                    'name' => $st['name'],
                                    'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                                    'approval_status' => 'approved',
                                    'is_active' => true,
                                ]
                            );

                            Student::create([
                                'user_id' => $user->id,
                                'student_id' => $st['id'],
                                'name' => $st['name'],
                                'department' => $targetProg->name,
                                'faculty' => $facultyName,
                                'semester' => $semName,
                                'email' => $st['email'],
                                'status' => 'active',
                            ]);
                        }
                    }
                }
            }

        } catch (\Throwable $e) {
            // Ignore during intermediate transitions
        }
    }

    /**
     * Filter books query based on academic criteria: faculty, department, program, semester.
     */
    public static function filterBooksByAcademicCriteria($query, $faculty = null, $department = null, $program = null, $semester = null)
    {
        // 1. Filter by Faculty
        if (!empty($faculty) && $faculty !== 'all') {
            $query->where(function($q) use ($faculty) {
                if (is_numeric($faculty)) {
                    $q->where('faculty_id', $faculty)
                      ->orWhereHas('academicFaculty', fn($f) => $f->where('id', $faculty))
                      ->orWhereHas('department', fn($d) => $d->where('faculty_id', $faculty));
                } else {
                    $q->whereHas('academicFaculty', fn($f) => $f->where('name', $faculty))
                      ->orWhereHas('department.academicFaculty', fn($f) => $f->where('name', $faculty));
                }
            });
        }

        // 2. Filter by Department (Strictly Engineering and Health)
        if (!empty($department) && $department !== 'all') {
            $query->where(function($q) use ($department) {
                if (is_numeric($department)) {
                    $deptModel = \App\Models\Department::find($department);
                    $deptName = $deptModel ? strtolower($deptModel->name) : '';
                    if (str_contains($deptName, 'health')) {
                        $q->where('department_id', $department)
                          ->orWhereHas('department', fn($d) => $d->where('name', 'like', '%health%'))
                          ->orWhere('book_code', 'like', 'BK-PH-%')
                          ->orWhere('book_code', 'like', 'BK-RAD-%')
                          ->orWhereHas('location', fn($l) => $l->where('section', 'like', '%pharmacy%')->orWhere('section', 'like', '%radiology%')->orWhere('section', 'like', '%health%'));
                    } else {
                        $healthId = \App\Models\Department::where('name', 'Health')->value('id');
                        $q->where('department_id', $department)
                          ->orWhereHas('department', fn($d) => $d->where('name', 'Engineering'))
                          ->orWhere(function($subQ) use ($healthId) {
                              $subQ->where('book_code', 'not like', 'BK-PH-%')
                                   ->where('book_code', 'not like', 'BK-RAD-%');
                              if ($healthId) {
                                  $subQ->where(function($inQ) use ($healthId) {
                                      $inQ->whereNull('department_id')->orWhere('department_id', '!=', $healthId);
                                  });
                              }
                          });
                    }
                } else {
                    $deptLower = strtolower($department);
                    if (str_contains($deptLower, 'health')) {
                        $q->whereHas('department', fn($d) => $d->where('name', 'Health'))
                          ->orWhere('book_code', 'like', 'BK-PH-%')
                          ->orWhere('book_code', 'like', 'BK-RAD-%')
                          ->orWhere('keywords', 'like', '%pharmacy%')
                          ->orWhere('keywords', 'like', '%radiology%');
                    } else {
                        $q->whereHas('department', fn($d) => $d->where('name', 'Engineering'))
                          ->orWhere(function($subQ) {
                              $subQ->where('book_code', 'not like', 'BK-PH-%')
                                   ->where('book_code', 'not like', 'BK-RAD-%');
                          });
                    }
                }
            });
        }

        // 3. Filter by Program
        if (!empty($program) && $program !== 'all') {
            $query->where(function($q) use ($program) {
                if (is_numeric($program)) {
                    $progModel = \App\Models\Program::find($program);
                    $progNameLower = $progModel ? strtolower($progModel->name) : '';
                    $progCodeUpper = $progModel ? strtoupper($progModel->code) : '';

                    $q->where('program_id', $program)
                      ->orWhereHas('program', fn($p) => $p->where('id', $program));

                    if (str_contains($progNameLower, 'electronic') || $progCodeUpper === 'DEX' || $progCodeUpper === 'PDEX') {
                        $q->orWhere('book_code', 'like', 'BK-EX-%')
                          ->orWhere('keywords', 'like', '%electronic%');
                    } elseif (str_contains($progNameLower, 'electrical') || $progCodeUpper === 'DEE' || $progCodeUpper === 'PDEE') {
                        $q->orWhere('book_code', 'like', 'BK-EE-%');
                    } elseif (str_contains($progNameLower, 'civil') || $progCodeUpper === 'DCE') {
                        $q->orWhere('book_code', 'like', 'BK-CE-%');
                    } elseif (str_contains($progNameLower, 'mechanical') || $progCodeUpper === 'DME') {
                        $q->orWhere('book_code', 'like', 'BK-ME-%');
                    } elseif (str_contains($progNameLower, 'pharm') || $progCodeUpper === 'DPHARM') {
                        $q->orWhere('book_code', 'like', 'BK-PH-%');
                    } elseif (str_contains($progNameLower, 'radio') || str_contains($progNameLower, 'x-ray') || $progCodeUpper === 'DXRAY') {
                        $q->orWhere('book_code', 'like', 'BK-RAD-%');
                    }
                } else {
                    $progLower = strtolower($program);
                    $q->whereHas('program', fn($p) => $p->where('name', $program)->orWhere('code', $program))
                      ->orWhere('keywords', 'like', "%{$progLower}%");

                    if (str_contains($progLower, 'electronic') || strtoupper($program) === 'DEX' || strtoupper($program) === 'PDEX') {
                        $q->orWhere('book_code', 'like', 'BK-EX-%');
                    }
                }
            });
        }

        // 4. Filter by Semester (supports semester numbers 1-6 and Roman numerals I, II, III)
        if (!empty($semester) && $semester !== 'all') {
            $query->where(function($q) use ($semester) {
                if (is_numeric($semester)) {
                    $semRecord = \App\Models\Semester::find($semester);
                    $targetOrder = $semRecord ? $semRecord->order_index : (int)$semester;
                    $q->where('semester_id', $semester)
                      ->orWhereHas('semester', function($s) use ($semester, $targetOrder) {
                          $s->where('id', $semester);
                          if ($targetOrder) {
                              $s->orWhere('order_index', $targetOrder);
                          }
                      });
                } else {
                    $upper = strtoupper(trim($semester));
                    $semNum = 0;
                    if ($upper === 'I') {
                        $semNum = 1;
                    } elseif ($upper === 'II') {
                        $semNum = 2;
                    } elseif ($upper === 'III') {
                        $semNum = 3;
                    } else {
                        $semNum = intval(preg_replace('/[^0-9]/', '', $semester));
                    }

                    $q->whereHas('semester', function($s) use ($semester, $semNum) {
                        $s->where('name', $semester);
                        if ($semNum > 0) {
                            $s->orWhere('order_index', $semNum);
                        }
                    });
                }
            });
        }
    }

    /**
     * Apply faculty/program filtering on books query for student members.
     * Guarantees STRICT scoping so students only see their enrolled program's books.
     */
    public static function applyBookProgramFilter($query, User $user)
    {
        $program = self::getStudentProgram($user);
        $dept = strtolower($program);

        if (str_contains($dept, 'civil')) {
            // STRICTLY Civil Engineering books only
            $query->where(function($bQ) {
                $bQ->where('book_code', 'like', 'BK-CE-%')
                   ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%civil%'))
                   ->orWhereHas('location', fn($l) => $l->where('section', 'like', '%civil%'))
                   ->orWhereHas('subject', fn($s) => $s->whereIn('name', [
                       'Surveying & Geomatics',
                       'Building Materials & Construction',
                       'Structural Analysis & Mechanics',
                       'Fluid Mechanics & Hydraulics',
                       'RCC Structural Design',
                       'Geotechnical & Soil Engineering',
                       'Transportation & Highway Engineering',
                   ]))
                   ->orWhere('keywords', 'like', '%civil engineering%');
            })
            ->where('book_code', 'not like', 'BK-100%')
            ->where('book_code', 'not like', 'BK-CS-%')
            ->where('book_code', 'not like', 'BK-EE-%')
            ->where('book_code', 'not like', 'BK-EX-%')
            ->where('book_code', 'not like', 'BK-ME-%')
            ->where('book_code', 'not like', 'BK-PH-%')
            ->where('book_code', 'not like', 'BK-RAD-%')
            ->whereDoesntHave('location', fn($l) => $l->where('section', 'like', '%computer%')->orWhere('section', 'like', '%electrical%')->orWhere('section', 'like', '%electronic%')->orWhere('section', 'like', '%mechanical%')->orWhere('section', 'like', '%pharmacy%')->orWhere('section', 'like', '%radiology%'));
        } elseif (str_contains($dept, 'electronic')) {
            // STRICTLY Electronics Engineering books only
            $query->where(function($bQ) {
                $bQ->where('book_code', 'like', 'BK-EX-%')
                   ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%electronic%'))
                   ->orWhereHas('location', fn($l) => $l->where('section', 'like', '%electronic%'))
                   ->orWhereHas('subject', fn($s) => $s->where('name', 'like', '%electronic%')->orWhere('name', 'like', '%semiconductor%')->orWhere('name', 'like', '%microelectronic%'))
                   ->orWhere('keywords', 'like', '%electronics%')
                   ->orWhere('keywords', 'like', '%electronic%');
            })
            ->where('book_code', 'not like', 'BK-CE-%')
            ->where('book_code', 'not like', 'BK-100%')
            ->where('book_code', 'not like', 'BK-CS-%')
            ->where('book_code', 'not like', 'BK-EE-%')
            ->where('book_code', 'not like', 'BK-ME-%')
            ->where('book_code', 'not like', 'BK-PH-%')
            ->where('book_code', 'not like', 'BK-RAD-%')
            ->whereDoesntHave('location', fn($l) => $l->where('section', 'like', '%civil%')->orWhere('section', 'like', '%electrical%')->orWhere('section', 'like', '%mechanical%')->orWhere('section', 'like', '%pharmacy%')->orWhere('section', 'like', '%radiology%'));
        } elseif (str_contains($dept, 'electrical')) {
            // STRICTLY Electrical Engineering books only
            $query->where(function($bQ) {
                $bQ->where('book_code', 'like', 'BK-EE-%')
                   ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%electrical%'))
                   ->orWhereHas('location', fn($l) => $l->where('section', 'like', '%electrical%'))
                   ->orWhereHas('subject', fn($s) => $s->where('name', 'like', '%electrical%')->orWhere('name', 'like', '%power%'))
                   ->orWhere('keywords', 'like', '%electrical engineering%');
            })
            ->where('book_code', 'not like', 'BK-CE-%')
            ->where('book_code', 'not like', 'BK-100%')
            ->where('book_code', 'not like', 'BK-CS-%')
            ->where('book_code', 'not like', 'BK-EX-%')
            ->where('book_code', 'not like', 'BK-ME-%')
            ->where('book_code', 'not like', 'BK-PH-%')
            ->where('book_code', 'not like', 'BK-RAD-%')
            ->whereDoesntHave('location', fn($l) => $l->where('section', 'like', '%civil%')->orWhere('section', 'like', '%electronic%')->orWhere('section', 'like', '%mechanical%')->orWhere('section', 'like', '%pharmacy%')->orWhere('section', 'like', '%radiology%'));
        } elseif (str_contains($dept, 'mechanical') || str_contains($dept, 'automobile') || str_contains($dept, 'refrigeration') || str_contains($dept, 'air-conditioning')) {
            // STRICTLY Mechanical / Automobile / RAC books only
            $query->where(function($bQ) {
                $bQ->where('book_code', 'like', 'BK-ME-%')
                   ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%mechanical%'))
                   ->orWhereHas('location', fn($l) => $l->where('section', 'like', '%mechanical%'))
                   ->orWhereHas('subject', fn($s) => $s->where('name', 'like', '%thermodynamics%')->orWhere('name', 'like', '%automobile%'))
                   ->orWhere('keywords', 'like', '%mechanical engineering%');
            })
            ->where('book_code', 'not like', 'BK-CE-%')
            ->where('book_code', 'not like', 'BK-100%')
            ->where('book_code', 'not like', 'BK-CS-%')
            ->where('book_code', 'not like', 'BK-EE-%')
            ->where('book_code', 'not like', 'BK-EX-%')
            ->where('book_code', 'not like', 'BK-PH-%')
            ->where('book_code', 'not like', 'BK-RAD-%')
            ->whereDoesntHave('location', fn($l) => $l->where('section', 'like', '%civil%')->orWhere('section', 'like', '%electrical%')->orWhere('section', 'like', '%electronic%')->orWhere('section', 'like', '%pharmacy%')->orWhere('section', 'like', '%radiology%'));
        } elseif (str_contains($dept, 'pharmacy') || str_contains($dept, 'pharm')) {
            // STRICTLY Pharmacy books only
            $query->where(function($bQ) {
                $bQ->where('book_code', 'like', 'BK-PH-%')
                   ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%pharm%'))
                   ->orWhereHas('location', fn($l) => $l->where('section', 'like', '%pharmacy%')->orWhere('section', 'like', '%health%'))
                   ->orWhereHas('subject', fn($s) => $s->where('name', 'like', '%pharmacy%')->orWhere('name', 'like', '%pharmacology%')->orWhere('name', 'like', '%dosage%'))
                   ->orWhere('keywords', 'like', '%pharmacy%');
            })
            ->where('book_code', 'not like', 'BK-CE-%')
            ->where('book_code', 'not like', 'BK-100%')
            ->where('book_code', 'not like', 'BK-CS-%')
            ->where('book_code', 'not like', 'BK-EE-%')
            ->where('book_code', 'not like', 'BK-EX-%')
            ->where('book_code', 'not like', 'BK-ME-%')
            ->where('book_code', 'not like', 'BK-RAD-%')
            ->whereDoesntHave('location', fn($l) => $l->where('section', 'like', '%civil%')->orWhere('section', 'like', '%radiology%'));
        } elseif (str_contains($dept, 'radio') || str_contains($dept, 'x-ray')) {
            // STRICTLY Radiology & Imaging books only
            $query->where(function($bQ) {
                $bQ->where('book_code', 'like', 'BK-RAD-%')
                   ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%radio%'))
                   ->orWhereHas('location', fn($l) => $l->where('section', 'like', '%radiology%')->orWhere('section', 'like', '%radiography%'))
                   ->orWhereHas('subject', fn($s) => $s->where('name', 'like', '%radiology%')->orWhere('name', 'like', '%radiography%')->orWhere('name', 'like', '%x-ray%'))
                   ->orWhere('keywords', 'like', '%radiology%')->orWhere('keywords', 'like', '%radiography%');
            })
            ->where('book_code', 'not like', 'BK-CE-%')
            ->where('book_code', 'not like', 'BK-100%')
            ->where('book_code', 'not like', 'BK-CS-%')
            ->where('book_code', 'not like', 'BK-EE-%')
            ->where('book_code', 'not like', 'BK-EX-%')
            ->where('book_code', 'not like', 'BK-ME-%')
            ->where('book_code', 'not like', 'BK-PH-%')
            ->whereDoesntHave('location', fn($l) => $l->where('section', 'like', '%civil%')->orWhere('section', 'like', '%pharmacy%'));
        } else {
            // STRICTLY Computer Science / IT / Software books only
            $query->where(function($bQ) {
                $bQ->where('book_code', 'like', 'BK-100%')
                   ->orWhere('book_code', 'like', 'BK-CS-%')
                   ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%computer%'))
                   ->orWhereHas('location', fn($l) => $l->where('section', 'like', '%computer%'))
                   ->orWhereHas('subject', fn($s) => $s->whereIn('name', [
                       'Algorithms & Data Structures',
                       'Artificial Intelligence',
                       'Database Systems',
                       'Blockchain & Cryptography',
                       'Quantum Computing',
                       'Software Engineering',
                       'Operating Systems & Architecture',
                   ]))
                   ->orWhere('keywords', 'like', '%computer science%')
                   ->orWhere('keywords', 'like', '%programming%')
                   ->orWhere('keywords', 'like', '%algorithm%')
                   ->orWhere('keywords', 'like', '%software%');
            })
            ->where('book_code', 'not like', 'BK-CE-%')
            ->where('book_code', 'not like', 'BK-EE-%')
            ->where('book_code', 'not like', 'BK-EX-%')
            ->where('book_code', 'not like', 'BK-ME-%')
            ->where('book_code', 'not like', 'BK-PH-%')
            ->where('book_code', 'not like', 'BK-RAD-%')
            ->whereDoesntHave('location', fn($l) => $l->where('section', 'like', '%civil%')->orWhere('section', 'like', '%pharmacy%')->orWhere('section', 'like', '%radiology%'));
        }
    }

    /**
     * Check whether a specific book belongs to the student's program/faculty.
     */
    public static function isBookRelatedToStudentProgram(Book $book, User $user): bool
    {
        $program = self::getStudentProgram($user);
        $dept = strtolower($program);
        $code = strtoupper($book->book_code ?? '');
        $book->loadMissing(['subject', 'location', 'program']);
        $section = strtolower($book->location?->section ?? '');
        $progName = strtolower($book->program?->name ?? '');

        if (str_contains($dept, 'civil')) {
            if (str_starts_with($code, 'BK-100') || str_starts_with($code, 'BK-CS-') || str_starts_with($code, 'BK-EE-') || str_starts_with($code, 'BK-EX-') || str_starts_with($code, 'BK-ME-') || str_starts_with($code, 'BK-PH-') || str_starts_with($code, 'BK-RAD-')) {
                return false;
            }
            if (str_starts_with($code, 'BK-CE-') || str_contains($progName, 'civil') || str_contains($section, 'civil')) return true;
            $subj = $book->subject?->name ?? '';
            return in_array($subj, [
                'Surveying & Geomatics',
                'Building Materials & Construction',
                'Structural Analysis & Mechanics',
                'Fluid Mechanics & Hydraulics',
                'RCC Structural Design',
                'Geotechnical & Soil Engineering',
                'Transportation & Highway Engineering',
            ]);
        }

        if (str_contains($dept, 'electronic')) {
            if (str_starts_with($code, 'BK-CE-') || str_starts_with($code, 'BK-100') || str_starts_with($code, 'BK-CS-') || str_starts_with($code, 'BK-EE-') || str_starts_with($code, 'BK-ME-') || str_starts_with($code, 'BK-PH-') || str_starts_with($code, 'BK-RAD-')) return false;
            return str_starts_with($code, 'BK-EX-') || str_contains($progName, 'electronic') || str_contains($section, 'electronic') || str_contains(strtolower($book->title ?? ''), 'electronic') || str_contains(strtolower($book->title ?? ''), 'microelectronic') || str_contains(strtolower($book->title ?? ''), 'semiconductor');
        }

        if (str_contains($dept, 'electrical')) {
            if (str_starts_with($code, 'BK-CE-') || str_starts_with($code, 'BK-100') || str_starts_with($code, 'BK-CS-') || str_starts_with($code, 'BK-EX-') || str_starts_with($code, 'BK-ME-') || str_starts_with($code, 'BK-PH-') || str_starts_with($code, 'BK-RAD-')) return false;
            return str_starts_with($code, 'BK-EE-') || str_contains($progName, 'electrical') || str_contains($section, 'electrical');
        }

        if (str_contains($dept, 'mechanical') || str_contains($dept, 'automobile') || str_contains($dept, 'refrigeration')) {
            if (str_starts_with($code, 'BK-CE-') || str_starts_with($code, 'BK-100') || str_starts_with($code, 'BK-CS-') || str_starts_with($code, 'BK-EE-') || str_starts_with($code, 'BK-EX-') || str_starts_with($code, 'BK-PH-') || str_starts_with($code, 'BK-RAD-')) return false;
            return str_starts_with($code, 'BK-ME-') || str_contains($progName, 'mechanical') || str_contains($section, 'mechanical');
        }

        if (str_contains($dept, 'pharmacy') || str_contains($dept, 'pharm')) {
            if (str_starts_with($code, 'BK-CE-') || str_starts_with($code, 'BK-100') || str_starts_with($code, 'BK-CS-') || str_starts_with($code, 'BK-EE-') || str_starts_with($code, 'BK-EX-') || str_starts_with($code, 'BK-ME-') || str_starts_with($code, 'BK-RAD-')) return false;
            return str_starts_with($code, 'BK-PH-') || str_contains($progName, 'pharm') || str_contains($section, 'pharmacy');
        }

        if (str_contains($dept, 'radio') || str_contains($dept, 'x-ray')) {
            if (str_starts_with($code, 'BK-CE-') || str_starts_with($code, 'BK-100') || str_starts_with($code, 'BK-CS-') || str_starts_with($code, 'BK-EE-') || str_starts_with($code, 'BK-EX-') || str_starts_with($code, 'BK-ME-') || str_starts_with($code, 'BK-PH-')) return false;
            return str_starts_with($code, 'BK-RAD-') || str_contains($progName, 'radio') || str_contains($section, 'radiology') || str_contains($section, 'radiography');
        }

        // Computer Science / IT / General student
        if (str_starts_with($code, 'BK-CE-') || str_starts_with($code, 'BK-EE-') || str_starts_with($code, 'BK-EX-') || str_starts_with($code, 'BK-ME-') || str_starts_with($code, 'BK-PH-') || str_starts_with($code, 'BK-RAD-') || str_contains($section, 'civil')) {
            return false;
        }

        return true;
    }

    /**
     * Apply faculty/program filtering on research papers query for student members.
     */
    public static function applyPaperProgramFilter($query, User $user)
    {
        $program = self::getStudentProgram($user);
        $dept = strtolower($program);

        if (str_contains($dept, 'civil')) {
            $query->where(function($pQ) {
                $pQ->where('department', 'like', '%civil%')
                   ->orWhere('title', 'like', '%concrete%')
                   ->orWhere('title', 'like', '%structural%')
                   ->orWhere('title', 'like', '%bridge%')
                   ->orWhere('title', 'like', '%earthquake%')
                   ->orWhere('title', 'like', '%soil%')
                   ->orWhere('title', 'like', '%traffic%')
                   ->orWhere('title', 'like', '%asphalt%')
                   ->orWhere('keywords', 'like', '%civil%')
                   ->orWhere('keywords', 'like', '%concrete%')
                   ->orWhere('keywords', 'like', '%seismic%')
                   ->orWhere('keywords', 'like', '%geotechnical%')
                   ->orWhere('keywords', 'like', '%bridge%');
            })
            ->where('department', 'not like', '%computer%')
            ->where('department', 'not like', '%software%');
        } elseif (str_contains($dept, 'electrical') || str_contains($dept, 'electronic')) {
            $query->where(function($pQ) {
                $pQ->where('department', 'like', '%electr%')
                   ->orWhere('keywords', 'like', '%circuit%')
                   ->orWhere('keywords', 'like', '%power%')
                   ->orWhere('title', 'like', '%electr%');
            })
            ->where('department', 'not like', '%civil%');
        } elseif (str_contains($dept, 'mechanical') || str_contains($dept, 'automobile') || str_contains($dept, 'refrigeration') || str_contains($dept, 'air-conditioning')) {
            $query->where(function($pQ) {
                $pQ->where('department', 'like', '%mech%')
                   ->orWhere('department', 'like', '%refrigeration%')
                   ->orWhere('keywords', 'like', '%thermo%')
                   ->orWhere('keywords', 'like', '%machine%')
                   ->orWhere('keywords', 'like', '%refrigeration%')
                   ->orWhere('title', 'like', '%mech%');
            })
            ->where('department', 'not like', '%civil%');
        } elseif (str_contains($dept, 'pharmacy') || str_contains($dept, 'pharm')) {
            $query->where(function($pQ) {
                $pQ->where('department', 'like', '%pharm%')
                   ->orWhere('keywords', 'like', '%drug%')
                   ->orWhere('keywords', 'like', '%dosage%')
                   ->orWhere('title', 'like', '%pharm%');
            })
            ->where('department', 'not like', '%civil%');
        } elseif (str_contains($dept, 'radio') || str_contains($dept, 'x-ray') || str_contains($dept, 'imaging')) {
            $query->where(function($pQ) {
                $pQ->where('department', 'like', '%radio%')
                   ->orWhere('keywords', 'like', '%imaging%')
                   ->orWhere('keywords', 'like', '%x-ray%')
                   ->orWhere('title', 'like', '%radio%');
            })
            ->where('department', 'not like', '%civil%');
        } elseif (str_contains($dept, 'computer') || str_contains($dept, 'compuer') || str_contains($dept, 'software') || str_contains($dept, 'it') || str_contains($dept, 'secretarial')) {
            $query->where(function($pQ) {
                $pQ->where('department', 'like', '%computer%')
                   ->orWhere('department', 'like', '%software%')
                   ->orWhere('department', 'like', '%information%')
                   ->orWhere('keywords', 'like', '%algorithm%')
                   ->orWhere('keywords', 'like', '%intelligence%')
                   ->orWhere('keywords', 'like', '%machine learning%')
                   ->orWhere('title', 'like', '%network%')
                   ->orWhere('title', 'like', '%intelligence%')
                   ->orWhere('title', 'like', '%security%');
            })
            ->where('department', 'not like', '%civil%')
            ->where('keywords', 'not like', '%civil%');
        }
    }

    /**
     * Ensure representative curriculum courses exist for each program across semesters.
     */
    public static function ensureAllCurriculumCourses($progDCE, $progDME, $progDEE, $progPharm, $progRadio, $semesters, $progDEX = null): void
    {
        if (!$progDEX) {
            $progDEX = Program::where('code', 'DEX')
                ->orWhere('name', 'like', '%Electronics%')
                ->first();
        }

        $allCurricula = [];
        if ($progDCE) {
            $allCurricula[$progDCE->id] = [
                1 => [
                    ['code' => 'CE-101', 'name' => 'Engineering Drawing & CAD', 'credits' => 3],
                    ['code' => 'CE-102', 'name' => 'Basic Surveying & Levelling', 'credits' => 4],
                    ['code' => 'CE-103', 'name' => 'Building Materials & Construction', 'credits' => 3],
                ],
                2 => [
                    ['code' => 'CE-201', 'name' => 'Applied Mechanics & Strength of Materials', 'credits' => 4],
                    ['code' => 'CE-202', 'name' => 'Advanced Surveying & Field Camp', 'credits' => 4],
                    ['code' => 'CE-203', 'name' => 'Fluid Mechanics & Hydraulics', 'credits' => 3],
                ],
                3 => [
                    ['code' => 'CE-301', 'name' => 'Mechanics of Structures', 'credits' => 4],
                    ['code' => 'CE-302', 'name' => 'Concrete Technology & Mix Design', 'credits' => 3],
                    ['code' => 'CE-303', 'name' => 'Soil Mechanics & Geotechnical Testing', 'credits' => 4],
                ],
                4 => [
                    ['code' => 'CE-401', 'name' => 'Design of Reinforced Concrete (RCC) Structures', 'credits' => 4],
                    ['code' => 'CE-402', 'name' => 'Highway & Transportation Engineering', 'credits' => 4],
                    ['code' => 'CE-403', 'name' => 'Water Supply & Sanitary Systems', 'credits' => 3],
                ],
                5 => [
                    ['code' => 'CE-501', 'name' => 'Estimating, Costing & Valuation', 'credits' => 3],
                    ['code' => 'CE-502', 'name' => 'Irrigation Engineering & Hydrology', 'credits' => 4],
                    ['code' => 'CE-503', 'name' => 'Environmental Engineering & Sanitation', 'credits' => 3],
                ],
                6 => [
                    ['code' => 'CE-601', 'name' => 'Construction Project Management & Safety', 'credits' => 3],
                    ['code' => 'CE-602', 'name' => 'Earthquake Resistant Structural Design', 'credits' => 4],
                    ['code' => 'CE-603', 'name' => 'Civil Engineering Major Capstone Project', 'credits' => 6],
                ],
            ];
        }
        if ($progDME) {
            $allCurricula[$progDME->id] = [
                1 => [
                    ['code' => 'ME-101', 'name' => 'Workshop Technology & Fitting Practice', 'credits' => 3],
                    ['code' => 'ME-102', 'name' => 'Engineering Drawing & Drafting', 'credits' => 3],
                    ['code' => 'ME-103', 'name' => 'Basic Thermodynamics & Heat Transfer', 'credits' => 4],
                ],
                2 => [
                    ['code' => 'ME-201', 'name' => 'Strength of Materials & Mechanics', 'credits' => 4],
                    ['code' => 'ME-202', 'name' => 'Fluid Mechanics & Hydraulic Machinery', 'credits' => 4],
                    ['code' => 'ME-203', 'name' => 'Manufacturing Processes & Machining', 'credits' => 3],
                ],
                3 => [
                    ['code' => 'ME-301', 'name' => 'Theory of Machines & Mechanisms', 'credits' => 4],
                    ['code' => 'ME-302', 'name' => 'Computer Aided Machine Drawing (SolidWorks)', 'credits' => 3],
                    ['code' => 'ME-303', 'name' => 'Applied Thermal Engineering & IC Engines', 'credits' => 4],
                ],
                4 => [
                    ['code' => 'ME-401', 'name' => 'Automobile Engineering & Transmission Systems', 'credits' => 4],
                    ['code' => 'ME-402', 'name' => 'Industrial Hydraulics & Pneumatics', 'credits' => 3],
                    ['code' => 'ME-403', 'name' => 'Refrigeration & Air Conditioning Systems', 'credits' => 4],
                ],
                5 => [
                    ['code' => 'ME-501', 'name' => 'Design of Machine Elements', 'credits' => 4],
                    ['code' => 'ME-502', 'name' => 'Industrial Engineering & Operations Management', 'credits' => 3],
                    ['code' => 'ME-503', 'name' => 'CNC Machining & Robotics Automation', 'credits' => 4],
                ],
                6 => [
                    ['code' => 'ME-601', 'name' => 'Power Plant Engineering & Energy Auditing', 'credits' => 4],
                    ['code' => 'ME-602', 'name' => 'Mechanical Plant Maintenance & Safety', 'credits' => 3],
                    ['code' => 'ME-603', 'name' => 'Mechanical Major Capstone Project', 'credits' => 6],
                ],
            ];
        }
        if ($progDEE) {
            $allCurricula[$progDEE->id] = [
                1 => [
                    ['code' => 'EE-101', 'name' => 'Fundamentals of Electrical Engineering', 'credits' => 4],
                    ['code' => 'EE-102', 'name' => 'Electrical Circuit & Network Analysis', 'credits' => 4],
                    ['code' => 'EE-103', 'name' => 'Basic Electronics & Semiconductor Devices', 'credits' => 3],
                ],
                2 => [
                    ['code' => 'EE-201', 'name' => 'DC Machines & Transformers', 'credits' => 4],
                    ['code' => 'EE-202', 'name' => 'Analog Electronics & Amplifiers', 'credits' => 3],
                    ['code' => 'EE-203', 'name' => 'Electrical Wiring, Estimation & Standards', 'credits' => 3],
                ],
                3 => [
                    ['code' => 'EE-301', 'name' => 'AC Synchronous & Induction Machines', 'credits' => 4],
                    ['code' => 'EE-302', 'name' => 'Electrical Measurements & Instrumentation', 'credits' => 3],
                    ['code' => 'EE-303', 'name' => 'Digital Logic & Microcontroller Applications', 'credits' => 4],
                ],
                4 => [
                    ['code' => 'EE-401', 'name' => 'Electrical Power Generation & Transmission', 'credits' => 4],
                    ['code' => 'EE-402', 'name' => 'Power Electronics & Variable Frequency Drives', 'credits' => 4],
                    ['code' => 'EE-403', 'name' => 'Renewable Energy & Solar PV Systems', 'credits' => 3],
                ],
                5 => [
                    ['code' => 'EE-501', 'name' => 'Switchgear, Relay & Power Protection', 'credits' => 4],
                    ['code' => 'EE-502', 'name' => 'Industrial Automation, PLC & SCADA Systems', 'credits' => 4],
                    ['code' => 'EE-503', 'name' => 'Electrical Energy Conservation & Audit', 'credits' => 3],
                ],
                6 => [
                    ['code' => 'EE-601', 'name' => 'Substation Design & Grid Distribution', 'credits' => 4],
                    ['code' => 'EE-602', 'name' => 'Electrical Safety Regulations & High Voltage', 'credits' => 3],
                    ['code' => 'EE-603', 'name' => 'Electrical Engineering Capstone Project', 'credits' => 6],
                ],
            ];
        }
        if ($progDEX) {
            $allCurricula[$progDEX->id] = [
                1 => [
                    ['code' => 'EX-101', 'name' => 'Basic Electrical & Electronic Components', 'credits' => 4],
                    ['code' => 'EX-102', 'name' => 'Electronic Devices & Semiconductor Physics', 'credits' => 4],
                    ['code' => 'EX-103', 'name' => 'Digital Logic & Circuit Design', 'credits' => 3],
                ],
                2 => [
                    ['code' => 'EX-201', 'name' => 'Analog Integrated Circuits & Op-Amps', 'credits' => 4],
                    ['code' => 'EX-202', 'name' => 'Signals, Systems & Waveform Processing', 'credits' => 4],
                    ['code' => 'EX-203', 'name' => 'Electronic Workshop & PCB Prototyping', 'credits' => 3],
                ],
                3 => [
                    ['code' => 'EX-301', 'name' => 'Microprocessor 8085/8086 Architecture & Interfacing', 'credits' => 4],
                    ['code' => 'EX-302', 'name' => 'Analog & Digital Communication Systems', 'credits' => 4],
                    ['code' => 'EX-303', 'name' => 'Electronic Measurements & Instrumentation', 'credits' => 3],
                ],
                4 => [
                    ['code' => 'EX-401', 'name' => 'Embedded Systems & Microcontroller (ARM/AVR)', 'credits' => 4],
                    ['code' => 'EX-402', 'name' => 'Digital Signal Processing (DSP) & Filters', 'credits' => 4],
                    ['code' => 'EX-403', 'name' => 'Electromagnetic Waves & Transmission Media', 'credits' => 3],
                ],
                5 => [
                    ['code' => 'EX-501', 'name' => 'Wireless, RF & Microwave Engineering', 'credits' => 4],
                    ['code' => 'EX-502', 'name' => 'Power Electronics & Device Drives', 'credits' => 4],
                    ['code' => 'EX-503', 'name' => 'VLSI System Design & Verilog HDL', 'credits' => 3],
                ],
                6 => [
                    ['code' => 'EX-601', 'name' => 'Optical Fiber Communication & Optoelectronics', 'credits' => 4],
                    ['code' => 'EX-602', 'name' => 'Internet of Things (IoT), Sensors & Robotics', 'credits' => 4],
                    ['code' => 'EX-603', 'name' => 'Electronics Engineering Capstone Project', 'credits' => 6],
                ],
            ];
        }
        if ($progPharm) {
            $allCurricula[$progPharm->id] = [
                1 => [
                    ['code' => 'PH-101', 'name' => 'Pharmaceutics I (General & Dispensing)', 'credits' => 4],
                    ['code' => 'PH-102', 'name' => 'Pharmaceutical Chemistry I (Inorganic)', 'credits' => 4],
                    ['code' => 'PH-103', 'name' => 'Pharmacognosy & Phytochemistry', 'credits' => 3],
                    ['code' => 'PH-104', 'name' => 'Human Anatomy & Physiology (HAP)', 'credits' => 4],
                ],
                2 => [
                    ['code' => 'PH-201', 'name' => 'Pharmaceutics II (Dosage Forms & Formulations)', 'credits' => 4],
                    ['code' => 'PH-202', 'name' => 'Pharmaceutical Chemistry II (Organic)', 'credits' => 4],
                    ['code' => 'PH-203', 'name' => 'Pharmacology & Toxicology', 'credits' => 4],
                    ['code' => 'PH-204', 'name' => 'Pharmaceutical Jurisprudence & Drug Laws', 'credits' => 3],
                ],
                3 => [
                    ['code' => 'PH-301', 'name' => 'Hospital & Clinical Pharmacy Practice', 'credits' => 4],
                    ['code' => 'PH-302', 'name' => 'Drug Store & Community Pharmacy Management', 'credits' => 3],
                    ['code' => 'PH-303', 'name' => 'Biopharmaceutics & Pharmacokinetics', 'credits' => 4],
                ],
            ];
        }
        if ($progRadio) {
            $allCurricula[$progRadio->id] = [
                1 => [
                    ['code' => 'RAD-101', 'name' => 'Basic Radiological Physics & Radiation Units', 'credits' => 4],
                    ['code' => 'RAD-102', 'name' => 'Radiographic Anatomy, Physiology & Pathology', 'credits' => 4],
                    ['code' => 'RAD-103', 'name' => 'Darkroom Techniques, Processing & Digital Film', 'credits' => 3],
                ],
                2 => [
                    ['code' => 'RAD-201', 'name' => 'Radiographic Imaging & Positioning Techniques', 'credits' => 4],
                    ['code' => 'RAD-202', 'name' => 'Special Radiographic Procedures & Contrast Media', 'credits' => 4],
                    ['code' => 'RAD-203', 'name' => 'Radiation Protection, Dosimetry & Safety Protocol', 'credits' => 3],
                ],
                3 => [
                    ['code' => 'RAD-301', 'name' => 'Modern Medical Imaging: CT & MRI Modalities', 'credits' => 4],
                    ['code' => 'RAD-302', 'name' => 'Diagnostic Ultrasonography & Mammography', 'credits' => 4],
                    ['code' => 'RAD-303', 'name' => 'Clinical Radiography Internship & Hospital Practice', 'credits' => 6],
                ],
            ];
        }

        try {
            foreach ($allCurricula as $pId => $semDict) {
                foreach ($semDict as $sIdx => $courseList) {
                    $targetSem = $semesters[$sIdx] ?? Semester::where('order_index', $sIdx)->first() ?? Semester::first();
                    if (!$targetSem) continue;

                    foreach ($courseList as $cData) {
                        Course::firstOrCreate(
                            ['code' => $cData['code']],
                            [
                                'name' => $cData['name'],
                                'credits' => $cData['credits'],
                                'program_id' => $pId,
                                'semester_id' => $targetSem->id,
                            ]
                        );
                    }
                }
            }
        } catch (\Throwable $e) {
            // Ignore during intermediate migration
        }
    }

    /**
     * Get students enrolled in a specific program and semester.
     */
    public static function getStudentsForProgramAndSemester($programId, $semesterId)
    {
        $program = is_object($programId) ? $programId : Program::find($programId);
        $semester = is_object($semesterId) ? $semesterId : Semester::find($semesterId);

        if (!$program || !$semester) {
            return collect();
        }

        $progName = strtolower($program->name);
        $semOrder = $semester->order_index;
        $romanMap = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI'];
        $roman = $romanMap[$semOrder] ?? (string)$semOrder;
        $suffixes = [1 => '1st', 2 => '2nd', 3 => '3rd', 4 => '4th', 5 => '5th', 6 => '6th'];
        $suffix = $suffixes[$semOrder] ?? "{$semOrder}th";

        return \App\Models\Student::with('user')
            ->where(function($q) use ($program, $progName) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('students', 'program_id')) {
                    $q->where('program_id', $program->id);
                }
                $q->orWhere('department', 'like', "%{$program->name}%")
                  ->orWhere('department', 'like', "%{$program->code}%");

                if (str_contains($progName, 'civil')) {
                    $q->orWhere('department', 'like', '%civil%');
                } elseif (str_contains($progName, 'mech')) {
                    $q->orWhere('department', 'like', '%mech%')->orWhere('department', 'like', '%auto%');
                } elseif (str_contains($progName, 'electronics') || str_contains($progName, 'electronic')) {
                    $q->orWhere('department', 'like', '%electronics%')->orWhere('department', 'like', '%electronic%');
                } elseif (str_contains($progName, 'electr')) {
                    $q->orWhere('department', 'like', '%electr%');
                } elseif (str_contains($progName, 'pharm')) {
                    $q->orWhere('department', 'like', '%pharm%');
                } elseif (str_contains($progName, 'radio')) {
                    $q->orWhere('department', 'like', '%radio%')->orWhere('department', 'like', '%x-ray%');
                } elseif (str_contains($progName, 'comp') || str_contains($progName, 'cs')) {
                    $q->orWhere('department', 'like', '%comp%')->orWhere('department', 'like', '%software%');
                }
            })
            ->where(function($sq) use ($semOrder, $roman, $suffix, $semester) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('students', 'semester_id')) {
                    $sq->where('semester_id', $semester->id);
                }
                $sq->orWhere('semester', 'like', "%{$semOrder}%")
                  ->orWhere('semester', 'like', "%{$suffix}%")
                  ->orWhere('semester', 'like', "%{$semester->name}%")
                  ->orWhere('semester', '=', $roman)
                  ->orWhere('semester', 'like', "% {$roman}%")
                  ->orWhere('semester', 'like', "%{$roman} %")
                  ->orWhere('semester', 'like', "%Year {$semOrder}%");
            })
            ->get();
    }

    /**
     * Apply strict program and semester filtering to assignments query for students.
     */
    public static function applyStudentAssignmentFilter($query, User $user): void
    {
        $student = self::resolveStudentProfile($user);
        $progName = strtolower(self::getStudentProgram($user));
        
        $studentSem = $student?->semester ?? '1st Semester';
        $semOrder = 1;
        if (preg_match('/([1-6])/', $studentSem, $m)) {
            $semOrder = (int)$m[1];
        } elseif (preg_match('/\b(I|II|III|IV|V|VI)\b/i', $studentSem, $m)) {
            $romanMap = ['I' => 1, 'II' => 2, 'III' => 3, 'IV' => 4, 'V' => 5, 'VI' => 6];
            $semOrder = $romanMap[strtoupper($m[1])] ?? 1;
        }

        // 1. Strict Program Filter - strictly matching enrolled discipline
        if (str_contains($progName, 'civil')) {
            $query->where(function($q) {
                $q->whereHas('course', fn($c) => $c->where('code', 'like', 'CE-%'))
                  ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%civil%'))
                  ->orWhere('title', 'like', 'CE-%')
                  ->orWhere('title', 'like', '%Surveying%');
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'not like', 'CE-%');
            });
        } elseif (str_contains($progName, 'electronic')) {
            $query->where(function($q) {
                $q->whereHas('course', fn($c) => $c->where('code', 'like', 'EX-%')->orWhere('name', 'like', '%electronic%'))
                  ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%electronic%'))
                  ->orWhere('title', 'like', 'EX-%');
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'not like', 'EX-%');
            });
        } elseif (str_contains($progName, 'electr')) {
            $query->where(function($q) {
                $q->whereHas('course', fn($c) => $c->where('code', 'like', 'EE-%'))
                  ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%electr%'))
                  ->orWhere('title', 'like', 'EE-%');
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'not like', 'EE-%');
            });
        } elseif (str_contains($progName, 'mech') || str_contains($progName, 'auto')) {
            $query->where(function($q) {
                $q->whereHas('course', fn($c) => $c->where('code', 'like', 'ME-%'))
                  ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%mech%')->orWhere('name', 'like', '%auto%'))
                  ->orWhere('title', 'like', 'ME-%');
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'not like', 'ME-%');
            });
        } elseif (str_contains($progName, 'pharm')) {
            $query->where(function($q) {
                $q->whereHas('course', fn($c) => $c->where('code', 'like', 'PH-%'))
                  ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%pharm%'))
                  ->orWhere('title', 'like', 'PH-%');
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'not like', 'PH-%');
            });
        } elseif (str_contains($progName, 'radio')) {
            $query->where(function($q) {
                $q->whereHas('course', fn($c) => $c->where('code', 'like', 'RAD-%'))
                  ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%radio%'))
                  ->orWhere('title', 'like', 'RAD-%');
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'not like', 'RAD-%');
            });
        } else {
            $query->where(function($q) {
                $q->whereHas('program', fn($p) => $p->where('name', 'like', '%comp%')->orWhere('name', 'like', '%cs%'))
                  ->orWhereHas('course.program', fn($p) => $p->where('name', 'like', '%comp%'))
                  ->orWhereHas('course', fn($c) => $c->where('code', 'like', 'CS-%')->orWhere('name', 'like', '%comp%'));
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'like', 'CE-%')
                  ->orWhere('code', 'like', 'EE-%')
                  ->orWhere('code', 'like', 'EX-%')
                  ->orWhere('code', 'like', 'ME-%')
                  ->orWhere('code', 'like', 'PH-%')
                  ->orWhere('code', 'like', 'RAD-%');
            });
        }

        // 2. Strict Semester Filter - ONLY matching student's current semester
        $query->where(function($semQ) use ($semOrder) {
            $semQ->where(function($q1) use ($semOrder) {
                $q1->whereHas('semester', fn($s) => $s->where('order_index', $semOrder));
            })->orWhere(function($q2) use ($semOrder) {
                $q2->whereNull('semester_id')
                   ->whereHas('course.semester', fn($s) => $s->where('order_index', $semOrder));
            });
        });

        // Ensure course semester doesn't conflict
        $query->whereDoesntHave('course.semester', function($s) use ($semOrder) {
            $s->where('order_index', '!=', $semOrder);
        });

        // 3. Specific student targeting check
        $query->where(function($tQ) use ($user) {
            $tQ->whereNull('assigned_student_ids')
               ->orWhereJsonContains('assigned_student_ids', $user->id)
               ->orWhereJsonContains('assigned_student_ids', (string)$user->id);
        });
    }

    /**
     * Check if a specific assignment belongs to the student's program and semester.
     */
    public static function isAssignmentForStudent(Assignment $assignment, User $user): bool
    {
        $student = self::resolveStudentProfile($user);
        $progName = strtolower(self::getStudentProgram($user));
        
        $studentSem = $student?->semester ?? '1st Semester';
        $semOrder = 1;
        if (preg_match('/([1-6])/', $studentSem, $m)) {
            $semOrder = (int)$m[1];
        } elseif (preg_match('/\b(I|II|III|IV|V|VI)\b/i', $studentSem, $m)) {
            $romanMap = ['I' => 1, 'II' => 2, 'III' => 3, 'IV' => 4, 'V' => 5, 'VI' => 6];
            $semOrder = $romanMap[strtoupper($m[1])] ?? 1;
        }

        // 1. Check if targeted specifically to another student
        if (!empty($assignment->assigned_student_ids) && is_array($assignment->assigned_student_ids)) {
            if (!in_array($user->id, $assignment->assigned_student_ids) && !in_array((string)$user->id, $assignment->assigned_student_ids)) {
                return false;
            }
        }

        // 2. Strict Semester Match
        $assignSemOrder = $assignment->semester?->order_index;
        if (!$assignSemOrder && $assignment->semester_id) {
            $assignSem = Semester::find($assignment->semester_id);
            $assignSemOrder = $assignSem?->order_index;
        }
        if (!$assignSemOrder && $assignment->course) {
            $assignSemOrder = $assignment->course->semester?->order_index;
        }

        if ($assignSemOrder && (int)$assignSemOrder !== (int)$semOrder) {
            return false;
        }

        // 3. Strict Program Match
        $courseCode = strtoupper($assignment->course?->code ?? '');
        $assignProg = $assignment->program ?? ($assignment->course?->program ?? null);
        $assignProgName = strtolower($assignProg?->name ?? ($assignment->department?->name ?? ''));

        if (str_contains($progName, 'civil')) {
            if (!empty($courseCode) && !str_starts_with($courseCode, 'CE-')) return false;
            return str_contains($assignProgName, 'civil') || str_starts_with($courseCode, 'CE-') || str_contains(strtolower($assignment->title ?? ''), 'surveying');
        } elseif (str_contains($progName, 'electronic')) {
            if (!empty($courseCode) && !str_starts_with($courseCode, 'EX-')) return false;
            return str_contains($assignProgName, 'electronic') || str_starts_with($courseCode, 'EX-');
        } elseif (str_contains($progName, 'electr')) {
            if (!empty($courseCode) && !str_starts_with($courseCode, 'EE-')) return false;
            return (str_contains($assignProgName, 'electr') && !str_contains($assignProgName, 'electronic')) || str_starts_with($courseCode, 'EE-');
        } elseif (str_contains($progName, 'mech') || str_contains($progName, 'auto')) {
            if (!empty($courseCode) && !str_starts_with($courseCode, 'ME-')) return false;
            return str_contains($assignProgName, 'mech') || str_contains($assignProgName, 'auto') || str_starts_with($courseCode, 'ME-');
        } elseif (str_contains($progName, 'pharm')) {
            if (!empty($courseCode) && !str_starts_with($courseCode, 'PH-')) return false;
            return str_contains($assignProgName, 'pharm') || str_starts_with($courseCode, 'PH-');
        } elseif (str_contains($progName, 'radio')) {
            if (!empty($courseCode) && !str_starts_with($courseCode, 'RAD-')) return false;
            return str_contains($assignProgName, 'radio') || str_starts_with($courseCode, 'RAD-');
        } else {
            if (!empty($courseCode) && (str_starts_with($courseCode, 'CE-') || str_starts_with($courseCode, 'EE-') || str_starts_with($courseCode, 'EX-') || str_starts_with($courseCode, 'ME-') || str_starts_with($courseCode, 'PH-') || str_starts_with($courseCode, 'RAD-'))) {
                return false;
            }
            return str_contains($assignProgName, 'comp') || str_contains($assignProgName, 'cs');
        }
    }

    /**
     * Apply strict program and semester filtering to learning resources query for students.
     */
    public static function applyStudentLearningResourceFilter($query, User $user, ?string $selectedSemester = null): void
    {
        $student = self::resolveStudentProfile($user);
        $progName = strtolower(self::getStudentProgram($user));
        
        $studentSem = $student?->semester ?? '1st Semester';
        $semOrder = null;
        
        if ($selectedSemester === null || $selectedSemester === '' || $selectedSemester === 'current') {
            // Default to student's current enrolled semester
            if (preg_match('/([1-6])/', $studentSem, $m)) {
                $semOrder = (int)$m[1];
            } elseif (preg_match('/\b(I|II|III|IV|V|VI)\b/i', $studentSem, $m)) {
                $romanMap = ['I' => 1, 'II' => 2, 'III' => 3, 'IV' => 4, 'V' => 5, 'VI' => 6];
                $semOrder = $romanMap[strtoupper($m[1])] ?? 1;
            } else {
                $semOrder = 1;
            }
        } elseif ($selectedSemester !== 'all') {
            if (is_numeric($selectedSemester)) {
                $semOrder = (int)$selectedSemester;
            } elseif (preg_match('/([1-6])/', $selectedSemester, $m)) {
                $semOrder = (int)$m[1];
            }
        }

        // 1. Visibility Check: Must be accessible to students (Course, Public, students, etc.) and NOT private/faculty
        $query->where(function($vq) {
            $vq->whereIn('visibility', ['Course', 'Public', 'public', 'students', 'Semester', 'Program'])
               ->orWhereNull('visibility')
               ->orWhere('visibility', '');
        })->whereNotIn('visibility', ['Private', 'Faculty', 'private', 'faculty']);

        // 2. Strict Program Filter - matching student's enrolled discipline
        if (str_contains($progName, 'civil')) {
            $query->where(function($q) {
                $q->whereHas('course', fn($c) => $c->where('code', 'like', 'CE-%')->orWhere('name', 'like', '%civil%'))
                  ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%civil%'))
                  ->orWhere('subject', 'like', '%civil%')
                  ->orWhere('title', 'like', 'CE-%')
                  ->orWhere('title', 'like', '%Surveying%')
                  ->orWhere('title', 'like', '%Civil%');
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'not like', 'CE-%');
            })->whereDoesntHave('program', function($p) {
                $p->where('name', 'not like', '%civil%');
            });
        } elseif (str_contains($progName, 'electronic')) {
            $query->where(function($q) {
                $q->whereHas('course', fn($c) => $c->where('code', 'like', 'EX-%')->orWhere('name', 'like', '%electronic%'))
                  ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%electronic%'))
                  ->orWhere('title', 'like', 'EX-%');
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'not like', 'EX-%');
            })->whereDoesntHave('program', function($p) {
                $p->where('name', 'not like', '%electronic%');
            });
        } elseif (str_contains($progName, 'electr')) {
            $query->where(function($q) {
                $q->whereHas('course', fn($c) => $c->where('code', 'like', 'EE-%')->orWhere('name', 'like', '%electrical%'))
                  ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%electrical%'))
                  ->orWhere('title', 'like', 'EE-%');
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'not like', 'EE-%');
            })->whereDoesntHave('program', function($p) {
                $p->where('name', 'not like', '%electrical%');
            });
        } elseif (str_contains($progName, 'mech') || str_contains($progName, 'auto') || str_contains($progName, 'refrigeration') || str_contains($progName, 'rac')) {
            $query->where(function($q) {
                $q->whereHas('course', fn($c) => $c->where('code', 'like', 'ME-%')->orWhere('code', 'like', 'AUTO-%')->orWhere('name', 'like', '%mech%')->orWhere('name', 'like', '%auto%'))
                  ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%mech%')->orWhere('name', 'like', '%auto%')->orWhere('name', 'like', '%refrigeration%'))
                  ->orWhere('title', 'like', 'ME-%')
                  ->orWhere('title', 'like', 'AUTO-%');
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'not like', 'ME-%')->where('code', 'not like', 'AUTO-%');
            })->whereDoesntHave('program', function($p) {
                $p->where('name', 'not like', '%mech%')->where('name', 'not like', '%auto%')->where('name', 'not like', '%refrigeration%');
            });
        } elseif (str_contains($progName, 'pharm')) {
            $query->where(function($q) {
                $q->whereHas('course', fn($c) => $c->where('code', 'like', 'PH-%')->orWhere('name', 'like', '%pharm%'))
                  ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%pharm%'))
                  ->orWhere('title', 'like', 'PH-%');
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'not like', 'PH-%');
            })->whereDoesntHave('program', function($p) {
                $p->where('name', 'not like', '%pharm%');
            });
        } elseif (str_contains($progName, 'radio') || str_contains($progName, 'xray') || str_contains($progName, 'x-ray')) {
            $query->where(function($q) {
                $q->whereHas('course', fn($c) => $c->where('code', 'like', 'RAD-%')->orWhere('name', 'like', '%radio%')->orWhere('name', 'like', '%x-ray%'))
                  ->orWhereHas('program', fn($p) => $p->where('name', 'like', '%radio%')->orWhere('name', 'like', '%x-ray%'))
                  ->orWhere('title', 'like', 'RAD-%');
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'not like', 'RAD-%');
            })->whereDoesntHave('program', function($p) {
                $p->where('name', 'not like', '%radio%')->where('name', 'not like', '%x-ray%');
            });
        } else {
            // Computer Science & Engineering / Pre-Diploma Computer
            $query->where(function($q) {
                $q->whereHas('program', fn($p) => $p->where('name', 'like', '%comp%')->orWhere('name', 'like', '%cs%'))
                  ->orWhereHas('course.program', fn($p) => $p->where('name', 'like', '%comp%'))
                  ->orWhereHas('course', fn($c) => $c->where('code', 'like', 'CS-%')->orWhere('name', 'like', '%comp%'))
                  ->orWhere('title', 'like', 'CS-%')
                  ->orWhere('subject', 'like', '%computer%');
            })->whereDoesntHave('course', function($c) {
                $c->where('code', 'like', 'CE-%')
                  ->orWhere('code', 'like', 'EE-%')
                  ->orWhere('code', 'like', 'EX-%')
                  ->orWhere('code', 'like', 'ME-%')
                  ->orWhere('code', 'like', 'PH-%')
                  ->orWhere('code', 'like', 'RAD-%');
            })->whereDoesntHave('program', function($p) {
                $p->where('name', 'like', '%civil%')
                  ->orWhere('name', 'like', '%electrical%')
                  ->orWhere('name', 'like', '%electronics%')
                  ->orWhere('name', 'like', '%mechanical%')
                  ->orWhere('name', 'like', '%pharmacy%')
                  ->orWhere('name', 'like', '%radiography%');
            });
        }

        // 3. Semester Filter
        if ($semOrder !== null) {
            $query->where(function($semQ) use ($semOrder) {
                $semQ->where(function($q1) use ($semOrder) {
                    $q1->whereHas('semester', fn($s) => $s->where('order_index', $semOrder));
                })->orWhere(function($q2) use ($semOrder) {
                    $q2->whereNull('semester_id')
                       ->whereHas('course.semester', fn($s) => $s->where('order_index', $semOrder));
                })->orWhere(function($q3) {
                    // Program-level general resources with no semester restriction
                    $q3->whereNull('semester_id')
                       ->whereDoesntHave('course.semester');
                });
            });

            // Prevent conflicting semester if defined
            $query->whereDoesntHave('semester', function($s) use ($semOrder) {
                $s->where('order_index', '!=', $semOrder);
            });
            $query->whereDoesntHave('course.semester', function($s) use ($semOrder) {
                $s->where('order_index', '!=', $semOrder);
            });
        }
    }

    /**
     * Check if a specific learning resource belongs to the student's program and is accessible.
     */
    public static function isLearningResourceForStudent(LearningResource $resource, User $user): bool
    {
        // 1. Visibility check
        $vis = strtolower($resource->visibility ?? 'course');
        if (in_array($vis, ['private', 'faculty'])) {
            return false;
        }

        $progName = strtolower(self::getStudentProgram($user));
        
        // 2. Discipline / Program match
        $courseCode = strtoupper($resource->course?->code ?? '');
        $resProg = $resource->program ?? ($resource->course?->program ?? null);
        $resProgName = strtolower($resProg?->name ?? ($resource->department?->name ?? ''));
        $title = strtolower($resource->title ?? '');
        $subject = strtolower($resource->subject ?? '');

        if (str_contains($progName, 'civil')) {
            if (!empty($courseCode) && !str_starts_with($courseCode, 'CE-')) return false;
            return str_contains($resProgName, 'civil') || str_starts_with($courseCode, 'CE-') || str_contains($title, 'surveying') || str_contains($title, 'civil') || str_contains($subject, 'civil');
        } elseif (str_contains($progName, 'electronic')) {
            if (!empty($courseCode) && !str_starts_with($courseCode, 'EX-')) return false;
            return str_contains($resProgName, 'electronic') || str_starts_with($courseCode, 'EX-') || str_contains($title, 'electronic');
        } elseif (str_contains($progName, 'electr')) {
            if (!empty($courseCode) && !str_starts_with($courseCode, 'EE-')) return false;
            return (str_contains($resProgName, 'electr') && !str_contains($resProgName, 'electronic')) || str_starts_with($courseCode, 'EE-') || str_contains($title, 'electrical');
        } elseif (str_contains($progName, 'mech') || str_contains($progName, 'auto') || str_contains($progName, 'refrigeration') || str_contains($progName, 'rac')) {
            if (!empty($courseCode) && !str_starts_with($courseCode, 'ME-') && !str_starts_with($courseCode, 'AUTO-')) return false;
            return str_contains($resProgName, 'mech') || str_contains($resProgName, 'auto') || str_contains($resProgName, 'refrigeration') || str_starts_with($courseCode, 'ME-') || str_starts_with($courseCode, 'AUTO-');
        } elseif (str_contains($progName, 'pharm')) {
            if (!empty($courseCode) && !str_starts_with($courseCode, 'PH-')) return false;
            return str_contains($resProgName, 'pharm') || str_starts_with($courseCode, 'PH-') || str_contains($title, 'pharm');
        } elseif (str_contains($progName, 'radio') || str_contains($progName, 'xray') || str_contains($progName, 'x-ray')) {
            if (!empty($courseCode) && !str_starts_with($courseCode, 'RAD-')) return false;
            return str_contains($resProgName, 'radio') || str_contains($resProgName, 'x-ray') || str_contains($resProgName, 'xray') || str_starts_with($courseCode, 'RAD-');
        } else {
            // CS / Computer
            if (!empty($courseCode) && (str_starts_with($courseCode, 'CE-') || str_starts_with($courseCode, 'EE-') || str_starts_with($courseCode, 'EX-') || str_starts_with($courseCode, 'ME-') || str_starts_with($courseCode, 'PH-') || str_starts_with($courseCode, 'RAD-'))) {
                return false;
            }
            if (str_contains($resProgName, 'civil') || str_contains($resProgName, 'electrical') || str_contains($resProgName, 'electronics') || str_contains($resProgName, 'mechanical') || str_contains($resProgName, 'pharmacy') || str_contains($resProgName, 'radiography')) {
                return false;
            }
            return str_contains($resProgName, 'comp') || str_contains($resProgName, 'cs') || str_starts_with($courseCode, 'CS-') || empty($resProgName);
        }
    }
}



