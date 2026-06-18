<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Dashboard extends CI_Controller
{
   public function __construct()
{
    parent::__construct();

    if(!$this->session->userdata('logged_in'))
    {
        redirect('Dashboard');
    }

    $this->load->model('Dashboard_model');
}

    public function index()
    {
        
        $data['users']
        = $this->Dashboard_model->totalUsers();

        $data['foods']
        = $this->Dashboard_model->totalFoods();

        $data['restaurants']
        = $this->Dashboard_model->totalRestaurants();

        $data['orders']
        = $this->Dashboard_model->totalOrders();

        $data['revenue']
        = $this->Dashboard_model->totalRevenue();

        $this->load->view('dashboard/index',$data);
    }
}
