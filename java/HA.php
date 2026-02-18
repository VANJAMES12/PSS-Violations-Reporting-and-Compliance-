<?php
// violation-reports.php - Fully functional with session storage
session_start();

// Initialize reports array
if (!isset($_SESSION['reports'])) {
    $_SESSION['reports'] = [];
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_name   = trim($_POST['student_name'] ?? '');
    $student_id     = trim($_POST['student_id'] ?? '');
    $grade          = $_POST['grade'] ?? '';
    $violation_type = $_POST['violation_type'] ?? '';
    $severity       = $_POST['severity'] ?? '';
    $date           = $_POST['date'] ?? '';
    $time           = $_POST['time'] ?? '';
    $description    = trim($_POST['description'] ?? '');

    $errors = [];
    $uploaded_files = [];

    // Validation
    if (empty($student_name)) $errors[] = "Student Name is required.";
    if (empty($grade)) $errors[] = "Grade Level is required.";
    if (empty($violation_type)) $errors[] = "Violation Type is required.";
    if (empty($severity)) $errors[] = "Severity Level is required.";
    if (empty($date)) $errors[] = "Date of Incident is required.";
    if (empty($description)) $errors[] = "Detailed Description is required.";
    if ($date > date('Y-m-d')) $errors[] = "Date cannot be in the future.";

    // File upload handling
    if (empty($errors) && isset($_FILES['evidence']) && $_FILES['evidence']['error'][0] !== UPLOAD_ERR_NO_FILE) {
        $upload_dir = 'uploads/evidence/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
        $max_size = 10 * 1024 * 1024; // 10MB

        foreach ($_FILES['evidence']['error'] as $key => $error) {
            if ($error === UPLOAD_ERR_OK) {
                $tmp_name = $_FILES['evidence']['tmp_name'][$key];
                $original_name = basename($_FILES['evidence']['name'][$key]);
                $size = $_FILES['evidence']['size'][$key];
                $type = $_FILES['evidence']['type'][$key];

                $ext = pathinfo($original_name, PATHINFO_EXTENSION);
                $safe_name = time() . '_' . uniqid() . '.' . $ext;
                $target_path = $upload_dir . $safe_name;

                if ($size > $max_size) {
                    $errors[] = "File '$original_name' exceeds 10MB limit.";
                    continue;
                }
                if (!in_array($type, $allowed_types)) {
                    $errors[] = "File '$original_name' has invalid type.";
                    continue;
                }
                if (move_uploaded_file($tmp_name, $target_path)) {
                    $uploaded_files[] = $target_path;
                } else {
                    $errors[] = "Failed to upload '$original_name'.";
                }
            }
        }
    }

    if (empty($errors)) {
        // Map violation type to readable name
        $violation_names = [
            'tardiness' => 'Tardiness',
            'uniform' => 'Uniform Infraction',
            'cheating' => 'Cheating/Academic Dishonesty',
            'bullying' => 'Bullying/Harassment',
            'vandalism' => 'Vandalism',
            'theft' => 'Theft',
            'substance' => 'Substance Abuse',
            'violence' => 'Violence/Fighting',
            'other' => 'Other'
        ];
        $violation_display = $violation_names[$violation_type] ?? 'Unknown';

        $_SESSION['reports'][] = [
            'student_name' => $student_name,
            'student_id'   => $student_id ?: 'N/A',
            'grade'        => $grade,
            'violation'    => $violation_display,
            'severity'     => $severity,
            'date'         => $date,
            'status'       => 'Pending Review',
            'description'  => $description,
            'evidence'     => $uploaded_files,
            'submitted_at' => date('Y-m-d H:i:s')
        ];

        $message = '<div class="success-msg">
            <i class="fas fa-check-circle"></i> 
            Violation report for <strong>' . htmlspecialchars($student_name) . '</strong> submitted successfully!
            ' . (!empty($uploaded_files) ? '<br><small>' . count($uploaded_files) . ' evidence file(s) uploaded.</small>' : '') . '
            <br><br>
            <a href="disciplinary-records.php" class="view-records-link">
                <i class="fas fa-file-alt"></i> View Disciplinary Records Now →
            </a>
        </div>';

        // Clear form
        $_POST = [];
    } else {
        $message = '<div class="error-msg">
            <i class="fas fa-exclamation-circle"></i> Please fix the errors:
            <ul>';
        foreach ($errors as $err) {
            $message .= '<li>' . htmlspecialchars($err) . '</li>';
        }
        $message .= '</ul></div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Violation Reports | Philippine Southfield School Disciplinary System</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Cormorant+Garamond:wght@400;500;600&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style/style_home.css">
  
  <style>
    /* CSS same as before; omitted for brevity, keep your existing styles */
  </style>
</head>
 <style>
    .reports-container { max-width: 900px; margin: 40px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
    .reports-header { text-align: center; margin-bottom: 30px; }
    .header-icon { font-size: 3rem; color: #dc3545; margin-bottom: 15px; }
    .reports-header h1 { font-family: 'Playfair Display', serif; color: #333; }
    .intro-text { color: #666; font-size: 1.1em; }
    .report-form { background: #f9f9f9; padding: 30px; border-radius: 10px; }
    .form-row { display: flex; gap: 20px; margin-bottom: 20px; flex-wrap: wrap; }
    .form-group { flex: 1; min-width: 280px; }
    .full-width { flex: 100% !important; }
    label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; }
    input[type="text"], input[type="date"], input[type="time"], select, textarea {
      width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 1em;
    }
    input:focus, select:focus, textarea:focus { outline: none; border-color: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,0.1); }
    textarea { resize: vertical; }
    small { color: #666; font-size: 0.9em; margin-top: 5px; display: block; }
    .form-actions { text-align: center; margin-top: 30px; }
    .submit-btn, .reset-btn { padding: 12px 30px; border: none; border-radius: 8px; font-size: 1.1em; cursor: pointer; margin: 0 10px; }
    .submit-btn { background: #dc3545; color: white; }
    .submit-btn:hover { background: #c82333; }
    .reset-btn { background: #6c757d; color: white; }
    .reset-btn:hover { background: #5a6268; }
    .success-msg, .error-msg { padding: 15px; border-radius: 8px; margin: 20px 0; text-align: center; font-size: 1.1em; }
    .success-msg { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .error-msg { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .error-msg ul { text-align: left; margin: 12px 0 0 20px; }
    .view-records-link {
      display: inline-block; margin-top: 15px; padding: 12px 25px; background: #007bff; color: white;
      text-decoration: none; border-radius: 8px; font-weight: 500;
    }
    .view-records-link:hover { background: #0056b3; }
    @media (max-width: 768px) { .form-row { flex-direction: column; } .form-group { min-width: 100%; } }
  </style>
<body>

  <div class="top-bar">
    <span><i class="fas fa-envelope"></i> discipline@pss.edu.ph</span> | 
    <span><i class="fas fa-phone"></i> (088) 864-8888</span> | 
    <span><i class="fas fa-clock"></i> Mon–Fri: 8 AM – 5 PM</span>
  </div>

  <div class="header-container">
    <div class="logo-area">
      <img src="img/logo.png" class="logo-img">
      <div class="logo-text-container">
        <div class="logo-text-line1">Philippine Southfield</div>
        <div class="logo-text-line2">Disciplinary Monitoring System</div>
        <div class="logo-subtitle">Monitoring Integrity & Compliance</div>
      </div>
    </div>
    <div style="display: flex; align-items: center;">
      <form action="disciplinary-records.php" method="GET" class="search-container" style="margin-right: 15px;">
        <input type="text" name="search" class="search-input" placeholder="Search disciplinary records..." value="">
        <button type="submit" class="search-button"><i class="fas fa-search"></i></button>
      </form>
      <button class="btn-system"><i class="fas fa-user-shield"></i> SYSTEM LOGIN</button>
    </div>
  </div>

  <nav class="nav-bar">
    <a href="index.html"><i class="fas fa-home"></i> Home</a>
    <a href="faq.html"><i class="fas fa-question-circle"></i> FAQ</a>
    <a href="About.html"><i class="fas fa-info-circle"></i> About System</a>
    <a href="violation  reports.php" class="active"><i class="fas fa-exclamation-triangle"></i> Violation Reports</a>
    <a href="disciplinary-records.php"><i class="fas fa-file-alt"></i> Disciplinary Records</a>
    <a href="analytics_report.php"><i class="fas fa-chart-bar"></i> Analytics & Reports</a>
    <a href="Student Management.php"><i class="fas fa-users"></i> Student Management</a>
  </nav>

  <div class="reports-container">
    <div class="reports-header">
      <i class="fas fa-exclamation-triangle header-icon"></i>
      <h1>Report a Violation</h1>
      <p class="intro-text">Contribute to a safe and disciplined school environment by reporting incidents responsibly.</p>
    </div>

    <?php if ($message): echo $message; endif; ?>

    <form action="" method="POST" class="report-form" enctype="multipart/form-data">
      <div class="form-row">
        <div class="form-group">
          <label for="student_name">Student Name *</label>
          <input type="text" id="student_name" name="student_name" required value="<?php echo htmlspecialchars($_POST['student_name'] ?? ''); ?>">
        </div>
        <div class="form-group">
          <label for="student_id">Student ID (optional)</label>
          <input type="text" id="student_id" name="student_id" value="<?php echo htmlspecialchars($_POST['student_id'] ?? ''); ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="grade">Grade Level *</label>
          <select id="grade" name="grade" required>
            <option value="">-- Select Grade --</option>
            <?php 
            $grades = ['Grade 7','Grade 8','Grade 9','Grade 10','Grade 11','Grade 12'];
            foreach($grades as $g){
                $selected = ($_POST['grade'] ?? '') === $g ? 'selected' : '';
                echo "<option value=\"$g\" $selected>$g</option>";
            }
            ?>
          </select>
        </div>
        <div class="form-group">
          <label for="violation_type">Violation Type *</label>
          <select id="violation_type" name="violation_type" required>
            <option value="">-- Select Violation --</option>
            <option value="tardiness" <?php echo ($_POST['violation_type'] ?? '') == 'tardiness' ? 'selected' : ''; ?>>Tardiness</option>
            <option value="uniform" <?php echo ($_POST['violation_type'] ?? '') == 'uniform' ? 'selected' : ''; ?>>Uniform Infraction</option>
            <option value="cheating" <?php echo ($_POST['violation_type'] ?? '') == 'cheating' ? 'selected' : ''; ?>>Cheating/Academic Dishonesty</option>
            <option value="bullying" <?php echo ($_POST['violation_type'] ?? '') == 'bullying' ? 'selected' : ''; ?>>Bullying/Harassment</option>
            <option value="vandalism" <?php echo ($_POST['violation_type'] ?? '') == 'vandalism' ? 'selected' : ''; ?>>Vandalism</option>
            <option value="theft" <?php echo ($_POST['violation_type'] ?? '') == 'theft' ? 'selected' : ''; ?>>Theft</option>
            <option value="substance" <?php echo ($_POST['violation_type'] ?? '') == 'substance' ? 'selected' : ''; ?>>Substance Abuse</option>
            <option value="violence" <?php echo ($_POST['violation_type'] ?? '') == 'violence' ? 'selected' : ''; ?>>Violence/Fighting</option>
            <option value="other" <?php echo ($_POST['violation_type'] ?? '') == 'other' ? 'selected' : ''; ?>>Other</option>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="severity">Severity Level *</label>
          <select id="severity" name="severity" required>
            <option value="">-- Select Severity --</option>
            <option value="minor" <?php echo ($_POST['severity'] ?? '') == 'minor' ? 'selected' : ''; ?>>Minor</option>
            <option value="moderate" <?php echo ($_POST['severity'] ?? '') == 'moderate' ? 'selected' : ''; ?>>Moderate</option>
            <option value="major" <?php echo ($_POST['severity'] ?? '') == 'major' ? 'selected' : ''; ?>>Major</option>
          </select>
          <small>Minor: tardiness/uniform • Moderate: cheating/bullying • Major: violence/theft/substance</small>
        </div>
        <div class="form-group">
          <label for="date">Date of Incident *</label>
          <input type="date" id="date" name="date" required max="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($_POST['date'] ?? ''); ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="time">Time (optional)</label>
          <input type="time" id="time" name="time" value="<?php echo htmlspecialchars($_POST['time'] ?? ''); ?>">
        </div>
      </div>

      <div class="form-group full-width">
        <label for="description">Detailed Description *</label>
        <textarea id="description" name="description" rows="6" required placeholder="Provide clear, factual details..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
      </div>

      <div class="form-group full-width">
        <label for="evidence">Evidence (optional, multiple files)</label>
        <input type="file" id="evidence" name="evidence[]" multiple accept="image/*,.pdf">
        <small>Upload photos, screenshots, or PDFs (max 10MB each)</small>
      </div>

      <div class="form-actions">
        <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Submit Report</button>
        <button type="reset" class="reset-btn"><i class="fas fa-eraser"></i> Clear Form</button>
      </div>
    </form>
  </div>

  <footer class="footer">
    <div class="copyright">© <?php echo date('Y'); ?> Philippine Southfield School. All rights reserved.</div>
  </footer>
</body>
</html>
