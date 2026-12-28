<?php
require __DIR__ . '/_lib.php';
top('Home');
echo '<h1>We make the ordinary extraordinary</h1><div class="grid wide">';
foreach (['classic'=>'Classic','luxury'=>'Luxury','wellness'=>'Wellness communities','commercial'=>'Commercial'] as $k=>$v)
    echo "<a class=\"tile\" href=\"/gallery.php?c=$k\"><img src=\"/images/$k.jpg\" alt=\"\"><b>$v</b></a>";
echo '</div><h2>Flats and apartments for sale in Dhaka</h2><div class="grid">';
foreach (['Gulshan'=>'Syed','Banani'=>'Biswas','Uttara'=>'Islam','Mirpur'=>'Abdulla','Aftabnagar'=>'Hossain'] as $area=>$n) {
    $i = ($i ?? 0) + 1;
    echo "<figure><img src=\"/images/tower$i.jpg\" alt=\"$n Tower\"><figcaption><b>$area</b><br>$n Tower</figcaption></figure>";
}
echo '</div>';
bottom();
