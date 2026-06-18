<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Order_model');
    }

    public function index()
    {
        $data['orders']=$this->Order_model->getAllOrders();

        $this->load->view('orders/index',$data);
    }

    public function view($id)
    {
        $data['order']=$this->Order_model->getOrderById($id);

        $this->load->view('orders/view',$data);
    }
}