<?php
class Order_model extends CI_Model
{
    public function getAllOrders()
    {
        return $this->db
                    ->order_by('id','DESC')
                    ->get('orders')
                    ->result();
    }

    public function getOrderById($id)
    {
        return $this->db
                    ->where('id',$id)
                    ->get('orders')
                    ->row();
    }
}