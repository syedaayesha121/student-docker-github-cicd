<?php

namespace App\Controllers;

use App\Models\GradingModel;
use App\Models\SessionModel;
use App\Models\StudentModel;
use App\Models\SubjectModel;

/**
 * Grading Controller
 *
 * Manages student marks, automatic grade calculation, and printable transcripts.
 */
class Grading extends BaseController
{
    private GradingModel $gradingModel;
    private StudentModel $studentModel;
    private SubjectModel $subjectModel;
    private SessionModel $sessionModel;

    public function __construct()
    {
        $this->gradingModel = new GradingModel();
        $this->studentModel = new StudentModel();
        $this->subjectModel = new SubjectModel();
        $this->sessionModel = new SessionModel();
    }

    public function index()
    {
        $studentId = $this->request->getGet('student_id') ? (int) $this->request->getGet('student_id') : null;
        $sessionId = $this->request->getGet('session_id') ? (int) $this->request->getGet('session_id') : null;
        $subjectId = $this->request->getGet('subject_id') ? (int) $this->request->getGet('subject_id') : null;

        return view('grading/index', [
            'title'      => 'Grading & Results',
            'activeMenu' => 'grading',
            'records'    => $this->gradingModel->getFilteredRecords($studentId, $sessionId, $subjectId),
            'students'   => $this->studentModel->orderBy('name', 'ASC')->findAll(),
            'sessions'   => $this->sessionModel->orderBy('id', 'DESC')->findAll(),
            'subjects'   => $this->subjectModel->orderBy('subject_code', 'ASC')->findAll(),
            'filters'    => [
                'student_id' => $studentId,
                'session_id' => $sessionId,
                'subject_id' => $subjectId,
            ],
        ]);
    }

    public function create()
    {
        $activeSession = $this->sessionModel->getActiveSession();

        return view('grading/form', [
            'title'            => 'Record Marks',
            'activeMenu'       => 'grading',
            'record'           => null,
            'students'         => $this->studentModel->orderBy('name', 'ASC')->findAll(),
            'subjects'         => $this->subjectModel->orderBy('subject_code', 'ASC')->findAll(),
            'sessions'         => $this->sessionModel->orderBy('id', 'DESC')->findAll(),
            'defaultSessionId' => $activeSession['id'] ?? null,
        ]);
    }

    public function store()
    {
        $rules = [
            'student_id'     => 'required|is_natural_no_zero|is_not_unique[students.id]',
            'subject_id'     => 'required|is_natural_no_zero|is_not_unique[subjects.id]',
            'session_id'     => 'required|is_natural_no_zero|is_not_unique[sessions.id]',
            'exam_type'      => 'required|max_length[50]',
            'obtained_marks' => 'required|decimal|greater_than_equal_to[0]',
            'total_marks'    => 'required|decimal|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $obtained = (float) $this->request->getPost('obtained_marks');
        $total    = (float) $this->request->getPost('total_marks');

        if ($obtained > $total) {
            return redirect()->back()->withInput()->with('error', 'Obtained marks cannot exceed total marks.');
        }

        $studentId = (int) $this->request->getPost('student_id');
        $subjectId = (int) $this->request->getPost('subject_id');
        $sessionId = (int) $this->request->getPost('session_id');
        $examType  = trim((string) $this->request->getPost('exam_type'));

        $duplicate = $this->gradingModel
            ->where([
                'student_id' => $studentId,
                'subject_id' => $subjectId,
                'session_id' => $sessionId,
                'exam_type'  => $examType,
            ])
            ->first();

        if ($duplicate) {
            return redirect()->back()->withInput()->with('error', 'A grade entry already exists for this student, subject, session, and exam type.');
        }

        $calc = GradingModel::calculateGrade($obtained, $total);

        $this->gradingModel->insert([
            'student_id'     => $studentId,
            'subject_id'     => $subjectId,
            'session_id'     => $sessionId,
            'exam_type'      => $examType,
            'obtained_marks' => $obtained,
            'total_marks'    => $total,
            'percentage'     => $calc['percentage'],
            'grade'          => $calc['grade'],
            'remarks'        => $calc['remarks'],
        ]);

        return redirect()->to('/grading')->with('success', 'Marks recorded and grade calculated successfully.');
    }

    public function edit(int $id)
    {
        $record = $this->gradingModel->find($id);
        if (! $record) {
            return redirect()->to('/grading')->with('error', 'Grade record not found.');
        }

        return view('grading/form', [
            'title'            => 'Edit Marks',
            'activeMenu'       => 'grading',
            'record'           => $record,
            'students'         => $this->studentModel->orderBy('name', 'ASC')->findAll(),
            'subjects'         => $this->subjectModel->orderBy('subject_code', 'ASC')->findAll(),
            'sessions'         => $this->sessionModel->orderBy('id', 'DESC')->findAll(),
            'defaultSessionId' => $record['session_id'],
        ]);
    }

    public function update(int $id)
    {
        $record = $this->gradingModel->find($id);
        if (! $record) {
            return redirect()->to('/grading')->with('error', 'Grade record not found.');
        }

        $rules = [
            'student_id'     => 'required|is_natural_no_zero|is_not_unique[students.id]',
            'subject_id'     => 'required|is_natural_no_zero|is_not_unique[subjects.id]',
            'session_id'     => 'required|is_natural_no_zero|is_not_unique[sessions.id]',
            'exam_type'      => 'required|max_length[50]',
            'obtained_marks' => 'required|decimal|greater_than_equal_to[0]',
            'total_marks'    => 'required|decimal|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $obtained = (float) $this->request->getPost('obtained_marks');
        $total    = (float) $this->request->getPost('total_marks');

        if ($obtained > $total) {
            return redirect()->back()->withInput()->with('error', 'Obtained marks cannot exceed total marks.');
        }

        $studentId = (int) $this->request->getPost('student_id');
        $subjectId = (int) $this->request->getPost('subject_id');
        $sessionId = (int) $this->request->getPost('session_id');
        $examType  = trim((string) $this->request->getPost('exam_type'));

        $duplicate = $this->gradingModel
            ->where([
                'student_id' => $studentId,
                'subject_id' => $subjectId,
                'session_id' => $sessionId,
                'exam_type'  => $examType,
            ])
            ->where('id !=', $id)
            ->first();

        if ($duplicate) {
            return redirect()->back()->withInput()->with('error', 'Another grade entry already exists for this combination.');
        }

        $calc = GradingModel::calculateGrade($obtained, $total);

        $this->gradingModel->update($id, [
            'student_id'     => $studentId,
            'subject_id'     => $subjectId,
            'session_id'     => $sessionId,
            'exam_type'      => $examType,
            'obtained_marks' => $obtained,
            'total_marks'    => $total,
            'percentage'     => $calc['percentage'],
            'grade'          => $calc['grade'],
            'remarks'        => $calc['remarks'],
        ]);

        return redirect()->to('/grading')->with('success', 'Grade record updated successfully.');
    }

    public function delete(int $id)
    {
        $this->gradingModel->delete($id);

        return redirect()->to('/grading')->with('success', 'Grade record deleted successfully.');
    }

    public function transcript(int $studentId)
    {
        $student = $this->studentModel->findWithDetails($studentId);
        if (! $student) {
            return redirect()->to('/grading')->with('error', 'Student not found.');
        }

        $records      = $this->gradingModel->getFilteredRecords($studentId);
        $totalObtained = 0.0;
        $totalMax      = 0.0;

        foreach ($records as $row) {
            $totalObtained += (float) $row['obtained_marks'];
            $totalMax      += (float) $row['total_marks'];
        }

        $overall = $totalMax > 0
            ? GradingModel::calculateGrade($totalObtained, $totalMax)
            : ['percentage' => 0.0, 'grade' => 'N/A', 'remarks' => 'No records'];

        return view('grading/transcript', [
            'title'         => 'Result Card',
            'activeMenu'    => 'grading',
            'student'       => $student,
            'records'       => $records,
            'totalObtained' => $totalObtained,
            'totalMax'      => $totalMax,
            'overall'       => $overall,
        ]);
    }
}
