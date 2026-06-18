<?php
class Food_model extends CI_Model
{
    public function getAllFoods()
    {
        $this->db->select('foods.*,categories.category_name,restaurants.restaurant_name');
        $this->db->from('foods');
        $this->db->join('categories','categories.id=foods.category_id');
        $this->db->join('restaurants','restaurants.id=foods.restaurant_id');

        return $this->db->get()->result();
    }

    public function insertFood($data)
    {
        return $this->db->insert('foods',$data);
    }

    public function getFoodById($id)
    {
        return $this->db
                    ->where('id',$id)
                    ->get('foods')
                    ->row();
    }

    public function updateFood($id,$data)
    {
        return $this->db
                    ->where('id',$id)
                    ->update('foods',$data);
    }

    public function deleteFood($id)
    {
        return $this->db
                    ->where('id',$id)
                    ->delete('foods');
    }
}