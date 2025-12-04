<h3>Data Kategori</h3>
<a href="index.php?page=categories&action=create" class="btn-add">Tambah Kategori</a>
<table>
    <thead>
        <tr><th>ID</th><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php foreach ($dataList as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['description'] ?></td>
            <td>
                <a href="index.php?page=categories&action=edit&id=<?= $row['id'] ?>">Edit</a> | 
                <a href="index.php?page=categories&action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
