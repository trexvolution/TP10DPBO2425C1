<h3>Data Produk</h3>
<a href="index.php?page=products&action=create" class="btn-add">Tambah Produk</a>
<table>
    <thead>
        <tr><th>Nama</th><th>Kategori</th><th>Supplier</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php foreach ($dataList as $row): ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['category_name'] ?></td>
            <td><?= $row['supplier_name'] ?></td>
            <td><?= number_format($row['price']) ?></td>
            <td><?= $row['stock'] ?></td>
            <td>
                <a href="index.php?page=products&action=edit&id=<?= $row['id'] ?>">Edit</a> | 
                <a href="index.php?page=products&action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>