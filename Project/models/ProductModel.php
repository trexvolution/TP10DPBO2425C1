<?php
class ProductModel extends BaseModel {
    protected $table = 'products';

    public function getAllWithRelations() {
        $sql = "SELECT p.*, c.name as category_name, s.company_name as supplier_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN suppliers s ON p.supplier_id = s.id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function save($data, $id = null) {
        $params = [
            $data['name'], $data['price'], $data['stock'], 
            $data['category_id'], $data['supplier_id']
        ];
        if ($id) {
            $params[] = $id;
            $sql = "UPDATE products SET name=?, price=?, stock=?, category_id=?, supplier_id=? WHERE id=?";
        } else {
            $sql = "INSERT INTO products (name, price, stock, category_id, supplier_id) VALUES (?, ?, ?, ?, ?)";
        }
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
}