<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About System | Philippine Southfield School Disciplinary System</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Cormorant+Garamond:wght@400;500;600&family=Raleway:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style/style_home.css">
    <link rel="stylesheet" href="style/about.css">
  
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
    <a href="faq"><i class="fas fa-question-circle"></i> FAQ</a>
    <a href="About" class="active"><i class="fas fa-info-circle"></i> About System</a>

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

  <!-- About System Content Starts Here -->
  <div class="about-container">
    <div class="about-header">
      <h1>About the Disciplinary Monitoring System</h1>
      <p>A modern, secure, and efficient platform designed to promote fairness, accountability, and a positive school culture at Philippine Southfield School.</p>
    </div>

    <div class="mission-vision">
      <h2>Our Purpose</h2>
      <div class="mv-grid">
        <div class="mv-item">
          <h3><i class="fas fa-eye"></i> Vision</h3>
          <p>To foster a safe, respectful, and disciplined learning environment where every student can thrive academically and personally through transparent and consistent disciplinary practices.</p>
        </div>
        <div class="mv-item">
          <h3><i class="fas fa-bullseye"></i> Mission</h3>
          <p>To provide an innovative digital system that streamlines violation reporting, record management, and rehabilitation processes while ensuring privacy, fairness, and timely communication among students, parents, and school staff.</p>
        </div>
      </div>
    </div>

    <div class="about-sections">
      <div class="about-card">
        <i class="fas fa-shield-alt"></i>
        <h3>Secure & Confidential</h3>
        <p>Built with industry-standard encryption and role-based access controls to protect sensitive student information in full compliance with the Data Privacy Act of 2012 (RA 10173).</p>
      </div>

      <div class="about-card">
        <i class="fas fa-tasks"></i>
        <h3>Key Features</h3>
        <ul class="features-list">
          <li>Real-time violation reporting</li>
          <li>Automated record tracking and notifications</li>
          <li>Parent and student portals</li>
          <li>Comprehensive analytics dashboard</li>
          <li>Appeal and sanction management</li>
          <li>Customizable offense categories</li>
        </ul>
      </div>

      <div class="about-card">
        <i class="fas fa-users-cog"></i>
        <h3>User Roles & Access</h3>
        <p>The system supports multiple user levels including Administrators, Discipline Officers, Teachers, Guidance Counselors, Parents, and Students — each with appropriate permissions to ensure efficient workflow and data security.</p>
      </div>

      <div class="about-card">
        <i class="fas fa-chart-line"></i>
        <h3>Data-Driven Insights</h3>
        <p>Generate reports and visualizations on violation trends, recurrence rates, and effectiveness of interventions to help the school continuously improve its disciplinary policies.</p>
      </div>

      <div class="about-card">
        <i class="fas fa-handshake"></i>
        <h3>Fairness & Rehabilitation</h3>
        <p>Beyond punishment, the system emphasizes restorative justice by tracking counseling sessions, community service completion, and behavioral improvement over time.</p>
      </div>

      <div class="about-card">
        <i class="fas fa-mobile-alt"></i>
        <h3>Accessible Anywhere</h3>
        <p>Web-based platform optimized for desktop, tablet, and mobile devices. Future updates will include a dedicated mobile app for faster notifications and reporting.</p>
      </div>
    </div>
  </div>
  <!-- About System Content Ends Here -->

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