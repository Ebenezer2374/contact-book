</div>

<footer class="footer mt-5 py-3">
    <div class="container text-center">
        <span>Contact Book &copy; <?php echo date('Y'); ?></span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
// Auto-hide alerts after 3 seconds
setTimeout(function() {
    $('.alert').fadeOut('slow');
}, 3000);

// Delete confirmation
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this contact?')) {
        window.location.href = 'delete.php?id=' + id;
    }
}
</script>
</body>
</html>