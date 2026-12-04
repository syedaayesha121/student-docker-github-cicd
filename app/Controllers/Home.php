<?php

namespace App\Controllers;

use App\Models\ClassModel;
use App\Models\GradingModel;
use App\Models\SessionModel;
use App\Models\StudentModel;
use App\Models\SubjectModel;

/**
 * Home Controller
 *
 * Displays the main Admin Dashboard with system statistics and recent activity.
 */
class Home extends BaseController
{
    public function index()
    {
        $studentModel = new StudentModel();
        $classModel   = new ClassModel();
        $subjectModel = new SubjectModel();
        $sessionModel = new SessionModel();
        $gradingModel = new GradingModel();

        $recentStudents = $studentModel->getFilteredQuery()->findAll(5);
        $recentGrades   = array_slice($gradingModel->getFilteredRecords(), 0, 5);

        return view('dashboard/index', [
            'title'          => 'Dashboard',
            'activeMenu'     => 'dashboard',
            'totalStudents'  => $studentModel->countAllResults(),
            'activeStudents' => $studentModel->where('status', 'Active')->countAllResults(),
            'totalClasses'   => $classModel->countAllResults(),
            'totalSubjects'  => $subjectModel->countAllResults(),
            'totalSessions'  => $sessionModel->countAllResults(),
            'totalGrades'    => $gradingModel->countAllResults(),
            'activeSession'  => $sessionModel->getActiveSession(),
            'recentStudents' => $recentStudents,
            'recentGrades'   => $recentGrades,
        ]);
    }
}
