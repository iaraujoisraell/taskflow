<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'name', 'email', 'password', 'avatar', 'role',
        'status', 'last_login', 'reset_token', 'reset_expires'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name'     => 'required|min_length[2]|max_length[100]',
        'email'    => 'required|valid_email|max_length[150]',
        'password' => 'required|min_length[6]',
    ];

    protected $validationMessages = [
        'name'     => ['required' => 'Nome é obrigatório.', 'min_length' => 'Nome deve ter no mínimo 2 caracteres.'],
        'email'    => ['required' => 'E-mail é obrigatório.', 'valid_email' => 'E-mail inválido.'],
        'password' => ['required' => 'Senha é obrigatória.', 'min_length' => 'Senha deve ter no mínimo 6 caracteres.'],
    ];

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password']) && $data['data']['password'] !== '') {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        } elseif (isset($data['data']['password'])) {
            unset($data['data']['password']);
        }
        return $data;
    }

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->where('status', 1)->first();
    }

    public function verifyPassword(string $plain, string $hash): bool
    {
        return password_verify($plain, $hash);
    }

    public function updateLastLogin(int $id): void
    {
        $this->update($id, ['last_login' => date('Y-m-d H:i:s')]);
    }

    public function getActiveUsers(): array
    {
        return $this->where('status', 1)->orderBy('name')->findAll();
    }

    public function getStats(): array
    {
        return [
            'total'   => $this->countAll(),
            'active'  => $this->where('status', 1)->countAllResults(),
            'admins'  => $this->where('role', 'admin')->countAllResults(),
        ];
    }
}
