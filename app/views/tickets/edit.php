<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

<h2>Edit Ticket</h2>

<form method="POST" action="index.php?url=ticket/edit&id=<?= $ticket['id'] ?>">
    <label>Issue:</label><br>
    <input type="text" name="issue" value="<?= htmlspecialchars($ticket['issue_type']) ?>" required><br><br>

    <label>Priority:</label><br>
    <select name="priority" required>
        <option value="Low" <?= $ticket['priority']=='Low'?'selected':'' ?>>Low</option>
        <option value="Medium" <?= $ticket['priority']=='Medium'?'selected':'' ?>>Medium</option>
        <option value="High" <?= $ticket['priority']=='High'?'selected':'' ?>>High</option>
    </select><br><br>

    <label>Status:</label><br>
    <select name="status" required>
        <option value="Open" <?= $ticket['status']=='Open'?'selected':'' ?>>Open</option>
        <option value="On Hold" <?= $ticket['status']=='On Hold'?'selected':'' ?>>On Hold</option>
        <option value="Solved" <?= $ticket['status']=='Solved'?'selected':'' ?>>Solved</option>
        <option value="Closed" <?= $ticket['status']=='Closed'?'selected':'' ?>>Closed</option>
    </select><br><br>

    <button type="submit">Update Ticket</button>
</form>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
