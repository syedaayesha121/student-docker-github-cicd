<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * SubjectModel
 *
 * Manages courses/subjects offered in the institution.
 */
class SubjectModel extends Model
{
    protected $table         = 'subjects';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'subject_code',
        'subject_name',
        'credit_hours',
    ];
}
