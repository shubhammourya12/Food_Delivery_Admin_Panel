<?php
class User_model extends CI_Model
{
    public function login($email,$password)
    {
        return $this->db
                    ->where('email',$email)
                    ->where('password',$password)
                    ->get('users')
                    ->row();
    }

    public function getAllUsers()
    {
        return $this->db
                    ->order_by('id','DESC')
                    ->get('users')
                    ->result();
    }

    public function insertUser($data)
    {
        return $this->db->insert('users',$data);
    }

    public function getUserById($id)
    {
        return $this->db
                    ->where('id',$id)
                    ->get('users')
                    ->row();
    }

    public function updateUser($id,$data)
    {
        return $this->db
                    ->where('id',$id)
                    ->update('users',$data);
    }

    public function deleteUser($id)
    {
        return $this->db
                    ->where('id',$id)
                    ->delete('users');
    }
}