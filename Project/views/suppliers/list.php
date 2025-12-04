<h3>Data Supplier</h3>
<a href="index.php?page=suppliers&action=create" class="btn-add">Tambah Supplier</a>
<table>
    <thead>
        <tr><th>ID</th><th>Perusahaan</th><th>Email</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php foreach ($dataList as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['company_name'] ?></td>
            <td><?= $row['contact_email'] ?></td>
            <td>
                <a href="index.php?page=suppliers&action=edit&id=<?= $row['id'] ?>">Edit</a> | 
                <a href="index.php?page=suppliers&action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
