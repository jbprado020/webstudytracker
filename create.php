<?php
require_once __DIR__ . '/db_connection.php';
$db = getDB();

function slugify($text)
{
    $text = trim($text);
    $text = preg_replace('~[\pP\s]+~u', '-', $text);
    $text = @iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^A-Za-z0-9\-]~', '', $text);
    $text = trim($text, '-');
    $text = strtolower($text);
    if ($text === '') {
        return 'note';
    }
    return substr($text, 0, 40);
}

function handle_upload($file, $notes = '')
{
    if (empty($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $allowed = ['image/jpeg', 'image/jfif', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowed, true)) {
        return null;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return null;
    }
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $prefix = '';
    if (!empty($notes)) {
        $prefix = slugify($notes) . '_';
    }
    $name = $prefix . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $dest = __DIR__ . '/uploads/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return null;
    }
    return $name;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $study_date = $_POST['study_date'] ?? date('Y-m-d');
    $duration = (int)($_POST['duration'] ?? 0);
    $notes = trim($_POST['notes'] ?? '');

    $imageName = handle_upload($_FILES['image'] ?? null, $notes);

    $stmt = $db->prepare("INSERT INTO studies (title, subject, study_date, duration, notes, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('sssiss', $title, $subject, $study_date, $duration, $notes, $imageName);
    if ($stmt->execute()) {
        header('Location: index.php');
        exit;
    } else {
        $error = $stmt->error;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>New Study</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container form-page">
    <header>
        <h1>New Study</h1>
        <a class="btn" href="index.php">Back</a>
    </header>

    <main>
        <?php if (!empty($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <label>Title<br>
                <input type="text" name="title" required>
            </label>
            <label>Subject<br>
                <input type="text" name="subject" required>
            </label>
            <label>Date<br>
                <input type="date" name="study_date" value="<?php echo date('Y-m-d'); ?>" required>
            </label>
            <label>Duration (minutes)<br>
                <input type="number" name="duration" min="1" required>
            </label>
            <label>Notes<br>
                <textarea name="notes" rows="4"></textarea>
            </label>
            <label>Image (optional)<br>
                <input type="file" name="image" accept="image/*,.jfif">
            </label>
            <div class="form-actions">
                <button class="btn" type="submit">Save</button>
            </div>
        </form>
    </main>
</div>
</body>
</html>
