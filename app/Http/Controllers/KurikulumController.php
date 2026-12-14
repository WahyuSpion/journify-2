<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class KurikulumController extends Controller
{
    public function index(Request $request)
    {
        $query = Journal::with(['teacher', 'schoolClass', 'subject'])->latest('date');

        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        if ($request->filled('school_class_id')) {
            $query->where('school_class_id', $request->school_class_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        $journals = $query->get();

        return view('kurikulum.dashboard', [
            'journals' => $journals,
            'teachers' => Teacher::orderBy('name')->get(),
            'classes' => SchoolClass::orderBy('class_name')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'totalJournals' => Journal::count(),
            'totalTeachers' => Teacher::count(),
            'totalClasses' => SchoolClass::count(),
        ]);
    }
}