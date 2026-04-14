<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Flash message</title>
</head>
<body>

<?php if (isset($_SESSION['flash'])): ?>
    <p><?= $_SESSION['flash'] ?></p>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

</body>
</html>