<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * StudentModel
 *
 * Manages student records and joins with classes and sessions.
 */
class StudentModel extends Model
{
    protected $table         = 'students';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'roll_no',
        'name',
        'email',
        'phone',
        'gender',
        'date_of_birth',
        'address',
        'class_id',
        'session_id',
        'status',
    ];

    /**
     * Build a query joining class and session labels for listing/filtering.
     */
    public function getFilteredQuery(?string $search = null, ?int $classId = null, ?int $sessionId = null): self
    {
        $builder = $this->select('students.*, classes.class_name, classes.section, sessions.session_name')
            ->join('classes', 'classes.id = students.class_id', 'left')
            ->join('sessions', 'sessions.id = students.session_id', 'left');

        if (! empty($search)) {
            $builder->groupStart()
                ->like('students.name', $search)
                ->orLike('students.roll_no', $search)
                ->orLike('students.email', $search)
                ->groupEnd();
        }

        if (! empty($classId)) {
            $builder->where('students.class_id', $classId);
        }

        if (! empty($sessionId)) {
            $builder->where('students.session_id', $sessionId);
        }

        return $builder->orderBy('students.id', 'DESC');
    }

    /**
     * Fetch a single student with class and session details.
     */
    public function findWithDetails(int $id): ?array
    {
        return $this->select('students.*, classes.class_name, classes.section, sessions.session_name')
            ->join('classes', 'classes.id = students.class_id', 'left')
            ->join('sessions', 'sessions.id = students.session_id', 'left')
            ->where('students.id', $id)
            ->first();
    }
}
