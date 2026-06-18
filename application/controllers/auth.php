<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->load->view('auth/login');
    }

    public function login()
    {
        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|valid_email'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required|min_length[6]'
        );

        if ($this->form_validation->run() == FALSE)
        {
            $this->load->view('auth/login');
            return;
        }

        $email    = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->User_model->login($email, $password);

        if ($user)
        {
            $this->session->set_userdata([
                'user_id'   => $user->id,
                'name'      => $user->name,
                'logged_in' => TRUE
            ]);

            redirect('dashboard');
        }
        else
        {
            $this->session->set_flashdata(
                'error',
                'Invalid Email or Password'
            );

            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}