<h3><?= $action == 'edit' ? 'Edit' : 'Tambah' ?> Kategori</h3>
<form method="POST" action="index.php?page=categories&action=store">
    <?php if (isset($data['id'])): ?> <input type="hidden" name="id" value="<?= $data['id'] ?>"> <?php endif; ?>
    <label>Nama:</label><br>
    <input type="text" name="name" value="<?= $data['name'] ?? '' ?>" required><br><br>
    <label>Deskripsi:</label><br>
    <textarea name="description"><?= $data['description'] ?? '' ?></textarea><br><br>
    <button type="submit">Simpan</button>
</form>
