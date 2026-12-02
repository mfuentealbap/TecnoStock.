document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('form[data-validate]').forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    });
  });

  const password = document.querySelector('#clave');
  const confirmation = document.querySelector('#confirmar_clave');
  if (password && confirmation) {
    const check = () => confirmation.setCustomValidity(
      confirmation.value && confirmation.value !== password.value
        ? 'Las contraseñas no coinciden.' : ''
    );
    password.addEventListener('input', check);
    confirmation.addEventListener('input', check);
  }
});
