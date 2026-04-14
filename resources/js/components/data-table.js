// public/js/components/data-table.js

class DataTableManager {
    constructor(tableId = 'dataTable') {
        this.tableId = tableId;
        this.searchInput = document.getElementById('searchInput');
        this.tableRows = document.querySelectorAll(`#${tableId} tbody tr`);
        this.searchTimeout = null;
        
        this.init();
    }
    
    init() {
        this.setupSearch();
        this.setupDeleteConfirmation();
        this.setupKeyboardShortcuts();
        this.setupDropdownClose();
    }
    
    setupSearch() {
        if (!this.searchInput) return;
        
        // Live search dengan delay
        this.searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase().trim();
            
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.filterRows(searchTerm);
            }, 300);
        });
        
        // Submit on Enter
        this.searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('searchForm').submit();
            }
        });
    }
    
    filterRows(searchTerm) {
        this.tableRows.forEach(row => {
            const searchData = row.getAttribute('data-search') || '';
            row.style.display = (!searchTerm || searchData.includes(searchTerm)) ? '' : 'none';
        });
    }
    
    setupDeleteConfirmation() {
        const deleteForms = document.querySelectorAll('form[data-delete-item]');
        
        deleteForms.forEach(form => {
            form.addEventListener('submit', (e) => {
                const itemName = form.getAttribute('data-item-name') || 'ini';
                
                if (!confirm(`Hapus ${itemName}?`)) {
                    e.preventDefault();
                    return false;
                }
                
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    const originalHTML = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    submitBtn.disabled = true;
                    
                    setTimeout(() => {
                        if (submitBtn.disabled) {
                            submitBtn.innerHTML = originalHTML;
                            submitBtn.disabled = false;
                        }
                    }, 3000);
                }
            });
        });
    }
    
    setupKeyboardShortcuts() {
        document.addEventListener('keydown', (e) => {
            // Ctrl+K atau Cmd+K untuk focus search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k' && this.searchInput) {
                e.preventDefault();
                this.searchInput.focus();
            }
            
            // Esc untuk reset search
            if (e.key === 'Escape' && this.searchInput && this.searchInput.value) {
                const resetLink = document.querySelector('[data-reset-search]');
                if (resetLink) {
                    window.location.href = resetLink.href;
                }
            }
        });
    }
    
    setupDropdownClose() {
        document.addEventListener('click', (e) => {
            if (!e.target.closest('[data-dropdown]')) {
                document.querySelectorAll('[data-dropdown]').forEach(el => {
                    if (el.__x) {
                        el.__x.$data.open = false;
                    }
                });
            }
        });
    }
    
    static resetSearch(resetUrl) {
        window.location.href = resetUrl;
    }
}

// Auto initialize ketika DOM siap
document.addEventListener('DOMContentLoaded', () => {
    window.dataTable = new DataTableManager('dataTable');
});