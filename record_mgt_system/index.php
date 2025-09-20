<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Record.php';

use Config\Database;
use App\Record;

$db = new Database();
$conn = $db->getConnection();
$record = new Record($conn);
$rows = $record->readAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Records - Home</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 900px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
        a.button { display: inline-block; padding: 8px 12px; background:#007bff; color:#fff; text-decoration:none; border-radius:4px; }
    </style>
</head>
<body>
    <h1>Organization Records</h1>
    <p><a class="button" href="create.php">+ Create New Record</a></p>
    <?php if(count($rows) === 0): ?>
        <p>No records found.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Created At</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach($rows as $r): ?>
                <tr>
                    <td><?php echo htmlspecialchars($r['id']); ?></td>
                    <td><?php echo htmlspecialchars($r['name']); ?></td>
                    <td><?php echo htmlspecialchars($r['category']); ?></td>
                    <td><?php echo htmlspecialchars($r['created_at']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $r['id']; ?>">Edit</a> |
                        <a href="delete.php?id=<?php echo $r['id']; ?>" onclick="return confirm('Delete this record?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
<?php $db->closeConnection(); ?>
