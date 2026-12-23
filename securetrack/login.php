<?php
session_start();

require 'database.php';

$page_title = 'Login';
$errors = [];
$username = '';
$action = filter_input(INPUT_POST, 'action');

if ($action === 'login') {
    $username = trim(filter_input(INPUT_POST, 'username') ?? '');
    $password = filter_input(INPUT_POST, 'password') ?? '';

    if (empty($username) || empty($password)) {
        $errors[] = 'Enter your username and password.';
    } else {
        try {
            $query = 'SELECT user_id, username, password_hash
                      FROM users
                      WHERE username = :username';

            $statement = $db->prepare($query);
            $statement->bindValue(':username', $username);
            $statement->execute();

            $user = $statement->fetch();
            $statement->closeCursor();

        } catch (PDOException $e) {
            $error_message = $e->getMessage();
            include 'database_error.php';
            exit();
        }

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id();

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];

            header('Location: incidents.php');
            exit();
        } else {
            $errors[] = 'Invalid username or password.';
        }
    }
}

include 'header.php';
?>

<h2>Login</h2>

<?php if (count($errors) > 0) : ?>
    <ul class="error">
        <?php foreach ($errors as $error) : ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="login.php" method="post">

    <input type="hidden" name="action" value="login">

    <label for="username">Username:</label>
    <input type="text"
           id="username"
           name="username"
           value="<?php echo htmlspecialchars($username); ?>">
    <br>

    <label for="password">Password:</label>
    <input type="password"
           id="password"
           name="password">
    <br>

    <input type="submit" value="Login">

</form>

<?php
include 'footer.php';
?>