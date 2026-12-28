<?php
require __DIR__ . '/_lib.php';
set_cookie('', time() - 3600);
go('/');
