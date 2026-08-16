<?php
require_once 'config.php';

$apiUrl = 'http://nginx-micro/api/employees';
$employees = [];
$context = stream_context_create(['http' => ['timeout' => 3]]);
$response = @file_get_contents($apiUrl, false, $context);
if ($response !== false) {
    $decoded = json_decode($response, true);
    if (is_array($decoded)) $employees = $decoded;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $employee_id = $_POST['employee_id'] ?? null;

    if ($name && $location) {
        $stmt = $pdo->prepare("INSERT INTO hotels (name, location, employee_id) VALUES (?, ?, ?)");
        $stmt->execute([$name, $location, $employee_id ?: null]);
        header('Location: index.php');
        exit;
    } else {
        $error = 'All fields are required.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Hotel</title>
</head>
<body>
    <h1>Create Hotel</h1>
    <?php if (isset($error)) echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>"; ?>
    <form method="post">
        <label>Name: <input type="text" name="name" required></label><br>
        <label>Location: <input type="text" name="location" required></label><br>
        <label>Assigned Employee:
            <select name="employee_id">
                <option value="">-- Select --</option>
                <?php foreach ($employees as $emp): ?>
                    <option value="<?= htmlspecialchars($emp['id']) ?>">
                        <?= htmlspecialchars($emp['name']) . ' (' . htmlspecialchars($emp['position']) . ')' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label><br>
        <button type="submit">Create</button>
    </form>
    <a href="index.php">Back</a>
</body>
</html>
