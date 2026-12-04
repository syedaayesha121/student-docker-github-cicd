<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * AdminModel
 *
 * Handles administrator accounts for authentication.
 */
class AdminModel extends Model
{
    protected $table            = 'admins';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'name',
        'username',
        'email',
        'password_hash',
    ];

    /**
     * Find an admin account by username or email.
     */
    public function findByLogin(string $login): ?array
    {
        return $this->groupStart()
            ->where('username', $login)
            ->orWhere('email', $login)
            ->groupEnd()
            ->first();
    }
}
