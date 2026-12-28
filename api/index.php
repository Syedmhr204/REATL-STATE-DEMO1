<?php
require __DIR__ . '/_lib.php';
if (user()) go('/home.php');
$error = '';
$signup = isset($_POST['signUp']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $first = trim($_POST['fName'] ?? '');
    $last = trim($_POST['lName'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email address.';
    elseif ($signup && ($first === '' || strlen($pass) < 8)) $error = 'Enter your name and a password of at least 8 characters.';
    else try {
        $db = db();
        if ($signup) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $q = $db->prepare('INSERT INTO users (firstName,lastName,email,password) VALUES (?,?,?,?)');
            $q->bind_param('ssss', $first, $last, $email, $hash);
            $q->execute();
            login($first);
            go('/home.php');
        }
        $q = $db->prepare('SELECT firstName,password FROM users WHERE email=?');
        $q->bind_param('s', $email);
        $q->execute();
        $row = $q->get_result()->fetch_assoc();
        if ($row && password_verify($pass, $row['password'])) { login($row['firstName']); go('/home.php'); }
        $error = 'Incorrect email or password.';
    } catch (mysqli_sql_exception $ex) {
        error_log($ex->getMessage());
        $error = $ex->getCode() === 1062 ? 'That email already has an account. Sign in instead.' : 'Could not reach the database. Try again shortly.';
    }
}
function field($type, $name, $label) {
    echo "<label>$label<input type=\"$type\" name=\"$name\" required></label>";
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in | HOMO</title><link rel="stylesheet" href="/styles.css"></head>
<body class="auth">
<?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
<div class="box" id="signIn" <?= $signup ? 'hidden' : '' ?>>
  <h1>Sign in</h1>
  <form method="post" action="/index.php"><?php field('email','email','Email'); field('password','password','Password'); ?>
    <button class="btn" name="signIn">Sign in</button></form>
  <p>No account yet? <button type="button" id="signUpButton">Sign up</button></p>
</div>
<div class="box" id="signup" <?= $signup ? '' : 'hidden' ?>>
  <h1>Register</h1>
  <form method="post" action="/index.php"><?php field('text','fName','First name'); field('text','lName','Last name'); field('email','email','Email'); field('password','password','Password (8+ characters)'); ?>
    <button class="btn" name="signUp">Sign up</button></form>
  <p>Already have an account? <button type="button" id="signInButton">Sign in</button></p>
</div>
<script src="/script.js"></script>
</body></html>
