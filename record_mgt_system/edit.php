<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Record.php';
use Config\Database;
use App\Record;

$db = new Database();
$conn = $db->getConnection();
$rec = new Record($conn);
$error = '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = $rec->read($id);
if(!$row){
    die('Record not found.');
}
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    if($name === ''){
        $error = 'Name is required.';
    } else {
        try {
            $ok = $rec->update($id, $name, $description, $category);
            if($ok) header('Location: index.php');
            else $error = 'Update failed.';
        } catch(Exception $e){
            $error = $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Record</title></head>
<body>
<h1>Edit Record</h1>
<?php if($error) echo '<p style="color:red;">'.htmlspecialchars($error).'</p>'; ?>
<form method="post">
    <label>Name:<br><input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required></label><br><br>
    <label>Category:<br><input type="text" name="category" value="<?php echo htmlspecialchars($row['category']); ?>"></label><br><br>
    <label>Description:<br><textarea name="description" rows="5"><?php echo htmlspecialchars($row['description']); ?></textarea></label><br><br>
    <button type="submit">Update</button>
</form>
<p><a href="index.php">Back</a></p>
</body>
</html>
<?php $db->closeConnection(); ?>
