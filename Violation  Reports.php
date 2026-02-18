<?php
// MySQLi Procedural - Improved connection handling
$host     = "localhost";
$user     = "root";
$pass     = "";           // ← change if you have password
$dbname   = "admin";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: set charset (good practice)
mysqli_set_charset($conn, "utf8mb4");

// Start session for temporary messages / preview
session_start();

// Initialize reports array (still useful for preview / quick view)
if (!isset($_SESSION['reports'])) {
    $_SESSION['reports'] = [];
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $student_name   = trim($_POST['student_name'] ?? '');
    $student_id     = trim($_POST['student_id'] ?? '');
    $grade          = $_POST['grade'] ?? '';
    $violation_type = $_POST['violation_type'] ?? '';
    $severity       = $_POST['severity'] ?? '';
    $status         = $_POST['status'] ?? '';
    $date           = $_POST['date'] ?? '';
    $time           = $_POST['time'] ?? null; // can be NULL
    $description    = trim($_POST['description'] ?? '');

    $errors = [];
    $uploaded_files = [];

    // ─── Validation ────────────────────────────────────────
    if (empty($student_name))     $errors[] = "Student Name is required.";
    if (empty($grade))            $errors[] = "Grade Level is required.";
    if (empty($violation_type))   $errors[] = "Violation Type is required.";
    if (empty($severity))         $errors[] = "Severity Level is required.";
    if (empty($status))           $errors[] = "Status is required.";
    if (empty($date))             $errors[] = "Date of Incident is required.";
    if (empty($description))      $errors[] = "Detailed Description is required.";
    if ($date > date('Y-m-d'))    $errors[] = "Date cannot be in the future.";

    // ─── File upload handling ──────────────────────────────
    if (empty($errors) && !empty($_FILES['evidence']['name'][0])) {
        $upload_dir = 'uploads/evidence/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
        $max_size = 10 * 1024 * 1024; // 10MB

        foreach ($_FILES['evidence']['error'] as $key => $err) {
            if ($err === UPLOAD_ERR_OK) {
                $tmp_name      = $_FILES['evidence']['tmp_name'][$key];
                $original_name = basename($_FILES['evidence']['name'][$key]);
                $size          = $_FILES['evidence']['size'][$key];
                $type          = $_FILES['evidence']['type'][$key];

                $ext       = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
                $safe_name = time() . '_' . uniqid() . '.' . $ext;
                $target    = $upload_dir . $safe_name;

                if ($size > $max_size) {
                    $errors[] = "File '$original_name' exceeds 10MB limit.";
                    continue;
                }
                if (!in_array($type, $allowed_types)) {
                    $errors[] = "File '$original_name' has invalid type.";
                    continue;
                }
                if (move_uploaded_file($tmp_name, $target)) {
                    $uploaded_files[] = $target;
                } else {
                    $errors[] = "Failed to upload '$original_name'.";
                }
            }
        }
    }

    // ─── If no validation errors ───────────────────────────
    if (empty($errors)) {
        // Map violation type to display name
        $violation_names = [
            'tardiness' => 'Tardiness',
            'uniform'   => 'Uniform Infraction',
            'cheating'  => 'Cheating/Academic Dishonesty',
            'bullying'  => 'Bullying/Harassment',
            'vandalism' => 'Vandalism',
            'theft'     => 'Theft',
            'substance' => 'Substance Abuse',
            'violence'  => 'Violence/Fighting',
            'other'     => 'Other'
        ];
        $violation_display = $violation_names[$violation_type] ?? $violation_type;

        // Prepare evidence as JSON (or comma-separated string)
        $evidence_json = !empty($uploaded_files) ? json_encode($uploaded_files) : null;

        // ─── Save to database ───────────────────────────────
        $sql = "INSERT INTO violation_reports (
            student_name, student_id, grade_level, violation_type, 
            severity, status, incident_date, incident_time, 
            description, evidence_files, submitted_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "ssssssssss",
                $student_name,
                $student_id,
                $grade,
                $violation_type,       // we store internal key
                $severity,
                $status,
                $date,
                $time,
                $description,
                $evidence_json
            );

            if (mysqli_stmt_execute($stmt)) {
                // Optional: still keep in session for instant preview
                $_SESSION['reports'][] = [
                    'student_name' => $student_name,
                    'student_id'   => $student_id ?: 'N/A',
                    'grade'        => $grade,
                    'violation'    => $violation_display,
                    'severity'     => $severity,
                    'status'       => $status,
                    'date'         => $date,
                    'description'  => $description,
                    'evidence'     => $uploaded_files,
                    'submitted_at' => date('Y-m-d H:i:s')
                ];

                $message = '<div class="success-msg">
                    <i class="fas fa-check-circle"></i> 
                    Violation report for <strong>' . htmlspecialchars($student_name) . '</strong> saved successfully!
                    ' . (!empty($uploaded_files) ? '<br><small>' . count($uploaded_files) . ' evidence file(s) uploaded.</small>' : '') . '
                    <br><br>
                    <a href="disciplinary-records" class="view-records-link">
                        <i class="fas fa-file-alt"></i> View Disciplinary Records Now →
                    </a>
                </div>';

                // Clear POST data
                $_POST = [];
            } else {
                $message = '<div class="error-msg">Database error: ' . htmlspecialchars(mysqli_stmt_error($stmt)) . '</div>';
            }
            mysqli_stmt_close($stmt);
        } else {
            $message = '<div class="error-msg">Prepare statement failed: ' . htmlspecialchars(mysqli_error($conn)) . '</div>';
        }
    } else {
        // Show validation errors
        $message = '<div class="error-msg">
            <i class="fas fa-exclamation-circle"></i> Please fix the following errors:
            <ul>';
        foreach ($errors as $err) {
            $message .= '<li>' . htmlspecialchars($err) . '</li>';
        }
        $message .= '</ul></div>';
    }
}

// ─── Don't forget to close connection at the end ───
register_shutdown_function(function() use ($conn) {
    if ($conn) mysqli_close($conn);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Violation Reports | Philippine Southfield School Disciplinary System</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Cormorant+Garamond:wght@400;500;600&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style/style_home.css">
  <link rel="stylesheet" href="style/violation-reports.css">

  <style>
    body.modal-open {
      overflow: hidden;
    }

    .modal-backdrop {
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(5px);
      -webkit-backdrop-filter: blur(5px);
      z-index: 998;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.25s ease;
    }

    .modal-backdrop.active {
      opacity: 1;
      visibility: visible;
    }

    .login-close {
  position: absolute;
  top: 15px;
  right: 20px;
  font-size: 36px;
  color: #888;
  text-decoration: none;
  cursor: pointer;
}

.login-close:hover {
  color: #000;
}

   
  </style>
</head>
<body>

  <!-- NEW: Backdrop layer -->
  <div class="modal-backdrop" id="modalBackdrop"></div>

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
      <!-- Protected Global Search -->
      <form id="searchForm" action="disciplinary-records" method="GET" class="search-container" style="margin-right: 15px;">
        <input type="text" name="search" id="searchInput" class="search-input" placeholder="Search disciplinary records..." value="">
        <button type="submit" class="search-button"><i class="fas fa-search"></i></button>
      </form>
      
  <!-- Dynamic Login/Logout Button -->
  <button id="authButton" class="btn-system" onclick="handleAuthClick()">
    <i class="fas fa-user-shield"></i> SYSTEM LOGIN
  </button>
</div>  </div>
  
  <nav class="nav-bar">
    <a href="index" ><i class="fas fa-home"></i> Home</a>
    <a href="faq"><i class="fas fa-question-circle"></i> FAQ</a>
    <a href="About"><i class="fas fa-info-circle"></i> About System</a>
    
<a href="Violation  Reports" class="active" id="req-login-violation">
  <i class="fas fa-exclamation-triangle"></i> Violation Reports
</a>
<a href="disciplinary-records" id="req-login-records">
  <i class="fas fa-file-alt"></i> Disciplinary Records
</a>
<a href="analytics_report" id="req-login-analytics">
  <i class="fas fa-chart-bar"></i> Analytics & Reports
</a>
<a href="Student Management" id="req-login-students">
  <i class="fas fa-users"></i> Student Management
</a>  </nav>

  <div class="reports-container">
    <div class="reports-header">
      <i class="fas fa-exclamation-triangle header-icon"></i>
      <h1>Report a Violation</h1>
      <p class="intro-text">Contribute to a safe and disciplined school environment by reporting incidents responsibly.</p>
    </div>

<?php if ($message): echo $message; endif; ?>

<form action="" method="POST" class="report-form" enctype="multipart/form-data">

  <!-- Name & ID -->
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

  <!-- Grade & Violation -->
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

  <!-- Severity & Status -->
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
      <label for="status">Status *</label>
      <select id="status" name="status" required>
        <option value="">-- Select Status --</option>
        <option value="Pending Review" <?php echo ($_POST['status'] ?? '') == 'Pending Review' ? 'selected' : ''; ?>>Pending Review</option>
        <option value="Reviewed" <?php echo ($_POST['status'] ?? '') == 'Reviewed' ? 'selected' : ''; ?>>Reviewed</option>
        <option value="Resolved" <?php echo ($_POST['status'] ?? '') == 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
      </select>
    </div>
  </div>

  <!-- Date & Time -->
  <div class="form-row">
    <div class="form-group">
      <label for="date">Date of Incident *</label>
      <input type="date" id="date" name="date" required max="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($_POST['date'] ?? ''); ?>">
    </div>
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
</form>  </div>
 <footer class="footer">
    <h3 class="footer-title">Disciplinary Monitoring System</h3>
    <p>Design and Implementation of a Disciplinary Record and Violation Monitoring System<br>for Philippine Southfield School</p>
    <div class="footer-contact">
      <div class="contact-item"><i class="fas fa-map-marker-alt"></i> Southfield City</div>
      <div class="contact-item"><i class="fas fa-phone"></i> (088) 864-8888</div>
      <div class="contact-item"><i class="fas fa-envelope"></i> discipline@pss.edu.ph</div>
    </div>
    <div class="copyright">
      © <?php echo date('Y'); ?> Philippine Southfield School. All rights reserved.
    </div>
  </footer>

 <!-- Login Modal -->
  <div class="login-modal" id="loginModal">
    <div class="login-modal-content">
      <a href="index" class="login-close">×</a>
      <h2 class="login-title">System Login</h2>
      
  <div id="loginMessage" class="error-message" style="display:none;"></div>
  
  <form class="login-form" id="loginForm" onsubmit="handleLogin(event)">
    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required placeholder="Enter username">
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required placeholder="Enter password">
    </div>
    <button type="submit" class="login-btn">Login</button>
  </form>
  
  <p class="login-footer">For authorized personnel only.</p>
</div>  </div>

  <script>
    // Simple JavaScript for accordion functionality
    document.querySelectorAll('.faq-question').forEach(question => {
      question.addEventListener('click', () => {
        const item = question.parentElement;
        item.classList.toggle('active');
      });
    });

    // ──────────────────────────────────────────────
    //   FIXED MODAL OPEN / CLOSE FUNCTIONS
    // ──────────────────────────────────────────────
    function openLoginModal() {
      document.body.classList.add('modal-open');
      document.getElementById('modalBackdrop').classList.add('active');
      document.getElementById('loginModal').style.display = 'flex';
      document.getElementById('loginMessage').style.display = 'none';
      document.getElementById('loginForm').reset();
    }

    function closeLoginModal() {
      document.body.classList.remove('modal-open');
      document.getElementById('modalBackdrop').classList.remove('active');
      document.getElementById('loginModal').style.display = 'none';
    }

    // Update button text/icon based on login state
    function updateAuthButton() {
      const btn = document.getElementById('authButton');
      const isLoggedIn = sessionStorage.getItem('quick_login_done') === 'yes';

      if (isLoggedIn) {
        btn.innerHTML = '<i class="fas fa-sign-out-alt"></i> LOGOUT';
        btn.classList.add('btn-logout');
        btn.onclick = function() {
          if (confirm("Log out now?")) {
            sessionStorage.removeItem('quick_login_done');
            updateAuthButton();
            window.location.href = 'index';
          }
        };
      } else {
        btn.innerHTML = '<i class="fas fa-user-shield"></i> SYSTEM LOGIN';
        btn.classList.remove('btn-logout');
        btn.onclick = openLoginModal;
      }
    }

    // ====================
    //   Protection + Login Handler
    // ====================
    document.addEventListener('DOMContentLoaded', function() {
      updateAuthButton(); // initial state

      // Auto-open login modal on page load
      if (sessionStorage.getItem('quick_login_done') !== 'yes') {
        openLoginModal();
      }

      // Protected navbar links
      const protectedLinks = [
        { id: 'req-login-violation',  page: 'Violation  Reports'    },
        { id: 'req-login-records',    page: 'disciplinary-records' },
        { id: 'req-login-analytics',  page: 'analytics_report'     },
        { id: 'req-login-students',   page: 'Student Management'   }
      ];

      protectedLinks.forEach(item => {
        const link = document.getElementById(item.id);
        if (link) {
          link.addEventListener('click', function(e) {
            if (sessionStorage.getItem('quick_login_done') === 'yes') return;
            e.preventDefault();
            openLoginModal();
            sessionStorage.setItem('after_login_action', 'navigate');
            sessionStorage.setItem('after_login_go_to', item.page);
          });
        }
      });

      // Protected search form
      const searchForm = document.getElementById('searchForm');
      if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
          if (sessionStorage.getItem('quick_login_done') === 'yes') return;
          e.preventDefault();
          const query = document.getElementById('searchInput').value.trim();
          if (!query) {
            alert("Please enter a search term.");
            return;
          }
          openLoginModal();
          sessionStorage.setItem('after_login_action', 'search');
          sessionStorage.setItem('after_login_search_query', query);
        });
      }
    });

    // Login handler
    function handleLogin(event) {
      event.preventDefault();

      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value;
      const messageEl = document.getElementById('loginMessage');

      const validUsername = "admin";
      const validPassword = "personnel";

      if (!username || !password) {
        messageEl.textContent = "Please enter both username and password.";
        messageEl.style.color = "#dc3545";
        messageEl.style.display = "block";
        return;
      }

      if (username === validUsername && password === validPassword) {
        messageEl.textContent = "Login successful! Redirecting...";
        messageEl.style.color = "#28a745";
        messageEl.style.display = "block";

        sessionStorage.setItem('quick_login_done', 'yes');
        updateAuthButton();  // ← changes button to LOGOUT

        const action = sessionStorage.getItem('after_login_action');
        const nextPage = sessionStorage.getItem('after_login_go_to');
        const searchQuery = sessionStorage.getItem('after_login_search_query');

        sessionStorage.removeItem('after_login_action');
        sessionStorage.removeItem('after_login_go_to');
        sessionStorage.removeItem('after_login_search_query');

        setTimeout(() => {
          closeLoginModal();

          if (action === 'search' && searchQuery) {
            window.location.href = `disciplinary-records?search=${encodeURIComponent(searchQuery)}`;
          } else if (action === 'navigate' && nextPage) {
            window.location.href = nextPage;
          } else {
            window.location.reload();
          }
        }, 1200);
      } else {
        messageEl.textContent = "Invalid username or password.";
        messageEl.style.color = "#dc3545";
        messageEl.style.display = "block";
      }
    }

    // Handle click on the dynamic button
    function handleAuthClick() {
      const isLoggedIn = sessionStorage.getItem('quick_login_done') === 'yes';
      if (isLoggedIn) {
        // This should not be reached because onclick is overwritten in updateAuthButton
      } else {
        openLoginModal();
      }
    }

    // Disable right-click context menu
    document.addEventListener("contextmenu", e => e.preventDefault(), false);

    // Disable F12, Ctrl+Shift+I, Ctrl+Shift+C, Ctrl+Shift+J, Ctrl+U
    document.addEventListener("keydown", e => {
      if (e.key === 'F12' || 
          (e.ctrlKey && e.shiftKey && e.key === 'I') || 
          (e.ctrlKey && e.shiftKey && e.key === 'C') || 
          (e.ctrlKey && e.shiftKey && e.key === 'J') ||
          (e.ctrlKey && e.key === 'u')) {
        e.preventDefault();
      }
    });
  </script>

<script>
/* ──────────────────────────────────────────────
   BACK BUTTON / HISTORY PROTECTION
   Blocks browser back after logout or without login
────────────────────────────────────────────── */

(function () {

  // Push a dummy history state
  history.pushState(null, "", location.href);

  // Detect back / forward button
  window.addEventListener("popstate", function () {

    // If user is NOT logged in
    if (sessionStorage.getItem('quick_login_done') !== 'yes') {

      // Block navigation
      history.pushState(null, "", location.href);

      // Force login modal
      openLoginModal();
    }
  });

  // Prevent cached page access after logout
  window.addEventListener("pageshow", function (event) {
    if (event.persisted && sessionStorage.getItem('quick_login_done') !== 'yes') {
      window.location.replace("index");
    }
  });

})();
</script>



</body>
</html>