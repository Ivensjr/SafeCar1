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

  const contactForm = document.getElementById("contactForm")

  // Animate elements on scroll
  const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("visible")
      }
    })
  }, observerOptions)

  // Observe elements for animation
  document.querySelectorAll(".mission-item, .team-member, .stat-item").forEach((el) => {
    observer.observe(el)
  })

  // Contact form submission
  if (contactForm) {
    contactForm.addEventListener("submit", (e) => {
      e.preventDefault()

      const nome = document.getElementById("nome").value
      const email = document.getElementById("email").value
      const telefone = document.getElementById("telefone").value
      const assunto = document.getElementById("assunto").value
      const mensagem = document.getElementById("mensagem").value

      // Basic validation
      if (!nome || !email || !assunto || !mensagem) {
        alert("Por favor, preencha todos os campos obrigatórios.")
        return
      }

      // Email validation
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
      if (!emailRegex.test(email)) {
        alert("Por favor, insira um email válido.")
        return
      }

      // Here you would typically send the data to your backend
      console.log("Contact form submission:", { nome, email, telefone, assunto, mensagem })

      // Simulate form submission
      const submitButton = contactForm.querySelector(".submit-btn")
      const originalText = submitButton.innerHTML

      submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...'
      submitButton.disabled = true

      setTimeout(() => {
        alert("Mensagem enviada com sucesso! Entraremos em contato em breve.")
        contactForm.reset()
        submitButton.innerHTML = originalText
        submitButton.disabled = false
      }, 2000)
    })
  }

  // Smooth scroll for internal links
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault()
      const target = document.querySelector(this.getAttribute("href"))
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start",
        })
      }
    })
  })
})
