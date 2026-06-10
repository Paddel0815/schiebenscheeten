document.addEventListener('DOMContentLoaded', function() {
    const containers = document.querySelectorAll('.wowgallery-cover-picker');
    
    containers.forEach(container => {
        const input = container.querySelector('input[type="hidden"]');
        const items = container.querySelectorAll('.cover-item');
        const clearBtn = container.querySelector('.btn-clear-cover');
        
        items.forEach(item => {
            item.addEventListener('click', function() {
                // Remove selection from all
                items.forEach(i => i.style.border = '3px solid transparent');
                // Select this one
                this.style.border = '3px solid #0d6efd';
                // Update hidden input
                input.value = this.getAttribute('data-filename');
            });
        });
        
        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                items.forEach(i => i.style.border = '3px solid transparent');
                input.value = '';
            });
        }
    });
});
