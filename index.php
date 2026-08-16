<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT h.*, e.name AS employee_name
                     FROM hotels h
                     LEFT JOIN employees e ON h.employee_id = e.id
                     ORDER BY h.id DESC");
$hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hotel Management</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
        a { margin: 5px; }
    </style>
</head>
<body>
    <h1 style="text-align:center;">Hotel List</h1>
    <div style="text-align:center; margin-bottom:20px;">
        <a href="create.php">Add New Hotel</a>
    </div>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Location</th>
            <th>Assigned Employee</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($hotels as $hotel): ?>
        <tr>
            <td><?= htmlspecialchars($hotel['id']) ?></td>
            <td><?= htmlspecialchars($hotel['name']) ?></td>
            <td><?= htmlspecialchars($hotel['location']) ?></td>
            <td><?= htmlspecialchars($hotel['employee_name'] ?? 'Unassigned') ?></td>
            <td>
                <a href="update.php?id=<?= $hotel['id'] ?>">Edit</a>
                <a href="delete.php?id=<?= $hotel['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
