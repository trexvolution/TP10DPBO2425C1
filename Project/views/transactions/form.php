<h3><?= $action == 'edit' ? 'Edit' : 'Tambah' ?> Transaksi</h3>
<form method="POST" action="index.php?page=transactions&action=store">
    <?php if (isset($data['id'])): ?> <input type="hidden" name="id" value="<?= $data['id'] ?>"> <?php endif; ?>
    
    <label>Produk:</label><br>
    <select name="product_id">
        <?php 
        // Dapatkan ID produk yang sedang diedit, default 0 jika aksi Tambah
        $selected_product_id = $data['product_id'] ?? 0;
        foreach ($products as $p): 
        ?>
            <option 
                value="<?= $p['id'] ?>" 
                <?= ($selected_product_id == $p['id']) ? 'selected' : '' ?>
            >
                <?= $p['name'] ?> (Stok: <?= $p['stock'] ?>)
            </option>
        <?php endforeach; ?>
    </select><br><br>
    
    <label>Jumlah Keluar:</label><br>
    <input type="number" name="quantity" value="<?= $data['quantity'] ?? '' ?>" required><br><br>
    <label>Tanggal:</label><br>
    <input type="date" name="transaction_date" value="<?= $data['transaction_date'] ?? date('Y-m-d') ?>" required><br><br>
    <button type="submit">Simpan</button>
</form>