            </div>
            <!-- End Dashboard Content -->
            
            <!-- Footer -->
            <footer class="dashboard-footer" style="padding: 1rem; text-align: center; color: #9ca3af; font-size: 12px; border-top: 1px solid #e5e7eb; margin-top: 2rem;">
                <p style="margin: 0;">&copy; <?php echo date('Y'); ?> EcoFuelTrack. Tous droits réservés. | Version 1.0.0</p>
            </footer>
        </main>
    </div>
    
    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (optional, for easier DOM manipulation) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Custom App Scripts -->
    <script src="<?php echo BASE_URL; ?>/Public/js/app.js"></script>
    
    <!-- Notifications System -->
    <script src="<?php echo BASE_URL; ?>/assets/js/notifications.js"></script>
    
    <?php if (isset($additionalJS)): ?>
        <?php echo $additionalJS; ?>
    <?php endif; ?>
    
    <script>
        // CSRF Token for AJAX requests
        const csrfToken = '<?php echo csrfToken(); ?>';
        
        // Base URL for API calls
        const baseUrl = '<?php echo BASE_URL; ?>';
        
        // Initialize Feather Icons
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script>
</body>
</html>
