<?php
include('baglan.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sorgu = $db->prepare("SELECT * FROM urunler WHERE id = ?");
$sorgu->execute([$id]);
$urun = $sorgu->fetch(PDO::FETCH_ASSOC);

if(!$urun) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($urun['urun_adi']); ?> - Sistem Detayları</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>🇹🇷 TÜRK SAVUNMA SANAYİİ</h1>
        <nav>
            <a href="index.php">Ana Sayfa</a>
            <a href="iletisim.php">İletişim</a>
        </nav>
    </header>

    <main class="detay-konteyner">
        <a href="index.php" class="btn-geri">&larr; Ana Sayfaya Dön</a>
        
        <div class="detay-kart">
            <div class="detay-resim">
                <img src="<?php echo htmlspecialchars($urun['resim_url']); ?>" alt="<?php echo htmlspecialchars($urun['urun_adi']); ?>">
            </div>
            <div class="detay-bilgi">
                <span class="kategori-rozet"><?php echo htmlspecialchars($urun['kategori']); ?> Ailesi</span>
                <h2><?php echo htmlspecialchars($urun['urun_adi']); ?></h2>
                <hr style="border: 0; border-top: 1px solid #3a506b; margin: 15px 0;">
                
                <p class="detay-aciklama"><?php echo nl2br(htmlspecialchars($urun['aciklama'])); ?></p>

                <!-- TEKNİK ÖZELLİKLER TABLOSU (DİNAMİK) -->
                <h3 style="color: #48cae4; margin-top: 25px; margin-bottom: 12px; font-size: 1.1rem;">Sistem / Teknik Özellikleri</h3>
                <table class="teknik-ozellikler">
                    <tr>
                        <td><strong>Kategori:</strong></td>
                        <td><?php echo htmlspecialchars($urun['kategori']); ?> Sistemleri</td>
                    </tr>
                    <tr>
                        <td><strong>Geliştirici / Üretici:</strong></td>
                        <td><?php echo !empty($urun['uretici']) ? htmlspecialchars($urun['uretici']) : 'Milli Savunma Sanayii 🇹🇷'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Menzil / Harekat Sığası:</strong></td>
                        <td><?php echo !empty($urun['menzil']) ? htmlspecialchars($urun['menzil']) : 'Belirtilmedi / Gizli'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Azami Hız:</strong></td>
                        <td><?php echo !empty($urun['azami_hiz']) ? htmlspecialchars($urun['azami_hiz']) : 'Belirtilmedi'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Durum:</strong></td>
                        <td><span style="color: #2a9d8f; font-weight: bold;">Envanterde / Aktif</span></td>
                    </tr>
                </table>

                <!-- BİLGİ VE İLETİŞİM BUTONU -->
                <div style="margin-top: 25px;">
                    <a href="iletisim.php" class="btn" style="display: inline-block; width: 100%; text-align: center;">Bu Ürün Hakkında Bilgi Alın &rarr;</a>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Proje Ödevi - Tüm Hakları Saklıdır.</p>
    </footer>

</body>
</html>