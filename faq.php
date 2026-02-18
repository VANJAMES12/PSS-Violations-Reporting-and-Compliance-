



<?php session_start(); // Needed if you later connect login to session ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FAQ | Philippine Southfield School Disciplinary System</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Cormorant+Garamond:wght@400;500;600&family=Raleway:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style/style_home.css">
  <link rel="stylesheet" href="style/style_faq.css">

  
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
    <a href="faq" class="active"><i class="fas fa-question-circle"></i> FAQ</a>
    <a href="About"><i class="fas fa-info-circle"></i> About System</a>

    <a href="Violation  Reports" id="req-login-violation">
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
    </a>
  </nav>
  <!-- FAQ Content Starts Here -->
  <div class="faq-container">
    <div class="faq-header">
      <h1>Frequently Asked Questions</h1>
      <p>Find answers to common questions about the Philippine Southfield School Disciplinary Monitoring System. If you can't find what you're looking for, contact our support team.</p>
    </div>
    
    <div class="faq-accordion">
      <div class="faq-item">
        <div class="faq-question">
          What is the Disciplinary Monitoring System?
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          <p>The Disciplinary Monitoring System is a comprehensive platform designed to track, manage, and report student violations and disciplinary records at Philippine Southfield School. It ensures transparency, compliance with school policies, and promotes a safe learning environment.</p>
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question">
          Who can access the system?
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          <p>Access is restricted to authorized personnel, including:</p>
          <ul>
            <li>School administrators and discipline officers</li>
            <li>Teachers and guidance counselors</li>
            <li>Parents/guardians (limited view of their child's records)</li>
            <li>Students (view-only access to their own records)</li>
          </ul>
          <p>All users must log in with credentials provided by the school.</p>
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question">
          How do I report a violation?
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          <p>To report a violation:</p>
          <ol>
            <li>Log in to the system.</li>
            <li>Navigate to the "Violation Reports" section.</li>
            <li>Fill out the report form with details such as student name, violation type, date, and evidence (if any).</li>
            <li>Submit the report for review by the discipline office.</li>
          </ol>
          <p>Anonymous reports are allowed for minor issues, but detailed reports are encouraged for faster resolution.</p>
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question">
          What types of violations are tracked?
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          <p>The system categorizes violations into minor, moderate, and major offenses, including but not limited to:</p>
          <ul>
            <li><strong>Minor:</strong> Tardiness, uniform infractions, littering.</li>
            <li><strong>Moderate:</strong> Cheating, bullying, unauthorized absences.</li>
            <li><strong>Major:</strong> Theft, vandalism, substance abuse, violence.</li>
          </ul>
          <p>Refer to the Student Handbook for the full list and corresponding sanctions.</p>
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question">
          How are disciplinary records updated and notified?
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          <p>Once a violation is reported and verified:</p>
          <ul>
            <li>The discipline officer reviews and approves the report.</li>
            <li>Records are automatically updated in the student's profile.</li>
            <li>Notifications are sent via email/SMS to the student, parents, and relevant teachers.</li>
            <li>Sanctions (e.g., warnings, community service) are assigned and tracked until completion.</li>
          </ul>
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question">
          Can records be appealed or expunged?
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          <p>Yes. Students or parents can file an appeal within 7 days of notification through the system. Minor offenses may be expunged after 1 year of good behavior. Contact the discipline office for guidance.</p>
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question">
          Is my data secure and private?
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          <p>Absolutely. The system uses encryption, role-based access controls, and complies with data privacy laws (e.g., Data Privacy Act of 2012 in the Philippines). Data is only shared with authorized parties and audited regularly.</p>
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question">
          How can I view analytics and reports?
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          <p>Administrators can access the "Analytics & Reports" section to generate charts on violation trends, student compliance rates, and more. Custom reports can be exported as PDF or Excel.</p>
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question">
          What if I forget my login credentials?
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          <p>Use the "Forgot Password" link on the login page to reset via email. For other issues, contact discipline@pss.edu.ph or call (088) 864-8888.</p>
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question">
          Where can I find the full user manual?
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          <p>A downloadable PDF user manual is available in the "About System" section after logging in. Training sessions are also conducted at the start of each school year.</p>
        </div>
      </div>
    </div>
  </div>
  <!-- FAQ Content Ends Here -->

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
 <!-- Login Modal -->
  <div class="login-modal" id="loginModal">
    <div class="login-modal-content">
      <span class="login-close" onclick="closeLoginModal()">×</span>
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
    }

    function closeLoginModal() {
      document.getElementById('loginModal').style.display = 'none';
    }

    window.onclick = function(event) {
      const modal = document.getElementById('loginModal');
      if (event.target === modal) {
        closeLoginModal();
      }
    };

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

</body>
</html>