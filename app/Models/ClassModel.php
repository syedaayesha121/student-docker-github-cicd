<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * ClassModel
 *
 * Manages academic classes/programs and sections.
 */
class ClassModel extends Model
{
    protected $table         = 'classes';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'class_name',
        'section',
        'description',
    ];

    /**
     * Fetch all classes along with their enrolled student counts.
     */
    public function getAllWithStudentCount(): array
    {
        return $this->select('classes.*, COUNT(students.id) AS student_count')
            ->join('students', 'students.class_id = classes.id', 'left')
            ->groupBy('classes.id')
            ->orderBy('classes.class_name', 'ASC')
            ->orderBy('classes.section', 'ASC')
            ->findAll();
    }
}
