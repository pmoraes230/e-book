document.addEventListener('DOMContentLoaded', () => {
    document.querySelector('.search-box input')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') this.form.submit();
    });

    document.querySelectorAll('.category').forEach(cat => {
        cat.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => this.style.transform = '', 150);
        });
    });

    document.querySelectorAll('.book').forEach(book => {
        book.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        book.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});