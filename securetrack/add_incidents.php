<?php
require 'check_login.php';
require 'database.php';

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

$page_title = "Add Incidents";
$severities = ['Low', 'Medium', 'High', 'Critical'];
$title = "";
$description = "";
$category = "";
$severity = "";
$errors = [];
$success = false;
$category_found = false;
$has_upload = false;
$extension = '';
$evidence_image = null;

$action = filter_input(INPUT_POST, 'action');

if ($action === 'add') {
    $sendedToken = filter_input(INPUT_POST, 'csrf_token');

    if (empty($sendedToken) || !hash_equals($_SESSION['csrf_token'], $sendedToken)) {
        header('Location: incidents.php');
        exit();
    }
    $title_before_trim = filter_input(INPUT_POST, 'title');
    $title = trim($title_before_trim ?? '');
    $description = filter_input(INPUT_POST, 'description') ?? '';
    $category = filter_input(INPUT_POST, 'category');
    $severity = filter_input(INPUT_POST, 'severity');

    if (empty($title)) {
        $errors[] = 'Title is empty.';
    }

    foreach ($categories as $cat) {
        if ($category == $cat['category_id']) {
            $category_found = true;
        }
    }

    if ($category_found === false) {
        $errors[] = 'That category was not found.';
    }

    if (in_array($severity, $severities) === false) {
        $errors[] = "That severity is not an available severity.";
    }

    if (isset($_FILES['evidence'])) {
        if ($_FILES['evidence']['error'] === UPLOAD_ERR_NO_FILE) {
            $has_upload = false;
        } else {
            $has_upload = true;

            if ($_FILES['evidence']['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'The file could not be uploaded.';
            } else {
                $extension = strtolower(
                    pathinfo($_FILES['evidence']['name'], PATHINFO_EXTENSION)
                );

                if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                    $errors[] = 'Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.';
                }

                if ($_FILES['evidence']['size'] > 2000000) {
                    $errors[] = 'The file must be 2 MB or less.';
                }

                if (getimagesize($_FILES['evidence']['tmp_name']) === false) {
                    $errors[] = 'The uploaded file must be a valid image.';
                }
            }
        }
    }

    if (count($errors) === 0) {
        if ($has_upload) {
            $name = 'incident_' . uniqid() . '.' . $extension;

            if (!move_uploaded_file(
                $_FILES['evidence']['tmp_name'],
                'uploads/' . $name
            )) {
                $errors[] = 'The file could not be uploaded.';
            } else {
                $evidence_image = $name;
            }
        }

        if (count($errors) === 0) {
            $query = 'INSERT INTO incidents
                      (title, description, severity, status,
                       category_id, user_id, evidence_image)
                      VALUES
                      (:title, :description, :severity, :status,
                       :category_id, :user_id, :evidence_image)';

            try {
                $statement = $db->prepare($query);

                $statement->bindValue(':title', $title);
                $statement->bindValue(':description', $description);
                $statement->bindValue(':severity', $severity);
                $statement->bindValue(':status', 'Open');
                $statement->bindValue(':category_id', $category);
                $statement->bindValue(':user_id', $_SESSION['user_id']);
                $statement->bindValue(':evidence_image', $evidence_image, $evidence_image === null ? PDO::PARAM_NULL : PDO::PARAM_STR);

                $statement->execute();
                $statement->closeCursor();

            } catch (PDOException $e) {
                $error_message = $e->getMessage();
                include 'database_error.php';
                exit();
            }

            $success = true;
        }
    }
}

include 'header.php';
?>

<?php if (count($errors) > 0) : ?>
    <ul class="error">
        <?php foreach ($errors as $error) : ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if ($success) : ?>

    <h2>Incident recorded</h2>

    <ul>
        <li><?php echo htmlspecialchars($title); ?></li>
        <li><?php echo htmlspecialchars($severity); ?></li>
    </ul>

<?php else : ?>

    <form action="add_incidents.php"
          method="post"
          enctype="multipart/form-data">

        <input type="hidden" name="action" value="add">
        
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'])?>">

        <label>Title</label>
        <input type="text"
               name="title"
               value="<?php echo htmlspecialchars($title); ?>">

        <label>Description</label>
        <textarea name="description"><?php echo htmlspecialchars($description); ?></textarea>

        <label>Category</label>
        <select name="category">
            <?php foreach ($categories as $cat) : ?>
                <option value="<?php echo htmlspecialchars((string)$cat['category_id']); ?>"
                    <?php if ($category == $cat['category_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cat['category_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Severity</label>
        <select name="severity">
            <?php foreach ($severities as $sev) : ?>
                <option value="<?php echo htmlspecialchars($sev); ?>"
                    <?php if ($severity == $sev) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($sev); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Evidence image (optional)</label>
        <input type="file"
               name="evidence"
               accept=".jpg,.jpeg,.png,.gif">

        <button type="submit">Submit</button>

    </form>

<?php endif; ?>

<?php include 'footer.php'; ?>