<h3>Riwayat Transaksi</h3>
<a href="index.php?page=transactions&action=create" class="btn-add">Tambah Transaksi</a>
<table>
    <thead>
        <tr><th>ID</th><th>Produk</th><th>Qty</th><th>Tanggal</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php foreach ($dataList as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['product_name'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= $row['transaction_date'] ?></td>
            <td>
                <a href="index.php?page=transactions&action=edit&id=<?= $row['id'] ?>">Edit</a> | 
                <a href="index.php?page=transactions&action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
