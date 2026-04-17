<?php
session_start();

// cek session login
if (!isset($_SESSION['username'])) {
    header("Location: /db_tiket/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar bg-dark navbar-dark px-3">
    <span class="navbar-brand">✈️ Tiket Pesawat</span>

    <div>
        <span class="text-white">
            Hi, <?php echo htmlspecialchars($_SESSION['username']); ?>
        </span>

        <a href="/db_tiket/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-5 text-center">
    <h2>Dashboard</h2>

    <a href="/db_tiket/tiket.php" class="btn btn-primary">
        Pesan Tiket
    </a>
</div>

</body>
</html>