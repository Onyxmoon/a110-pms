<?php

use A110\FilePond\Helper;

// Auto-include CSS and JS if not already included
static $assetsIncluded = false;

if (!$assetsIncluded) {
    // CSS
    echo '<link rel="stylesheet" href="/media/plugins/a110/filepond/css/filepond.css">';
    echo '<link rel="stylesheet" href="/media/plugins/a110/filepond/css/custom-styles.css">';
    
    // JS
    echo '<script src="/media/plugins/a110/filepond/js/filepond.min.js"></script>';
    echo '<script src="/media/plugins/a110/filepond/js/filepond-plugin-file-validate-type.min.js"></script>';
    echo '<script src="/media/plugins/a110/filepond/js/filepond-plugin-file-validate-size.min.js"></script>';
    
    $assetsIncluded = true;
}

?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if FilePond is available
    if (typeof FilePond === 'undefined') {
        console.warn('FilePond not available - using fallback');
        return;
    }
    
    // Register FilePond plugins
    if (typeof FilePondPluginFileValidateType !== 'undefined') {
        FilePond.registerPlugin(FilePondPluginFileValidateType);
    }
    if (typeof FilePondPluginFileValidateSize !== 'undefined') {
        FilePond.registerPlugin(FilePondPluginFileValidateSize);
    }
    if (typeof FilePondPluginImagePreview !== 'undefined') {
        FilePond.registerPlugin(FilePondPluginImagePreview);
    }
    
    // FilePond configuration
    const config = <?= json_encode(Helper::getJSConfig()) ?>;
    
    FilePond.setOptions(config);
    
    // Find file inputs and enhance them
    const fileInputs = document.querySelectorAll('input[type="file"]');
    const filePonds = new Map();
    
    fileInputs.forEach(function(input) {
        // Only enhance inputs that don't have data-no-filepond attribute
        if (input.hasAttribute('data-no-filepond')) {
            return;
        }
        
        // Create FilePond instance
        const pond = FilePond.create(input);
        filePonds.set(input, pond);
        
        // Store reference for form handling
        input.filePond = pond;
    });
    
    // Handle form submission
    const forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const formFilePonds = Array.from(filePonds.entries()).filter(([input]) => 
                form.contains(input)
            );
            
            // Check if all uploads are complete
            let allComplete = true;
            const tempIds = [];
            
            formFilePonds.forEach(([input, pond]) => {
                const files = pond.getFiles();
                
                // Check for uploading files
                const uploading = files.some(file => 
                    file.status === FilePond.FileStatus.PROCESSING ||
                    file.status === FilePond.FileStatus.PROCESSING_QUEUED
                );
                
                if (uploading) {
                    allComplete = false;
                }
                
                // Collect temp IDs from successful uploads
                const successful = files
                    .filter(file => file.serverId && file.status === FilePond.FileStatus.PROCESSING_COMPLETE)
                    .map(file => file.serverId);
                
                if (successful.length > 0) {
                    tempIds.push(...successful);
                }
            });
            
            if (!allComplete) {
                e.preventDefault();
                alert('Bitte warten Sie, bis alle Dateien hochgeladen wurden.');
                return false;
            }
            
            // Add temp IDs to form if any exist
            if (tempIds.length > 0) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'filepond_temp_ids';
                hiddenInput.value = JSON.stringify(tempIds);
                form.appendChild(hiddenInput);
            }
        });
    });
    
    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        filePonds.forEach(function(pond) {
            pond.destroy();
        });
    });
});
</script>