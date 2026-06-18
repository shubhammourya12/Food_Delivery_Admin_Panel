<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Restaurants extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

      //  if(!$this->session->userdata('logged_in'))
      //  {
      //      redirect('/');
      //  }

        $this->load->model('Restaurants_model');
    }

    public function index()
    {
        $data['restaurants'] =
        $this->Restaurants_model->getAllRestaurants();

        $this->load->view(
            'restaurants/index',
            $data
        );
    }

    public function create()
    {
        $this->load->view('restaurants/create');
    }

    public function store()
    {
        $data = [

            'restaurant_name' =>
            $this->input->post('restaurant_name'),

            'owner_name' =>
            $this->input->post('owner_name'),

            'email' =>
            $this->input->post('email'),

            'phone' =>
            $this->input->post('phone'),

            'address' =>
            $this->input->post('address'),

            'status' =>
            $this->input->post('status')
        ];

        $this->Restaurants_model->insertRestaurant($data);

        redirect('restaurants');
    }

    public function edit($id)
    {
        $data['restaurant'] =
        $this->Restaurants_model->getRestaurantById($id);

        $this->load->view(
            'restaurants/edit',
            $data
        );
    }

    public function update($id)
    {
        $data = [

            'restaurant_name' =>
            $this->input->post('restaurants_name'),

            'owner_name' =>
            $this->input->post('owner_name'),

            'email' =>
            $this->input->post('email'),

            'phone' =>
            $this->input->post('phone'),

            'address' =>
            $this->input->post('address'),

            'status' =>
            $this->input->post('status')
        ];

        $this->Restaurants_model
             ->updateRestaurant($id,$data);

        redirect('restaurants');
    }

    public function delete($id)
    {
        $this->Restaurants_model
             ->deleteRestaurant($id);

        redirect('restaurants');
    }
}