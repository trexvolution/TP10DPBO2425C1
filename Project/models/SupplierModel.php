<?php
class SupplierModel extends BaseModel {
    protected $table = 'suppliers';

    public function save($data, $id = null) {
        if ($id) {
            $sql = "UPDATE suppliers SET company_name=?, contact_email=? WHERE id=?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$data['company_name'], $data['contact_email'], $id]);
        } else {
            $sql = "INSERT INTO suppliers (company_name, contact_email) VALUES (?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$data['company_name'], $data['contact_email']]);
        }
    }
}