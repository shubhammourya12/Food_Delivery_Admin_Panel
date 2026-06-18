<?php
class Category_model extends CI_Model
{
    public function getAllCategories()
    {
        return $this->db
                    ->order_by('id','DESC')
                    ->get('categories')
                    ->result();
    }

    public function insertCategory($data)
    {
        return $this->db
                    ->insert('categories',$data);
    }

    public function getCategoryById($id)
    {
        return $this->db
                    ->where('id',$id)
                    ->get('categories')
                    ->row();
    }

    public function updateCategory($id,$data)
    {
        return $this->db
                    ->where('id',$id)
                    ->update('categories',$data);
    }

    public function deleteCategory($id)
    {
        return $this->db
                    ->where('id',$id)
                    ->delete('categories');
    }
}