<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Users;

class LoginController extends BaseController
{
    protected $model;

    public function __construct() {
        $this->model = new Users();
        $this->helpers = ['form', 'url'];
    }
    public function index()
    {
        $data = [
        'title' => 'Login Form'
        ];
        return view('users/login', $data);
    }
    public function auth()
    {
        $session = session();
        $model = new Users();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $data = $model->where('user_email', $email)->first();
        if($data){
        $pass = $data['user_password'];
        $verify_pass = password_verify($password, $pass);
        if($verify_pass){
        $ses_data = [
        'user_id' => $data['user_id'],
        'user_name' => $data['user_name'],
        'user_email' => $data['user_email'],
        'logged_in' => TRUE
        ];
        $session->set($ses_data);
        return redirect()->to('/dashboard');
        }else{
        $session->setFlashdata('msg', 'Wrong Password');
        return redirect()->to('/login');
        }
        }else{
        $session->setFlashdata('msg', 'Email not Found');
        return redirect()->to('/login');
        }
    }
    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login');
    }

}
