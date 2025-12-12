<?php
$ADMIN_USER = 'admin'; $ADMIN_PASS = 'password';
if (!isset($_SERVER['PHP_AUTH_USER']) || $_SERVER['PHP_AUTH_USER'] !== $ADMIN_USER || $_SERVER['PHP_AUTH_PW'] !== $ADMIN_PASS) {
    header('WWW-Authenticate: Basic realm="Feedback Admin"');
    header('HTTP/1.0 401 Unauthorized');
    exit('Authentication required.');
}
require_once 'db.php';

$res = $mysqli->query("SELECT id, name, rating, message, created_at FROM feedback ORDER BY created_at DESC");
$rows = [];
$dist = [1=>0,2=>0,3=>0,4=>0,5=>0];
if ($res) {
  while ($r = $res->fetch_assoc()) {
    $rows[] = $r;
    $rt = (int)$r['rating'];
    if (isset($dist[$rt])) $dist[$rt]++;
  }
  $res->free();
}
$total = array_sum($dist);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin — Feedback Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h3 class="mb-0">Feedback Dashboard</h3>
        <small class="text-muted">Total feedback: <?= (int)$total ?></small>
      </div>
      <div>
        <a href="index.php" class="btn btn-outline-secondary">Open Form</a>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <div class="card p-3 shadow-sm">
          <h6 class="mb-2">Rating distribution</h6>
          <?php for($s=5;$s>=1;$s--): 
            $count = $dist[$s]; 
            $pct = $total ? round($count / $total * 100) : 0;
          ?>
            <div class="d-flex align-items-center mb-2">
              <div style="width:56px"><strong><?= $s ?>★</strong></div>
              <div class="progress flex-fill me-2" style="height:10px">
                <div class="progress-bar" role="progressbar" style="width:<?= $pct ?>%" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
              <small class="text-muted"><?= $count ?></small>
            </div>
          <?php endfor; ?>
        </div>
      </div>

      <div class="col-md-6">
        <input id="searchBox" class="form-control" placeholder="Search name or message" />
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="table-responsive">
        <table id="fbTable" class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>#</th><th>Name</th><th>Rating</th><th>Message</th><th>Date</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($rows as $r): ?>
              <tr>
                <td><?= (int)$r['id'] ?></td>
                <td><?= htmlspecialchars($r['name']) ?></td>
                <td><span class="badge bg-primary"><?= (int)$r['rating'] ?> / 5</span></td>
                <td style="max-width:420px;white-space:pre-wrap;"><?= nl2br(htmlspecialchars($r['message'])) ?></td>
                <td><?= htmlspecialchars($r['created_at']) ?></td>
                <td><a href="delete.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this feedback?')">Delete</a></td>
              </tr>
            <?php endforeach; ?>
            <?php if(empty($rows)): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">No feedback yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

<script>
document.getElementById('searchBox').addEventListener('input', function(){
  const q = this.value.toLowerCase().trim();
  document.querySelectorAll('#fbTable tbody tr').forEach(function(tr){
    if (!q) { tr.style.display=''; return; }
    const text = tr.innerText.toLowerCase();
    tr.style.display = text.includes(q) ? '' : 'none';
  });
});
</script>
</body>
</html>
