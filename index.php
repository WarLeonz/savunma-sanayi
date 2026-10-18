<?php
include('baglan.php');

$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$ara      = isset($_GET['ara']) ? trim($_GET['ara']) : '';

if(!empty($ara)) {
    $sorgu = $db->prepare("SELECT * FROM urunler WHERE urun_adi LIKE ? OR aciklama LIKE ? ORDER BY id DESC");
    $sorgu->execute(["%$ara%", "%$ara%"]);
} elseif(!empty($kategori)) {
    $sorgu = $db->prepare("SELECT * FROM urunler WHERE kategori = ? ORDER BY id DESC");
    $sorgu->execute([$kategori]);
} else {
    $sorgu = $db->query("SELECT * FROM urunler ORDER BY id DESC");
}
$urunler = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Türk Savunma Sanayii Portalı</title>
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

    <section class="hero">
        <h2>Gücümüzü Teknolojiden, İlhamımızı Vatan Sevdasından Alıyoruz</h2>
        <p>Yerli ve milli imkanlarla geliştirilen son teknoloji savunma sistemlerini keşfedin.</p>
        
        <!-- Arama Formu -->
        <form action="index.php" method="GET" class="arama-formu">
            <input type="text" name="ara" placeholder="Sistem veya ürün adı ara..." value="<?php echo htmlspecialchars($ara); ?>">
            <button type="submit" class="btn">Ara</button>
        </form>
    </section>

    <main>
        <div class="kategori-menu">
            <a href="index.php" class="<?php echo empty($kategori) && empty($ara) ? 'aktif' : ''; ?>">Tümü</a>
            <a href="index.php?kategori=Hava" class="<?php echo $kategori == 'Hava' ? 'aktif' : ''; ?>">Hava Araçları</a>
            <a href="index.php?kategori=Kara" class="<?php echo $kategori == 'Kara' ? 'aktif' : ''; ?>">Kara Araçları</a>
            <a href="index.php?kategori=Deniz" class="<?php echo $kategori == 'Deniz' ? 'aktif' : ''; ?>">Deniz Araçları</a>
        </div>

        <h2 style="text-align: center; margin-top: 20px; color: #48cae4;">
            <?php 
                if(!empty($ara)) {
                    echo " Search Results: '" . htmlspecialchars($ara) . "'";
                } else {
                    echo "Milli Ürünlerimiz";
                }
            ?>
        </h2>

        <div class="urun-listesi">
            <?php if(count($urunler) > 0): ?>
                <?php foreach($urunler as $urun): ?>
                    <div class="urun-kart">
                        <img src="<?php echo htmlspecialchars($urun['resim_url'] ? $urun['resim_url'] : 'https://via.placeholder.com/300'); ?>" alt="<?php echo htmlspecialchars($urun['urun_adi']); ?>">
                        <h3><?php echo htmlspecialchars($urun['urun_adi']); ?></h3>
                        <span class="kategori-rozet"><?php echo htmlspecialchars($urun['kategori']); ?></span>
                        <p><?php echo htmlspecialchars(mb_strimwidth($urun['aciklama'], 0, 90, "...")); ?></p>
                        <a href="urun-detay.php?id=<?php echo $urun['id']; ?>" class="btn-detay">İncele &rarr;</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center; color: #90e0ef; font-size: 1.1rem; margin: 40px 0;">Aradığınız kriterlere uygun ürün bulunamadı.</p>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Proje Ödevi - Tüm Hakları Saklıdır.</p>
    </footer>

</body>
</html>
<?php
// Test yorum satırı - Git push denemesi
    ?>