document.addEventListener("DOMContentLoaded", () => {
  const carsGrid = document.getElementById("carsGrid")
  const resultsCount = document.getElementById("resultsCount")
  const sortBy = document.getElementById("sortBy")
  const clearFilters = document.getElementById("clearFilters")
  const searchInput = document.getElementById("searchInput")
  const searchBtn = document.getElementById("searchBtn")

  // Initialize database connection
  const carDB = new CarFilters()

  let currentCars = []
  let filteredCars = []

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
      image: "img/volks.png",
      badge: "Seminovo",
      location: "São Paulo, SP",
      color: "Vermelho",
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
      image: "img/hyundai.webp",
      badge: "Usado",
      location: "Rio de Janeiro, RJ",
      color: "Branco",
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
    },
    {
      id: 7,
      brand: "Ford",
      model: "Ka",
      year: 2021,
      price: 52900,
      km: 35000,
      fuel: "Flex",
      transmission: "Manual",
      image: "/placeholder.svg?height=200&width=300&text=Ford+Ka",
      badge: "Usado",
      location: "Salvador, BA",
      color: "Vermelho",
    },
    {
      id: 8,
      brand: "Chevrolet",
      model: "Tracker",
      year: 2024,
      price: 135900,
      km: 2000,
      fuel: "Flex",
      transmission: "Automático",
      image: "/placeholder.svg?height=200&width=300&text=Chevrolet+Tracker",
      badge: "0KM",
      location: "Porto Alegre, RS",
      color: "Branco",
    },
    {
      id: 9,
      brand: "Volkswagen",
      model: "Polo",
      year: 2023,
      price: 75900,
      km: 18000,
      fuel: "Flex",
      transmission: "Manual",
      image: "/placeholder.svg?height=200&width=300&text=VW+Polo",
      badge: "Seminovo",
      location: "Recife, PE",
      color: "Azul",
    },
    {
      id: 10,
      brand: "Hyundai",
      model: "Creta",
      year: 2023,
      price: 98900,
      km: 12000,
      fuel: "Flex",
      transmission: "Automático",
      image: "/placeholder.svg?height=200&width=300&text=Hyundai+Creta",
      badge: "Seminovo",
      location: "Fortaleza, CE",
      color: "Prata",
    },
  ]

  // Initialize cars
  currentCars = sampleCars
  filteredCars = [...currentCars]

  // Function to create car card HTML
  function createCarCard(car) {
    return `
      <div class="car-card" data-car-id="${car.id}">
        <div class="car-image">
          <img src="${car.image}" alt="${car.brand} ${car.model}">
          ${car.badge ? `<div class="car-badge">${car.badge}</div>` : ""}
        </div>
        <div class="car-details">
          <h3 class="car-title">${car.brand} ${car.model}</h3>
          <p class="car-subtitle">${car.year} • ${car.transmission}</p>
          <div class="car-features">
            <span class="car-feature"><i class="fas fa-calendar"></i> ${car.year}</span>
            <span class="car-feature"><i class="fas fa-tachometer-alt"></i> ${car.km.toLocaleString("pt-BR")} km</span>
            <span class="car-feature"><i class="fas fa-gas-pump"></i> ${car.fuel}</span>
          </div>
          <div class="car-price">R$ ${car.price.toLocaleString("pt-BR")}</div>
          <div class="car-installment">ou R$ ${Math.round(car.price / 60).toLocaleString("pt-BR")}/mês</div>
        </div>
      </div>
    `
  }

  // Function to render cars
  function renderCars(cars) {
    if (carsGrid) {
      carsGrid.innerHTML = cars.map((car) => createCarCard(car)).join("")

      // Add click event to car cards
      carsGrid.addEventListener("click", (e) => {
        const carCard = e.target.closest(".car-card")
        if (carCard) {
          const carId = carCard.dataset.carId
          console.log("Car clicked:", carId)
        }
      })
    }

    // Update results count
    if (resultsCount) {
      resultsCount.textContent = `${cars.length} carros encontrados`
    }
  }

  // Function to get current filters
  function getCurrentFilters() {
    const filters = {}

    const marca = document.getElementById("filterMarca")?.value
    const modelo = document.getElementById("filterModelo")?.value
    const anoMin = document.getElementById("anoMin")?.value
    const anoMax = document.getElementById("anoMax")?.value
    const precoMin = document.getElementById("precoMin")?.value?.replace(/\D/g, "")
    const precoMax = document.getElementById("precoMax")?.value?.replace(/\D/g, "")
    const combustivel = document.getElementById("filterCombustivel")?.value

    if (marca) filters.marca = marca
    if (modelo) filters.modelo = modelo
    if (anoMin) filters.anoMin = Number.parseInt(anoMin)
    if (anoMax) filters.anoMax = Number.parseInt(anoMax)
    if (precoMin) filters.precoMin = Number.parseFloat(precoMin)
    if (precoMax) filters.precoMax = Number.parseFloat(precoMax)
    if (combustivel) filters.combustivel = combustivel

    return filters
  }

  // Function to apply filters
  function applyFilters() {
    const filters = getCurrentFilters()
    const searchTerm = searchInput?.value?.toLowerCase() || ""

    filteredCars = currentCars.filter((car) => {
      // Search term filter
      if (searchTerm) {
        const searchableText = `${car.brand} ${car.model} ${car.year}`.toLowerCase()
        if (!searchableText.includes(searchTerm)) {
          return false
        }
      }

      // Brand filter
      if (filters.marca && car.brand.toLowerCase() !== filters.marca.toLowerCase()) {
        return false
      }

      // Model filter
      if (filters.modelo && car.model.toLowerCase() !== filters.modelo.toLowerCase()) {
        return false
      }

      // Year filters
      if (filters.anoMin && car.year < filters.anoMin) {
        return false
      }
      if (filters.anoMax && car.year > filters.anoMax) {
        return false
      }

      // Price filters
      if (filters.precoMin && car.price < filters.precoMin) {
        return false
      }
      if (filters.precoMax && car.price > filters.precoMax) {
        return false
      }

      // Fuel filter
      if (filters.combustivel) {
        const carFuel = car.fuel.toLowerCase()
        const filterFuel = filters.combustivel.toLowerCase()
        if (filterFuel === "hibrido" && !carFuel.includes("híbrido")) {
          return false
        } else if (filterFuel !== "hibrido" && !carFuel.includes(filterFuel)) {
          return false
        }
      }

      return true
    })

    renderCars(filteredCars)
  }

  // Function to sort cars
  function sortCars(sortType) {
    const sortedCars = [...filteredCars]

    switch (sortType) {
      case "preco-menor":
        sortedCars.sort((a, b) => a.price - b.price)
        break
      case "preco-maior":
        sortedCars.sort((a, b) => b.price - a.price)
        break
      case "ano-novo":
        sortedCars.sort((a, b) => b.year - a.year)
        break
      case "ano-antigo":
        sortedCars.sort((a, b) => a.year - b.year)
        break
      case "km-menor":
        sortedCars.sort((a, b) => a.km - b.km)
        break
      default:
        // Keep original order for relevance
        break
    }

    renderCars(sortedCars)
  }

  // Function to clear all filters
  function clearAllFilters() {
    // Clear select elements
    document.querySelectorAll(".filter-select").forEach((select) => {
      select.value = ""
    })

    // Clear input elements
    document.querySelectorAll(".filter-input").forEach((input) => {
      input.value = ""
    })

    // Clear search input
    if (searchInput) {
      searchInput.value = ""
    }

    // Reset filtered cars to all cars
    filteredCars = [...currentCars]
    renderCars(filteredCars)
  }

  // Event listeners
  if (clearFilters) {
    clearFilters.addEventListener("click", clearAllFilters)
  }

  if (sortBy) {
    sortBy.addEventListener("change", function () {
      sortCars(this.value)
    })
  }

  if (searchBtn) {
    searchBtn.addEventListener("click", (e) => {
      e.preventDefault()
      applyFilters()
    })
  }

  if (searchInput) {
    searchInput.addEventListener("keypress", (e) => {
      if (e.key === "Enter") {
        e.preventDefault()
        applyFilters()
      }
    })
  }

  // Auto-apply filters on input change
  document.querySelectorAll(".filter-select, .filter-input").forEach((element) => {
    element.addEventListener("change", applyFilters)
  })

  // Update model options based on selected brand
  const filterMarca = document.getElementById("filterMarca")
  const filterModelo = document.getElementById("filterModelo")

  if (filterMarca && filterModelo) {
    const modelsByBrand = {
      volkswagen: ["Gol", "Polo", "T-Cross", "Virtus", "Tiguan"],
      chevrolet: ["Onix", "Onix Plus", "Tracker", "Cruze", "S10"],
      fiat: ["Uno", "Argo", "Cronos", "Toro", "Strada"],
      ford: ["Ka", "EcoSport", "Ranger", "Territory"],
      hyundai: ["HB20", "HB20S", "Creta", "Tucson", "Santa Fe"],
      toyota: ["Etios", "Yaris", "Corolla", "RAV4", "Hilux"],
      honda: ["Fit", "City", "Civic", "HR-V", "CR-V"],
    }

    filterMarca.addEventListener("change", function () {
      const selectedBrand = this.value.toLowerCase()
      const models = modelsByBrand[selectedBrand] || []

      // Clear current options
      filterModelo.innerHTML = '<option value="">Todos os modelos</option>'

      // Add new options
      models.forEach((model) => {
        const option = document.createElement("option")
        option.value = model.toLowerCase()
        option.textContent = model
        filterModelo.appendChild(option)
      })

      // Trigger filter update
      applyFilters()
    })
  }

  const urlParams = new URLSearchParams(window.location.search)

  // Handle search query from main page
  if (urlParams.has("busca")) {
    const searchQuery = urlParams.get("busca")
    if (searchInput) {
      searchInput.value = searchQuery
    }
  }

  // Handle category filter
  if (urlParams.has("categoria")) {
    const categoria = urlParams.get("categoria")
    console.log("Filtering by category:", categoria)
    // Apply category-specific filtering logic here
  }

  if (urlParams.has("marca") || urlParams.has("modelo") || urlParams.has("ano")) {
    const filterMarca = document.getElementById("filterMarca")
    const filterModelo = document.getElementById("filterModelo")

    // Set filter values from URL
    if (urlParams.has("marca") && filterMarca) {
      filterMarca.value = urlParams.get("marca")
      filterMarca.dispatchEvent(new Event("change"))
    }
    if (urlParams.has("modelo") && filterModelo) {
      setTimeout(() => {
        filterModelo.value = urlParams.get("modelo")
      }, 100)
    }
    if (urlParams.has("ano")) {
      const ano = urlParams.get("ano")
      const anoMin = document.getElementById("anoMin")
      const anoMax = document.getElementById("anoMax")
      if (anoMin) anoMin.value = ano
      if (anoMax) anoMax.value = ano
    }

    // Apply filters after setting values
    setTimeout(applyFilters, 200)
  }

  // Initial render
  renderCars(filteredCars)
})

// Database integration class for future use
class CarFilters {
  constructor() {
    this.apiUrl = "/api/cars"
  }

  // Fetch cars with filters from database
  async fetchFilteredCars(filters) {
    try {
      const params = new URLSearchParams()

      Object.keys(filters).forEach((key) => {
        if (Array.isArray(filters[key])) {
          filters[key].forEach((value) => params.append(key, value))
        } else {
          params.append(key, filters[key])
        }
      })

      const response = await fetch(`${this.apiUrl}/filter?${params}`)

      if (!response.ok) {
        throw new Error("Failed to fetch filtered cars")
      }

      return await response.json()
    } catch (error) {
      console.error("Error fetching filtered cars:", error)
      return []
    }
  }

  // Get available filter options from database
  async getFilterOptions() {
    try {
      const response = await fetch(`${this.apiUrl}/filter-options`)

      if (!response.ok) {
        throw new Error("Failed to fetch filter options")
      }

      return await response.json()
    } catch (error) {
      console.error("Error fetching filter options:", error)
      return {
        brands: [],
        models: [],
        years: [],
        fuels: [],
        transmissions: [],
      }
    }
  }
}

// Export for use in other files
window.CarFilters = CarFilters
