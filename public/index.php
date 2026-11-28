<?php
declare(strict_types=1);

error_reporting(E_ALL);

require_once __DIR__ . '/../src/validate.php';

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$name = '';
$email = '';
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    if (!validate_email($email)) {
        $errors['email'] = 'Email is invalid.';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    if (empty($errors)) {
        header('Location: success.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <form method="post" action="index.php">
    <label>Name <input type="text" name="name" value="<?php echo e($name); ?>"></label>
    <?php if (isset($errors['name'])) { ?>
      <span class="error"><?php echo e($errors['name']); ?></span>
    <?php } ?>
    <br>
    <label>Email <input type="email" name="email" value="<?php echo e($email); ?>"></label>
    <?php if (isset($errors['email'])) { ?>
      <span class="error"><?php echo e($errors['email']); ?></span>
    <?php } ?>
    <br>
    <label>Message <textarea name="message"><?php echo e($message); ?></textarea></label>
    <?php if (isset($errors['message'])) { ?>
      <span class="error"><?php echo e($errors['message']); ?></span>
    <?php } ?>
    <br>
    <button type="submit">Send</button>
  </form>
</body>
</html>