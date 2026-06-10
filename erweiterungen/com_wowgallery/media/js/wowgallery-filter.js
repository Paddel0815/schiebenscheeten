document.addEventListener('DOMContentLoaded', () => {
    const galleries = document.querySelectorAll('.wowgallery');

    galleries.forEach(gallery => {
        // Find filter container
        const filterContainer = gallery.querySelector('.wg-filter-bar-container');
        if (!filterContainer) return;

        // Collect all tags from items
        const items = gallery.querySelectorAll('.wowgallery-item');
        const tagsMap = new Map(); // tag -> count

        items.forEach(item => {
            const tagsAttr = item.getAttribute('data-tags');
            if (tagsAttr) {
                const tags = tagsAttr.split(',').map(t => t.trim()).filter(t => t);
                tags.forEach(t => {
                    tagsMap.set(t, (tagsMap.get(t) || 0) + 1);
                });
            }
        });

        // If no tags, do nothing
        if (tagsMap.size === 0) return;

        // Build filter UI
        const filterBar = document.createElement('div');
        filterBar.className = 'wg-filter-bar';
        
        // "All" button
        const btnAll = document.createElement('button');
        btnAll.className = 'wg-filter-btn wg-filter-active';
        btnAll.setAttribute('data-filter', '*');
        btnAll.textContent = 'Alle';
        filterBar.appendChild(btnAll);

        // Tag buttons
        Array.from(tagsMap.keys()).sort().forEach(tag => {
            const btn = document.createElement('button');
            btn.className = 'wg-filter-btn';
            btn.setAttribute('data-filter', tag);
            btn.textContent = tag;
            filterBar.appendChild(btn);
        });

        filterContainer.appendChild(filterBar);

        // Add styles if not present
        if (!document.getElementById('wg-filter-styles')) {
            const style = document.createElement('style');
            style.id = 'wg-filter-styles';
            style.textContent = `
                .wg-filter-bar {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 10px;
                    justify-content: center;
                    margin-bottom: 20px;
                }
                .wg-filter-btn {
                    padding: 6px 16px;
                    border: 1px solid var(--wg-primary-color, #007bff);
                    background: transparent;
                    color: var(--wg-primary-color, #007bff);
                    border-radius: 20px;
                    cursor: pointer;
                    transition: all 0.3s ease;
                }
                .wg-filter-btn:hover, .wg-filter-btn.wg-filter-active {
                    background: var(--wg-primary-color, #007bff);
                    color: #fff;
                }
                .wowgallery-item {
                    transition: opacity 0.3s ease, transform 0.3s ease;
                }
                .wg-hidden {
                    display: none !important;
                }
            `;
            document.head.appendChild(style);
        }

        // Filter logic
        const buttons = filterBar.querySelectorAll('.wg-filter-btn');
        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                // Update active class
                buttons.forEach(b => b.classList.remove('wg-filter-active'));
                btn.classList.add('wg-filter-active');

                const filterValue = btn.getAttribute('data-filter');

                items.forEach(item => {
                    if (filterValue === '*') {
                        item.classList.remove('wg-hidden');
                        // Reset wowgallery-hidden if it was loaded
                        if (item.hasAttribute('data-wowgallery-hidden-original')) {
                            item.style.display = item.getAttribute('data-wowgallery-hidden-original');
                        } else if (!item.hasAttribute('data-wowgallery-hidden')) {
                            item.style.display = '';
                        }
                    } else {
                        const itemTags = (item.getAttribute('data-tags') || '').split(',').map(t => t.trim());
                        if (itemTags.includes(filterValue)) {
                            item.classList.remove('wg-hidden');
                            item.style.display = '';
                        } else {
                            item.classList.add('wg-hidden');
                        }
                    }
                });

                // If using justified/masonry layouts, we might need to trigger a layout refresh
                // But CSS Grid/Flex handles hidden items automatically.
                // Masonry usually uses wowgallery.js which listens to resize.
                window.dispatchEvent(new Event('resize'));
            });
        });
    });
});
