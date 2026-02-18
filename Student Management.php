<?php
// student_management.php - Database Version (Add/Edit free, Delete protected)
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "admin");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

// Password only for delete action
$DELETE_PASSWORD = 'system';

$message = '';

// Helper: Calculate status based on number of violations
function getStatus($violations) {
    if ($violations >= 7) return 'Probation';
    if ($violations >= 4) return 'Warning';
    return 'Active';
}

// Process POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'add':
            $new_id = trim($_POST['new_id'] ?? '');
            $new_name = trim($_POST['new_name'] ?? '');
            $new_grade = $_POST['new_grade'] ?? '';
            $new_section = trim($_POST['new_section'] ?? '');
            $new_violations = (int)($_POST['new_violations'] ?? 0);
            $new_status = getStatus($new_violations);

            if (empty($new_id) || empty($new_name) || empty($new_grade) || empty($new_section) || $new_violations < 0) {
                $message = '<div class="message error">Please complete all required fields.</div>';
                break;
            }

            // Check duplicate ID
            $stmt = mysqli_prepare($conn, "SELECT id FROM students WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "s", $new_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($result) > 0) {
                $message = '<div class="message error">Student ID already exists!</div>';
            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO students (id, name, grade, section, violations, status) VALUES (?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssssis", $new_id, $new_name, $new_grade, $new_section, $new_violations, $new_status);
                if (mysqli_stmt_execute($stmt)) {
                    $message = '<div class="message success">Student added successfully!</div>';
                } else {
                    $message = '<div class="message error">Failed to add student.</div>';
                }
            }
            mysqli_stmt_close($stmt);
            break;

        case 'edit_violations':
            $student_id = trim($_POST['student_id'] ?? '');
            $new_violations = (int)($_POST['edit_violations'] ?? -1);
            $new_status = getStatus($new_violations);

            if (empty($student_id) || $new_violations < 0) {
                $message = '<div class="message error">Invalid data.</div>';
                break;
            }

            $stmt = mysqli_prepare($conn, "UPDATE students SET violations = ?, status = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "iss", $new_violations, $new_status, $student_id);
            if (mysqli_stmt_execute($stmt)) {
                if (mysqli_stmt_affected_rows($stmt) > 0) {
                    $message = '<div class="message success">Violation count updated!</div>';
                } else {
                    $message = '<div class="message error">Student not found.</div>';
                }
            } else {
                $message = '<div class="message error">Failed to update.</div>';
            }
            mysqli_stmt_close($stmt);
            break;

        case 'delete':
            $student_id = trim($_POST['student_id'] ?? '');
            if (empty($student_id)) {
                $message = '<div class="message error">Invalid student ID.</div>';
                break;
            }

            $stmt = mysqli_prepare($conn, "DELETE FROM students WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "s", $student_id);
            if (mysqli_stmt_execute($stmt)) {
                if (mysqli_stmt_affected_rows($stmt) > 0) {
                    $message = '<div class="message success">Student record deleted successfully!</div>';
                } else {
                    $message = '<div class="message error">Student not found.</div>';
                }
            } else {
                $message = '<div class="message error">Failed to delete student.</div>';
            }
            mysqli_stmt_close($stmt);
            break;
    }
}

// Fetch all students
$stmt = mysqli_prepare($conn, "SELECT * FROM students ORDER BY id ASC");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$students = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Management | Philippine Southfield School Disciplinary System</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Cormorant+Garamond:wght@400;500;600&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style/style_home.css">
  <link rel="stylesheet" href="style/management.css">

  <style>
    body.blur-background { overflow: hidden; }
    body.blur-background > *:not(.login-modal) { filter: blur(5px); pointer-events: none; }
    body.blur-background .login-modal { filter: none; pointer-events: auto; }
    .message { padding: 12px; margin: 15px 0; border-radius: 6px; font-weight: 500; }
    .message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .message.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .login-close { position: absolute; top: 15px; right: 20px; font-size: 36px; color: #888; cursor: pointer; }
    .login-close:hover { color: #000; }
    .edit-violation-input { width: 60px; padding: 4px; border: 1px solid #ddd; border-radius: 3px; }
    .status-active { color: #28a745; font-weight: bold; }
    .status-warning { color: #ffc107; font-weight: bold; }
    .status-probation { color: #dc3545; font-weight: bold; }
    .delete-btn { background: #dc3545; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; }
    .delete-btn:hover { background: #c82333; }
  </style>
</head>
<body>

  <!-- Top bar, header, navigation (same as your original) -->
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
      <form id="searchForm" action="disciplinary-records" method="GET" class="search-container" style="margin-right: 15px;">
        <input type="text" name="search" id="globalSearchInput" class="search-input" placeholder="Search disciplinary records...">
        <button type="submit" class="search-button"><i class="fas fa-search"></i></button>
      </form>
      <button id="authButton" class="btn-system" onclick="handleAuthClick()">
        <i class="fas fa-user-shield"></i> SYSTEM LOGIN
      </button>
    </div>
  </div>

  <nav class="nav-bar">
    <a href="index"><i class="fas fa-home"></i> Home</a>
    <a href="faq"><i class="fas fa-question-circle"></i> FAQ</a>
    <a href="About"><i class="fas fa-info-circle"></i> About System</a>
    <a href="Violation  Reports" id="req-login-violation"><i class="fas fa-exclamation-triangle"></i> Violation Reports</a>
    <a href="disciplinary-records" id="req-login-records"><i class="fas fa-file-alt"></i> Disciplinary Records</a>
    <a href="analytics_report" id="req-login-analytics"><i class="fas fa-chart-bar"></i> Analytics & Reports</a>
    <a href="Student Management" class="active" id="req-login-students"><i class="fas fa-users"></i> Student Management</a>
  </nav>

  <div class="main-content">
    <h1>Student Management</h1>

    <?php if ($message): echo $message; endif; ?>

    <div class="management-header">
      <div class="search-student">
        <input type="text" id="studentSearchInput" placeholder="Search by name, ID, grade, section...">
      </div>
      <button class="btn-add-student" onclick="openAddModal()">
        <i class="fas fa-plus"></i> Add New Student
      </button>
    </div>

    <table id="studentsTable">
      <thead>
        <tr>
          <th>Student ID</th>
          <th>Name</th>
          <th>Grade Level</th>
          <th>Section</th>
          <th>Violations</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $student): ?>
        <tr>
          <td><?= htmlspecialchars($student['id']) ?></td>
          <td><?= htmlspecialchars($student['name']) ?></td>
          <td><?= htmlspecialchars($student['grade']) ?></td>
          <td><?= htmlspecialchars($student['section']) ?></td>
          <td>
            <form method="POST" class="edit-violation-form">
              <input type="hidden" name="action" value="edit_violations">
              <input type="hidden" name="student_id" value="<?= htmlspecialchars($student['id']) ?>">
              <input type="number" name="edit_violations" value="<?= $student['violations'] ?>" min="0" class="edit-violation-input">
              <button type="submit" title="Save changes"><i class="fas fa-save"></i></button>
            </form>
          </td>
          <td class="status-<?= strtolower(str_replace(' ', '-', $student['status'])) ?>">
            <?= htmlspecialchars($student['status']) ?>
          </td>
          <td class="actions">
            <button class="delete-btn" onclick="deleteStudent('<?= htmlspecialchars($student['id']) ?>')">
              <i class="fas fa-trash-alt"></i> Delete
            </button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Add Student Modal -->
  <div id="addModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeAddModal()">×</span>
      <h2>Add New Student</h2>
      <form method="POST">
        <input type="hidden" name="action" value="add">
        
        <div class="form-group">
          <label>Student ID *</label>
          <input type="text" name="new_id" required placeholder="e.g. 2026-007">
        </div>
        <div class="form-group">
          <label>Full Name *</label>
          <input type="text" name="new_name" required placeholder="e.g. Juan Dela Cruz">
        </div>
        <div class="form-group">
          <label>Grade Level *</label>
          <select name="new_grade" required>
            <option value="">-- Select Grade --</option>
            <option>Grade 7</option>
            <option>Grade 8</option>
            <option>Grade 9</option>
            <option>Grade 10</option>
            <option>Grade 11</option>
            <option>Grade 12</option>
          </select>
        </div>
        <div class="form-group">
          <label>Section *</label>
          <input type="text" name="new_section" required placeholder="e.g. Section A">
        </div>
        <div class="form-group">
          <label>Initial Violations Count</label>
          <input type="number" name="new_violations" min="0" value="0">
        </div>
        <button type="submit" class="btn-submit">Add Student</button>
      </form>
    </div>
  </div>

  <!-- Login Modal (unchanged) -->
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
    </div>
  </div>

  <footer class="footer">
    <h3 class="footer-title">Disciplinary Monitoring System</h3>
    <p>Design and Implementation of a Disciplinary Record and Violation Monitoring System<br>for Philippine Southfield School</p>
    <div class="footer-contact">
      <div class="contact-item"><i class="fas fa-map-marker-alt"></i> Southfield City</div>
      <div class="contact-item"><i class="fas fa-phone"></i> (088) 864-8888</div>
      <div class="contact-item"><i class="fas fa-envelope"></i> discipline@pss.edu.ph</div>
    </div>
    <div class="copyright">
      © <?= date('Y') ?> Philippine Southfield School. All rights reserved.
    </div>
  </footer>

  <script>
    // Live Search (unchanged)
    document.getElementById('studentSearchInput').addEventListener('input', function() {
      const filter = this.value.toLowerCase().trim();
      const filters = filter.split(/\s+/).filter(Boolean);
      const rows = document.querySelectorAll('#studentsTable tbody tr');

      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const matches = filters.length === 0 || filters.every(f => text.includes(f));
        row.style.display = matches ? '' : 'none';
      });
    });

    // Modal controls
    function openAddModal() { document.getElementById('addModal').style.display = 'flex'; }
    function closeAddModal() { document.getElementById('addModal').style.display = 'none'; }
    window.onclick = function(event) {
      if (event.target === document.getElementById('addModal')) closeAddModal();
    };

    // Delete with password prompt only
    function deleteStudent(studentId) {
      const password = prompt("Enter system password to delete:");
      if (password === null || password !== "<?= $DELETE_PASSWORD ?>") {
        alert("Incorrect password!");
        return;
      }
      if (!confirm("Delete this student record permanently?")) return;

      const form = document.createElement('form');
      form.method = 'POST';
      form.innerHTML = `
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="student_id" value="${studentId}">
      `;
      document.body.appendChild(form);
      form.submit();
    }

    // Login & protection scripts (unchanged from your original)
    function openLoginModal() {
      document.getElementById('loginModal').style.display = 'flex';
      document.getElementById('loginMessage').style.display = 'none';
      document.getElementById('loginForm').reset();
      document.body.classList.add('blur-background');
    }

    function closeLoginModal() {
      document.getElementById('loginModal').style.display = 'none';
      document.body.classList.remove('blur-background');
    }

    function updateAuthButton() {
      const btn = document.getElementById('authButton');
      const isLoggedIn = sessionStorage.getItem('quick_login_done') === 'yes';

      if (isLoggedIn) {
        btn.innerHTML = '<i class="fas fa-sign-out-alt"></i> LOGOUT';
        btn.classList.add('btn-logout');
        btn.onclick = () => {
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

    document.addEventListener('DOMContentLoaded', function() {
      updateAuthButton();
      if (sessionStorage.getItem('quick_login_done') !== 'yes') {
        openLoginModal();
      }

      const protectedLinks = [
        { id: 'req-login-violation', page: 'Violation  Reports' },
        { id: 'req-login-records',   page: 'disciplinary-records' },
        { id: 'req-login-analytics', page: 'analytics_report' },
        { id: 'req-login-students',  page: 'Student Management' }
      ];

      protectedLinks.forEach(item => {
        const link = document.getElementById(item.id);
        if (link) {
          link.addEventListener('click', e => {
            if (sessionStorage.getItem('quick_login_done') === 'yes') return;
            e.preventDefault();
            openLoginModal();
            sessionStorage.setItem('after_login_action', 'navigate');
            sessionStorage.setItem('after_login_go_to', item.page);
          });
        }
      });

      document.getElementById('searchForm').addEventListener('submit', e => {
        if (sessionStorage.getItem('quick_login_done') === 'yes') return;
        e.preventDefault();
        const query = document.getElementById('globalSearchInput').value.trim();
        if (!query) return alert("Please enter a search term.");
        openLoginModal();
        sessionStorage.setItem('after_login_action', 'search');
        sessionStorage.setItem('after_login_search_query', query);
      });
    });

    function handleLogin(event) {
      event.preventDefault();
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value;
      const messageEl = document.getElementById('loginMessage');

      if (username === "admin" && password === "personnel") {
        messageEl.textContent = "Login successful! Redirecting...";
        messageEl.style.color = "#28a745";
        messageEl.style.display = "block";
        sessionStorage.setItem('quick_login_done', 'yes');
        updateAuthButton();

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
        messageEl.textContent = username && password ? "Invalid credentials." : "Please fill in all fields.";
        messageEl.style.color = "#dc3545";
        messageEl.style.display = "block";
      }
    }

    function handleAuthClick() {
      if (sessionStorage.getItem('quick_login_done') !== 'yes') {
        openLoginModal();
      }
    }

    // Basic security
    document.addEventListener("contextmenu", e => e.preventDefault());
    document.addEventListener("keydown", e => {
      if (e.key === 'F12' || 
          (e.ctrlKey && e.shiftKey && ['I','C','J'].includes(e.key)) ||
          (e.ctrlKey && e.key === 'u')) {
        e.preventDefault();
      }
    });
  </script>

  <script>
    // Back button protection
    (function () {
      history.pushState(null, "", location.href);
      window.addEventListener("popstate", function () {
        if (sessionStorage.getItem('quick_login_done') !== 'yes') {
          history.pushState(null, "", location.href);
          openLoginModal();
        }
      });
      window.addEventListener("pageshow", function (event) {
        if (event.persisted && sessionStorage.getItem('quick_login_done') !== 'yes') {
          window.location.replace("index");
        }
      });
    })();
  </script>

</body>
</html>

<?php mysqli_close($conn); ?>