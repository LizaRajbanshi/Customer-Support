<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

<h2>Create Ticket</h2>

<form method="POST">
    <label>Issue Type:</label><br>
    <input type="text" name="issue_type" required><br><br>

    <label>Priority:</label><br>
    <select name="priority" required>
        <option>Low</option>
        <option>Medium</option>
        <option>High</option>
    </select><br><br>

    <label>Description:</label><br>
    <textarea name="description" required></textarea><br><br>

    <button type="submit">Submit Ticket</button>
</form>

<a href="index.php?url=ticket/index">Back</a>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
