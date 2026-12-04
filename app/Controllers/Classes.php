<?php

namespace App\Controllers;

use App\Models\ClassModel;
use App\Models\StudentModel;

/**
 * Classes Controller
 *
 * Manages academic classes / cohorts (CRUD).
 */
class Classes extends BaseController
{
    private ClassModel $classModel;

    public function __construct()
    {
        $this->classModel = new ClassModel();
    }

    public function index()
    {
        return view('classes/index', [
            'title'      => 'Classes',
            'activeMenu' => 'classes',
            'classes'    => $this->classModel->getAllWithStudentCount(),
        ]);
    }

    public function create()
    {
        return view('classes/form', [
            'title'      => 'Add Class',
            'activeMenu' => 'classes',
            'classItem'  => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'class_name'  => 'required|min_length[2]|max_length[100]',
            'section'     => 'permit_empty|max_length[30]',
            'description' => 'permit_empty|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->classModel->insert([
            'class_name'  => trim((string) $this->request->getPost('class_name')),
            'section'     => trim((string) $this->request->getPost('section')) ?: null,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ]);

        return redirect()->to('/classes')->with('success', 'Class added successfully.');
    }

    public function edit(int $id)
    {
        $classItem = $this->classModel->find($id);
        if (! $classItem) {
            return redirect()->to('/classes')->with('error', 'Class not found.');
        }

        return view('classes/form', [
            'title'      => 'Edit Class',
            'activeMenu' => 'classes',
            'classItem'  => $classItem,
        ]);
    }

    public function update(int $id)
    {
        $classItem = $this->classModel->find($id);
        if (! $classItem) {
            return redirect()->to('/classes')->with('error', 'Class not found.');
        }

        $rules = [
            'class_name'  => 'required|min_length[2]|max_length[100]',
            'section'     => 'permit_empty|max_length[30]',
            'description' => 'permit_empty|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->classModel->update($id, [
            'class_name'  => trim((string) $this->request->getPost('class_name')),
            'section'     => trim((string) $this->request->getPost('section')) ?: null,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ]);

        return redirect()->to('/classes')->with('success', 'Class updated successfully.');
    }

    public function delete(int $id)
    {
        $studentCount = (new StudentModel())->where('class_id', $id)->countAllResults();
        if ($studentCount > 0) {
            return redirect()->to('/classes')->with('error', 'Cannot delete this class while students are assigned to it.');
        }

        $this->classModel->delete($id);

        return redirect()->to('/classes')->with('success', 'Class deleted successfully.');
    }
}
