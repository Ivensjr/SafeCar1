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

  const loginForm = document.getElementById("loginForm")
  const togglePassword = document.getElementById("togglePassword")
  // Use o mesmo id do seu input de senha
  const passwordInput = document.getElementById("password") || document.getElementById("senha")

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

  // Form submission (remova se não usar JS para login)
  if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      e.preventDefault()

      const email = document.getElementById("email").value
      const password = passwordInput.value
      const rememberMe = document.getElementById("remember-me")?.checked

      // Basic validation
      if (!email || !password) {
        alert("Por favor, preencha todos os campos.")
        return
      }

      // Aqui você pode enviar os dados para o backend
      console.log("Login attempt:", { email, password, rememberMe })

      // Simula login
      const submitButton = loginForm.querySelector(".login-button")
      const originalText = submitButton.innerHTML

      submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Entrando...'
      submitButton.disabled = true

      setTimeout(() => {
        alert("Login realizado com sucesso!")
        window.location.href = "index.html"
      }, 2000)
    })
  }
})
