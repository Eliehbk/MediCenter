
<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Initialize Bootstrap components -->
<script>
$(document).ready(function() {
  // Enable all tooltips
  $('[data-bs-toggle="tooltip"]').tooltip();
  
  // Initialize filter form
  $('#appointmentFilter').on('submit', function(e) {
    e.preventDefault();
    // Add your filter logic here
    console.log('Filters applied');
  });
  
  // Initialize modals
  var editModal = new bootstrap.Modal(document.getElementById('editAppointmentModal'));
  var cancelModal = new bootstrap.Modal(document.getElementById('cancelConfirmModal'));
  
  // Test button - can be removed
  console.log('All Bootstrap components initialized');
});
</script>
<script>
// Update active nav item
document.addEventListener('DOMContentLoaded', function() {
  const currentPage = location.pathname.split('/').pop();
  document.querySelectorAll('#navmenu a').forEach(link => {
    link.classList.remove('active');
    if (link.getAttribute('href') === currentPage) {
      link.classList.add('active');
    }
  });
});
</script>
</body>
</html>