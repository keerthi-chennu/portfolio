<?php
// =============================================
// CRUD OPERATIONS DEMO
// C = Create (INSERT)
// R = Read   (SELECT)
// U = Update (UPDATE)
// D = Delete (DELETE)
// =============================================

require_once 'config.php';

// ---- Handle different actions using $_GET ----
// $_GET collects data from the URL parameters
// Example: crud.php?action=read
$action = isset($_GET['action']) ? $_GET['action'] : 'read';
$message = '';

// ===== CREATE (INSERT) =====
if ($_SERVER["REQUEST_METHOD"] == "POST" && $action == "create") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contacts (name, email, subject, inquiry_type, message)
            VALUES ('$name', '$email', '$subject', 'general', '$msg')";

    if (mysqli_query($conn, $sql)) {
        $message = '<div class="alert success">✅ Record created successfully!</div>';
    } else {
        $message = '<div class="alert error">❌ Error: ' . mysqli_error($conn) . '</div>';
    }
}

// ===== UPDATE =====
if ($_SERVER["REQUEST_METHOD"] == "POST" && $action == "update") {
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "UPDATE contacts SET name='$name', email='$email', subject='$subject', message='$msg' WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        $message = '<div class="alert success">✅ Record updated successfully!</div>';
    } else {
        $message = '<div class="alert error">❌ Error: ' . mysqli_error($conn) . '</div>';
    }
    $action = 'read';
}

// ===== DELETE =====
if ($action == "delete" && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "DELETE FROM contacts WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        $message = '<div class="alert success">✅ Record deleted successfully!</div>';
    } else {
        $message = '<div class="alert error">❌ Error: ' . mysqli_error($conn) . '</div>';
    }
    $action = 'read';
}

// ===== READ (SELECT) - Always fetch all records =====
$sql_read = "SELECT * FROM contacts ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql_read);

// ---- Check if we're editing a record ----
$editData = null;
if ($action == "edit" && isset($_GET['id'])) {
    $editId = (int)$_GET['id'];
    $editResult = mysqli_query($conn, "SELECT * FROM contacts WHERE id=$editId");
    $editData = mysqli_fetch_assoc($editResult);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Operations - Contact Messages</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #0a0a1a; color: #e8e8f0; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        h1 { text-align: center; margin: 20px 0; background: linear-gradient(135deg,#e94560,#6c63ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        h2 { margin: 30px 0 15px; color: #a78bfa; }
        .alert { padding: 12px 20px; border-radius: 8px; margin: 16px 0; }
        .alert.success { background: rgba(40,200,64,0.15); color: #4ade80; }
        .alert.error { background: rgba(255,68,68,0.15); color: #ff6b6b; }
        .nav-link { display: inline-block; padding: 8px 20px; background: #1a1a3e; color: #e94560; border-radius: 8px; margin-bottom: 20px; text-decoration: none; }
        .nav-link:hover { background: #e94560; color: #fff; }
        /* Form */
        form { background: #1a1a3e; padding: 24px; border-radius: 12px; margin-bottom: 30px; }
        .form-row { margin-bottom: 14px; }
        .form-row label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.9rem; }
        .form-row input, .form-row textarea { width: 100%; padding: 10px 14px; background: #111128; border: 1px solid rgba(255,255,255,0.1); color: #e8e8f0; border-radius: 8px; font-family: inherit; }
        .form-row textarea { min-height: 80px; resize: vertical; }
        .btn { padding: 10px 24px; border: none; border-radius: 8px; cursor: pointer; font-family: inherit; font-weight: 600; }
        .btn-save { background: linear-gradient(135deg,#e94560,#6c63ff); color: #fff; }
        .btn-save:hover { opacity: 0.9; }
        /* Table */
        table { width: 100%; border-collapse: collapse; background: #1a1a3e; border-radius: 12px; overflow: hidden; }
        th { background: rgba(233,69,96,0.2); padding: 12px; text-align: left; font-size: 0.85rem; text-transform: uppercase; }
        td { padding: 12px; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 0.9rem; color: #a0a0c0; }
        tr:hover td { background: rgba(255,255,255,0.03); }
        .actions a { display: inline-block; padding: 4px 12px; border-radius: 6px; font-size: 0.8rem; margin-right: 4px; }
        .btn-edit { background: rgba(108,99,255,0.2); color: #a78bfa; text-decoration: none; }
        .btn-delete { background: rgba(255,68,68,0.2); color: #ff6b6b; text-decoration: none; }
        .btn-edit:hover { background: #6c63ff; color: #fff; }
        .btn-delete:hover { background: #ff4444; color: #fff; }
        .empty { text-align: center; padding: 40px; color: #a0a0c0; }
    </style>
</head>
<body>
<div class="container">
    <a href="../index.html" class="nav-link">← Back to Portfolio</a>
    <h1>📋 CRUD Operations Demo</h1>

    <?php echo $message; ?>

    <!-- CREATE / UPDATE FORM -->
    <h2><?php echo $editData ? '✏️ Edit Record' : '➕ Add New Record'; ?></h2>
    <form method="POST" action="crud.php?action=<?php echo $editData ? 'update' : 'create'; ?>">
        <?php if ($editData): ?>
            <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
        <?php endif; ?>
        <div class="form-row">
            <label>Name</label>
            <input type="text" name="name" required value="<?php echo $editData ? htmlspecialchars($editData['name']) : ''; ?>">
        </div>
        <div class="form-row">
            <label>Email</label>
            <input type="email" name="email" required value="<?php echo $editData ? htmlspecialchars($editData['email']) : ''; ?>">
        </div>
        <div class="form-row">
            <label>Subject</label>
            <input type="text" name="subject" value="<?php echo $editData ? htmlspecialchars($editData['subject']) : ''; ?>">
        </div>
        <div class="form-row">
            <label>Message</label>
            <textarea name="message" required><?php echo $editData ? htmlspecialchars($editData['message']) : ''; ?></textarea>
        </div>
        <button type="submit" class="btn btn-save"><?php echo $editData ? 'Update Record' : 'Create Record'; ?></button>
        <?php if ($editData): ?>
            <a href="crud.php" class="btn" style="color:#a0a0c0;">Cancel</a>
        <?php endif; ?>
    </form>

    <!-- READ: Display all records -->
    <h2>📄 All Contact Messages (SELECT)</h2>
    <?php if (mysqli_num_rows($result) > 0): ?>
    <table>
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td style="color:#e8e8f0;"><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                <td><?php echo htmlspecialchars(substr($row['message'], 0, 50)) . '...'; ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td class="actions">
                    <a href="crud.php?action=edit&id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                    <a href="crud.php?action=delete&id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <div class="empty">No records found. Add one using the form above!</div>
    <?php endif; ?>
</div>
</body>
</html>
<?php mysqli_close($conn); ?>
