<h3><?= $action == 'edit' ? 'Edit' : 'Tambah' ?> Produk</h3>
<form method="POST" action="index.php?page=products&action=store">
    <?php if (isset($data['id'])): ?> <input type="hidden" name="id" value="<?= $data['id'] ?>"> <?php endif; ?>
    <label>Nama:</label><br>
    <input type="text" name="name" value="<?= $data['name'] ?? '' ?>" required><br><br>
    <label>Harga:</label><br>
    <input type="number" name="price" value="<?= $data['price'] ?? '' ?>" required><br><br>
    <label>Stok:</label><br>
    <input type="number" name="stock" value="<?= $data['stock'] ?? '' ?>" required><br><br>
    <label>Kategori:</label><br>
    <select name="category_id">
        <?php 
        // Dapatkan ID kategori yang sedang diedit, default 0 jika aksi Tambah
        $selected_category_id = $data['category_id'] ?? 0;
        foreach ($categories as $c): 
        ?>
            <option 
                value="<?= $c['id'] ?>" 
                <?= ($selected_category_id == $c['id']) ? 'selected' : '' ?>
            >
                <?= $c['name'] ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>
    <label>Supplier:</label><br>
    <select name="supplier_id">
        <?php 
        // Dapatkan ID supplier yang sedang diedit, default 0 jika aksi Tambah
        $selected_supplier_id = $data['supplier_id'] ?? 0;
        foreach ($suppliers as $s): 
        ?>
            <option 
                value="<?= $s['id'] ?>" 
                <?= ($selected_supplier_id == $s['id']) ? 'selected' : '' ?>
            >
                <?= $s['company_name'] ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>
    <button type="submit">Simpan</button>
</form>