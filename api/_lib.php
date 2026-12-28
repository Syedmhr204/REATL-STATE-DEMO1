<?php
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function db() {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $c = mysqli_init();
    $c->real_connect(getenv('DB_HOST'), getenv('DB_USER'), getenv('DB_PASS'), getenv('DB_NAME'),
        (int)(getenv('DB_PORT') ?: 3306), null, getenv('DB_SSL') === 'false' ? 0 : MYSQLI_CLIENT_SSL);
    $c->set_charset('utf8mb4');
    return $c;
}

// Serverless-safe login: a signed cookie instead of PHP sessions.
function sign($data) {
    $key = getenv('APP_SECRET');
    if (!$key) { http_response_code(500); exit('APP_SECRET is not set.'); }
    return hash_hmac('sha256', $data, $key);
}
function set_cookie($value, $expires) {
    setcookie('homo_auth', $value, ['expires' => $expires, 'path' => '/', 'httponly' => true,
        'samesite' => 'Lax', 'secure' => (bool)getenv('VERCEL')]);
}
function login($name) {
    $exp = time() + 86400 * 7;
    $data = base64_encode(json_encode(['name' => $name, 'exp' => $exp]));
    set_cookie($data . '.' . sign($data), $exp);
}
function user() {
    [$data, $sig] = array_pad(explode('.', $_COOKIE['homo_auth'] ?? '', 2), 2, '');
    if ($data === '' || !hash_equals(sign($data), $sig)) return null;
    $u = json_decode(base64_decode($data), true);
    return ($u && $u['exp'] > time()) ? $u : null;
}
function go($url) { header("Location: $url"); exit; }

function top($title) {
    $u = user();
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
      . '<title>' . e($title) . ' | HOMO</title><link rel="stylesheet" href="/styles.css"></head><body class="site">'
      . '<header><a class="logo" href="/home.php">HOMO</a><nav><a href="/home.php">Home</a><a href="/properties.php">Properties</a><a href="/about.php">About</a></nav>'
      . '<div>' . ($u ? '<span>Welcome, ' . e($u['name']) . '</span> <a class="out" href="/logout.php">Logout</a>' : '<a class="out" href="/index.php">Login</a>') . '</div></header><main>';
}
function bottom() { echo '</main><footer>&copy; ' . date('Y') . ' HOMO. Choose your best future.</footer></body></html>'; }
