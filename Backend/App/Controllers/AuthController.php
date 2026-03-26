<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class AuthController extends ResourceController
{
    public function register()
    {
        $model = new UserModel();

        $data = [
            'email' => $this->request->getJSON()->email,
            'first_name' => $this->request->getJSON()->first_name,
            'last_name' => $this->request->getJSON()->last_name,
            'password' => password_hash($this->request->getJSON()->password, PASSWORD_DEFAULT)
        ];

        $model->save($data);

        return $this->respond(['message'=>'Registered']);
    }

    public function login()
    {
        $model = new UserModel();

        $email = $this->request->getJSON()->email;
        $password = $this->request->getJSON()->password;

        $user = $model->where('email',$email)->first();

        if(!$user || !password_verify($password,$user['password'])){
            return $this->fail('Invalid login');
        }

        $token = base64_encode($email);

        return $this->respond([
            'token'=>$token,
            'user'=>$user
        ]);
    }
}