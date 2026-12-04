<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * GradingModel
 *
 * Manages student marks, percentage calculations, and letter grades.
 */
class GradingModel extends Model
{
    protected $table         = 'grading';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'student_id',
        'subject_id',
        'session_id',
        'exam_type',
        'obtained_marks',
        'total_marks',
        'percentage',
        'grade',
        'remarks',
    ];

    /**
     * Compute percentage, letter grade, and remarks from marks.
     *
     * @return array{percentage: float, grade: string, remarks: string}
     */
    public static function calculateGrade(float $obtained, float $total): array
    {
        $percentage = $total > 0 ? round(($obtained / $total) * 100, 2) : 0.0;

        if ($percentage >= 85) {
            return ['percentage' => $percentage, 'grade' => 'A+', 'remarks' => 'Excellent'];
        }
        if ($percentage >= 75) {
            return ['percentage' => $percentage, 'grade' => 'A', 'remarks' => 'Very Good'];
        }
        if ($percentage >= 65) {
            return ['percentage' => $percentage, 'grade' => 'B', 'remarks' => 'Good'];
        }
        if ($percentage >= 55) {
            return ['percentage' => $percentage, 'grade' => 'C', 'remarks' => 'Satisfactory'];
        }
        if ($percentage >= 50) {
            return ['percentage' => $percentage, 'grade' => 'D', 'remarks' => 'Pass'];
        }

        return ['percentage' => $percentage, 'grade' => 'F', 'remarks' => 'Fail'];
    }

    /**
     * Fetch joined grading records with optional filters.
     */
    public function getFilteredRecords(?int $studentId = null, ?int $sessionId = null, ?int $subjectId = null): array
    {
        $builder = $this->select(
            'grading.*, students.roll_no, students.name AS student_name, '
            . 'classes.class_name, classes.section, '
            . 'subjects.subject_code, subjects.subject_name, subjects.credit_hours, '
            . 'sessions.session_name'
        )
            ->join('students', 'students.id = grading.student_id')
            ->join('classes', 'classes.id = students.class_id', 'left')
            ->join('subjects', 'subjects.id = grading.subject_id')
            ->join('sessions', 'sessions.id = grading.session_id');

        if (! empty($studentId)) {
            $builder->where('grading.student_id', $studentId);
        }

        if (! empty($sessionId)) {
            $builder->where('grading.session_id', $sessionId);
        }

        if (! empty($subjectId)) {
            $builder->where('grading.subject_id', $subjectId);
        }

        return $builder->orderBy('grading.id', 'DESC')->findAll();
    }
}
