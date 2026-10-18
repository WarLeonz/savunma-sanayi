<?php
include('baglan.php');

$bilgi = "";

if($_POST){
    $ad_soyad = $_POST['ad_soyad'];
    $eposta   = $_POST['eposta'];
    $mesaj    = $_POST['mesaj'];

    if(!empty($ad_soyad) && !empty($eposta) && !empty($mesaj)){
        $ekle = $db->prepare("INSERT INTO mesajlar (ad_soyad, eposta, mesaj) VALUES (?, ?, ?)");
        $ekle->execute([$ad_soyad, $eposta, $mesaj]);
        $bilgi = "<div style='background-color: #2a9d8f; color: white; padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center;'>Mesajınız başarıyla iletildi. Teşekkür ederiz!</div>";
    } else {
        $bilgi = "<div style='background-color: #e63946; color: white; padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center;'>Lütfen tüm alanları doldurun.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim - Türk Savunma Sanayii</title>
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

    <main style="max-width: 600px; margin: 50px auto; padding: 30px; background-color: #1c2541; border-radius: 12px; border: 1px solid #3a506b; box-shadow: 0 8px 20px rgba(0,0,0,0.4);">
        <h2 style="text-align: center; margin-bottom: 25px; color: #ffffff;">Bize Ulaşın</h2>
        <?php echo $bilgi; ?>
        
        <form action="" method="POST">
            <label>Adınız Soyadınız:</label>
            <input type="text" name="ad_soyad" required placeholder="Adınız ve soyadınız...">

            <label>E-posta Adresiniz:</label>
            <input type="email" name="eposta" required placeholder="ornek@email.com">

            <label>Mesajınız:</label>
            <textarea name="mesaj" rows="5" required placeholder="Mesajınızı buraya yazın..."></textarea>

            <button type="submit" class="btn">Mesajı Gönder</button>
        </form>
    </main>

    <footer>
        <p>&copy; 2026 Proje Ödevi - Tüm Hakları Saklıdır.</p>
    </footer>

</body>
</html>