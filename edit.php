<?php
include "db.php";
if(!is_dir("uploads/issues")) mkdir("uploads/issues", 0777, true);
$id = $_GET['id'] ?? 0;
$issue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM hardware_issues WHERE id=$id"));
if(!$issue) die("Issue not found! <a href='index.php'>Go Back</a>");
$error = "";

if(isset($_POST['update'])){
    $branch = $_POST['branch_name']; $empcode = $_POST['empcode']; $empname = $_POST['empname'];
    $designation = $_POST['designation']; $dept = $_POST['department'];
    $computer = $_POST['computer_name']; $ip = $_POST['ip_address'];
    $comment = $_POST['comment']; $status = $_POST['status'];

    // ===== IMAGE - If new, delete old =====
    $new_image = null;
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $allowed = ['jpg','jpeg','png','webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if(!in_array($ext, $allowed)) $error = "Only JPG, PNG, WEBP allowed!";
        elseif($_FILES['image']['size'] > 2*1024*1024) $error = "Image must be less than 2MB!";
        else {
            $new_image = $empcode . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/issues/" . $new_image);
            if($issue['image'] != 'default.jpg' && file_exists("uploads/issues/".$issue['image'])) unlink("uploads/issues/".$issue['image']);
        }
    }

    if($error == ""){
        if($new_image){
            $stmt = $conn->prepare("UPDATE hardware_issues SET branch_name=?, empcode=?, empname=?, designation=?, department=?, computer_name=?, ip_address=?, comment=?, image=?, status=? WHERE id=?");
            $stmt->bind_param("ssssssssssi", $branch, $empcode, $empname, $designation, $dept, $computer, $ip, $comment, $new_image, $status, $id);
        } else {
            $stmt = $conn->prepare("UPDATE hardware_issues SET branch_name=?, empcode=?, empname=?, designation=?, department=?, computer_name=?, ip_address=?, comment=?, status=? WHERE id=?");
            $stmt->bind_param("sssssssssi", $branch, $empcode, $empname, $designation, $dept, $computer, $ip, $comment, $status, $id);
        }
        if($stmt->execute()){ header("Location: index.php?msg=Issue Updated Successfully"); exit; }
        else $error = "Update Failed!";
    }
}
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Issue</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>*{border-radius:0 !important}</style></head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark"><div class="container"><a class="navbar-brand" href="index.php">🖥️ <b>Hardware</b> Issues</a><a href="index.php" class="btn btn-outline-light btn-sm">← Back to List</a></div></nav>
<div class="container my-4"><div class="row justify-content-center"><div class="col-md-9">
<div class="card shadow"><div class="card-header bg-warning"><h5 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Issue - <?php echo $issue['empname']; ?> (<?php echo $issue['empcode']; ?>)</h5></div><div class="card-body">
<?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<form method="POST" enctype="multipart/form-data">
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Branch Name *</label><input name="branch_name" class="form-control" value="<?php echo $issue['branch_name']; ?>" required></div>
<div class="col-md-6"><label class="form-label">Department</label><select name="department" class="form-select"><option <?php if($issue['department']=='IT') echo 'selected'; ?>>IT</option><option <?php if($issue['department']=='HR') echo 'selected'; ?>>HR</option><option <?php if($issue['department']=='Accounts') echo 'selected'; ?>>Accounts</option><option <?php if($issue['department']=='Sales') echo 'selected'; ?>>Sales</option><option <?php if($issue['department']=='Support') echo 'selected'; ?>>Support</option><option <?php if($issue['department']=='Admin') echo 'selected'; ?>>Admin</option></select></div>
<div class="col-md-4"><label class="form-label">Emp Code *</label><input name="empcode" class="form-control" value="<?php echo $issue['empcode']; ?>" required></div>
<div class="col-md-4"><label class="form-label">Emp Name *</label><input name="empname" class="form-control" value="<?php echo $issue['empname']; ?>" required></div>
<div class="col-md-4"><label class="form-label">Designation</label><input name="designation" class="form-control" value="<?php echo $issue['designation']; ?>"></div>
<div class="col-md-6"><label class="form-label">Computer Name</label><select name="computer_name" class="form-select"><option <?php if($issue['computer_name']=='Dell') echo 'selected'; ?>>Dell</option><option <?php if($issue['computer_name']=='Lenovo') echo 'selected'; ?>>Lenovo</option><option <?php if($issue['computer_name']=='HP') echo 'selected'; ?>>HP</option><option <?php if($issue['computer_name']=='Asus') echo 'selected'; ?>>Asus</option><option <?php if($issue['computer_name']=='Acer') echo 'selected'; ?>>Acer</option><option <?php if($issue['computer_name']=='Apple') echo 'selected'; ?>>Apple</option><option <?php if($issue['computer_name']=='Other') echo 'selected'; ?>>Other</option></select></div>
<div class="col-md-6"><label class="form-label">IP Address *</label><input name="ip_address" class="form-control" value="<?php echo $issue['ip_address']; ?>" required></div>
<div class="col-md-12"><label class="form-label">Comment / Issue</label><textarea name="comment" class="form-control" rows="4" required><?php echo $issue['comment']; ?></textarea></div>
<div class="col-md-6"><label class="form-label">Issue Image</label><input type="file" name="image" class="form-control" accept="image/*">
<?php if(!empty($issue['image']) && file_exists("uploads/issues/".$issue['image'])): ?><img src="uploads/issues/<?php echo $issue['image']; ?>" class="mt-2" style="width:90px;height:90px;object-fit:cover;"><br><small class="text-muted">Current image - Leave empty to keep it</small><?php endif; ?></div>
<div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option <?php if($issue['status']=='Pending') echo 'selected'; ?>>Pending</option><option <?php if($issue['status']=='Completed') echo 'selected'; ?>>Completed</option></select><small class="text-muted">Change to Completed when fixed</small></div>
<div class="col-md-12 d-flex gap-2"><button type="submit" name="update" class="btn btn-warning px-4"><i class="bi bi-save"></i> Update Issue</button><a href="index.php" class="btn btn-secondary">Cancel</a></div>
</div></form></div></div>
</div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>