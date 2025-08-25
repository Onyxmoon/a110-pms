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
    console.log('populateAreas called with:', selectedContext);
    const contextData = this.orderContextsData.find(c => c.context === selectedContext);
    console.log('Found contextData:', contextData);
    
    // Clear area select
    this.areaSelect.innerHTML = '<option value="" disabled>Bitte auswählen</option>';
    
    if (contextData && contextData.areas) {
      console.log('contextData.areas:', contextData.areas);
      // Handle the areas - they might be in contextData.areas.area format
      let areasToAdd = this.extractAreas(contextData.areas);
      console.log('areasToAdd:', areasToAdd);
      
      // Add regular areas
      if (Array.isArray(areasToAdd)) {
        areasToAdd.forEach(area => {
          console.log('Adding area option:', area);
          const option = document.createElement('option');
          option.value = area;
          option.textContent = area;
          this.areaSelect.appendChild(option);
        });
      }
      
      // Add "Other" option if allowed
      if (contextData.allowOther === true || contextData.allowOther === 'true') {
        console.log('Adding "other" option');
        const otherOption = document.createElement('option');
        otherOption.value = 'other';
        otherOption.textContent = 'Andere';
        this.areaSelect.appendChild(otherOption);
      }
      
      this.areaSelect.disabled = false;
      console.log('Area select populated, total options:', this.areaSelect.options.length);
    } else {
      console.log('No contextData or areas found');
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
    console.log('initializeFromCurrentValues called');
    console.log('contextSelect.value:', this.contextSelect.value);
    console.log('contextSelect.selectedIndex:', this.contextSelect.selectedIndex);
    
    if (this.contextSelect.value) {
      console.log('Populating areas for:', this.contextSelect.value);
      this.populateAreas(this.contextSelect.value);
    } else {
      console.log('No context selected, checking selected option manually');
      const selectedOption = this.contextSelect.querySelector('option[selected]');
      if (selectedOption) {
        console.log('Found selected option:', selectedOption.value);
        this.populateAreas(selectedOption.value);
      }
    }
  }
  
  initializeWithData(initialContext, initialArea) {
    if (!initialContext) return;
    
    // Check if the initial context is valid
    const contextData = this.orderContextsData.find(c => c.context === initialContext);
    if (!contextData) {
      console.log('Invalid initial context:', initialContext, '- keeping current areas');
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
  console.log('initializeOrderContext called');
  console.log('orderContextsData available:', typeof window.orderContextsData !== 'undefined');
  console.log('orderContextsData:', window.orderContextsData);
  
  // Check if order contexts data is available
  if (typeof window.orderContextsData !== 'undefined') {
    console.log('Creating OrderContextManager');
    const manager = new OrderContextManager(
      'organizationalType',
      'organizationalUnit', 
      'organizationalUnitCustom',
      window.orderContextsData
    );
    
    // Initialize with existing data if available
    if (typeof window.orderContextsInitialData !== 'undefined') {
      console.log('Initializing with data:', window.orderContextsInitialData);
      manager.initializeWithData(
        window.orderContextsInitialData.context,
        window.orderContextsInitialData.area
      );
    }
  } else {
    console.log('orderContextsData not available');
  }
}

console.log('Script loaded, readyState:', document.readyState);

// Use window load event to ensure all form elements are fully ready
if (document.readyState === 'complete') {
  console.log('Document already complete, initializing immediately');
  initializeOrderContext();
} else {
  console.log('Adding load event listener');
  window.addEventListener('load', initializeOrderContext);
}