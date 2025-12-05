/**
 * Order Context Management
 * Handles dynamic context and area selection for order forms
 */
class OrderContextManager {
  constructor(contextSelectId, areaSelectId, customAreaInputId, orderContextsData) {
    this.contextSelect = document.getElementById(contextSelectId);
    this.areaSelect = document.getElementById(areaSelectId);
    this.customAreaInput = document.getElementById(customAreaInputId);
    this.orderContextsData = orderContextsData;

    this.init();
  }

  init() {
    this.bindEvents();
    this.initializeFromCurrentValues();
  }

  bindEvents() {
    // Handle context selection change
    this.contextSelect.addEventListener('change', () => {
      this.populateAreas(this.contextSelect.value);
    });

    // Handle area selection change
    this.areaSelect.addEventListener('change', () => {
      this.handleAreaChange();
    });

    // Handle form submission
    this.bindFormSubmission();
  }

  populateAreas(selectedContext) {
    const contextData = this.orderContextsData.find(c => c.context === selectedContext);

    // Clear area select
    this.areaSelect.innerHTML = '<option value="" disabled>Bitte auswählen</option>';

    if (contextData && contextData.areas) {
      // Handle the areas - they might be in contextData.areas.area format
      let areasToAdd = this.extractAreas(contextData.areas);

      // Add regular areas
      if (Array.isArray(areasToAdd)) {
        areasToAdd.forEach(area => {
          const option = document.createElement('option');
          option.value = area;
          option.textContent = area;
          this.areaSelect.appendChild(option);
        });
      }

      // Add "Other" option if allowed
      if (contextData.allowOther === true || contextData.allowOther === 'true') {
        const otherOption = document.createElement('option');
        otherOption.value = 'other';
        otherOption.textContent = 'Andere';
        this.areaSelect.appendChild(otherOption);
      }

      this.areaSelect.disabled = false;
    } else {
      this.areaSelect.innerHTML = '<option value="" disabled>Bitte Kontext auswählen</option>';
      this.areaSelect.disabled = true;
    }

    // Hide custom input and reset its value
    this.hideCustomInput();
  }

  extractAreas(areasData) {
    if (areasData.area && Array.isArray(areasData.area)) {
      return areasData.area;
    } else if (Array.isArray(areasData)) {
      return areasData;
    }
    return [];
  }

  handleAreaChange() {
    if (this.areaSelect.value === 'other') {
      this.showCustomInput();
    } else {
      this.hideCustomInput();
    }
  }

  showCustomInput() {
    this.customAreaInput.style.display = 'block';
    this.customAreaInput.required = true;
    this.customAreaInput.focus();
  }

  hideCustomInput() {
    this.customAreaInput.style.display = 'none';
    this.customAreaInput.value = '';
    this.customAreaInput.required = false;
  }

  initializeFromCurrentValues() {
    // Initialize on page load - populate areas if context is already selected

    if (this.contextSelect.value) {
      this.populateAreas(this.contextSelect.value);
    } else {
      const selectedOption = this.contextSelect.querySelector('option[selected]');
      if (selectedOption) {
        this.populateAreas(selectedOption.value);
      }
    }
  }

  initializeWithData(initialContext, initialArea) {
    if (!initialContext) return;

    // Check if the initial context is valid
    const contextData = this.orderContextsData.find(c => c.context === initialContext);
    if (!contextData) {
      return; // Don't populate areas with invalid context
    }

    // Populate areas for the initial context
    this.populateAreas(initialContext);

    // Select the correct area after a short delay
    setTimeout(() => {
      const areasToCheck = this.extractAreas(contextData.areas);

      if (Array.isArray(areasToCheck) && areasToCheck.includes(initialArea)) {
        this.areaSelect.value = initialArea;
      } else if (contextData.allowOther && initialArea) {
        this.areaSelect.value = 'other';
        this.areaSelect.dispatchEvent(new Event('change'));
        this.customAreaInput.value = initialArea;
      }
    }, 50);
  }

  bindFormSubmission() {
    const form = this.areaSelect.closest('form');
    if (!form) return;

    form.addEventListener('submit', (e) => {
      if (this.areaSelect.value === 'other' && this.customAreaInput.value.trim()) {
        // Create a hidden input with the custom value
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'organizationalUnit';
        hiddenInput.value = this.customAreaInput.value.trim();
        form.appendChild(hiddenInput);

        // Remove the name from the select to avoid conflicts
        this.areaSelect.name = '';
      }
    });
  }
}

// Auto-initialize when everything is fully loaded
function initializeOrderContext() {

  // Check if order contexts data is available
  if (typeof window.orderContextsData !== 'undefined') {
    const manager = new OrderContextManager(
      'organizationalType',
      'organizationalUnit',
      'organizationalUnitCustom',
      window.orderContextsData
    );

    // Initialize with existing data if available
    if (typeof window.orderContextsInitialData !== 'undefined') {
      manager.initializeWithData(
        window.orderContextsInitialData.context,
        window.orderContextsInitialData.area
      );
    }
  } else {
  }
}

// Use window load event to ensure all form elements are fully ready
if (document.readyState === 'complete') {
  initializeOrderContext();
} else {
  window.addEventListener('load', initializeOrderContext);
}
