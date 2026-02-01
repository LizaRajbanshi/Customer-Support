<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

<h2>Ticket Dashboard</h2>
<p>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>
    (<?= htmlspecialchars($_SESSION['user_role']) ?>)</p>

<form method="GET" action="index.php">
    <input type="hidden" name="url" value="ticket/search">
    <input type="text" name="q" placeholder="Search tickets">
    <button type="submit">Search</button>
</form>

<table border="1" cellpadding="5" style="width:100%; border-collapse: collapse;">
    <tr>
        <th>ID</th>
        <th>Issue</th>
        <th>Priority</th>
        <th>Status</th>
        <?php if ($_SESSION['user_role'] === 'admin'): ?>
            <th>User</th>
            <th>Action</th>
        <?php endif; ?>
    </tr>

   <?php foreach ($tickets as $ticket): ?>
<tr>
    <td><?= $ticket['id'] ?></td>
    <td><?= htmlspecialchars($ticket['issue_type']) ?></td>
    <td><?= htmlspecialchars($ticket['priority']) ?></td>

    <!-- Status column with colored boxes -->
    <td>
        <?php
            $statusClass = '';
            switch ($ticket['status']) {
                case 'Open': $statusClass = 'status-open'; break;
                case 'On Hold': $statusClass = 'status-onhold'; break;
                case 'Solved': $statusClass = 'status-solved'; break;
                case 'Closed': $statusClass = 'status-closed'; break;
            }
        ?>
        <?php if ($_SESSION['user_role'] === 'admin'): ?>
            <select onchange="updateStatus(<?= $ticket['id'] ?>, this.value)"
                    class="<?= $statusClass ?>">
                <?php foreach (['Open','On Hold','Solved','Closed'] as $status): ?>
                    <option value="<?= $status ?>" <?= $ticket['status']===$status?'selected':'' ?>>
                        <?= $status ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php else: ?>
            <span class="<?= $statusClass ?>"><?= htmlspecialchars($ticket['status']) ?></span>
        <?php endif; ?>
    </td>

    <?php if ($_SESSION['user_role'] === 'admin'): ?>
        <td><?= htmlspecialchars($ticket['name']) ?></td>
        <td>
            <a href="index.php?url=ticket/edit&id=<?= $ticket['id'] ?>">Edit</a> |
            <a href="index.php?url=ticket/delete&id=<?= $ticket['id'] ?>"
               onclick="return confirm('Delete ticket?')">Delete</a>
        </td>
    <?php endif; ?>
</tr>
<?php endforeach; ?>
 
</table>


<script src="assets/js/main.js"></script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
