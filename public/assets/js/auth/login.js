// ===== Toggle Password Visibility =====
const passwordInput = document.getElementById('password');
const togglePassword = document.getElementById('togglePassword');

togglePassword.addEventListener('click', () => {
  const type = passwordInput.type === 'password' ? 'text' : 'password';
  passwordInput.type = type;
  togglePassword.src = type === 'text' 
    ? '/assets/images/Visible.png' 
    : '/assets/images/Invisible.png';
});
