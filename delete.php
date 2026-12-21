<?php
include "db.php";
if(!isset($_GET['id'])){ header("Location: index.php?msg=No ID"); exit; }
$id = $_GET['id'];
$issue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM hardware_issues WHERE id=$id"));
if(!$issue){ header("Location: index.php?msg=Issue Not Found"); exit; }

if($issue['image'] != 'default.jpg' && file_exists("uploads/issues/".$issue['image'])){
    unlink("uploads/issues/".$issue['image']);
}
mysqli_query($conn, "DELETE FROM hardware_issues WHERE id=$id");
header("Location: index.php?msg=Issue Deleted Successfully");
exit;
?>