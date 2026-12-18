
<!-- ── Footer ──────────────────────────────────────────────── -->
<footer class="footer-section mt-5">
    <div class="container">
        <div class="row g-4">
            <!-- About Column -->
            <div class="col-md-4">
                <h5 class="text-white mb-3">
                    <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="MediSlot" width="24" height="24" class="me-2 rounded-circle" style="object-fit: cover;">MediSlot
                </h5>
                <p class="text-white-50 small">
                    Your trusted platform for booking doctor appointments online.
                    We connect patients with verified healthcare professionals.
                </p>
                <!-- Social Links -->
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-md-2">
                <h6 class="text-white mb-3">Quick Links</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= BASE_URL ?>">Home</a></li>
                    <li><a href="<?= BASE_URL ?>/about.php">About Us</a></li>
                    <li><a href="<?= BASE_URL ?>/contact.php">Contact</a></li>
                    <li><a href="<?= BASE_URL ?>/login.php">Login</a></li>
                    <li><a href="<?= BASE_URL ?>/register.php">Register</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="col-md-3">
                <h6 class="text-white mb-3">Our Services</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="#">Book Appointment</a></li>
                    <li><a href="#">Doctor Consultation</a></li>
                    <li><a href="#">Online Prescription</a></li>
                    <li><a href="#">Health Records</a></li>
                    <li><a href="#">Emergency Care</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-md-3">
                <h6 class="text-white mb-3">Contact Us</h6>
                <ul class="list-unstyled footer-links small">
                    <li class="mb-2">
                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                        123 Medical Plaza, Health City, India
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-phone me-2 text-primary"></i>
                        +91 98765 43210
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-envelope me-2 text-primary"></i>
                        support@medislot.com
                    </li>
                    <li>
                        <i class="fas fa-clock me-2 text-primary"></i>
                        Mon – Sat: 8:00 AM – 9:00 PM
                    </li>
                </ul>
            </div>
        </div>

        <hr class="border-secondary mt-4">

        <!-- Copyright -->
        <div class="row align-items-center py-3">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-white-50 small">
                    &copy; <?= date('Y') ?> MediSlot – Online Doctor Appointment System. All rights reserved.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0 text-white-50 small">
                    Built with <i class="fas fa-heart text-danger"></i> using PHP, MySQL &amp; Bootstrap 5
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
