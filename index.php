<?php
$success = isset($_GET['success']) ? (int)$_GET['success'] : 0;
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Feedback — Give Your Review</title>

  <!-- Bootstrap & Font Awesome & Google Font -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-gradient">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="card shadow-soft">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <div class="me-3 logo-circle"><i class="fa-solid fa-comments"></i></div>
              <div>
                <h4 class="mb-0">We value your feedback</h4>
                <small class="text-muted">Quick feedback helps us improve</small>
              </div>
            </div>

            <?php if($success): ?>
              <div class="alert alert-success">Thank you — your feedback was submitted.</div>
            <?php endif; ?>

            <?php if($error): ?>
              <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form id="feedbackForm" action="submit.php" method="post" novalidate>
              <div class="mb-3">
                <label class="form-label">Your Name</label>
                <input type="text" name="name" id="name" class="form-control" maxlength="100" placeholder="e.g. Sneha" required>
              </div>

              <div class="mb-3">
                <label class="form-label d-block">Rating</label>
                <div id="starWrapper" class="mb-2" aria-hidden="true">
                  <!-- stars inserted by JS -->
                </div>
                <input type="hidden" name="rating" id="rating" required>
                <div class="small text-muted">Click a star or use arrow keys</div>
              </div>

              <div class="mb-3">
                <label class="form-label">Message (optional)</label>
                <textarea name="message" class="form-control" rows="4" maxlength="1000" placeholder="Tell us what you liked or what we can improve..."></textarea>
              </div>

              <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Submit Feedback</button>
                <a href="admin.php" class="btn btn-outline-secondary">Admin</a>
              </div>
            </form>

            <p class="text-muted small mt-3 mb-0">Built with PHP & MySQL • Demo project</p>
          </div>
        </div>

        <div class="text-center mt-3 small text-muted">Tip: change admin credentials before sharing</div>
      </div>
    </div>
  </div>

  <script src="app.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
