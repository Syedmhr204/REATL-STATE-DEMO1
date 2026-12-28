<?php
require __DIR__ . '/_lib.php';
$names = ['classic'=>'Classic','luxury'=>'Luxury','wellness'=>'Wellness communities','commercial'=>'Commercial'];
$c = $_GET['c'] ?? '';
if (!is_string($c) || !isset($names[$c])) $c = 'classic';
top($names[$c]);
echo "<h1>{$names[$c]}</h1><div class=\"grid\">";
if ($c === 'classic') for ($i = 1; $i <= 7; $i++) echo "<img class=\"room\" src=\"/images/room$i.jpg\" alt=\"Classic interior $i\">";
else echo "<img class=\"cover\" src=\"/images/$c.jpg\" alt=\"{$names[$c]}\"><p>More photos are coming soon.</p>";
echo '</div>';
bottom();
