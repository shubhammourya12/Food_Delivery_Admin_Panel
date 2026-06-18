<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Restaurants_model extends CI_Model
{
    
    public function getAllRestaurants()
    {
        return $this->db
                    ->order_by('id', 'DESC')
                    ->get('restaurants')
                    ->result();
    }

    public function insertRestaurant($data)
    {
        return $this->db
                    ->insert('restaurants', $data);
    }

    public function getRestaurantById($id)
    {
        return $this->db
                    ->where('id', $id)
                    ->get('restaurants')
                    ->row();
    }

    public function updateRestaurant($id, $data)
    {
        return $this->db
                    ->where('id', $id);

    }
}