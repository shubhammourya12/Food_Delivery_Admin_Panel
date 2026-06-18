<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Foods extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Food_model');
        $this->load->model('Category_model');
        $this->load->model('Restaurants_model');
    }

    public function index()
    {
        $data['foods'] = $this->Food_model->getAllFoods();

        $this->load->view('foods/index', $data);
    }


    public function create()
    {
        $data['categories']=$this->db->get('categories')->result();
        $data['restaurants']=$this->db->get('restaurants')->result();

        $this->load->view('foods/create',$data);
    }

    public function store()
    {
        $image='';

        if(!empty($_FILES['image']['name']))
        {
            $config['upload_path']='./uploads/';
            $config['allowed_types']='jpg|jpeg|png';

            $this->load->library('upload',$config);

            if($this->upload->do_upload('image'))
            {
                $image=$this->upload->data('file_name');
            }
        }

        $data=[
            'food_name'=>$this->input->post('food_name'),
            'category_id'=>$this->input->post('category_id'),
            'restaurant_id'=>$this->input->post('restaurant_id'),
            'price'=>$this->input->post('price'),
            'image'=>$image,
            'description'=>$this->input->post('description')
        ];

        $this->Food_model->insertFood($data);

        redirect('foods');
    }

    public function edit($id)
    {
        $data['food']=$this->Food_model->getFoodById($id);
        $data['categories']=$this->db->get('categories')->result();
        $data['restaurants']=$this->db->get('restaurants')->result();

        $this->load->view('foods/edit',$data);
    }

    public function update($id)
    {
        $data=[
            'food_name'=>$this->input->post('food_name'),
            'category_id'=>$this->input->post('category_id'),
            'restaurant_id'=>$this->input->post('restaurant_id'),
            'price'=>$this->input->post('price'),
            'description'=>$this->input->post('description')
        ];

        $this->Food_model->updateFood($id,$data);

        redirect('foods');
    }

    public function delete($id)
    {
        $this->Food_model->deleteFood($id);

        redirect('foods');
    }
}