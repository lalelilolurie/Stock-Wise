// ===== Toggle Password Visibility =====
const passwordToggles = document.querySelectorAll('#togglePassword');

passwordToggles.forEach(toggle => {
  toggle.addEventListener('click', () => {
    const input = toggle.previousElementSibling; // find the input before the icon
    const type = input.type === 'password' ? 'text' : 'password';
    input.type = type;

    // Change icon based on type
    toggle.src = type === 'text' 
      ? '/assets/images/Visible.png' 
      : '/assets/images/Invisible.png';
  });
});

// ===== Form Validation =====
const form = document.getElementById('signupForm');
const message = document.getElementById('message');

form.addEventListener('submit', (e) => {
  const fullname = document.getElementById('fullname').value.trim();
  const password = document.getElementById('password').value;
  const confirmPassword = document.getElementById('password_confirmation').value;

  // --- Validation Rules ---
  const fullnameRegex = /^[A-Za-z\s]+$/; // only letters and spaces
  const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\W)(?!.*\s).{8,}$/;
  // Must contain at least one lowercase, one uppercase, one special character, no spaces, and be 8+ chars

  // --- Fullname Validation ---
  if (!fullnameRegex.test(fullname)) {
    e.preventDefault();
    message.style.color = 'red';
    message.textContent = 'Full Name must only contain letters and spaces (no numbers or symbols).';
    return;
  }

  // --- Password Validation ---
  if (!passwordRegex.test(password)) {
    e.preventDefault();
    message.style.color = 'red';
    message.textContent = 'Password must be at least 8 characters long, include uppercase, lowercase, and a special character, and contain no spaces.';
    return;
  }

  // --- Confirm Password Validation ---
  if (password !== confirmPassword) {
    e.preventDefault();
    message.style.color = 'red';
    message.textContent = 'Passwords do not match.';
    return;
  }

  // --- If all is valid ---
  message.textContent = '';
});
