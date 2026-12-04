<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * SessionModel
 *
 * Manages academic sessions (e.g. 2026-2027) and active session state.
 */
class SessionModel extends Model
{
    protected $table         = 'sessions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'session_name',
        'start_date',
        'end_date',
        'is_active',
    ];

    /**
     * Return the currently active academic session, if any.
     */
    public function getActiveSession(): ?array
    {
        return $this->where('is_active', 1)->first();
    }

    /**
     * Set a single session as active and deactivate all others.
     */
    public function setActiveSession(int $id): bool
    {
        $db = $this->db;
        $db->transStart();
        $db->table($this->table)->update(['is_active' => 0]);
        $db->table($this->table)->where('id', $id)->update(['is_active' => 1]);
        $db->transComplete();

        return $db->transStatus();
    }
}
