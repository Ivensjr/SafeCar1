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

  // Handle sell action buttons
  const sellActions = document.querySelectorAll(".sell-actions a")

  sellActions.forEach((button) => {
    button.addEventListener("click", (e) => {
      e.preventDefault()

      if (button.classList.contains("btn-primary")) {
        // Login button clicked
        console.log("Redirecting to login...")
        window.location.href = "login.html"
      } else if (button.classList.contains("btn-secondary")) {
        // Register button clicked
        console.log("Redirecting to register...")
        window.location.href = "cadastro.html"
      }
    })
  })

  // Add hover effects to benefit items
  const benefitItems = document.querySelectorAll(".benefit-item")

  benefitItems.forEach((item) => {
    item.addEventListener("mouseenter", () => {
      item.style.transform = "translateX(10px)"
      item.style.transition = "transform 0.3s ease"
    })

    item.addEventListener("mouseleave", () => {
      item.style.transform = "translateX(0)"
    })
  })
})
