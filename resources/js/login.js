document.addEventListener('DOMContentLoaded', () => {
  const shell = document.getElementById('authShell');
  const loginForm = document.getElementById('loginForm');
  const registerForm = document.getElementById('registerForm');
  const switchButtons = document.querySelectorAll('[data-switch]');
  const toggleButtons = document.querySelectorAll('.toggle-pass');

  if (!shell || !loginForm || !registerForm) return;

  function setMode(mode) {
    const isRegister = mode === 'register';

    shell.classList.toggle('is-register', isRegister);
    shell.dataset.mode = mode;

    loginForm.classList.toggle('is-active', !isRegister);
    registerForm.classList.toggle('is-active', isRegister);
  }

  setMode(shell.dataset.mode === 'register' ? 'register' : 'login');

  switchButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      setMode(btn.dataset.switch);
    });
  });

  toggleButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const input = document.getElementById(btn.dataset.target);
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
    });
  });
});