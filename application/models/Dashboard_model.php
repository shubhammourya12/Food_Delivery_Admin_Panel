<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    public function totalUsers()
    {
        return $this->db->count_all('users');
    }

    public function totalFoods()
    {
        return $this->db->count_all('foods');
    }

    public function totalRestaurants()
    {
        return $this->db->count_all('restaurants');
    }

    public function totalOrders()
    {
        return $this->db->count_all('orders');
    }

    public function totalRevenue()
    {
        $this->db->select_sum('total_amount');
        $result = $this->db->get('orders')->row();

        return $result->total_amount ?? 0;
    }
}