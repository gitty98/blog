<?php
include 'connection.php';

if(!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    header("Location: login.php");
    exit;
}
// $id = $_GET['id'];
// $result = mysqli_query($connection, "SELECT * FROM articles WHERE id='$id'");
// $data = mysqli_fetch_assoc($result);
$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare(
    $connection, "SELECT * FROM articles WHERE id = ? AND user_id = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if(!$data){
    die("you are not allowed to edit this article");
}

if(isset($_POST['articleUpdate'])) {
    $title = $_POST['title'];
    $body = $_POST['body'];
    $image = $_FILES['image'];
    $error = [];

    empty($title) ? $error[] = "Title is required" : '';
    empty($body) ? $error[] = "Body is required" : '';
    if(is_uploaded_file($image['tmp_name'])) {
        $path = 'images/'. $image['name'];
        move_uploaded_file($image['tmp_name'], $path);
    } else {
        $path = $data['image'];
    }

    if(!count($error)) {
        // $result = mysqli_query($connection, "UPDATE articles set title='$title', body='$body', image='$path' WHERE id='$id'");
        // if($result) {
        //     header("location:index.php");
        // } else {
        //     echo 'error';
        // }
        $stmt = mysqli_prepare(
            $connection, "
            UPDATE articles
            SET title = ?, body = ?, image = ? 
            WHERE id = ? AND user_id = ?"
        );
        mysqli_stmt_bind_param(
            $stmt, "sssii", $title, $body, $path, $id, $user_id);

        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_close($stmt);
            header("location:index.php");
            exit;
        }else{
            $error[] = "article update failed";
        }
    }
}

?>

<?php include 'layout/header.php' ?>

<h1>Update Article</h1>
<form action="" method="post" enctype="multipart/form-data">
    <?php include 'layout/error.php'; ?>
    <div class="form-group my-3">
        <label for="title" class="form-label">Title:</label>
        <input type="text" class="form-control" placeholder="Enter Title" name="title" value="<?= $data['title']; ?>">
    </div>
    <div class="form-group my-3">
        <label for="body" class="form-label">Body:</label>
        <textarea name="body" id="body" cols="30" rows="5" class="form-control"><?= $data['body']; ?></textarea>
    </div>
    <div class="form-group my-3">
        <label for="image" class="form-label">Image File:</label>
        <input type="file" name="image" class="form-control">
        <img src="<?= $data['image']; ?>" alt="image" width="300" height="300" style="object-fit:cover;">
    </div>
    <div class="form-group my-3">
        <input type="submit" name="articleUpdate" value="Submit" class="btn btn-primary">
    </div>
</form>

<?php include 'layout/footer.php' ?>