<?php
require_once 'config.php';

$id = $_GET['id'] ?? 0;
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM hotels WHERE id = ?");
$stmt->execute([$id]);
$hotel = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$hotel) {
    header('Location: index.php');
    exit;
}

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
        $stmt = $pdo->prepare("UPDATE hotels SET name = ?, location = ?, employee_id = ? WHERE id = ?");
        $stmt->execute([$name, $location, $employee_id ?: null, $id]);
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
    <title>Update Hotel</title>
</head>
<body>
    <h1>Update Hotel</h1>
    <?php if (isset($error)) echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>"; ?>
    <form method="post">
        <label>Name: <input type="text" name="name" value="<?= htmlspecialchars($hotel['name']) ?>" required></label><br>
        <label>Location: <input type="text" name="location" value="<?= htmlspecialchars($hotel['location']) ?>" required></label><br>
        <label>Assigned Employee:
            <select name="employee_id">
                <option value="">-- Select --</option>
                <?php foreach ($employees as $emp): ?>
                    <option value="<?= htmlspecialchars($emp['id']) ?>"
                        <?= ($emp['id'] == $hotel['employee_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($emp['name']) . ' (' . htmlspecialchars($emp['position']) . ')' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label><br>
        <button type="submit">Update</button>
    </form>
    <a href="index.php">Back</a>
</body>
</html>
