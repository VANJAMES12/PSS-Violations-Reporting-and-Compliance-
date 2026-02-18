<?php 
// analytics_report
// Connected to disciplinary records and student management
session_start();

// Initialize reports if not exists
if (!isset($_SESSION['reports'])) {
    $_SESSION['reports'] = [];
}

// Initialize students if not exists
if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [
        ['id' => '2024-001', 'name' => 'Juan Dela Cruz', 'grade' => 'Grade 10', 'section' => 'Section A', 'violations' => 3, 'status' => 'Active'],
        ['id' => '2024-002', 'name' => 'Maria Clara Santos', 'grade' => 'Grade 11', 'section' => 'Section B', 'violations' => 1, 'status' => 'Active'],
        ['id' => '2024-003', 'name' => 'Jose Rizal Jr.', 'grade' => 'Grade 12', 'section' => 'Section A', 'violations' => 5, 'status' => 'Warning'],
        ['id' => '2024-004', 'name' => 'Ana Lim', 'grade' => 'Grade 9', 'section' => 'Section C', 'violations' => 0, 'status' => 'Active'],
        ['id' => '2024-005', 'name' => 'Pedro Penduko', 'grade' => 'Grade 8', 'section' => 'Section B', 'violations' => 7, 'status' => 'Probation'],
        ['id' => '2024-006', 'name' => 'Luzviminda Reyes', 'grade' => 'Grade 7', 'section' => 'Section A', 'violations' => 2, 'status' => 'Active'],
    ];
}

// Initialize data arrays
$violation_types = [
    'Tardiness' => 0,
    'Uniform Infraction' => 0,
    'Bullying/Harassment' => 0,
    'Cheating/Academic Dishonesty' => 0,
    'Vandalism' => 0,
    'Theft' => 0,
    'Substance Abuse' => 0,
    'Violence/Fighting' => 0,
    'Other' => 0
];

$grade_levels = [
    'Grade 7' => 0,
    'Grade 8' => 0,
    'Grade 9' => 0,
    'Grade 10' => 0,
    'Grade 11' => 0,
    'Grade 12' => 0
];

// Analyze reports from disciplinary records
$reports = $_SESSION['reports'] ?? [];
foreach ($reports as $report) {
    // Count violations by type
    $violation = $report['violation'] ?? 'Other';
    if (isset($violation_types[$violation])) {
        $violation_types[$violation]++;
    } else {
        $violation_types['Other']++;
    }
    
    // Count violations by grade level
    $grade = $report['grade'] ?? 'Grade 7';
    if (isset($grade_levels[$grade])) {
        $grade_levels[$grade]++;
    }
}

// Calculate totals
$total_violations = array_sum($violation_types);
$total_records = count($reports);
$total_students = count($_SESSION['students']);

// Count students by status
$status_counts = ['Active' => 0, 'Warning' => 0, 'Probation' => 0];
foreach ($_SESSION['students'] as $student) {
    $status = $student['status'] ?? 'Active';
    if (isset($status_counts[$status])) {
        $status_counts[$status]++;
    }
}






?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Analytics & Reports | Philippine Southfield School Disciplinary System</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Cormorant+Garamond:wght@400;500;600&family=Raleway:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style/style_home.css"> <!-- Assuming your existing CSS applies here -->
  <link rel="stylesheet" href="style/analytics.css"> 
  <link rel="stylesheet" href="style/vq.css"><!-- New CSS for this page -->
  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  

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

   <nav class="nav-bar">
    <a href="index" ><i class="fas fa-home"></i> Home</a>
    <a href="faq."><i class="fas fa-question-circle"></i> FAQ</a>
    <a href="About"><i class="fas fa-info-circle"></i> About System</a>
    
    <a href="Violation  Reports" id="req-login-violation">
      <i class="fas fa-exclamation-triangle"></i> Violation Reports
    </a>
    <a href="disciplinary-records" id="req-login-records">
      <i class="fas fa-file-alt"></i> Disciplinary Records
    </a>
    <a href="analytics_report" class="active" id="req-login-analytics">
      <i class="fas fa-chart-bar"></i> Analytics & Reports
    </a>
    <a href="Student Management" id="req-login-students">
      <i class="fas fa-users"></i> Student Management
    </a>
  </nav>

  <div class="main-content">
    <h1>Analytics & Reports Dashboard</h1>
    
    <!-- Summary Statistics -->
    <div class="summary-stats">
      <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
        <div class="stat-content">
          <h3><?php echo $total_records; ?></h3>
          <p>Total Violation Reports</p>
        </div>
      </div>
      
      <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-content">
          <h3><?php echo $total_students; ?></h3>
          <p>Total Students</p>
        </div>
      </div>
      
      <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-exclamation-circle"></i></div>
        <div class="stat-content">
          <h3><?php echo $total_violations; ?></h3>
          <p>Total Violations Recorded</p>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-shield-alt"></i></div>
        <div class="stat-content">
          <h3><?php echo $status_counts['Probation']; ?></h3>
          <p>Students on Probation</p>
        </div>
      </div>
    </div>

    <!-- Quick Links to Other Pages -->
    <div class="quick-links">
      <a href="Violation  Reports" class="link-btn">
        <i class="fas fa-pencil-alt"></i> Submit Violation Report
      </a>
      <a href="disciplinary-records" class="link-btn">
        <i class="fas fa-file-alt"></i> View All Records
      </a>
      <a href="Student Management" class="link-btn">
        <i class="fas fa-users"></i> Manage Students
      </a>
    </div>
    
    <!-- Charts Container -->
    <div class="charts-container">
      <div class="chart-box">
        <h2>Violations by Type</h2>
        <canvas id="pieChart"></canvas>
      </div>
      
      <div class="chart-box">
        <h2>Violations by Grade Level</h2>
        <canvas id="barChart"></canvas>
      </div>
    </div>

    <!-- Student Status Overview -->
    <div class="charts-container">
      <div class="chart-box">
        <h2>Student Status Overview</h2>
        <canvas id="statusChart"></canvas>
      </div>

      <div class="chart-box">
        <h2>Severity Distribution</h2>
        <canvas id="severityChart"></canvas>
      </div>
    </div>

    <!-- Top Violators -->
    <div class="top-section">
      <h2>Top Students with Most Violations</h2>
      <table class="data-table">
        <thead>
          <tr>
            <th>Student ID</th>
            <th>Name</th>
            <th>Grade</th>
            <th>Violations</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sorted_students = $_SESSION['students'];
          usort($sorted_students, function($a, $b) {
              return $b['violations'] - $a['violations'];
          });
          
          foreach (array_slice($sorted_students, 0, 5) as $student) {
              $status_class = strtolower(str_replace(' ', '-', $student['status']));
              echo '<tr>';
              echo '<td>' . htmlspecialchars($student['id']) . '</td>';
              echo '<td>' . htmlspecialchars($student['name']) . '</td>';
              echo '<td>' . htmlspecialchars($student['grade']) . '</td>';
              echo '<td><strong>' . $student['violations'] . '</strong></td>';
              echo '<td><span class="status-badge status-' . $status_class . '">' . htmlspecialchars($student['status']) . '</span></td>';
              echo '</tr>';
          }
          ?>
        </tbody>
      </table>
    </div>

    <!-- Recent Violation Reports -->
    <div class="top-section">
      <h2>Recent Violation Reports</h2>
      <?php if (!empty($reports)): ?>
        <table class="data-table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Student Name</th>
              <th>Violation Type</th>
              <th>Severity</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $recent = array_slice(array_reverse($reports), 0, 5);
            foreach ($recent as $report) {
                $severity_class = strtolower($report['severity']);
                echo '<tr>';
                echo '<td>' . htmlspecialchars($report['date']) . '</td>';
                echo '<td>' . htmlspecialchars($report['student_name']) . '</td>';
                echo '<td>' . htmlspecialchars($report['violation']) . '</td>';
                echo '<td><span class="severity-' . $severity_class . '">' . htmlspecialchars($report['severity']) . '</span></td>';
                echo '<td>' . htmlspecialchars($report['status']) . '</td>';
                echo '</tr>';
            }
            ?>
          </tbody>
        </table>
      <?php else: ?>
        <p class="no-data">No violation reports yet. <a href="Violation  Reports">Submit one now</a></p>
      <?php endif; ?>
    </div>
  </div>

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

  <footer class="footer">
    <h3 class="footer-title">Disciplinary Monitoring System</h3>
    <p class="ethan">
      Design and Implementation of a Disciplinary Record and Violation Monitoring System
      for Philippine Southfield School
    </p>

    <div class="footer-contact">
      <div class="contact-item">
        <i class="fas fa-map-marker-alt contact-icon"></i> Southfield City
      </div>

      <div class="contact-item">
        <i class="fas fa-phone contact-icon"></i> (088) 864-8888
      </div>

      <div class="contact-item">
        <i class="fas fa-envelope contact-icon"></i> discipline@pss.edu.ph
      </div>
    </div>

    <div class="copyright">
      © 2024 Philippine Southfield School. All rights reserved.
    </div>
  </footer>

  <script>
    // Pie Chart - Violations by Type
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
      type: 'pie',
      data: {
        labels: <?php echo json_encode(array_keys($violation_types)); ?>,
        datasets: [{
          data: <?php echo json_encode(array_values($violation_types)); ?>,
          backgroundColor: [
            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40', '#C9CBCF', '#4CAF50', '#FF9800'
          ],
          hoverOffset: 10
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom' },
          title: { display: false }
        }
      }
    });

    // Bar Chart - Violations by Grade Level
    const barCtx = document.getElementById('barChart').getContext('2d');
    new Chart(barCtx, {
      type: 'bar',
      data: {
        labels: <?php echo json_encode(array_keys($grade_levels)); ?>,
        datasets: [{
          label: 'Number of Violations',
          data: <?php echo json_encode(array_values($grade_levels)); ?>,
          backgroundColor: '#36A2EB',
          borderColor: '#2E86C1',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: { beginAtZero: true }
        },
        plugins: {
          legend: { display: false }
        }
      }
    });

    // Student Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
      type: 'doughnut',
      data: {
        labels: ['Active', 'Warning', 'Probation'],
        datasets: [{
          data: [<?php echo $status_counts['Active']; ?>, <?php echo $status_counts['Warning']; ?>, <?php echo $status_counts['Probation']; ?>],
          backgroundColor: ['#4CAF50', '#FFC107', '#DC3545'],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });

    // Severity Distribution Chart
    <?php
    $severity_counts = ['Low' => 0, 'Medium' => 0, 'High' => 0];
    foreach ($reports as $report) {
        $severity = $report['severity'] ?? 'Low';
        if (isset($severity_counts[$severity])) {
            $severity_counts[$severity]++;
        }
    }
    ?>
    
    const severityCtx = document.getElementById('severityChart').getContext('2d');
    new Chart(severityCtx, {
      type: 'radar',
      data: {
        labels: ['Low', 'Medium', 'High'],
        datasets: [{
          label: 'Violation Severity',
          data: [<?php echo $severity_counts['Low']; ?>, <?php echo $severity_counts['Medium']; ?>, <?php echo $severity_counts['High']; ?>],
          borderColor: '#36A2EB',
          backgroundColor: 'rgba(54, 162, 235, 0.2)',
          pointBackgroundColor: '#36A2EB',
          pointBorderColor: '#fff',
          pointHoverBackgroundColor: '#fff',
          pointHoverBorderColor: '#36A2EB'
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: true }
        },
        scales: {
          r: {
            beginAtZero: true
          }
        }
      }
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


</body>
</html>