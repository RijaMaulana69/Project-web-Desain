</div> <!-- End Container Fluid -->
    </div> <!-- End Page Content -->
</div> <!-- End Wrapper -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Logic Toggle Responsive
    const wrapper = document.getElementById("wrapper");
    const toggleBtn = document.getElementById("sidebarToggle");
    const closeBtn = document.getElementById("sidebarClose");

    toggleBtn.addEventListener('click', (e) => {
        e.preventDefault();
        wrapper.classList.toggle("toggled");
    });

    if(closeBtn) {
        closeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            wrapper.classList.remove("toggled"); // Force close on mobile
        });
    }
</script>
</body>
</html>