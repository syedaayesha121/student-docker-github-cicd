<?php

namespace App\Controllers;

use App\Models\GradingModel;
use App\Models\SubjectModel;

/**
 * Subjects Controller
 *
 * Manages academic subjects/courses (CRUD).
 */
class Subjects extends BaseController
{
    private SubjectModel $subjectModel;

    public function __construct()
    {
        $this->subjectModel = new SubjectModel();
    }

    public function index()
    {
        return view('subjects/index', [
            'title'      => 'Subjects',
            'activeMenu' => 'subjects',
            'subjects'   => $this->subjectModel->orderBy('subject_code', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('subjects/form', [
            'title'      => 'Add Subject',
            'activeMenu' => 'subjects',
            'subject'    => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'subject_code' => 'required|min_length[2]|max_length[30]|is_unique[subjects.subject_code]',
            'subject_name' => 'required|min_length[2]|max_length[100]',
            'credit_hours' => 'required|integer|greater_than[0]|less_than_equal_to[10]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->subjectModel->insert([
            'subject_code' => strtoupper(trim((string) $this->request->getPost('subject_code'))),
            'subject_name' => trim((string) $this->request->getPost('subject_name')),
            'credit_hours' => (int) $this->request->getPost('credit_hours'),
        ]);

        return redirect()->to('/subjects')->with('success', 'Subject added successfully.');
    }

    public function edit(int $id)
    {
        $subject = $this->subjectModel->find($id);
        if (! $subject) {
            return redirect()->to('/subjects')->with('error', 'Subject not found.');
        }

        return view('subjects/form', [
            'title'      => 'Edit Subject',
            'activeMenu' => 'subjects',
            'subject'    => $subject,
        ]);
    }

    public function update(int $id)
    {
        $subject = $this->subjectModel->find($id);
        if (! $subject) {
            return redirect()->to('/subjects')->with('error', 'Subject not found.');
        }

        $rules = [
            'subject_code' => "required|min_length[2]|max_length[30]|is_unique[subjects.subject_code,id,{$id}]",
            'subject_name' => 'required|min_length[2]|max_length[100]',
            'credit_hours' => 'required|integer|greater_than[0]|less_than_equal_to[10]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->subjectModel->update($id, [
            'subject_code' => strtoupper(trim((string) $this->request->getPost('subject_code'))),
            'subject_name' => trim((string) $this->request->getPost('subject_name')),
            'credit_hours' => (int) $this->request->getPost('credit_hours'),
        ]);

        return redirect()->to('/subjects')->with('success', 'Subject updated successfully.');
    }

    public function delete(int $id)
    {
        $gradeCount = (new GradingModel())->where('subject_id', $id)->countAllResults();
        if ($gradeCount > 0) {
            return redirect()->to('/subjects')->with('error', 'Cannot delete this subject because grade records exist for it.');
        }

        $this->subjectModel->delete($id);

        return redirect()->to('/subjects')->with('success', 'Subject deleted successfully.');
    }
}
