<?php
class CategoryModel extends BaseModel {
    protected $table = 'categories';

    public function save($data, $id = null) {
        if ($id) {
            $sql = "UPDATE categories SET name=?, description=? WHERE id=?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$data['name'], $data['description'], $id]);
        } else {
            $sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$data['name'], $data['description']]);
        }
    }
}