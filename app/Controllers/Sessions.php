<?php

namespace App\Controllers;

use App\Models\SessionModel;
use App\Models\StudentModel;

/**
 * Sessions Controller
 *
 * Manages academic sessions (CRUD + activating a session).
 */
class Sessions extends BaseController
{
    private SessionModel $sessionModel;

    public function __construct()
    {
        $this->sessionModel = new SessionModel();
    }

    public function index()
    {
        return view('sessions/index', [
            'title'      => 'Academic Sessions',
            'activeMenu' => 'sessions',
            'sessions'   => $this->sessionModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('sessions/form', [
            'title'      => 'Add Academic Session',
            'activeMenu' => 'sessions',
            'session'    => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'session_name' => 'required|min_length[4]|max_length[50]|is_unique[sessions.session_name]',
            'start_date'   => 'permit_empty|valid_date[Y-m-d]',
            'end_date'     => 'permit_empty|valid_date[Y-m-d]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $isActive = $this->request->getPost('is_active') ? 1 : 0;

        $id = $this->sessionModel->insert([
            'session_name' => trim((string) $this->request->getPost('session_name')),
            'start_date'   => $this->request->getPost('start_date') ?: null,
            'end_date'     => $this->request->getPost('end_date') ?: null,
            'is_active'    => 0,
        ]);

        if ($isActive && $id) {
            $this->sessionModel->setActiveSession((int) $id);
        }

        return redirect()->to('/sessions')->with('success', 'Academic session created successfully.');
    }

    public function edit(int $id)
    {
        $session = $this->sessionModel->find($id);
        if (! $session) {
            return redirect()->to('/sessions')->with('error', 'Academic session not found.');
        }

        return view('sessions/form', [
            'title'      => 'Edit Academic Session',
            'activeMenu' => 'sessions',
            'session'    => $session,
        ]);
    }

    public function update(int $id)
    {
        $session = $this->sessionModel->find($id);
        if (! $session) {
            return redirect()->to('/sessions')->with('error', 'Academic session not found.');
        }

        $rules = [
            'session_name' => "required|min_length[4]|max_length[50]|is_unique[sessions.session_name,id,{$id}]",
            'start_date'   => 'permit_empty|valid_date[Y-m-d]',
            'end_date'     => 'permit_empty|valid_date[Y-m-d]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->sessionModel->update($id, [
            'session_name' => trim((string) $this->request->getPost('session_name')),
            'start_date'   => $this->request->getPost('start_date') ?: null,
            'end_date'     => $this->request->getPost('end_date') ?: null,
        ]);

        if ($this->request->getPost('is_active')) {
            $this->sessionModel->setActiveSession($id);
        }

        return redirect()->to('/sessions')->with('success', 'Academic session updated successfully.');
    }

    public function activate(int $id)
    {
        $session = $this->sessionModel->find($id);
        if (! $session) {
            return redirect()->to('/sessions')->with('error', 'Academic session not found.');
        }

        $this->sessionModel->setActiveSession($id);

        return redirect()->to('/sessions')->with('success', 'Active session updated to ' . $session['session_name'] . '.');
    }

    public function delete(int $id)
    {
        $studentCount = (new StudentModel())->where('session_id', $id)->countAllResults();
        if ($studentCount > 0) {
            return redirect()->to('/sessions')->with('error', 'Cannot delete this session because students are enrolled in it.');
        }

        $this->sessionModel->delete($id);

        return redirect()->to('/sessions')->with('success', 'Academic session deleted successfully.');
    }
}
