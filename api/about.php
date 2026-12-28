<?php
require __DIR__ . '/_lib.php';
top('About');
echo '<h1>About HOMO</h1><p>Discover your dream property with HOMO. We turn ordinary spaces into extraordinary homes and guide you at every step.</p><h2>Our team</h2><div class="grid">';
$team = [['Syed Mehedi Hassan','CEO','Future in real estate.'],['Fuad Hasan','Head of PUBG','Expert in customization.'],
 ['Md Naeem Islam','Top Manager','Makes the project paper.'],['Abdullah Al Faisal','Advisor','Helps with smooth operations.'],['Tuhin Hossain','Faculty','Lecturer at University of Scholars (IUS).']];
foreach ($team as $i => [$n,$r,$t]) { $k = $i+1; echo "<figure class=\"person\"><img src=\"/images/team$k.jpg\" alt=\"$n\"><figcaption><b>$n</b><br>$r<br><small>$t</small></figcaption></figure>"; }
echo '</div>';
bottom();
