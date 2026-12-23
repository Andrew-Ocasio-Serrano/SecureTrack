<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><?php echo "SecureTrack"; ?></h1>
            <nav>
                <a href="index.php">Home</a>

                <?php if (isset($_SESSION['user_id'])) : ?>
                    <a href="incidents.php">Incidents</a>
                    <a href="add_incidents.php">Add Incidents</a>
                    <a href="logout.php">Logout</a>
                <?php else : ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </nav>
    </header>
    <main>
    