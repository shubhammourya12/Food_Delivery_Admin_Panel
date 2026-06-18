<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Category_model');

      //  if(!$this->session->userdata('logged_in'))
        //{
       //     redirect('/');
       // }
    }

    public function index()
    {
        $data['categories'] = $this->Category_model->getAllCategories();

        $this->load->view('categories/index',$data);
    }

    public function create()
    {
        $this->load->view('categories/create');
    }

    public function store()
    {
        $data = [
            'category_name' => $this->input->post('category_name')
        ];

        $this->Category_model->insertCategory($data);

        redirect('categories');
    }

    public function edit($id)
    {
        $data['category'] = $this->Category_model->getCategoryById($id);

        $this->load->view('categories/edit',$data);
    }

    public function update($id)
    {
        $data = [
            'category_name' => $this->input->post('category_name')
        ];

        $this->Category_model->updateCategory($id,$data);

        redirect('categories');
    }

    public function delete($id)
    {
        $this->Category_model->deleteCategory($id);

        redirect('categories');
    }
}