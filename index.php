<?php
include "db.php";
$search = $_GET['search'] ?? "";
$filter_status = $_GET['status'] ?? "";
$filter_branch = $_GET['branch'] ?? "";

$sql = "SELECT * FROM hardware_issues WHERE 1";
if($search != "") $sql .= " AND (empname LIKE '%$search%' OR empcode LIKE '%$search%' OR ip_address LIKE '%$search%' OR computer_name LIKE '%$search%')";
if($filter_status != "") $sql .= " AND status='$filter_status'";
if($filter_branch != "") $sql .= " AND branch_name='$filter_branch'";
$sql .= " ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$stats = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total, SUM(status='Pending') as pending, SUM(status='Completed') as completed FROM hardware_issues"));
$branches = mysqli_query($conn, "SELECT DISTINCT branch_name FROM hardware_issues");
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Hardware Issues</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>*{border-radius:0 !important}.issue-img{width:55px;height:55px;object-fit:cover}</style>
</head><body class="bg-light">
<nav class="navbar navbar-dark bg-dark"><div class="container"><a class="navbar-brand" href="index.php">🖥️ <b>Hardware</b> Issues</a><a href="create.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Report Issue</a></div></nav>
<div class="container my-4">
<?php if(isset($_GET['msg'])): ?><div class="alert alert-success alert-dismissible fade show"><?php echo $_GET['msg']; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<!-- STATS -->
<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card bg-primary text-white shadow"><div class="card-body"><h6>Total Issues</h6><h2><?php echo $stats['total']; ?></h2></div></div></div>
<div class="col-md-4"><div class="card bg-warning text-dark shadow"><div class="card-body"><h6>Pending</h6><h2><?php echo $stats['pending']; ?></h2></div></div></div>
<div class="col-md-4"><div class="card bg-success text-white shadow"><div class="card-body"><h6>Completed</h6><h2><?php echo $stats['completed']; ?></h2></div></div></div>
</div>

<!-- SEARCH / FILTER -->
<div class="card shadow mb-3"><div class="card-body"><form method="GET" class="row g-2">
<div class="col-md-4"><div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input name="search" class="form-control" placeholder="Search Emp Name, Emp Code, IP..." value="<?php echo $search; ?>"></div></div>
<div class="col-md-3"><select name="status" class="form-select"><option value="">All Status</option><option <?php if($filter_status=='Pending') echo 'selected'; ?>>Pending</option><option <?php if($filter_status=='Completed') echo 'selected'; ?>>Completed</option></select></div>
<div class="col-md-3"><select name="branch" class="form-select"><option value="">All Branches</option><?php mysqli_data_seek($branches,0); while($b=mysqli_fetch_assoc($branches)): ?><option <?php if($filter_branch==$b['branch_name']) echo 'selected'; ?>><?php echo $b['branch_name']; ?></option><?php endwhile; ?></select></div>
<div class="col-md-1"><button class="btn btn-dark w-100">Search</button></div>
<div class="col-md-1"><a href="index.php" class="btn btn-outline-secondary w-100">Reset</a></div>
</form></div></div>

<!-- TABLE -->
<div class="card shadow"><div class="card-header d-flex justify-content-between"><b>All Hardware Issues (<?php echo mysqli_num_rows($result); ?>)</b><span class="text-muted small">Click Edit / Delete to manage</span></div>
<div class="card-body p-0"><div class="table-responsive"><table class="table table-hover table-striped mb-0 align-middle">
<thead class="table-dark"><tr><th>Image</th><th>Employee</th><th>Branch / Dept</th><th>Computer</th><th>Comment</th><th>Status</th><th>Date</th><th>Action</th></tr></thead><tbody>
<?php if(mysqli_num_rows($result)==0): ?><tr><td colspan="8" class="text-center py-4">No issues found. <a href="create.php">Report first issue →</a></td></tr><?php endif; ?>
<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
<td><div style="width:100px;height:70px;background:#f1f1f1;display:flex;align-items:center;justify-content:center;overflow:hidden;border:1px solid #ddd;">
<?php if(!empty($row['image']) && file_exists("uploads/issues/".$row['image'])): ?>
<img src="uploads/issues/<?php echo $row['image']; ?>" style="width:100%;height:100%;object-fit:contain;display:block;">
<?php else: ?>
<div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="width:55px;height:55px;font-weight:bold;"><?php echo strtoupper(substr($row['empname'],0,1)); ?></div>
<?php endif; ?>
</div></td><td><b><?php echo $row['empname']; ?></b><br><small class="text-muted"><?php echo $row['empcode']; ?> | <?php echo $row['designation']; ?></small></td>
<td><b><?php echo $row['branch_name']; ?></b><br><small class="text-muted"><?php echo $row['department']; ?></small></td>
<td><b><?php echo $row['computer_name']; ?></b><br><small class="text-muted">IP: <?php echo $row['ip_address']; ?></small></td>
<td style="max-width:220px;"><small><?php echo substr($row['comment'],0,80); ?><?php echo strlen($row['comment'])>80?'...':''; ?></small></td>
<td><?php echo $row['status']=='Completed' ? '<span class="badge bg-success">Completed</span>' : '<span class="badge bg-warning text-dark">Pending</span>'; ?></td>
<td><small><?php echo date("d-m-Y", strtotime($row['created_at'])); ?></small></td>
<td><div class="btn-group btn-group-sm"><a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit</a><a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete issue of <?php echo $row['empname']; ?>?')" class="btn btn-danger"><i class="bi bi-trash"></i> Delete</a></div></td>
</tr>
<?php endwhile; ?>
</tbody></table></div></div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>