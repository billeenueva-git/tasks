<?php

namespace App\Models;

use CodeIgniter\Model;

class Task extends Model
{
    protected $table = 'tasks';
    protected $allowedFields = ['title', 'description', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $beforeInsert = ['formatStatus'];
    protected $beforeUpdate = ['formatStatus'];

    protected function formatStatus(array $data)
    {
        if (isset($data['data']['status'])) {
            $data['data']['status'] = ucfirst(strtolower($data['data']['status']));
            if (!in_array($data['data']['status'], ['Pending', 'Completed'])) {
                throw new \Exception('Invalid status value');
            }
        }
        return $data;
    }
}


