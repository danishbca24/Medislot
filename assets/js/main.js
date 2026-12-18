/**
 * main.js - MediSlot Custom JavaScript
 * Handles: Dark/Light mode, sidebar toggle, AJAX slots, form validation
 */

// ── DOM Ready ─────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {

    // ── Dark / Light Mode Toggle ──────────────────────────────
    const themeToggle = document.getElementById('themeToggle');
    const htmlEl      = document.documentElement;

    // Load saved theme from localStorage
    const savedTheme = localStorage.getItem('medislot-theme') || 'light';
    htmlEl.setAttribute('data-bs-theme', savedTheme);
    updateThemeIcon(savedTheme);

    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            const current  = htmlEl.getAttribute('data-bs-theme');
            const newTheme = current === 'light' ? 'dark' : 'light';
            htmlEl.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('medislot-theme', newTheme);
            updateThemeIcon(newTheme);
        });
    }

    function updateThemeIcon(theme) {
        if (!themeToggle) return;
        const icon = themeToggle.querySelector('i');
        icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    }

    // ── Sidebar Toggle (Dashboard pages) ─────────────────────
    const sidebarToggleBtn = document.getElementById('sidebarToggle');
    const sidebar          = document.getElementById('sidebar');
    const overlay          = document.getElementById('sidebarOverlay');

    if (sidebarToggleBtn && sidebar) {
        sidebarToggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('active');
        });
    }
    if (overlay) {
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        });
    }

    // ── Active Sidebar Link Highlight ─────────────────────────
    const currentPath = window.location.pathname;
    document.querySelectorAll('.sidebar-link').forEach(link => {
        const target = link.getAttribute('href') || link.dataset.href;
        const seg = target ? target.split('/').filter(Boolean).pop() : '';
        if (seg && currentPath.includes(seg)) {
            link.classList.add('active');
        }
    });

    // ── Scroll to Top Button ──────────────────────────────────
    const scrollTopBtn = document.getElementById('scrollTop');
    if (scrollTopBtn) {
        window.addEventListener('scroll', function () {
            scrollTopBtn.style.display = window.scrollY > 300 ? 'flex' : 'none';
        });
        scrollTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ── Auto-dismiss Alerts after 4 seconds ──────────────────
    const alerts = document.querySelectorAll('.alert.auto-dismiss');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 4000);
    });

    // ── Client-side Form Validation ───────────────────────────
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // ── Confirm Delete ────────────────────────────────────────
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            const msg = el.getAttribute('data-confirm') || 'Are you sure?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // ── Search Filter for Tables ──────────────────────────────
    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const term  = this.value.toLowerCase();
            const rows  = document.querySelectorAll('#dataTable tbody tr');
            rows.forEach(function (row) {
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        });
    }

    // ── Animate stat cards on scroll ─────────────────────────
    const animElements = document.querySelectorAll('.animate-in');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        animElements.forEach(el => { el.style.opacity = '0'; observer.observe(el); });
    }

    // ── Preview profile image before upload ──────────────────
    const imageInput   = document.getElementById('profileImage');
    const imagePreview = document.getElementById('imagePreview');
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) { imagePreview.src = e.target.result; };
                reader.readAsDataURL(file);
            }
        });
    }
});

// ── AJAX: Load Available Time Slots ──────────────────────────
/**
 * loadSlots(doctorId, date)
 * Fetches available slots from server and renders them.
 * Used on patient/book-appointment.php
 */
function loadSlots(doctorId, date) {
    const container = document.getElementById('slotContainer');
    const input     = document.getElementById('appointmentTime');
    if (!container || !doctorId || !date) return;

    container.innerHTML = '<div class="text-muted py-3"><i class="fas fa-spinner fa-spin me-2"></i>Loading available slots...</div>';

    // AJAX call to get_slots.php
    fetch('get_slots.php?doctor_id=' + encodeURIComponent(doctorId) + '&date=' + encodeURIComponent(date))
        .then(res => res.json())
        .then(function (data) {
            container.innerHTML = '';
            if (!data.slots || data.slots.length === 0) {
                container.innerHTML = '<p class="text-muted">No slots available for this date. Please choose another date or doctor.</p>';
                return;
            }
            const grid = document.createElement('div');
            grid.className = 'slot-grid mt-2';

            data.slots.forEach(function (slot) {
                const btn = document.createElement('button');
                btn.type        = 'button';
                btn.textContent = slot.time;
                btn.className   = 'slot-btn' + (slot.taken ? ' taken' : '');
                btn.disabled    = slot.taken;

                if (!slot.taken) {
                    btn.addEventListener('click', function () {
                        // Deselect all
                        document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('selected'));
                        btn.classList.add('selected');
                        if (input) input.value = slot.value; // HH:MM:SS
                    });
                }
                grid.appendChild(btn);
            });
            container.appendChild(grid);
        })
        .catch(function () {
            container.innerHTML = '<p class="text-danger">Failed to load slots. Please try again.</p>';
        });
}

// ── Print Prescription ────────────────────────────────────────
function printPrescription() {
    window.print();
}

// ── Counter Animation for Dashboard Cards ─────────────────────
function animateCounter(el, target) {
    let current = 0;
    const step  = Math.ceil(target / 40);
    const timer = setInterval(function () {
        current += step;
        if (current >= target) { current = target; clearInterval(timer); }
        el.textContent = current;
    }, 30);
}

// Run counters after DOM ready
window.addEventListener('load', function () {
    document.querySelectorAll('[data-count]').forEach(function (el) {
        animateCounter(el, parseInt(el.getAttribute('data-count'), 10));
    });
});
