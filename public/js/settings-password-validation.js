const settingsPasswordForm = document.querySelector("#settings-password-form");

if (settingsPasswordForm) {
  const currentPasswordInput = document.querySelector("#current_password");
  const newPasswordInput = document.querySelector("#password");
  const confirmPasswordInput = document.querySelector("#password_confirmation");
  const formMessage = document.querySelector("#settings-password-form-message");

  const fieldErrors = {
    current_password: document.querySelector('[data-error-for="current_password"]'),
    password: document.querySelector('[data-error-for="password"]'),
    password_confirmation: document.querySelector('[data-error-for="password_confirmation"]'),
  };

  function clearError(fieldName) {
    const errorElement = fieldErrors[fieldName];

    if (!errorElement) {
      return;
    }

    errorElement.hidden = true;
    errorElement.textContent = "";
  }

  function setError(fieldName, message) {
    const errorElement = fieldErrors[fieldName];

    if (!errorElement) {
      return;
    }

    errorElement.hidden = false;
    errorElement.textContent = message;
  }

  function clearFormMessage() {
    if (!formMessage) {
      return;
    }

    formMessage.hidden = true;
    formMessage.textContent = "";
  }

  function validateForm() {
    let isValid = true;

    clearError("current_password");
    clearError("password");
    clearError("password_confirmation");
    clearFormMessage();

    if (!currentPasswordInput.value.trim()) {
      setError("current_password", "Le mot de passe actuel est requis.");
      isValid = false;
    }

    if (!newPasswordInput.value) {
      setError("password", "Le nouveau mot de passe est requis.");
      isValid = false;
    } else if (newPasswordInput.value.length < 8) {
      setError("password", "Le nouveau mot de passe doit contenir au moins 8 caracteres.");
      isValid = false;
    } else if (newPasswordInput.value === currentPasswordInput.value) {
      setError("password", "Le nouveau mot de passe doit etre different de l ancien.");
      isValid = false;
    }

    if (!confirmPasswordInput.value) {
      setError("password_confirmation", "La confirmation du mot de passe est requise.");
      isValid = false;
    } else if (confirmPasswordInput.value !== newPasswordInput.value) {
      setError("password_confirmation", "La confirmation doit correspondre au nouveau mot de passe.");
      isValid = false;
    }

    if (!isValid && formMessage) {
      formMessage.hidden = false;
      formMessage.textContent = "Le formulaire contient des erreurs.";
    }

    return isValid;
  }

  settingsPasswordForm.addEventListener("submit", function (event) {
    if (!validateForm()) {
      event.preventDefault();
    }
  });

  [currentPasswordInput, newPasswordInput, confirmPasswordInput].forEach(function (input) {
    input.addEventListener("input", function () {
      validateForm();
    });
  });
}
