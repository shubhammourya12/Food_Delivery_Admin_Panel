<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('User_model');
    }

    public function index()
    {
        $data['users']=$this->User_model->getAllUsers();

        $this->load->view('users/index',$data);
    }

    public function create()
    {
        $this->load->view('users/create');
    }

    public function store()
    {
        $data=[
            'name'=>$this->input->post('name'),
            'email'=>$this->input->post('email'),
            'phone'=>$this->input->post('phone'),
            'password'=>$this->input->post('password'),
            'role'=>$this->input->post('role'),
            'status'=>$this->input->post('status')
        ];

        $this->User_model->insertUser($data);

        redirect('users');
    }

    public function edit($id)
    {
        $data['user']=$this->User_model->getUserById($id);

        $this->load->view('users/edit',$data);
    }

    public function update($id)
    {
        $data=[
            'name'=>$this->input->post('name'),
            'email'=>$this->input->post('email'),
            'phone'=>$this->input->post('phone'),
            'role'=>$this->input->post('role'),
            'status'=>$this->input->post('status')
        ];

        $this->User_model->updateUser($id,$data);

        redirect('users');
    }

    public function delete($id)
    {
        $this->User_model->deleteUser($id);

        redirect('users');
    }
}