document.addEventListener('DOMContentLoaded', function () {
    // 1. Afficher / masquer le mot de passe
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            this.textContent = isPassword ? '🙈' : '👁️';
            this.setAttribute('aria-label', isPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
        });
    });

    // 2. Vérification en direct de la confirmation du mot de passe (sur register.blade.php)
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('password_confirmation');
    const feedback = document.getElementById('password-match-feedback');

    if (password && confirmPassword && feedback) {
        function checkMatch() {
            if (confirmPassword.value === '') {
                feedback.textContent = '';
                confirmPassword.classList.remove('is-valid', 'is-invalid');
                return;
            }
            if (password.value === confirmPassword.value) {
                feedback.textContent = 'Les mots de passe correspondent.';
                feedback.className = 'form-text text-success';
                confirmPassword.classList.add('is-valid');
                confirmPassword.classList.remove('is-invalid');
            } else {
                feedback.textContent = 'Les mots de passe ne correspondent pas.';
                feedback.className = 'form-text text-danger';
                confirmPassword.classList.add('is-invalid');
                confirmPassword.classList.remove('is-valid');
            }
        }

        password.addEventListener('input', checkMatch);
        confirmPassword.addEventListener('input', checkMatch);
    }
});