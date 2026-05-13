<?php
require_once __DIR__ . '/db_connection.php';
$db = getDB();

$stmt = $db->prepare("SELECT id, title, subject, study_date, duration, notes, image FROM studies ORDER BY study_date DESC, id DESC");
$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Study Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Study Tracker</h1>
        <a class="btn" href="create.php">+ New Study</a>
    </header>

    <main>
        <?php if ($result->num_rows === 0): ?>
            <p class="empty">No study records yet. Add one.</p>
        <?php else: ?>
            <div class="grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="card">
                        <div class="card-image">
                            <?php if (!empty($row['image']) && file_exists(__DIR__ . '/uploads/' . $row['image'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['notes'] ?: $row['title']); ?>">
                                <?php if (!empty($row['notes'])): ?>
                                    <div class="image-caption"><?php echo nl2br(htmlspecialchars($row['notes'])); ?></div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="placeholder">No Image</div>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <p><strong>Subject:</strong> <?php echo htmlspecialchars($row['subject']); ?></p>
                            <p><strong>Date:</strong> <?php echo htmlspecialchars($row['study_date']); ?></p>
                            <p><strong>Duration:</strong> <?php echo (int)$row['duration']; ?> minutes</p>
                            <p class="notes"><?php echo nl2br(htmlspecialchars($row['notes'])); ?></p>
                            <?php if (!empty($_GET['debug'])): ?>
                                <div class="debug">DB image: <?php echo htmlspecialchars($row['image']); ?> | file_exists: <?php echo file_exists(__DIR__ . '/uploads/' . $row['image']) ? 'yes' : 'no'; ?></div>
                            <?php endif; ?>
                            <div class="actions">
                                <a class="btn small" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                                <a class="btn small danger" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this study?');">Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>Simple Study Tracker — PHP + MySQL</p>
    </footer>
</div>
</body>
</html>
