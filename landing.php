<?php include "session.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Landing Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8'); ?>!</h1>

    <p>You are successfully logged in.</p>

    <a href="logout.php">
        <button>Log Out</button>
    </a>

</div>

</body>
</html>