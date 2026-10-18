<?php
session_start();
include('baglan.php');

if(!isset($_SESSION['admin_giris'])){
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sorgu = $db->prepare("SELECT * FROM urunler WHERE id = ?");
$sorgu->execute([$id]);
$urun = $sorgu->fetch(PDO::FETCH_ASSOC);

if(!$urun) {
    header("Location: admin.php");
    exit;
}

$mesaj = "";

if($_POST){
    // 1. Formdan güncellenmiş yeni verileri alıyoruz
    $urun_adi  = $_POST['urun_adi'];
    $kategori  = $_POST['kategori'];
    $resim_url = $_POST['resim_url'];
    $aciklama  = $_POST['aciklama'];
    $menzil    = $_POST['menzil'];
    $azami_hiz = $_POST['azami_hiz'];
    $uretici   = $_POST['uretici'];

    // 2. Ürün adı ve kategori boş değilse veritabanını güncelle
    if(!empty($urun_adi) && !empty($kategori)){
        
        // UPDATE SORGUSU BURASI:
        $guncelle = $db->prepare("UPDATE urunler SET urun_adi = ?, kategori = ?, resim_url = ?, aciklama = ?, menzil = ?, azami_hiz = ?, uretici = ? WHERE id = ?");
        
        // Soru işaretlerinin (?) yerine sırasıyla güncel verileri ve en sona ürünün ID'sini yolluyoruz
        $guncelle->execute([$urun_adi, $kategori, $resim_url, $aciklama, $menzil, $azami_hiz, $uretici, $id]);
        
        $mesaj = "<div style='background-color: #2a9d8f; color: white; padding: 10px; border-radius: 5px; margin-bottom: 15px;'>Ürün başarıyla güncellendi!</div>";
        
        // Güncel veriyi sayfada hemen gösterebilmek için tekrar çekiyoruz
        $sorgu->execute([$id]);
        $urun = $sorgu->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Düzenle - Admin Paneli</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Yönetim Paneli - Ürün Düzenle</h1>
        <nav>
            <a href="admin.php">Paneline Dön</a>
            <a href="cikis.php" style="color: #e63946;">Çıkış Yap</a>
        </nav>
    </header>

    <main style="max-width: 600px; margin: 40px auto; padding: 25px; background-color: #1c2541; border-radius: 8px;">
        <h2>Ürün Bilgilerini Güncelle</h2>
        <br>
        <?php echo $mesaj; ?>

        <form action="" method="POST">
            <label>Ürün Adı:</label>
            <input type="text" name="urun_adi" value="<?php echo htmlspecialchars($urun['urun_adi']); ?>" required>

            <label>Kategori:</label>
            <select name="kategori">
                <option value="Hava" <?php echo $urun['kategori'] == 'Hava' ? 'selected' : ''; ?>>Hava Araçları</option>
                <option value="Kara" <?php echo $urun['kategori'] == 'Kara' ? 'selected' : ''; ?>>Kara Araçları</option>
                <option value="Deniz" <?php echo $urun['kategori'] == 'Deniz' ? 'selected' : ''; ?>>Deniz Araçları</option>
            </select>

            <label>Resim Dosya Adı / Linki:</label>
            <input type="text" name="resim_url" value="<?php echo htmlspecialchars($urun['resim_url']); ?>">

            <label>Açıklama:</label>
            <textarea name="aciklama" rows="5"><?php echo htmlspecialchars($urun['aciklama']); ?></textarea>

            <label>Menzil:</label>
            <input type="text" name="menzil" value="<?php echo htmlspecialchars($urun['menzil'] ?? ''); ?>">

            <label>Azami Hız:</label>
            <input type="text" name="azami_hiz" value="<?php echo htmlspecialchars($urun['azami_hiz'] ?? ''); ?>">

            <label>Üretici / Firma:</label>
            <input type="text" name="uretici" value="<?php echo htmlspecialchars($urun['uretici'] ?? ''); ?>">

            <button type="submit" class="btn">GÜNCELLE</button>
        </form>
    </main>

</body>
</html>