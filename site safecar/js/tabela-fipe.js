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

  const fipeForm = document.getElementById("fipeForm")
  const vehicleTypeSelect = document.getElementById("vehicleType")
  const brandSelect = document.getElementById("brand")
  const modelSelect = document.getElementById("model")
  const yearSelect = document.getElementById("year")
  const consultButton = document.getElementById("consultButton")
  const loadingContainer = document.getElementById("loadingContainer")
  const resultsContainer = document.getElementById("resultsContainer")
  const errorContainer = document.getElementById("errorContainer")

  // FIPE API base URL (using a public API)
  const FIPE_API_BASE = "https://parallelum.com.br/fipe/api/v1"

  // Enable/disable form fields based on selection
  function toggleFieldState(field, enabled) {
    if (field) {
      field.disabled = !enabled
      if (!enabled) {
        field.innerHTML = field.querySelector("option") ? field.querySelector("option").outerHTML : ""
      }
    }
  }

  // Show loading state
  function showLoading() {
    if (loadingContainer) loadingContainer.style.display = "block"
    if (resultsContainer) resultsContainer.style.display = "none"
    if (errorContainer) errorContainer.style.display = "none"
  }

  // Hide loading state
  function hideLoading() {
    if (loadingContainer) loadingContainer.style.display = "none"
  }

  // Show error
  function showError(message) {
    hideLoading()
    if (errorContainer) {
      errorContainer.style.display = "block"
      const errorText = errorContainer.querySelector("#errorMessageText")
      if (errorText) errorText.textContent = message
    }
  }

  // Show results
  function showResults(data) {
    hideLoading()
    if (resultsContainer) {
      resultsContainer.style.display = "block"

      // Populate result fields
      const fields = {
        vehicleName: `${data.Marca} ${data.Modelo}`,
        resultBrand: data.Marca,
        resultModel: data.Modelo,
        resultYear: data.AnoModelo,
        resultFuel: data.Combustivel,
        resultFipeCode: data.CodigoFipe,
        resultReferenceMonth: data.MesReferencia,
        resultPrice: data.Valor,
      }

      Object.keys(fields).forEach((fieldId) => {
        const element = document.getElementById(fieldId)
        if (element) element.textContent = fields[fieldId]
      })
    }
  }

  // Fetch data from FIPE API
  async function fetchFipeData(endpoint) {
    try {
      const response = await fetch(`${FIPE_API_BASE}/${endpoint}`)
      if (!response.ok) throw new Error("Erro na consulta")
      return await response.json()
    } catch (error) {
      console.error("FIPE API Error:", error)
      throw error
    }
  }

  // Load brands based on vehicle type
  async function loadBrands(vehicleType) {
    try {
      showLoading()
      const brands = await fetchFipeData(`${vehicleType}/marcas`)

      brandSelect.innerHTML = '<option value="">Selecione a marca</option>'
      brands.forEach((brand) => {
        const option = document.createElement("option")
        option.value = brand.codigo
        option.textContent = brand.nome
        brandSelect.appendChild(option)
      })

      toggleFieldState(brandSelect, true)
      hideLoading()
    } catch (error) {
      showError("Erro ao carregar marcas. Tente novamente.")
    }
  }

  // Load models based on vehicle type and brand
  async function loadModels(vehicleType, brandCode) {
    try {
      showLoading()
      const response = await fetchFipeData(`${vehicleType}/marcas/${brandCode}/modelos`)

      modelSelect.innerHTML = '<option value="">Selecione o modelo</option>'
      response.modelos.forEach((model) => {
        const option = document.createElement("option")
        option.value = model.codigo
        option.textContent = model.nome
        modelSelect.appendChild(option)
      })

      toggleFieldState(modelSelect, true)
      hideLoading()
    } catch (error) {
      showError("Erro ao carregar modelos. Tente novamente.")
    }
  }

  // Load years based on vehicle type, brand, and model
  async function loadYears(vehicleType, brandCode, modelCode) {
    try {
      showLoading()
      const years = await fetchFipeData(`${vehicleType}/marcas/${brandCode}/modelos/${modelCode}/anos`)

      yearSelect.innerHTML = '<option value="">Selecione o ano</option>'
      years.forEach((year) => {
        const option = document.createElement("option")
        option.value = year.codigo
        option.textContent = year.nome
        yearSelect.appendChild(option)
      })

      toggleFieldState(yearSelect, true)
      hideLoading()
    } catch (error) {
      showError("Erro ao carregar anos. Tente novamente.")
    }
  }

  // Get FIPE value
  async function getFipeValue(vehicleType, brandCode, modelCode, yearCode) {
    try {
      showLoading()
      const data = await fetchFipeData(`${vehicleType}/marcas/${brandCode}/modelos/${modelCode}/anos/${yearCode}`)
      showResults(data)
    } catch (error) {
      showError("Erro ao consultar valor FIPE. Tente novamente.")
    }
  }

  // Event listeners
  if (vehicleTypeSelect) {
    vehicleTypeSelect.addEventListener("change", (e) => {
      const vehicleType = e.target.value

      // Reset dependent fields
      toggleFieldState(brandSelect, false)
      toggleFieldState(modelSelect, false)
      toggleFieldState(yearSelect, false)

      if (vehicleType) {
        loadBrands(vehicleType)
      }
    })
  }

  if (brandSelect) {
    brandSelect.addEventListener("change", (e) => {
      const brandCode = e.target.value
      const vehicleType = vehicleTypeSelect.value

      // Reset dependent fields
      toggleFieldState(modelSelect, false)
      toggleFieldState(yearSelect, false)

      if (brandCode && vehicleType) {
        loadModels(vehicleType, brandCode)
      }
    })
  }

  if (modelSelect) {
    modelSelect.addEventListener("change", (e) => {
      const modelCode = e.target.value
      const vehicleType = vehicleTypeSelect.value
      const brandCode = brandSelect.value

      // Reset dependent fields
      toggleFieldState(yearSelect, false)

      if (modelCode && vehicleType && brandCode) {
        loadYears(vehicleType, brandCode, modelCode)
      }
    })
  }

  // Form submission
  if (fipeForm) {
    fipeForm.addEventListener("submit", (e) => {
      e.preventDefault()

      const vehicleType = vehicleTypeSelect.value
      const brandCode = brandSelect.value
      const modelCode = modelSelect.value
      const yearCode = yearSelect.value

      if (vehicleType && brandCode && modelCode && yearCode) {
        getFipeValue(vehicleType, brandCode, modelCode, yearCode)
      } else {
        alert("Por favor, preencha todos os campos.")
      }
    })
  }

  // Reset form function
  window.resetForm = () => {
    if (fipeForm) fipeForm.reset()
    toggleFieldState(brandSelect, false)
    toggleFieldState(modelSelect, false)
    toggleFieldState(yearSelect, false)
    if (resultsContainer) resultsContainer.style.display = "none"
    if (errorContainer) errorContainer.style.display = "none"
  }
})
