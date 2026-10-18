<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('baglan.php');

// Oturum kontrolü
if(!isset($_SESSION['admin_giris']) || $_SESSION['admin_giris'] !== 1){
    header("Location: login.php");
    exit();
}

$bilgi = "";

// 1. Yeni Ürün Ekleme İşlemi
if($_POST && isset($_POST['urun_ekle'])){
    // 1. Formdan gelen tüm verileri değişkenlere alıyoruz
    $urun_adi  = trim($_POST['urun_adi']);
    $kategori  = $_POST['kategori'];
    $resim_url = trim($_POST['resim_url']);
    $aciklama  = trim($_POST['aciklama']);
    $menzil    = trim($_POST['menzil']);
    $azami_hiz = trim($_POST['azami_hiz']);
    $uretici   = trim($_POST['uretici']);

    // 2. Zorunlu alanlar (ürün adı ve kategori) boş değilse veritabanına ekle
    if(!empty($urun_adi) && !empty($kategori)){
        // Veritabanındaki sütun adları ile 7 adet soru işaretini (?) eşleştiriyoruz
        $ekle = $db->prepare("INSERT INTO urunler (urun_adi, kategori, resim_url, aciklama, menzil, azami_hiz, uretici) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        // Soru işaretlerinin yerine sırasıyla yukardaki 7 değişkeni gönderiyoruz
        $ekle->execute([$urun_adi, $kategori, $resim_url, $aciklama, $menzil, $azami_hiz, $uretici]);
        
        $bilgi = "<div style='background-color: #2a9d8f; color: white; padding: 12px; border-radius: 6px; margin-bottom: 20px;'>Ürün başarıyla eklendi!</div>";
    } else {
        $bilgi = "<div style='background-color: #e63946; color: white; padding: 12px; border-radius: 6px; margin-bottom: 20px;'>Lütfen ürün adı ve kategorisini boş bırakmayın.</div>";
    }
}

// 2. Ürün Silme İşlemi
if(isset($_GET['sil'])){
    $sil_id = (int)$_GET['sil'];
    $sil = $db->prepare("DELETE FROM urunler WHERE id = ?");
    $sil->execute([$sil_id]);
    header("Location: admin.php");
    exit;
}

// Ürünleri Listele
$urunler = $db->query("SELECT * FROM urunler ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Gelen Mesajları Listele
$mesajlar = $db->query("SELECT * FROM mesajlar ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli - Türk Savunma Sanayii</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Yönetim Paneli</h1>
        <nav>
            <a href="index.php" target="_blank">Siteyi Görüntüle</a>
            <a href="cikis.php" style="color: #e63946;">Çıkış Yap</a>
        </nav>
    </header>

    <main style="max-width: 1100px; margin: 40px auto; padding: 0 20px;">
        
        <?php echo $bilgi; ?>

        <!-- ÜRÜN EKLEME FORMU -->
        <section style="background-color: #1c2541; padding: 25px; border-radius: 10px; margin-bottom: 40px; border: 1px solid #3a506b;">
            <h2 style="color: #48cae4; margin-bottom: 20px;">Yeni Ürün Ekle</h2>
            <form action="" method="POST">
                <input type="hidden" name="urun_ekle" value="1">
                
                <label>Ürün Adı:</label>
                <input type="text" name="urun_adi" required placeholder="Örn: Bayraktar TB2">

                <label>Kategori:</label>
                <select name="kategori" required>
                    <option value="Hava">Hava Araçları</option>
                    <option value="Kara">Kara Araçları</option>
                    <option value="Deniz">Deniz Araçları</option>
                </select>

                <label>Resim Dosya Adı / Linki:</label>
                <input type="text" name="resim_url" placeholder="Örn: tank.jpg veya https://...">

                <label>Açıklama:</label>
                <textarea name="aciklama" rows="4" placeholder="Ürün detaylarını yazın..."></textarea>

                <button type="submit" class="btn">Ürünü Kaydet</button>
            </form>
        </section>

        <!-- MEVCUT ÜRÜNLER TABLOSU -->
        <section style="background-color: #1c2541; padding: 25px; border-radius: 10px; margin-bottom: 40px; border: 1px solid #3a506b;">
            <h2 style="color: #48cae4; margin-bottom: 20px;">Mevcut Ürünler</h2>
            
            <table>
                <thead>
                    <tr>
                        <th>Resim</th>
                        <th>Ürün Adı</th>
                        <th>Kategori</th>
                        <th>Açıklama</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($urunler) > 0): ?>
                        <?php foreach($urunler as $u): ?>
                            <tr>
                                <td>
                                    <img src="<?php echo htmlspecialchars($u['resim_url'] ? $u['resim_url'] : 'https://via.placeholder.com/80'); ?>" style="width: 70px; height: 50px; object-fit: cover; border-radius: 4px;">
                                </td>
                                <td><strong><?php echo htmlspecialchars($u['urun_adi']); ?></strong></td>
                                <td><span class="kategori-rozet"><?php echo htmlspecialchars($u['kategori']); ?></span></td>
                                <td><?php echo htmlspecialchars(mb_strimwidth($u['aciklama'], 0, 50, "...")); ?></td>
                                <td>
                                    <a href="urun-duzenle.php?id=<?php echo $u['id']; ?>" style="color: #48cae4; font-weight: bold; margin-right: 12px; text-decoration: none;">Düzenle</a>
                                    <a href="admin.php?sil=<?php echo $u['id']; ?>" onclick="return confirm('Bu ürünü silmek istediğinize emin misiniz?')" style="color: #e63946; font-weight: bold; text-decoration: none;">Sil</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #90e0ef;">Henüz eklenmiş ürün bulunmuyor.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

        <!-- GELEN MESAJLAR TABLOSU -->
        <section style="background-color: #1c2541; padding: 25px; border-radius: 10px; border: 1px solid #3a506b;">
            <h2 style="color: #48cae4; margin-bottom: 20px;">Gelen İletişim Mesajları</h2>
            
            <table>
                <thead>
                    <tr>
                        <th>Ad Soyad</th>
                        <th>E-posta</th>
                        <th>Mesaj</th>
                        <th>Tarih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($mesajlar) > 0): ?>
                        <?php foreach($mesajlar as $m): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($m['ad_soyad']); ?></strong></td>
                                <td><?php echo htmlspecialchars($m['eposta']); ?></td>
                                <td><?php echo htmlspecialchars($m['mesaj']); ?></td>
                                <td><?php echo isset($m['tarih']) ? $m['tarih'] : '-'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #90e0ef;">Henüz hiç mesaj gönderilmemiş.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

    </main>

    <footer>
        <p>&copy; 2026 Proje Ödevi - Tüm Hakları Saklıdır.</p>
    </footer>

</body>
</html>