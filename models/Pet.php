<?php

namespace models;

use core\DataBase;

class Pet
{
    protected $db;
    protected $table = 'items';
    protected $allowedGenders = ['female', 'male', 'unisex'];

    public function __construct()
    {
        $this->db = new DataBase();
    }

    public function addPet($image, $name, $description, $category_id, $gender = 'unisex')
    {
        if (!in_array($gender, $this->allowedGenders, true)) {
            $gender = 'unisex';
        }
        $row = ['image' => $image, 'name' => $name, 'description'=>$description, 'gender' => $gender, 'category_id'=>$category_id];
        return $this->db->insert($this->table, $row);
    }

    public function getAllPets($gender = null)
    {
        if ($gender !== null && in_array($gender, $this->allowedGenders, true)) {
            return $this->db->select($this->table, '*', ['gender' => $gender]);
        }
        return $this->db->select($this->table);
    }

    public function updatePet($id, $data)
    {
        $where = ['id' => $id];
        return $this->db->update($this->table, $data, $where);
    }

    public function deletePet($id)
    {
        $pet = $this->getPetById($id);
        if (!$pet) {
            return false;
        }
        $where = ['id' => $id];
        return $this->db->delete($this->table, $where);
    }

    public function getPetById($id)
    {
        $where = ['id' => $id];
        $pets = $this->db->select('items', '*', $where);
        if (!empty($pets)) {
            return $pets[0];
        } else {
            return null;
        }
    }

    public function getPetsByCategory($categoryId, $gender = null)
    {
        $where = ['category_id' => $categoryId];
        if ($gender !== null && in_array($gender, $this->allowedGenders, true)) {
            $where['gender'] = $gender;
        }
        return $this->db->select($this->table, '*', $where);
    }
}