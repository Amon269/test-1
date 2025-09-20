<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Record.php';
use Config\Database;
use App\Record;

$db = new Database();
$conn = $db->getConnection();
$rec = new Record($conn);
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id){
    $rec->delete($id);
}
$db->closeConnection();
header('Location: index.php');
exit;
