document.addEventListener("DOMContentLoaded", () => {
  function toggleSidebar() {
    const sidebar = document.getElementById("sidebar")
    const overlay = document.getElementById("overlay")

    if (sidebar && overlay) {
      sidebar.classList.toggle("active")
      overlay.classList.toggle("active")
    }
  }

  // Make toggleSidebar globally available
  window.toggleSidebar = toggleSidebar

  const signupForm = document.getElementById("signupForm")
  const togglePassword = document.getElementById("togglePassword")
  const toggleConfirmPassword = document.getElementById("toggleConfirmPassword")
  const passwordInput = document.getElementById("password")
  const confirmPasswordInput = document.getElementById("confirm-password")
  const cpfInput = document.getElementById("cpf")
  const phoneInput = document.getElementById("phone")

  // Password toggle functionality
  if (togglePassword && passwordInput) {
    togglePassword.addEventListener("click", () => {
      const type = passwordInput.getAttribute("type") === "password" ? "text" : "password"
      passwordInput.setAttribute("type", type)

      const icon = togglePassword.querySelector("i")
      if (icon) {
        icon.classList.toggle("fa-eye")
        icon.classList.toggle("fa-eye-slash")
      }
    })
  }

  if (toggleConfirmPassword && confirmPasswordInput) {
    toggleConfirmPassword.addEventListener("click", () => {
      const type = confirmPasswordInput.getAttribute("type") === "password" ? "text" : "password"
      confirmPasswordInput.setAttribute("type", type)

      const icon = toggleConfirmPassword.querySelector("i")
      if (icon) {
        icon.classList.toggle("fa-eye")
        icon.classList.toggle("fa-eye-slash")
      }
    })
  }

  // CPF mask
  if (cpfInput) {
    cpfInput.addEventListener("input", (e) => {
      let value = e.target.value.replace(/\D/g, "")
      value = value.replace(/(\d{3})(\d)/, "$1.$2")
      value = value.replace(/(\d{3})(\d)/, "$1.$2")
      value = value.replace(/(\d{3})(\d{1,2})$/, "$1-$2")
      e.target.value = value
    })
  }

  // Phone mask
  if (phoneInput) {
    phoneInput.addEventListener("input", (e) => {
      let value = e.target.value.replace(/\D/g, "")
      value = value.replace(/(\d{2})(\d)/, "($1) $2")
      value = value.replace(/(\d{5})(\d)/, "$1-$2")
      e.target.value = value
    })
  }

  // Form validation and submission
  if (signupForm) {
    signupForm.addEventListener("submit", (e) => {
      e.preventDefault()

      const name = document.getElementById("name").value
      const cpf = document.getElementById("cpf").value
      const email = document.getElementById("email").value
      const phone = document.getElementById("phone").value
      const password = document.getElementById("password").value
      const confirmPassword = document.getElementById("confirm-password").value
      const terms = document.getElementById("terms").checked

      // Basic validation
      if (!name || !cpf || !email || !phone || !password || !confirmPassword) {
        alert("Por favor, preencha todos os campos.")
        return
      }

      if (password !== confirmPassword) {
        alert("As senhas não coincidem.")
        return
      }

      if (password.length < 8) {
        alert("A senha deve ter pelo menos 8 caracteres.")
        return
      }

      if (!terms) {
        alert("Você deve aceitar os termos de uso.")
        return
      }

      // Here you would typically send the data to your backend
      console.log("Signup attempt:", { name, cpf, email, phone, password })

      // Simulate signup process
      const submitButton = signupForm.querySelector(".signup-button")
      const originalText = submitButton.innerHTML

      submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Criando conta...'
      submitButton.disabled = true

      setTimeout(() => {
        // Simulate successful signup
        alert("Conta criada com sucesso!")
        window.location.href = "login.html"
      }, 2000)
    })
  }
})
