<h3><?= $action == 'edit' ? 'Edit' : 'Tambah' ?> Supplier</h3>
<form method="POST" action="index.php?page=suppliers&action=store">
    <?php if (isset($data['id'])): ?> <input type="hidden" name="id" value="<?= $data['id'] ?>"> <?php endif; ?>
    <label>Perusahaan:</label><br>
    <input type="text" name="company_name" value="<?= $data['company_name'] ?? '' ?>" required><br><br>
    <label>Email:</label><br>
    <input type="email" name="contact_email" value="<?= $data['contact_email'] ?? '' ?>" required><br><br>
    <button type="submit">Simpan</button>
</form>