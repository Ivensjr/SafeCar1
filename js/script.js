document.addEventListener("DOMContentLoaded", () => {
  const mobileMenuBtn = document.getElementById("mobileMenuBtn")
  const navbarMenu = document.getElementById("navbarMenu")

  // Mobile menu toggle for new navbar
  if (mobileMenuBtn && navbarMenu) {
    mobileMenuBtn.addEventListener("click", () => {
      navbarMenu.classList.toggle("active")
    })

    // Close mobile menu when clicking outside
    document.addEventListener("click", (e) => {
      if (window.innerWidth <= 768) {
        if (!navbarMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
          navbarMenu.classList.remove("active")
        }
      }
    })

    // Close mobile menu when window is resized to desktop
    window.addEventListener("resize", () => {
      if (window.innerWidth > 768) {
        navbarMenu.classList.remove("active")
      }
    })
  }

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

  // Sample cars data
  const sampleCars = [
    {
      id: 1,
      brand: "Volkswagen",
      model: "T-Cross",
      year: 2023,
      price: 89900,
      km: 15000,
      fuel: "Flex",
      transmission: "Automático",
      image: "/placeholder.svg?height=200&width=300&text=VW+T-Cross",
      badge: "Seminovo",
      location: "São Paulo, SP",
      color: "Vermelho",
      doors: 4,
      engine: "1.0 TSI",
      features: ["Ar Condicionado", "Direção Elétrica", "Vidros Elétricos"],
    },
    {
      id: 2,
      brand: "Hyundai",
      model: "HB20",
      year: 2022,
      price: 65900,
      km: 28000,
      fuel: "Flex",
      transmission: "Manual",
      image: "/placeholder.svg?height=200&width=300&text=Hyundai+HB20",
      badge: "Usado",
      location: "Rio de Janeiro, RJ",
      color: "Branco",
      doors: 4,
      engine: "1.0",
      features: ["Ar Condicionado", "Direção Hidráulica"],
    },
    {
      id: 3,
      brand: "Chevrolet",
      model: "Onix Plus",
      year: 2024,
      price: 78900,
      km: 5000,
      fuel: "Flex",
      transmission: "Automático",
      image: "/placeholder.svg?height=200&width=300&text=Chevrolet+Onix",
      badge: "0KM",
      location: "Belo Horizonte, MG",
      color: "Prata",
      doors: 4,
      engine: "1.0 Turbo",
      features: ["Ar Condicionado", "Direção Elétrica", "Central Multimídia"],
    },
    {
      id: 4,
      brand: "Fiat",
      model: "Strada",
      year: 2023,
      price: 92900,
      km: 12000,
      fuel: "Flex",
      transmission: "Manual",
      image: "/placeholder.svg?height=200&width=300&text=Fiat+Strada",
      badge: "Seminovo",
      location: "Brasília, DF",
      color: "Branco",
      doors: 2,
      engine: "1.4",
      features: ["Ar Condicionado", "Direção Hidráulica", "Caçamba"],
    },
    {
      id: 5,
      brand: "Toyota",
      model: "Corolla",
      year: 2023,
      price: 125900,
      km: 8000,
      fuel: "Híbrido",
      transmission: "CVT",
      image: "/placeholder.svg?height=200&width=300&text=Toyota+Corolla",
      badge: "Seminovo",
      location: "São Paulo, SP",
      color: "Preto",
      doors: 4,
      engine: "1.8 Hybrid",
      features: ["Ar Condicionado", "Direção Elétrica", "Sistema Híbrido"],
    },
    {
      id: 6,
      brand: "Honda",
      model: "Civic",
      year: 2022,
      price: 118900,
      km: 22000,
      fuel: "Gasolina",
      transmission: "CVT",
      image: "/placeholder.svg?height=200&width=300&text=Honda+Civic",
      badge: "Usado",
      location: "Curitiba, PR",
      color: "Azul",
      doors: 4,
      engine: "2.0",
      features: ["Ar Condicionado", "Direção Elétrica", "Teto Solar"],
    },
  ]

  function createCarCard(car) {
    return `
      <div class="car-card" data-car-id="${car.id}" onclick="viewCarDetails(${car.id})">
        <img src="${car.image}" alt="${car.brand} ${car.model}" class="car-image">
        <div class="car-info">
          <h3 class="car-title">${car.brand} ${car.model} ${car.year}</h3>
          <div class="car-details">
            <span><i class="fas fa-calendar"></i> ${car.year}</span>
            <span><i class="fas fa-tachometer-alt"></i> ${car.km.toLocaleString("pt-BR")} km</span>
          </div>
          <div class="car-price">R$ ${car.price.toLocaleString("pt-BR")}</div>
          <div class="car-actions">
            <a href="#" class="btn-view"><i class="fas fa-eye"></i> Ver</a>
            <a href="#" class="btn-contact"><i class="fas fa-phone"></i> Contato</a>
          </div>
        </div>
      </div>
    `
  }

  // Populate featured cars on homepage
  const featuredCars = document.getElementById("featuredCars")
  if (
    featuredCars &&
    (window.location.pathname.includes("index.html") ||
      window.location.pathname === "/" ||
      window.location.pathname === "")
  ) {
    featuredCars.innerHTML = sampleCars
      .slice(0, 4)
      .map((car) => createCarCard(car))
      .join("")
  }

  function setActiveCategory(button, category) {
    // Remove active class from all category buttons
    document.querySelectorAll(".primary-options .option-btn").forEach((btn) => {
      btn.classList.remove("active")
    })

    // Add active class to clicked button
    button.classList.add("active")

    console.log("Active category:", category)
  }

  function setActiveFilter(button, filter) {
    // Remove active class from all filter buttons
    document.querySelectorAll(".secondary-options .option-btn").forEach((btn) => {
      btn.classList.remove("active")
    })

    // Add active class to clicked button
    button.classList.add("active")

    console.log("Active filter:", filter)
  }

  function filterByCategory(category) {
    console.log("Filtering by category:", category)
    window.location.href = `comprar.html?categoria=${category}`
  }

  function filterByBrand(brand) {
    console.log("Filtering by brand:", brand)
    window.location.href = `comprar.html?marca=${brand}`
  }

  function scrollCategories(direction) {
    const container = document.getElementById("categoriesScroll")
    if (container) {
      const scrollAmount = 300
      if (direction === "left") {
        container.scrollLeft -= scrollAmount
      } else {
        container.scrollLeft += scrollAmount
      }
    }
  }

  function scrollBrands(direction) {
    const container = document.getElementById("brandsScroll")
    if (container) {
      const scrollAmount = 300
      if (direction === "left") {
        container.scrollLeft -= scrollAmount
      } else {
        container.scrollLeft += scrollAmount
      }
    }
  }

  // Make functions globally available
  window.setActiveCategory = setActiveCategory
  window.setActiveFilter = setActiveFilter
  window.filterByCategory = filterByCategory
  window.filterByBrand = filterByBrand
  window.scrollCategories = scrollCategories
  window.scrollBrands = scrollBrands

  const searchBarContainer = document.querySelector(".search-bar-container")
  if (searchBarContainer) {
    const searchBar = searchBarContainer.querySelector(".search-bar")
    if (searchBar) {
      searchBar.addEventListener("keypress", (e) => {
        if (e.key === "Enter") {
          e.preventDefault()
          const query = searchBar.value.trim()
          if (query) {
            window.location.href = `comprar.html?busca=${encodeURIComponent(query)}`
          }
        }
      })
    }
  }

  // Smooth scrolling for anchor links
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

  // Add loading animation to buttons
  document.querySelectorAll(".btn-primary, .search-btn, .clear-filters").forEach((button) => {
    button.addEventListener("click", function (e) {
      if (this.classList.contains("loading")) return

      const originalText = this.innerHTML
      this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Carregando...'
      this.classList.add("loading")
      this.disabled = true

      setTimeout(() => {
        this.innerHTML = originalText
        this.classList.remove("loading")
        this.disabled = false
      }, 1500)
    })
  })

  // Navbar scroll effect
  const navbar = document.querySelector(".navbar")
  if (navbar) {
    window.addEventListener("scroll", () => {
      if (window.scrollY > 50) {
        navbar.classList.add("scrolled")
      } else {
        navbar.classList.remove("scrolled")
      }
    })
  }

  function updateScrollIndicators() {
    const categoriesScroll = document.getElementById("categoriesScroll")
    const brandsScroll = document.getElementById("brandsScroll")

    if (categoriesScroll) {
      const dots = document.querySelectorAll(".categories-section .scroll-dot")
      const scrollPercentage =
        categoriesScroll.scrollLeft / (categoriesScroll.scrollWidth - categoriesScroll.clientWidth)
      const activeDot = Math.round(scrollPercentage * (dots.length - 1))

      dots.forEach((dot, index) => {
        dot.classList.toggle("active", index === activeDot)
      })
    }

    if (brandsScroll) {
      const dots = document.querySelectorAll(".brands-section .scroll-dot")
      const scrollPercentage = brandsScroll.scrollLeft / (brandsScroll.scrollWidth - brandsScroll.clientWidth)
      const activeDot = Math.round(scrollPercentage * (dots.length - 1))

      dots.forEach((dot, index) => {
        dot.classList.toggle("active", index === activeDot)
      })
    }
  }

  // Add scroll event listeners
  const categoriesScroll = document.getElementById("categoriesScroll")
  const brandsScroll = document.getElementById("brandsScroll")

  if (categoriesScroll) {
    categoriesScroll.addEventListener("scroll", updateScrollIndicators)
  }

  if (brandsScroll) {
    brandsScroll.addEventListener("scroll", updateScrollIndicators)
  }
})

// Car Database class for API integration
class CarDatabase {
  constructor() {
    this.apiUrl = "/api/cars"
    this.cache = new Map()
    this.cacheTimeout = 5 * 60 * 1000 // 5 minutes
  }

  // Fetch cars with filters and caching
  async fetchCars(filters = {}) {
    try {
      const cacheKey = JSON.stringify(filters)
      const cached = this.cache.get(cacheKey)

      if (cached && Date.now() - cached.timestamp < this.cacheTimeout) {
        return cached.data
      }

      const params = new URLSearchParams(filters)
      const response = await fetch(`${this.apiUrl}?${params}`)

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`)
      }

      const data = await response.json()

      // Cache the result
      this.cache.set(cacheKey, {
        data: data,
        timestamp: Date.now(),
      })

      return data
    } catch (error) {
      console.error("Error fetching cars:", error)
      return []
    }
  }

  // Fetch single car by ID
  async fetchCarById(id) {
    try {
      const cacheKey = `car_${id}`
      const cached = this.cache.get(cacheKey)

      if (cached && Date.now() - cached.timestamp < this.cacheTimeout) {
        return cached.data
      }

      const response = await fetch(`${this.apiUrl}/${id}`)

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`)
      }

      const data = await response.json()

      // Cache the result
      this.cache.set(cacheKey, {
        data: data,
        timestamp: Date.now(),
      })

      return data
    } catch (error) {
      console.error("Error fetching car:", error)
      return null
    }
  }

  // Search cars with debouncing
  async searchCars(query, debounceMs = 300) {
    return new Promise((resolve) => {
      clearTimeout(this.searchTimeout)
      this.searchTimeout = setTimeout(async () => {
        try {
          const response = await fetch(`${this.apiUrl}/search?q=${encodeURIComponent(query)}`)

          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`)
          }

          const data = await response.json()
          resolve(data)
        } catch (error) {
          console.error("Error searching cars:", error)
          resolve([])
        }
      }, debounceMs)
    })
  }

  // Clear cache
  clearCache() {
    this.cache.clear()
  }
}

// Global functions
function viewCarDetails(carId) {
  console.log("Viewing car details for ID:", carId)
  // Here you would typically navigate to car details page
  // window.location.href = `car-details.html?id=${carId}`;
}

function favoriteCard(carId) {
  console.log("Adding car to favorites:", carId)
  // Here you would typically save to favorites
}

function shareCard(carId) {
  console.log("Sharing car:", carId)
  // Here you would typically open share dialog
}

// Export for use in other files
window.CarDatabase = CarDatabase
window.viewCarDetails = viewCarDetails
window.favoriteCard = favoriteCard
window.shareCard = shareCard
