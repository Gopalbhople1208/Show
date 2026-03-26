<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\TeacherModel;
use CodeIgniter\RESTful\ResourceController;

class TeacherController extends ResourceController
{
    public function create()
    {
        $userModel = new UserModel();
        $teacherModel = new TeacherModel();

        $req = $this->request->getJSON();

        $userId = $userModel->insert([
            'email'=>$req->email,
            'first_name'=>$req->first_name,
            'last_name'=>$req->last_name,
            'password'=>password_hash($req->password, PASSWORD_DEFAULT)
        ]);

        $teacherModel->insert([
            'user_id'=>$userId,
            'university_name'=>$req->university_name,
            'gender'=>$req->gender,
            'year_joined'=>$req->year_joined
        ]);

        return $this->respond(['message'=>'Teacher created']);
    }

    public function list()
    {
        $db = \Config\Database::connect();

        $data = $db->table('teachers')
            ->join('auth_user','auth_user.id = teachers.user_id')
            ->get()
            ->getResult();

        return $this->respond($data);
    }
}