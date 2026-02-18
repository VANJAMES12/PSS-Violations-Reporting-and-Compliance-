<?php
// disciplinary-records.php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "admin");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

// Handle delete / clear all (no password check here anymore - moved to JS)
$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete' && !empty($_POST['id'])) {
        $id = (int)$_POST['id'];

        // Delete associated files
        $stmt = mysqli_prepare($conn, "SELECT evidence_files FROM violation_reports WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($res)) {
            $files = json_decode($row['evidence_files'] ?? '[]', true);
            foreach ((array)$files as $file) {
                if (file_exists($file)) @unlink($file);
            }
        }
        mysqli_stmt_close($stmt);

        // Delete record
        $stmt = mysqli_prepare($conn, "DELETE FROM violation_reports WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Record deleted successfully.";
        } else {
            $error = "Failed to delete record.";
        }
        mysqli_stmt_close($stmt);
    }
    else if ($_POST['action'] === 'clear_all') {
        // Delete all files
        $result = mysqli_query($conn, "SELECT evidence_files FROM violation_reports");
        while ($row = mysqli_fetch_assoc($result)) {
            $files = json_decode($row['evidence_files'] ?? '[]', true);
            foreach ((array)$files as $file) {
                if (file_exists($file)) @unlink($file);
            }
        }

        // Clear table
        if (mysqli_query($conn, "TRUNCATE TABLE violation_reports")) {
            $success = "All records cleared successfully.";
        } else {
            $error = "Failed to clear all records.";
        }
    }
}

// Fetch all records
$result = mysqli_query($conn, "SELECT * FROM violation_reports ORDER BY submitted_at DESC");
$records = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Violation display names
$violation_names = [
    'tardiness'  => 'Tardiness',
    'uniform'    => 'Uniform Infraction',
    'cheating'   => 'Cheating / Academic Dishonesty',
    'bullying'   => 'Bullying / Harassment',
    'vandalism'  => 'Vandalism',
    'theft'      => 'Theft',
    'substance'  => 'Substance Abuse',
    'violence'   => 'Violence / Fighting',
    'other'      => 'Other'
];

// For client-side filter (GET params optional)
$search = trim($_GET['search'] ?? '');
$filter = $_GET['filter'] ?? 'all';


?>






<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Disciplinary Records | Philippine Southfield School Disciplinary System</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Cormorant+Garamond:wght@400;500;600&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style/style_home.css">
    <link rel="stylesheet" href="style/disciplinary-records.css">
  <!-- <link rel="stylesheet" href="style/disciplinary-records.css"> --> <!-- Uncomment if you have separate CSS -->

   <style>
    body.blur-background {
      overflow: hidden;
    }
    body.blur-background > *:not(.login-modal) {
      filter: blur(5px);
      pointer-events: none;
    }
    body.blur-background .login-modal {
      filter: none;
      pointer-events: auto;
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
  <!-- Your header, top-bar, navigation remain unchanged -->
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
    </div>
  </div>

 </div>
   <nav class="nav-bar">
    <a href="index" ><i class="fas fa-home"></i> Home</a>
    <a href="faq"><i class="fas fa-question-circle"></i> FAQ</a>
    <a href="About"><i class="fas fa-info-circle"></i> About System</a>
    
    <a href="Violation  Reports"  id="req-login-violation">
      <i class="fas fa-exclamation-triangle"></i> Violation Reports
    </a>
    <a href="disciplinary-records" class="active" id="req-login-records">
      <i class="fas fa-file-alt"></i> Disciplinary Records
    </a>
    <a href="analytics_report" id="req-login-analytics">
      <i class="fas fa-chart-bar"></i> Analytics & Reports
    </a>
    <a href="Student Management"  id="req-login-students">
      <i class="fas fa-users"></i> Student Management
    </a>
  </nav>

 <div class="records-container">
  <div class="records-header">
    <i class="fas fa-file-alt header-icon"></i>
    <h1>Disciplinary Records</h1>
    <p class="intro-text">View, search and manage reported violations (authorized personnel only)</p>
  </div>

  <?php if ($success): ?>
    <div class="message success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="message error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="filters-bar">
    <div class="search-box">
      <input type="text" id="tableSearch" placeholder="Search in table..." value="<?= htmlspecialchars($search) ?>">
      <button type="button"><i class="fas fa-search"></i></button>
    </div>
    <div class="filter-select">
      <select id="severityFilter">
        <option value="all"  <?= $filter === 'all'  ? 'selected' : '' ?>>All Severities</option>
        <option value="minor"    <?= $filter === 'minor'    ? 'selected' : '' ?>>Minor</option>
        <option value="moderate" <?= $filter === 'moderate' ? 'selected' : '' ?>>Moderate</option>
        <option value="major"    <?= $filter === 'major'    ? 'selected' : '' ?>>Major</option>
      </select>
    </div>
  </div>

  <div class="table-actions">
    <button class="clear-all-btn" onclick="clearAllRecords()">
      <i class="fas fa-trash-alt"></i> Clear All Records
    </button>
  </div>

  <?php if (empty($records)): ?>
    <p class="no-records">No disciplinary records found in the system.</p>
  <?php else: ?>
    <div class="table-wrapper">
      <table class="records-table">
        <thead>
          <tr>
            <th>Student Name</th>
            <th>ID</th>
            <th>Grade</th>
            <th>Violation</th>
            <th>Severity</th>
            <th>Date</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="recordsBody">
          <?php foreach ($records as $row): 
            $display_violation = $violation_names[$row['violation_type']] ?? ucfirst($row['violation_type']);
          ?>
            <tr data-severity="<?= htmlspecialchars($row['severity']) ?>">
              <td><?= htmlspecialchars($row['student_name']) ?></td>
              <td><?= htmlspecialchars($row['student_id'] ?: '—') ?></td>
              <td><?= htmlspecialchars($row['grade_level']) ?></td>
              <td><?= htmlspecialchars($display_violation) ?></td>
              <td><span class="severity <?= htmlspecialchars($row['severity']) ?>"><?= ucfirst($row['severity']) ?></span></td>
              <td><?= date('M d, Y', strtotime($row['incident_date'])) ?></td>
              <td><?= htmlspecialchars($row['status']) ?></td>
              <td>
                <form method="POST" style="display:inline;" 
                      onsubmit="return deleteRecord(<?= $row['id'] ?>, this);">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <button type="submit" class="delete-btn">
                    <i class="fas fa-trash"></i> Delete
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

  <footer class="footer">
    <h3 class="footer-title">Disciplinary Monitoring System</h3>
    <p class="ethan">
      Design and Implementation of a Disciplinary Record and Violation Monitoring System
      for Philippine Southfield School
    </p>
    <div class="footer-contact">
      <div class="contact-item"><i class="fas fa-map-marker-alt contact-icon"></i> Southfield City</div>
      <div class="contact-item"><i class="fas fa-phone contact-icon"></i> (088) 864-8888</div>
      <div class="contact-item"><i class="fas fa-envelope contact-icon"></i> discipline@pss.edu.ph</div>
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
    </div>
  </div>


  <script>
    function checkPassword(callback) {
      const password = prompt("Enter system password to continue:");
      if (password === null) return;
      if (password === "system") {
        callback();
      } else {
        alert("Incorrect password!");
      }
    }

    function deleteRecord(index) {
      checkPassword(() => {
        if (confirm("Delete this record permanently?")) {
          const form = document.createElement('form');
          form.method = 'POST';
          form.action = '';
          form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="index" value="${index}">
            <input type="hidden" name="password" value="system">
          `;
          document.body.appendChild(form);
          form.submit();
        }
      });
    }

    function clearAllRecords() {
      checkPassword(() => {
        if (confirm("WARNING!\nThis will DELETE ALL disciplinary records permanently!\nThis action cannot be undone!\n\nAre you absolutely sure?")) {
          const form = document.createElement('form');
          form.method = 'POST';
          form.action = '';
          form.innerHTML = `
            <input type="hidden" name="action" value="clear_all">
            <input type="hidden" name="password" value="system">
          `;
          document.body.appendChild(form);
          form.submit();
        }
      });
    }

    // Live client-side search & filter
    document.addEventListener('DOMContentLoaded', function () {
      const globalSearch = document.getElementById('globalSearch');
      const tableSearch = document.getElementById('tableSearch');
      const severityFilter = document.getElementById('severityFilter');
      const rows = document.querySelectorAll('#recordsBody tr');

      function filterTable() {
        const globalQuery = globalSearch?.value.trim().toLowerCase() || '';
        const tableQuery = tableSearch.value.trim().toLowerCase();
        const severity = severityFilter.value;

        let visibleCount = 0;

        rows.forEach(row => {
          const text = row.textContent.toLowerCase();
          const rowSeverity = row.querySelector('.severity')?.classList[1] || '';

          const matchesGlobal = !globalQuery || text.includes(globalQuery);
          const matchesTable = !tableQuery || text.includes(tableQuery);
          const matchesSeverity = severity === 'all' || rowSeverity === severity;

          row.style.display = (matchesGlobal && matchesTable && matchesSeverity) ? '' : 'none';
          if (matchesGlobal && matchesTable && matchesSeverity) visibleCount++;
        });
      }

      globalSearch?.addEventListener('input', filterTable);
      tableSearch.addEventListener('input', filterTable);
      severityFilter.addEventListener('change', filterTable);

      filterTable();
    });

    // Simple JavaScript for accordion functionality
    document.querySelectorAll('.faq-question').forEach(question => {
      question.addEventListener('click', () => {
        const item = question.parentElement;
        item.classList.toggle('active');
      });
    });

  // Modal functions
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

<script>
// Password prompt function
function askSystemPassword() {
    const input = prompt("Enter system password to perform this action:");
    return input === "system";  // ← change this to your desired password
}

// Delete single record
function deleteRecord(id, form) {
    if (askSystemPassword()) {
        if (confirm("Delete this record permanently?")) {
            return true; // submit form
        }
    } else {
        alert("Incorrect password.");
    }
    return false; // prevent submit
}

// Clear all records
function clearAllRecords() {
    if (askSystemPassword()) {
        if (confirm("WARNING!\nThis will DELETE ALL records permanently!\nCannot be undone.\n\nContinue?")) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="action" value="clear_all">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    } else {
        alert("Incorrect password.");
    }
}

// Client-side live filter
document.addEventListener('DOMContentLoaded', () => {
    const searchInput   = document.getElementById('tableSearch');
    const severitySelect = document.getElementById('severityFilter');
    const rows          = document.querySelectorAll('#recordsBody tr');

    function filterTable() {
        const query    = searchInput.value.trim().toLowerCase();
        const severity = severitySelect.value;

        rows.forEach(row => {
            const text     = row.textContent.toLowerCase();
            const rowSev   = row.getAttribute('data-severity');

            const matchSearch   = !query || text.includes(query);
            const matchSeverity = severity === 'all' || rowSev === severity;

            row.style.display = matchSearch && matchSeverity ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterTable);
    severitySelect.addEventListener('change', filterTable);
    filterTable(); // initial call
});
</script>
</body>
</html>
<?php
mysqli_close($conn);
?>