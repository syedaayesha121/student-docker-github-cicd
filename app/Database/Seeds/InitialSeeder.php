<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * InitialSeeder
 *
 * Populates default Admin account and sample academic data for testing.
 */
class InitialSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Default Admin (password: admin123)
        if ($this->db->table('admins')->countAllResults() === 0) {
            $this->db->table('admins')->insert([
                'name'          => 'System Administrator',
                'username'      => 'admin',
                'email'         => 'admin@sms.local',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }

        // 2. Academic Sessions
        if ($this->db->table('sessions')->countAllResults() === 0) {
            $this->db->table('sessions')->insertBatch([
                [
                    'session_name' => '2025-2026',
                    'start_date'   => '2025-09-01',
                    'end_date'     => '2026-06-30',
                    'is_active'    => 0,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ],
                [
                    'session_name' => '2026-2027',
                    'start_date'   => '2026-09-01',
                    'end_date'     => '2027-06-30',
                    'is_active'    => 1,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ],
            ]);
        }

        // 3. Classes
        if ($this->db->table('classes')->countAllResults() === 0) {
            $this->db->table('classes')->insertBatch([
                [
                    'class_name'  => 'BS Software Engineering',
                    'section'     => 'Semester 1',
                    'description' => 'First semester Software Engineering cohort',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'class_name'  => 'BS Software Engineering',
                    'section'     => 'Semester 3',
                    'description' => 'Third semester Software Engineering cohort',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'class_name'  => 'BS Computer Science',
                    'section'     => 'Semester 1',
                    'description' => 'First semester Computer Science cohort',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
            ]);
        }

        // 4. Subjects
        if ($this->db->table('subjects')->countAllResults() === 0) {
            $this->db->table('subjects')->insertBatch([
                [
                    'subject_code' => 'SE-101',
                    'subject_name' => 'Introduction to Software Engineering',
                    'credit_hours' => 3,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ],
                [
                    'subject_code' => 'CS-102',
                    'subject_name' => 'Object-Oriented Programming',
                    'credit_hours' => 4,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ],
                [
                    'subject_code' => 'DB-201',
                    'subject_name' => 'Database Management Systems',
                    'credit_hours' => 3,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ],
                [
                    'subject_code' => 'WEB-204',
                    'subject_name' => 'Web Application Development',
                    'credit_hours' => 3,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ],
            ]);
        }

        // 5. Sample Students & Grades
        $activeSession = $this->db->table('sessions')->where('is_active', 1)->get()->getRowArray();
        $firstClass    = $this->db->table('classes')->orderBy('id', 'ASC')->get()->getRowArray();
        $secondClass   = $this->db->table('classes')->orderBy('id', 'DESC')->get()->getRowArray();

        if ($activeSession && $firstClass && $this->db->table('students')->countAllResults() === 0) {
            $this->db->table('students')->insertBatch([
                [
                    'roll_no'       => 'SE-2026-001',
                    'name'          => 'Ayesha Khan',
                    'email'         => 'ayesha.khan@example.edu',
                    'phone'         => '0300-1122334',
                    'gender'        => 'Female',
                    'date_of_birth' => '2005-04-14',
                    'address'       => '12 University Road, Campus Town',
                    'class_id'      => $firstClass['id'],
                    'session_id'    => $activeSession['id'],
                    'status'        => 'Active',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
                [
                    'roll_no'       => 'SE-2026-002',
                    'name'          => 'Bilal Ahmed',
                    'email'         => 'bilal.ahmed@example.edu',
                    'phone'         => '0312-9988776',
                    'gender'        => 'Male',
                    'date_of_birth' => '2004-11-22',
                    'address'       => '45 Model Avenue',
                    'class_id'      => $firstClass['id'],
                    'session_id'    => $activeSession['id'],
                    'status'        => 'Active',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
                [
                    'roll_no'       => 'CS-2026-003',
                    'name'          => 'Sara Malik',
                    'email'         => 'sara.malik@example.edu',
                    'phone'         => '0321-5544332',
                    'gender'        => 'Female',
                    'date_of_birth' => '2005-08-05',
                    'address'       => '88 Garden Block',
                    'class_id'      => $secondClass ? $secondClass['id'] : $firstClass['id'],
                    'session_id'    => $activeSession['id'],
                    'status'        => 'Active',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
            ]);
        }

        if ($activeSession && $this->db->table('grading')->countAllResults() === 0) {
            $students = $this->db->table('students')->get()->getResultArray();
            $subjects = $this->db->table('subjects')->get()->getResultArray();

            if (! empty($students) && count($subjects) >= 2) {
                $this->db->table('grading')->insertBatch([
                    [
                        'student_id'     => $students[0]['id'],
                        'subject_id'     => $subjects[0]['id'],
                        'session_id'     => $activeSession['id'],
                        'exam_type'      => 'Final Exam',
                        'obtained_marks' => 88.00,
                        'total_marks'    => 100.00,
                        'percentage'     => 88.00,
                        'grade'          => 'A+',
                        'remarks'        => 'Excellent',
                        'created_at'     => $now,
                        'updated_at'     => $now,
                    ],
                    [
                        'student_id'     => $students[0]['id'],
                        'subject_id'     => $subjects[1]['id'],
                        'session_id'     => $activeSession['id'],
                        'exam_type'      => 'Final Exam',
                        'obtained_marks' => 79.00,
                        'total_marks'    => 100.00,
                        'percentage'     => 79.00,
                        'grade'          => 'A',
                        'remarks'        => 'Very Good',
                        'created_at'     => $now,
                        'updated_at'     => $now,
                    ],
                    [
                        'student_id'     => $students[1]['id'],
                        'subject_id'     => $subjects[0]['id'],
                        'session_id'     => $activeSession['id'],
                        'exam_type'      => 'Final Exam',
                        'obtained_marks' => 68.00,
                        'total_marks'    => 100.00,
                        'percentage'     => 68.00,
                        'grade'          => 'B',
                        'remarks'        => 'Good',
                        'created_at'     => $now,
                        'updated_at'     => $now,
                    ],
                ]);
            }
        }
    }
}
