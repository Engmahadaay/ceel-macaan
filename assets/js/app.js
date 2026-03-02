/* CEEL MACAAN - JavaScript */
document.querySelectorAll('.confirm-delete').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        if (!confirm('Delete this item? This cannot be undone.')) e.preventDefault();
    });
});
