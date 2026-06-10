document.addEventListener('DOMContentLoaded', function() {
    // Only initialize if we have a sortable list
    const tbody = document.querySelector('table#imageList tbody') || document.querySelector('table#albumList tbody');
    if (!tbody) return;

    // We rely on the sortable-handler class
    let draggedRow = null;

    // Add draggable attribute to all rows that have a handler
    const rows = tbody.querySelectorAll('tr');
    rows.forEach(row => {
        const handler = row.querySelector('.sortable-handler');
        if (handler && !handler.classList.contains('inactive')) {
            row.setAttribute('draggable', 'true');
            
            row.addEventListener('dragstart', function(e) {
                draggedRow = this;
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/html', this.innerHTML);
                this.classList.add('table-info'); // highlight during drag
            });

            row.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
                
                // Optional: highlight the row we are hovering over
                if (draggedRow !== this && draggedRow.getAttribute('sortable-group-id') === this.getAttribute('sortable-group-id')) {
                    this.classList.add('table-active');
                }
                return false;
            });

            row.addEventListener('dragleave', function(e) {
                this.classList.remove('table-active');
            });

            row.addEventListener('drop', function(e) {
                e.stopPropagation();
                this.classList.remove('table-active');

                // Only allow dropping within the same group (e.g. same album_id for images, or same parent_id for albums)
                if (draggedRow !== this && draggedRow.getAttribute('sortable-group-id') === this.getAttribute('sortable-group-id')) {
                    // Determine insert position based on mouse position relative to target
                    const rect = this.getBoundingClientRect();
                    const next = (e.clientY - rect.top) / (rect.bottom - rect.top) > .5;
                    this.parentNode.insertBefore(draggedRow, next ? this.nextSibling : this);
                    
                    // Trigger AJAX save
                    saveOrder();
                }
                return false;
            });

            row.addEventListener('dragend', function() {
                this.classList.remove('table-info');
                rows.forEach(r => r.classList.remove('table-active'));
                draggedRow = null;
            });
        }
    });

    function saveOrder() {
        const rows = tbody.querySelectorAll('tr');
        const cids = [];
        const orders = [];
        
        let currentOrder = 1;
        
        // We might have multiple groups mixed in the list if it's the album list without category filtering,
        // but typically Joomla lists are ordered by group first. For simplicity, we just submit the new visible order.
        rows.forEach(row => {
            const id = row.getAttribute('item-id');
            if (id) {
                cids.push(id);
                orders.push(currentOrder++);
                
                // Update the hidden input if it exists
                const input = row.querySelector('.text-area-order');
                if (input) {
                    input.value = currentOrder - 1;
                }
            }
        });

        if (cids.length === 0) return;

        // Determine view to know which controller to call
        const urlParams = new URLSearchParams(window.location.search);
        let view = urlParams.get('view') || 'albums';
        let task = view === 'images' ? 'images.saveOrderAjax' : 'albums.saveOrderAjax';

        // Prepare data
        const data = new URLSearchParams();
        data.append('task', task);
        cids.forEach(cid => data.append('cid[]', cid));
        orders.forEach(order => data.append('order[]', order));
        
        // Add CSRF token
        const tokenInput = document.querySelector('input[name="'+Joomla.getOptions('csrf.token')+'"]');
        if (tokenInput) {
            data.append(tokenInput.name, '1');
        } else {
            // fallback
            const token = Joomla.getOptions('csrf.token');
            if (token) data.append(token, '1');
        }

        // Send AJAX
        Joomla.request({
            url: 'index.php?option=com_wowgallery&tmpl=component',
            method: 'POST',
            data: data.toString(),
            onSuccess: function(response) {
                Joomla.renderMessages({'success': [Joomla.Text._('JLIB_APPLICATION_SUCCESS_ORDERING_SAVED')]});
            },
            onError: function(xhr) {
                Joomla.renderMessages({'error': [Joomla.Text._('JLIB_APPLICATION_ERROR_ORDERING_FAILED')]});
            }
        });
    }
});
