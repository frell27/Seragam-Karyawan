    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- jQuery (optional, for easier AJAX) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        async function logoutUser() {
            const confirm = await Swal.fire({
                title: 'Logout?',
                text: 'Yakin ingin logout dari sesi ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            });

            if(!confirm.isConfirmed) return;

            try {
                await fetch('../../api/auth/logout.php', {
                    method: 'POST',
                    credentials: 'same-origin'
                });
            } catch(error) {
                console.error('Logout error:', error);
            }

            window.location.href = '../auth/login.php';
        }
    </script>

    <!-- Copyright Footer -->
    <footer class="mt-5 py-3 bg-dark text-white text-center" style="position: relative; bottom: 0; width: 100%;">
        <div class="container">
            <p class="mb-0" style="font-size: 0.9rem;">
                AI vibe coded development by 
                <a href="https://biela.dev/" target="_blank" class="text-white text-decoration-none fw-bold">Biela.dev</a>, 
                powered by 
                <a href="https://teachmecode.ae/" target="_blank" class="text-white text-decoration-none fw-bold">TeachMeCode® Institute</a>
            </p>
        </div>
    </footer>
</body>
</html>
