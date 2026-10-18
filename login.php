<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('baglan.php');

$hata = "";

if($_POST){
    $kullanici_adi = trim($_POST['kullanici_adi']);
    $sifre         = trim($_POST['sifre']);

    if(!empty($kullanici_adi) && !empty($sifre)){
        $sorgu = $db->prepare("SELECT * FROM kullanicilar WHERE kullanici_adi = ? AND sifre = ?");
        $sorgu->execute([$kullanici_adi, $sifre]);
        $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

        if($kullanici){
            $_SESSION['admin_giris'] = 1;
            $_SESSION['kullanici_adi'] = $kullanici['kullanici_adi'];
            
            header("Location: admin.php");
            exit();
        } else {
            $hata = "Kullanıcı adı veya şifre hatalı!";
        }
    } else {
        $hata = "Lütfen tüm alanları doldurun!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Girişi - Türk Savunma Sanayii</title>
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

    <main style="max-width: 400px; margin: 80px auto; padding: 30px; background-color: #1c2541; border-radius: 12px; border: 1px solid #3a506b;">
        <h2 style="text-align: center; margin-bottom: 25px; color: #ffffff;">Yönetici Girişi</h2>

        <?php if(!empty($hata)): ?>
            <div style="background-color: #e63946; color: white; padding: 10px; border-radius: 6px; margin-bottom: 20px; text-align: center; font-size: 0.9rem;">
                <?php echo $hata; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <label>Kullanıcı Adı:</label>
            <input type="text" name="kullanici_adi" required placeholder="Kullanıcı adınız">

            <label>Şifre:</label>
            <input type="password" name="sifre" required placeholder="Şifreniz">

            <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">Giriş Yap</button>
        </form>
    </main>

    <footer>
        <p>&copy; 2026 Proje Ödevi - Tüm Hakları Saklıdır.</p>
    </footer>

</body>
</html>