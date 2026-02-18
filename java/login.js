   // Video Controls
    const video = document.querySelector('.school-video');
    const playBtn = document.querySelector('.play-btn i');
    const muteBtn = document.querySelector('.mute-btn i');

    if (playBtn && muteBtn) {
      playBtn.parentElement.onclick = function() {
        if (video.paused) {
          video.play();
          playBtn.classList.replace('fa-play', 'fa-pause');
        } else {
          video.pause();
          playBtn.classList.replace('fa-pause', 'fa-play');
        }
      };

      muteBtn.parentElement.onclick = function() {
        if (video.muted) {
          video.muted = false;
          muteBtn.classList.replace('fa-volume-mute', 'fa-volume-up');
        } else {
          video.muted = true;
          muteBtn.classList.replace('fa-volume-up', 'fa-volume-mute');
        }
      };
    }

    // Cookie Consent
    function acceptCookies() {
      document.getElementById('cookieConsent').style.display = 'none';
      localStorage.setItem('cookieConsent', 'accepted');
    }
    if (localStorage.getItem('cookieConsent') === 'accepted') {
      document.getElementById('cookieConsent').style.display = 'none';
    }

    // Enroll & Contact buttons
    document.getElementById('enrollBtn')?.addEventListener('click', () => {
      window.open('https://www.ici.edu.ph/admissions/', '_blank');
    });
    
    document.getElementById('contactBtn')?.addEventListener('click', () => {
      window.open('https://www.ici.edu.ph/contact-us', '_blank');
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
            window.location.href = 'index.php';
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
        { id: 'req-login-violation',  page: 'Violation  Reports.php'    },
        { id: 'req-login-records',    page: 'disciplinary-records.php' },
        { id: 'req-login-analytics',  page: 'analytics_report.php'     },
        { id: 'req-login-students',   page: 'Student Management.php'   }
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

      if (!username || !password) {
        messageEl.textContent = "Please enter both username and password.";
        messageEl.style.color = "#dc3545";
        messageEl.style.display = "block";
        return;
      }

      // Send login request to server
      fetch('login_handler.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: new URLSearchParams({
          username: username,
          password: password
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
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
              window.location.href = `disciplinary-records.php?search=${encodeURIComponent(searchQuery)}&authenticated=1`;
            } else if (action === 'navigate' && nextPage) {
              // Add authenticated parameter for protected pages
              const separator = nextPage.includes('?') ? '&' : '?';
              window.location.href = nextPage + separator + 'authenticated=1';
            } else {
              window.location.reload();
            }
          }, 1200);
        } else {
          messageEl.textContent = data.message;
          messageEl.style.color = "#dc3545";
          messageEl.style.display = "block";
        }
      })
      .catch(error => {
        messageEl.textContent = "An error occurred during login.";
        messageEl.style.color = "#dc3545";
        messageEl.style.display = "block";
        console.error('Login error:', error);
      });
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