<?php

namespace App\Models;

use App\Model;

class Customer extends Model
{
    public function getAll()
    {
        $stmt = $this->connection->createQueryBuilder();
        $stmt->select('cus.*', 'c.name as category_name')->from('customers', 'cus')->innerJoin('cus', 'categories', 'c', 'c.id = cus.category_id')->orderBy('cus.id', 'DESC');
        return $stmt->fetchAllAssociative();
    }

    public function getById($id)
    {
        $stmt = $this->connection->createQueryBuilder();
        $stmt->select('cus.*', 'c.name as category_name')->from('customers', 'cus')->innerJoin('cus', 'categories', 'c', 'c.id = cus.category_id')->where('cus.id = :id');
        $stmt->setParameter('id', $id);
        return $stmt->fetchAssociative();
    }

    public function insert($data)
    {
        return $this->connection->insert('customers', $data);
    }

    public function update($data, $where)
    {
        return $this->connection->update('customers', $data, $where);
    }

    public function delete($where)
    {
        return $this->connection->delete('customers', $where);
    }
}
