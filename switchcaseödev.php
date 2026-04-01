<?php

// Mevcut saati alıyoruz (00-23 formatında). Test etmek için bu değeri manuel olarak değiştirebilirsiniz.
$saat = (int)date("H");

echo "Sistem Saati: " . $saat . "<br><br>";

switch (true) {
    case ($saat >= 8 && $saat < 17):
        echo "Mesai saatleri içerisindesiniz. İyi çalışmalar.";
        break;
        
    case ($saat >= 17 && $saat <= 23):
        echo "Mesai bitti. İyi akşamlar/geceler.";
        break;
        
    case ($saat >= 0 && $saat < 8):
        echo "Mesai henüz başlamadı. Dinlenme vakti.";
        break;
        
    default:
        echo "Geçersiz saat bilgisi.";
        break;
}

?>
