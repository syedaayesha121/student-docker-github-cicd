<?php

namespace App\Controllers;

use App\Models\ClassModel;
use App\Models\GradingModel;
use App\Models\SessionModel;
use App\Models\StudentModel;

/**
 * Students Controller
 *
 * Handles listing, searching, creating, viewing, updating, and deleting students.
 */
class Students extends BaseController
{
    private StudentModel $studentModel;
    private ClassModel $classModel;
    private SessionModel $sessionModel;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
        $this->classModel   = new ClassModel();
        $this->sessionModel = new SessionModel();
    }

    public function index()
    {
        $search    = trim((string) $this->request->getGet('q'));
        $classId   = $this->request->getGet('class_id') ? (int) $this->request->getGet('class_id') : null;
        $sessionId = $this->request->getGet('session_id') ? (int) $this->request->getGet('session_id') : null;

        $students = $this->studentModel
            ->getFilteredQuery($search, $classId, $sessionId)
            ->paginate(10);

        return view('students/index', [
            'title'      => 'Students',
            'activeMenu' => 'students',
            'students'   => $students,
            'pager'      => $this->studentModel->pager,
            'classes'    => $this->classModel->orderBy('class_name', 'ASC')->findAll(),
            'sessions'   => $this->sessionModel->orderBy('id', 'DESC')->findAll(),
            'filters'    => [
                'q'          => $search,
                'class_id'   => $classId,
                'session_id' => $sessionId,
            ],
        ]);
    }

    public function create()
    {
        $activeSession = $this->sessionModel->getActiveSession();

        return view('students/form', [
            'title'            => 'Add Student',
            'activeMenu'       => 'students',
            'student'          => null,
            'classes'          => $this->classModel->orderBy('class_name', 'ASC')->findAll(),
            'sessions'         => $this->sessionModel->orderBy('id', 'DESC')->findAll(),
            'defaultSessionId' => $activeSession['id'] ?? null,
        ]);
    }

    public function store()
    {
        $rules = $this->getValidationRules();

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->studentModel->insert($this->collectStudentInput());

        return redirect()->to('/students')->with('success', 'Student enrolled successfully.');
    }

    public function show(int $id)
    {
        $student = $this->studentModel->findWithDetails($id);
        if (! $student) {
            return redirect()->to('/students')->with('error', 'Student not found.');
        }

        $grades = (new GradingModel())->getFilteredRecords($id);

        return view('students/show', [
            'title'      => 'Student Profile',
            'activeMenu' => 'students',
            'student'    => $student,
            'grades'     => $grades,
        ]);
    }

    public function edit(int $id)
    {
        $student = $this->studentModel->find($id);
        if (! $student) {
            return redirect()->to('/students')->with('error', 'Student not found.');
        }

        return view('students/form', [
            'title'            => 'Edit Student',
            'activeMenu'       => 'students',
            'student'          => $student,
            'classes'          => $this->classModel->orderBy('class_name', 'ASC')->findAll(),
            'sessions'         => $this->sessionModel->orderBy('id', 'DESC')->findAll(),
            'defaultSessionId' => $student['session_id'],
        ]);
    }

    public function update(int $id)
    {
        $student = $this->studentModel->find($id);
        if (! $student) {
            return redirect()->to('/students')->with('error', 'Student not found.');
        }

        $rules = $this->getValidationRules($id);

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->studentModel->update($id, $this->collectStudentInput());

        return redirect()->to('/students')->with('success', 'Student record updated successfully.');
    }

    public function delete(int $id)
    {
        $student = $this->studentModel->find($id);
        if (! $student) {
            return redirect()->to('/students')->with('error', 'Student not found.');
        }

        $this->studentModel->delete($id);

        return redirect()->to('/students')->with('success', 'Student record deleted successfully.');
    }

    /**
     * Build shared validation rules for creating and updating students.
     */
    private function getValidationRules(?int $ignoreId = null): array
    {
        $rollUnique  = $ignoreId ? "is_unique[students.roll_no,id,{$ignoreId}]" : 'is_unique[students.roll_no]';
        $emailUnique = $ignoreId ? "is_unique[students.email,id,{$ignoreId}]" : 'is_unique[students.email]';

        return [
            'roll_no'       => "required|min_length[2]|max_length[30]|{$rollUnique}",
            'name'          => 'required|min_length[2]|max_length[100]',
            'email'         => "required|valid_email|max_length[120]|{$emailUnique}",
            'phone'         => 'permit_empty|max_length[30]',
            'gender'        => 'required|in_list[Male,Female,Other]',
            'date_of_birth' => 'permit_empty|valid_date[Y-m-d]',
            'class_id'      => 'required|is_natural_no_zero|is_not_unique[classes.id]',
            'session_id'    => 'required|is_natural_no_zero|is_not_unique[sessions.id]',
            'status'        => 'required|in_list[Active,Inactive]',
        ];
    }

    /**
     * Collect and sanitize posted student form fields.
     */
    private function collectStudentInput(): array
    {
        return [
            'roll_no'       => strtoupper(trim((string) $this->request->getPost('roll_no'))),
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'         => trim((string) $this->request->getPost('phone')) ?: null,
            'gender'        => (string) $this->request->getPost('gender'),
            'date_of_birth' => $this->request->getPost('date_of_birth') ?: null,
            'address'       => trim((string) $this->request->getPost('address')) ?: null,
            'class_id'      => (int) $this->request->getPost('class_id'),
            'session_id'    => (int) $this->request->getPost('session_id'),
            'status'        => (string) $this->request->getPost('status'),
        ];
    }
}
