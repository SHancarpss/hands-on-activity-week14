<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    public function index()
    {
        return view('user_profile');
    }

    public function upload()
    {
    
        $rules = [
            'avatar' => [
                'label' => 'Image File',
                'rules' => 'uploaded[avatar]|is_image[avatar]|mime_in[avatar,image/jpg,image/jpeg,image/png]|max_size[avatar,1024]',
            ],
        ];

        if (!$this->validate($rules)) {
            // Return errors if validation fails
            return "Validation failed: " . $this->validator->listErrors() . "<br><a href='" . base_url('/') . "'>Back</a>";
        }

    
        $file = $this->request->getFile('avatar');
        $username = $this->request->getPost('username');

        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads', $newName);

            $model = new UserModel();
            $model->save([
                'username'    => $username,
                'avatar_path' => $newName
            ]);

            return "Upload successful! <br> <a href='" . base_url('user/viewUsers') . "'>View all users</a>";
        }
        return "Upload failed.";
    }

    public function viewUsers()
    {
        $model = new UserModel();
        
        
        $data['users'] = $model->paginate(5);
        $data['pager'] = $model->pager;
        
        return view('user_list', $data);
    }
}