 
document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            const password = form.querySelector('input[name="password"]');
            if (password && password.value.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long.');
            }
            const email = form.querySelector('input[name="email"]');
            if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
                e.preventDefault();
                alert('Please enter a valid email address.');
            }
        });
    });
});