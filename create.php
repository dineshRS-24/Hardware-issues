<?php
include "db.php";
if(!is_dir("uploads/issues")) mkdir("uploads/issues", 0777, true);
$error = "";

if(isset($_POST['save'])){
    $branch = $_POST['branch_name']; $empcode = $_POST['empcode']; $empname = $_POST['empname'];
    $designation = $_POST['designation']; $dept = $_POST['department'];
    $computer = $_POST['computer_name']; $ip = $_POST['ip_address'];
    $comment = $_POST['comment']; $status = $_POST['status'];

    // ===== IMAGE UPLOAD =====
    $image_name = 'default.jpg';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $allowed = ['jpg','jpeg','png','webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if(!in_array($ext, $allowed)) $error = "Only JPG, PNG, WEBP allowed!";
        elseif($_FILES['image']['size'] > 2*1024*1024) $error = "Image must be less than 2MB!";
        else {
            $image_name = $empcode . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/issues/" . $image_name);
        }
    }

    if($error == ""){
        $stmt = $conn->prepare("INSERT INTO hardware_issues (branch_name, empcode, empname, designation, department, computer_name, ip_address, comment, image, status) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssssss", $branch, $empcode, $empname, $designation, $dept, $computer, $ip, $comment, $image_name, $status);
        if($stmt->execute()){
            header("Location: index.php?msg=Hardware Issue Reported Successfully"); exit;
        } else {
            $error = "Failed to save!";
            if($image_name != 'default.jpg' && file_exists("uploads/issues/".$image_name)) unlink("uploads/issues/".$image_name);
        }
    }
}
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Report Hardware Issue</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>*{border-radius:0 !important}</style></head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark"><div class="container"><a class="navbar-brand" href="index.php">🖥️ <b>Hardware</b> Issues</a><a href="index.php" class="btn btn-outline-light btn-sm">← Back to List</a></div></nav>
<div class="container my-4"><div class="row justify-content-center"><div class="col-md-9">
<div class="card shadow"><div class="card-header bg-primary text-white"><h5 class="mb-0"><i class="bi bi-pc-display"></i> Report Hardware Issue</h5></div><div class="card-body">
<?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<form method="POST" enctype="multipart/form-data">
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Branch Name *</label><input name="branch_name" class="form-control" placeholder="Ex: Coimbatore, Chennai, Bangalore" required></div>
<div class="col-md-6"><label class="form-label">Department</label><select name="department" class="form-select"><option>IT</option><option>HR</option><option>Accounts</option><option>Sales</option><option>Support</option><option>Admin</option></select></div>
<div class="col-md-4"><label class="form-label">Emp Code *</label><input name="empcode" class="form-control" placeholder="EMP001" required></div>
<div class="col-md-4"><label class="form-label">Emp Name *</label><input name="empname" class="form-control" placeholder="Rahul Kumar" required></div>
<div class="col-md-4"><label class="form-label">Designation</label><input name="designation" class="form-control" placeholder="Developer / Accountant"></div>
<div class="col-md-6"><label class="form-label">Computer Name *</label><select name="computer_name" class="form-select"><option>Dell</option><option>Lenovo</option><option>HP</option><option>Asus</option><option>Acer</option><option>Apple</option><option>Other</option></select></div>
<div class="col-md-6"><label class="form-label">IP Address *</label><input name="ip_address" class="form-control" placeholder="192.168.1.25" required></div>
<div class="col-md-12"><label class="form-label">Comment / Issue Description *</label><textarea name="comment" class="form-control" rows="4" placeholder="Ex: System not booting, Keyboard not working, Printer not connecting..." required></textarea></div>
<div class="col-md-6"><label class="form-label">Issue Image (Photo of Problem)</label><input type="file" name="image" class="form-control" accept="image/*"><small class="text-muted">JPG, PNG, WEBP only, Max 2MB</small></div>
<div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option>Pending</option><option>Completed</option></select></div>
<div class="col-md-12 d-flex gap-2"><button type="submit" name="save" class="btn btn-primary px-4"><i class="bi bi-save"></i> Save Issue</button><a href="index.php" class="btn btn-secondary">Cancel</a></div>
</div></form></div></div>
</div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>