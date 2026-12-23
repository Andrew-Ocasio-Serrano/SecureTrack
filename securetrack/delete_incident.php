<?php
require 'check_login.php';
require 'database.php';

$sendedToken = filter_input(INPUT_POST, 'csrf_token');

if (empty($sendedToken) || !hash_equals($_SESSION['csrf_token'], $sendedToken)) {
    header('Location: incidents.php');
    exit();
}

$incident_id = filter_input(INPUT_POST, 'incident_id', FILTER_VALIDATE_INT);

if ($incident_id != false) {
    $query = 'DELETE FROM incidents WHERE incident_id = :incident_id';
    try {
        $statement = $db->prepare($query);
        $statement->bindValue(':incident_id', $incident_id);
        $statement->execute();
    } catch (PDOException $e) {
        include 'database_error.php';
        exit();
    }
}

header('Location: incidents.php');
exit();