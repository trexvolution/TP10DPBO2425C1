<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Gudang MVVM</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        nav { background: #333; padding: 10px; margin-bottom: 20px; }
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn-add { background: #28a745; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; }
        button { cursor: pointer; padding: 5px 10px; }
    </style>
</head>
<body>
    <nav>
        <a href="index.php?page=home">Home</a>
        <a href="index.php?page=categories">Kategori</a>
        <a href="index.php?page=suppliers">Supplier</a>
        <a href="index.php?page=products">Produk</a>
        <a href="index.php?page=transactions">Transaksi</a>
    </nav>
    
    <?php include $content; ?> 
</body>
</html>
