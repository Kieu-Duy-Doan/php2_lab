<?php

namespace App\Models;

use App\Model;

class Category extends Model
{
    public function getAll()
    {
        $stmt = $this->connection->createQueryBuilder();
        $stmt->select('*')->from('categories')->orderBy('id', 'DESC');
        return $stmt->fetchAllAssociative();
    }

    public function getById($id)
    {
        $stmt = $this->connection->createQueryBuilder();
        $stmt->select('*')->from('categories')->where('id = :id');
        $stmt->setParameter('id', $id);
        return $stmt->fetchAssociative();
    }

    public function insert($data)
    {
        return $this->connection->insert('categories', $data);
    }

    public function update($data, $where)
    {
        return $this->connection->update('categories', $data, $where);
    }

    public function delete($where)
    {
        return $this->connection->delete('categories', $where);
    }
}
