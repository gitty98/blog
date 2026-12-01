<?php
include 'connection.php';
// $id = $_GET['id'];

// $result = mysqli_query($connection, "DELETE FROM articles WHERE id='$id' ");
// if ($result) {
//     header("location: index.php");
// } else {
//     echo 'error';
// }
if(!isset($_SESSION['auth']) || $_SESSION['auth'] !== true){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare(
    $connection,
    "DELETE FROM articles WHERE id = ? AND user_id = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);

if (mysqli_stmt_execute($stmt)){
    mysqli_stmt_close($stmt);
    header("location: index.php");
    exit;
} else {
    echo "Error deleting article.";
}
?>