<?php
require 'check_login.php';
require_once 'database.php';

$page_title = 'Incidents';
$status = filter_input(INPUT_GET, 'status');
$statuses = ['Open', 'Investigating', 'Resolved'];

if (!in_array($status, $statuses, true)) {
    $status = 'All';
}

try {
    if ($status === 'All') {
        $query = 'SELECT incidents.incident_id,
                         incidents.title,
                         categories.category_name,
                         incidents.severity,
                         incidents.status,
                         incidents.evidence_image
                  FROM incidents
                  INNER JOIN categories
                  ON incidents.category_id = categories.category_id
                  ORDER BY incidents.incident_id';

        $statement = $db->prepare($query);
    } else {
        $query = 'SELECT incidents.incident_id,
                         incidents.title,
                         categories.category_name,
                         incidents.severity,
                         incidents.status,
                         incidents.evidence_image
                  FROM incidents
                  INNER JOIN categories
                  ON incidents.category_id = categories.category_id
                  WHERE incidents.status = :status
                  ORDER BY incidents.incident_id';

        $statement = $db->prepare($query);
        $statement->bindValue(':status', $status);
    }

    $statement->execute();
    $incidents = $statement->fetchAll();
    $statement->closeCursor();

} catch (PDOException $e) {
    $error_message = $e->getMessage();
    include 'database_error.php';
    exit();
}

include 'header.php';
?>

<h2>Incidents</h2>

<form action="incidents.php" method="get">
    <label for="status">Status:</label>

    <select name="status" id="status">
        <option value="All"
            <?php if ($status === 'All') echo 'selected'; ?>>
            All
        </option>

        <option value="Open"
            <?php if ($status === 'Open') echo 'selected'; ?>>
            Open
        </option>

        <option value="Investigating"
            <?php if ($status === 'Investigating') echo 'selected'; ?>>
            Investigating
        </option>

        <option value="Resolved"
            <?php if ($status === 'Resolved') echo 'selected'; ?>>
            Resolved
        </option>
    </select>

    <input type="submit" value="Filter">
</form>

<?php if (count($incidents) > 0) : ?>

<table>
    <tr>
        <th>Title</th>
        <th>Category</th>
        <th>Severity</th>
        <th>Status</th>
        <th>Evidence</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($incidents as $incident) : ?>
        <tr>
            <td><?php echo htmlspecialchars($incident['title']); ?></td>
            <td><?php echo htmlspecialchars($incident['category_name']); ?></td>
            <td><?php echo htmlspecialchars($incident['severity']); ?></td>
            <td><?php echo htmlspecialchars($incident['status']); ?></td>

            <td>
                <?php if (!empty($incident['evidence_image'])) : ?>
                    <a href="uploads/<?php echo htmlspecialchars($incident['evidence_image']); ?>">
                        <img src="uploads/<?php echo htmlspecialchars($incident['evidence_image']); ?>"
                             alt="Evidence"
                             width="60">
                    </a>
                <?php endif; ?>
            </td>

            <td>
                <form action="edit_incident.php" method="post">
                    <input type="hidden" name="incident_id"
                           value="<?php echo htmlspecialchars((string)$incident['incident_id']); ?>">
                    <input type="submit" value="Edit">
                </form>

                <form action="delete_incident.php" method="post">
                    <input type="hidden" name="incident_id"
                           value="<?php echo htmlspecialchars((string)$incident['incident_id']); ?>">
                    <input type="submit" value="Delete">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'])?>">
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php else : ?>

<p>There are no incidents.</p>

<?php endif; ?>

<?php include 'footer.php'; ?>