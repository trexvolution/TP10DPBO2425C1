<?php
class TransactionModel extends BaseModel {
    protected $table = 'transactions';

    public function getAllWithRelations() {
        $sql = "SELECT t.*, p.name as product_name 
                FROM transactions t 
                LEFT JOIN products p ON t.product_id = p.id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function save($data, $id = null) {
        if ($id) {
            $sql = "UPDATE transactions SET product_id=?, quantity=?, transaction_date=? WHERE id=?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$data['product_id'], $data['quantity'], $data['transaction_date'], $id]);
        } else {
            $sql = "INSERT INTO transactions (product_id, quantity, transaction_date) VALUES (?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$data['product_id'], $data['quantity'], $data['transaction_date']]);
        }
    }
}
