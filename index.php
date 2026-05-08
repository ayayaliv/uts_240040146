<?php
//240040146_Dewa Ayu Dwicahya Dewanti
require_once 'produk.php';
$app = new Produk();

$notif = "";
if (isset($_POST['update_stok'])) {
    $notif = $app->kurangiStok($_POST['id_produk'], $_POST['jumlah_beli']);
}

$daftarProduk = $app->tampilkanSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Inventaris</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        .alert { color: #721c24; background-color: #f8d7da; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>Sistem Inventaris Produk</h2>
    
    <?php if($notif): ?>
        <p class="alert"><?= $notif; ?></p>
    <?php endif; ?>

    <table>
        <tr>
            <th>Produk</th>
            <th>Jenis</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Jumlah Terjual</th>
        </tr>
        <?php while($item = $daftarProduk->fetch_assoc()): ?>
        <tr>
            <td><?= $item['nama_produk']; ?></td>
            <td><?= $item['jenis']; ?></td>
            <td><?= $item['stok']; ?></td>
            <td><?= $app->cekStatusStok($item['stok']); ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id_produk" value="<?= $item['id']; ?>">
                    <input type="number" name="jumlah_beli" placeholder="Jumlah" required>
                    <button type="submit" name="update_stok">Kurangi Stok</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>