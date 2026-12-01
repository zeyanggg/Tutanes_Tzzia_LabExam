document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.toggle);
            if (!input) return;

            const showing = input.type === 'password';
            input.type = showing ? 'text' : 'password';
            button.textContent = showing ? 'Hide' : 'Show';
            button.setAttribute('aria-label', showing ? 'Hide password' : 'Show password');
        });
    });

    const registrationForm = document.querySelector('form[action="register.php"]');
    if (registrationForm) {
        registrationForm.addEventListener('submit', (event) => {
            const password = document.getElementById('password');
            const confirmation = document.getElementById('confirm_password');

            if (password && confirmation && password.value !== confirmation.value) {
                event.preventDefault();
                confirmation.setCustomValidity('Passwords do not match.');
                confirmation.reportValidity();
            } else if (confirmation) {
                confirmation.setCustomValidity('');
            }
        });
    }
});
