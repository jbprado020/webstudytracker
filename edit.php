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

function handle_upload_replace($file, $oldName = null, $notes = '')
{
    if (empty($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return $oldName;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return $oldName;
    }
    $allowed = ['image/jpeg', 'image/jfif', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowed, true)) {
        return $oldName;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return $oldName;
    }
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $prefix = '';
    if (!empty($notes)) {
        $prefix = slugify($notes) . '_';
    }
    $name = $prefix . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $dest = __DIR__ . '/uploads/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return $oldName;
    }
    if ($oldName && file_exists(__DIR__ . '/uploads/' . $oldName)) {
        @unlink(__DIR__ . '/uploads/' . $oldName);
    }
    return $name;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $study_date = $_POST['study_date'] ?? date('Y-m-d');
    $duration = (int)($_POST['duration'] ?? 0);
    $notes = trim($_POST['notes'] ?? '');
    $oldImage = $_POST['old_image'] ?? null;

    $imageName = handle_upload_replace($_FILES['image'] ?? null, $oldImage, $notes);

    $stmt = $db->prepare("UPDATE studies SET title = ?, subject = ?, study_date = ?, duration = ?, notes = ?, image = ? WHERE id = ?");
    $stmt->bind_param('sssissi', $title, $subject, $study_date, $duration, $notes, $imageName, $id);
    if ($stmt->execute()) {
        header('Location: index.php');
        exit;
    } else {
        $error = $stmt->error;
    }
}

$stmt = $db->prepare('SELECT id, title, subject, study_date, duration, notes, image FROM studies WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if (!$row) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Study</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container form-page">
    <header>
        <h1>Edit Study</h1>
        <a class="btn" href="index.php">Back</a>
    </header>

    <main>
        <?php if (!empty($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($row['image']); ?>">
            <label>Title<br>
                <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
            </label>
            <label>Subject<br>
                <input type="text" name="subject" value="<?php echo htmlspecialchars($row['subject']); ?>" required>
            </label>
            <label>Date<br>
                <input type="date" name="study_date" value="<?php echo htmlspecialchars($row['study_date']); ?>" required>
            </label>
            <label>Duration (minutes)<br>
                <input type="number" name="duration" min="1" value="<?php echo (int)$row['duration']; ?>" required>
            </label>
            <label>Notes<br>
                <textarea name="notes" rows="4"><?php echo htmlspecialchars($row['notes']); ?></textarea>
            </label>
            <label>Replace Image (optional)<br>
                <input type="file" name="image" accept="image/*,.jfif">
            </label>
            <div class="form-actions">
                <button class="btn" type="submit">Update</button>
            </div>
        </form>
    </main>
</div>
</body>
</html>
