<?php
require 'check_login.php';
require 'database.php';

$page_title = 'Edit Incident';
$severities = ['Low', 'Medium', 'High', 'Critical'];
$statuses = ['Open', 'Investigating', 'Resolved'];
$errors = [];
$category_found = false;
$action = filter_input(INPUT_POST, 'action');

$query = 'SELECT category_id, category_name FROM categories';

try {
    $statement = $db->prepare($query);
    $statement->execute();
    $categories = $statement->fetchAll();
    $statement->closeCursor();
} catch (PDOException $e) {
    $error_message = $e->getMessage();
    include 'database_error.php';
    exit();
}

$incident_id = filter_input(INPUT_POST, 'incident_id', FILTER_VALIDATE_INT);

if ($incident_id === false || $incident_id === null) {
    header('Location: incidents.php');
    exit();
}

try {
    $query = 'SELECT * FROM incidents
              WHERE incident_id = :incident_id';

    $statement = $db->prepare($query);
    $statement->bindValue(':incident_id', $incident_id);
    $statement->execute();
    $incident = $statement->fetch();
    $statement->closeCursor();

} catch (PDOException $e) {
    $error_message = $e->getMessage();
    include 'database_error.php';
    exit();
}

if ($incident === false) {
    header('Location: incidents.php');
    exit();
}

$title = $incident['title'];
$description = $incident['description'];
$category = $incident['category_id'];
$severity = $incident['severity'];
$status = $incident['status'];
$evidence_image = $incident['evidence_image'];

if ($action === 'update') {
    $sendedToken = filter_input(INPUT_POST, 'csrf_token');

    if (empty($sendedToken) || !hash_equals($_SESSION['csrf_token'], $sendedToken)) {
        header('Location: incidents.php');
        exit();
    }
    $title = trim(filter_input(INPUT_POST, 'title') ?? '');
    $description = filter_input(INPUT_POST, 'description') ?? '';
    $category = filter_input(INPUT_POST, 'category', FILTER_VALIDATE_INT);
    $severity = filter_input(INPUT_POST, 'severity') ?? '';
    $status = filter_input(INPUT_POST, 'status') ?? '';

    if (empty($title)) {
        $errors[] = 'Title is required.';
    }

    $category_found = false;

    foreach ($categories as $category_item) {
        if ($category == $category_item['category_id']) {
            $category_found = true;
            break;
        }
    }

    if (!$category_found) {
        $errors[] = 'Please select a valid category.';
    }

    if (!in_array($severity, $severities)) {
        $errors[] = 'Please select a valid severity.';
    }

    if (!in_array($status, $statuses)) {
        $errors[] = 'Please select a valid status.';
    }

    $upload = $_FILES['evidence'] ?? null;
    $has_upload = false;
    $extension = '';

    if ($upload !== null) {
        if ($upload['error'] === UPLOAD_ERR_NO_FILE) {
            $has_upload = false;
        } elseif ($upload['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The file could not be uploaded.';
        } else {
            $has_upload = true;

            $extension = strtolower(
                pathinfo($upload['name'], PATHINFO_EXTENSION)
            );

            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                $errors[] = 'Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.';
            }

            if ($upload['size'] > 2000000) {
                $errors[] = 'The file must be 2 MB or less.';
            }

            if (getimagesize($upload['tmp_name']) === false) {
                $errors[] = 'The uploaded file must be a valid image.';
            }
        }
    }

    if (count($errors) === 0) {

        if ($has_upload) {
            $new_name = 'incident_' . $incident_id . '.' . $extension;

            if (!move_uploaded_file(
                $upload['tmp_name'],
                'uploads/' . $new_name
            )) {
                $errors[] = 'The file could not be uploaded.';
            } else {
                $evidence_image = $new_name;
            }
        }

        if (count($errors) === 0) {
            try {
                $query = 'UPDATE incidents
                          SET title = :title,
                              description = :description,
                              category_id = :category_id,
                              severity = :severity,
                              status = :status,
                              evidence_image = :evidence_image
                          WHERE incident_id = :incident_id';

                $statement = $db->prepare($query);

                $statement->bindValue(':title', $title);
                $statement->bindValue(':description', $description);
                $statement->bindValue(':category_id', $category);
                $statement->bindValue(':severity', $severity);
                $statement->bindValue(':status', $status);
                $statement->bindValue(':evidence_image', $evidence_image);
                $statement->bindValue(':incident_id', $incident_id);

                $statement->execute();
                $statement->closeCursor();

            } catch (PDOException $e) {
                $error_message = $e->getMessage();
                include 'database_error.php';
                exit();
            }

            header('Location: incidents.php');
            exit();
        }
    }
}

include 'header.php';
?>

<h2>Edit Incident</h2>

<?php if (count($errors) > 0) : ?>
    <ul class="error">
        <?php foreach ($errors as $error) : ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="edit_incident.php"
      method="post"
      enctype="multipart/form-data">

    <input type="hidden" name="action" value="update">
    
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'])?>">

    <input type="hidden" name="incident_id"
           value="<?php echo htmlspecialchars((string)$incident_id); ?>">

    <label>Title:</label>
    <input type="text" name="title"
           value="<?php echo htmlspecialchars($title); ?>">
    <br>

    <label>Description:</label>
    <textarea name="description"><?php echo htmlspecialchars($description); ?></textarea>
    <br>

    <label>Category:</label>
    <select name="category">
        <?php foreach ($categories as $category_item) : ?>
            <option value="<?php echo htmlspecialchars((string)$category_item['category_id']); ?>"
                <?php if ($category == $category_item['category_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($category_item['category_name']); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br>

    <label>Severity:</label>
    <select name="severity">
        <?php foreach ($severities as $severity_item) : ?>
            <option value="<?php echo htmlspecialchars($severity_item); ?>"
                <?php if ($severity == $severity_item) echo 'selected'; ?>>
                <?php echo htmlspecialchars($severity_item); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br>

    <label>Status:</label>
    <select name="status">
        <?php foreach ($statuses as $status_item) : ?>
            <option value="<?php echo htmlspecialchars($status_item); ?>"
                <?php if ($status == $status_item) echo 'selected'; ?>>
                <?php echo htmlspecialchars($status_item); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br>

    <?php if (!empty($evidence_image)) : ?>
        <label>Current Evidence:</label>
        <a href="uploads/<?php echo htmlspecialchars(rawurlencode($evidence_image)); ?>"
           target="_blank" rel="noopener noreferrer">
            <?php echo htmlspecialchars($evidence_image); ?>
        </a>
        <br>
    <?php endif; ?>

    <label>Evidence Image:</label>
    <input type="file" name="evidence" accept=".jpg,.jpeg,.png,.gif">
    <br>

    <input type="submit" value="Save">

</form>

<?php
include 'footer.php';
?>