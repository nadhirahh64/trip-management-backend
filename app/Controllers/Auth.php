<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        $model = new UserModel();
        $data = $this->request->getJSON(true);

        if (!$model->validate($data)) {
            return $this->response->setJSON(['errors' => $model->errors()])->setStatusCode(400);
        }

        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $model->insert($data);

        return $this->response->setJSON(['message' => 'User registered successfully']);
    }

    public function login()
    {
        $model = new UserModel();
        $data = $this->request->getJSON(true);

        $user = $model->where('email', $data['email'] ?? '')->first();

        if (!$user || !password_verify($data['password'] ?? '', $user['password'])) {
            return $this->response->setJSON(['message' => 'Invalid email or password'])->setStatusCode(401);
        }

        // Simple session-based auth
        session()->set([
            'user_id'    => $user['id'],
            'user_name'  => $user['name'],
            'user_role'  => $user['role'],
            'isLoggedIn' => true,
        ]);

        unset($user['password']);
        return $this->response->setJSON(['message' => 'Login successful', 'user' => $user]);
    }

    public function logout()
    {
        session()->destroy();
        return $this->response->setJSON(['message' => 'Logged out']);
    }

    public function me()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['message' => 'Not logged in'])->setStatusCode(401);
        }

        return $this->response->setJSON([
            'id'    => session()->get('user_id'),
            'name'  => session()->get('user_name'),
            'role'  => session()->get('user_role'),
        ]);
    }
}