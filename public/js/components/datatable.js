/**
 * DataTable Component
 * جدول بيانات احترافي مع بحث وفلترة وترتيب
 * Professional data table with search, filter, and sorting
 */

class DataTable {
    constructor(containerIdOrConfig, config) {
        // Support both old and new calling conventions
        if (typeof containerIdOrConfig === 'string') {
            // Old format: new DataTable('containerId', { config })
            this.containerId = containerIdOrConfig;
            Object.assign(this, config);
        } else {
            // New format: new DataTable({ containerId: 'id', ... })
            Object.assign(this, containerIdOrConfig);
        }

        this.columns = this.columns || [];
        this.data = this.data || [];
        this.actions = this.actions || [];
        this.pagination = this.pagination !== false;
        this.pageSize = this.pageSize || 10;
        this.searchable = this.searchable !== false;
        this.currentPage = 1;
        this.sortColumn = null;
        this.sortDirection = 'asc';
        this.searchTerm = '';
        this.currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';

        this.init();
    }

    init() {
        const container = document.getElementById(this.containerId);
        if (!container) {
            console.error(`Container ${this.containerId} not found`);
            return;
        }

        this.render();
    }

    render() {
        const container = document.getElementById(this.containerId);
        const filteredData = this.getFilteredData();
        const paginatedData = this.getPaginatedData(filteredData);

        let html = '<div class="datatable-wrapper">';

        // Search bar
        if (this.searchable) {
            html += this.renderSearchBar();
        }

        // Table
        html += '<div class="table-responsive">';
        html += '<table class="data-table">';
        html += this.renderHeader();
        html += this.renderBody(paginatedData);
        html += '</table>';
        html += '</div>';

        // Pagination
        if (this.pagination) {
            html += this.renderPagination(filteredData.length);
        }

        html += '</div>';

        container.innerHTML = html;
        this.attachEventListeners();
    }

    renderSearchBar() {
        const placeholder = this.currentLang === 'ar' ? 'بحث...' : 'Search...';
        return `
            <div class="datatable-search">
                <input 
                    type="text" 
                    class="search-input" 
                    placeholder="${placeholder}"
                    value="${this.searchTerm}"
                >
                <span class="search-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg></span>
            </div>
        `;
    }

    renderHeader() {
        let html = '<thead><tr>';

        this.columns.forEach(col => {
            // Use label (already translated) or fallback to headerAr/headerEn for backward compatibility
            const header = col.label || (this.currentLang === 'ar' ? col.headerAr : col.headerEn) || col.key;
            const sortable = col.sortable !== false;
            const sortClass = this.sortColumn === col.key ? `sorted-${this.sortDirection}` : '';

            html += `
                <th class="${sortable ? 'sortable' : ''} ${sortClass}" data-key="${col.key}">
                    ${header}
                    ${sortable ? '<span class="sort-icon">⇅</span>' : ''}
                </th>
            `;
        });

        if (this.actions.length > 0) {
            const actionsText = this.currentLang === 'ar' ? 'الإجراءات' : 'Actions';
            html += `<th class="actions-column">${actionsText}</th>`;
        }

        html += '</tr></thead>';
        return html;
    }

    renderBody(data) {
        let html = '<tbody>';

        if (data.length === 0) {
            const noDataText = this.currentLang === 'ar' ? 'لا توجد بيانات' : 'No data available';
            html += `<tr><td colspan="${this.columns.length + (this.actions.length > 0 ? 1 : 0)}" class="no-data">${noDataText}</td></tr>`;
        } else {
            data.forEach((row, index) => {
                html += '<tr>';

                this.columns.forEach(col => {
                    html += `<td>${row[col.key] || '-'}</td>`;
                });

                if (this.actions.length > 0) {
                    html += '<td class="actions-cell">';
                    html += this.renderActions(row, index);
                    html += '</td>';
                }

                html += '</tr>';
            });
        }

        html += '</tbody>';
        return html;
    }

    renderActions(row, index) {
        let html = '<div class="action-buttons">';

        this.actions.forEach(action => {
            const icons = {
                'edit': 'Edit',
                'delete': 'Delete',
                'view': 'View'
            };

            const labels = {
                'edit': this.currentLang === 'ar' ? 'تعديل' : 'Edit',
                'delete': this.currentLang === 'ar' ? 'حذف' : 'Delete',
                'view': this.currentLang === 'ar' ? 'عرض' : 'View'
            };

            html += `
                <button 
                    class="action-btn action-${action}" 
                    data-action="${action}" 
                    data-index="${index}"
                    title="${labels[action]}"
                >
                    ${icons[action] || action}
                </button>
            `;
        });

        html += '</div>';
        return html;
    }

    renderPagination(totalItems) {
        const totalPages = Math.ceil(totalItems / this.pageSize);

        if (totalPages <= 1) return '';

        let html = '<div class="datatable-pagination">';

        // Previous button
        html += `
            <button 
                class="page-btn" 
                data-page="${this.currentPage - 1}"
                ${this.currentPage === 1 ? 'disabled' : ''}
            >
                ${this.currentLang === 'ar' ? '←' : '←'}
            </button>
        `;

        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || (i >= this.currentPage - 1 && i <= this.currentPage + 1)) {
                html += `
                    <button 
                        class="page-btn ${i === this.currentPage ? 'active' : ''}" 
                        data-page="${i}"
                    >
                        ${i}
                    </button>
                `;
            } else if (i === this.currentPage - 2 || i === this.currentPage + 2) {
                html += '<span class="page-dots">...</span>';
            }
        }

        // Next button
        html += `
            <button 
                class="page-btn" 
                data-page="${this.currentPage + 1}"
                ${this.currentPage === totalPages ? 'disabled' : ''}
            >
                ${this.currentLang === 'ar' ? '→' : '→'}
            </button>
        `;

        html += '</div>';
        return html;
    }

    attachEventListeners() {
        const container = document.getElementById(this.containerId);

        // Search
        const searchInput = container.querySelector('.search-input');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                this.searchTerm = e.target.value;
                this.currentPage = 1;
                this.render();
            });
        }

        // Sort
        const sortableHeaders = container.querySelectorAll('th.sortable');
        sortableHeaders.forEach(th => {
            th.addEventListener('click', () => {
                const key = th.dataset.key;
                if (this.sortColumn === key) {
                    this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    this.sortColumn = key;
                    this.sortDirection = 'asc';
                }
                this.render();
            });
        });

        // Pagination
        const pageButtons = container.querySelectorAll('.page-btn');
        pageButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const page = parseInt(btn.dataset.page);
                if (page >= 1 && page <= Math.ceil(this.getFilteredData().length / this.pageSize)) {
                    this.currentPage = page;
                    this.render();
                }
            });
        });

        // Actions
        const actionButtons = container.querySelectorAll('.action-btn');
        actionButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const action = btn.dataset.action;
                const index = parseInt(btn.dataset.index);
                const row = this.getPaginatedData(this.getFilteredData())[index];
                this.handleAction(action, row);
            });
        });
    }

    getFilteredData() {
        if (!this.searchTerm) return this.data;

        const term = this.searchTerm.toLowerCase();
        return this.data.filter(row => {
            return this.columns.some(col => {
                const value = row[col.key];
                return value && value.toString().toLowerCase().includes(term);
            });
        });
    }

    getPaginatedData(data) {
        if (!this.pagination) return data;

        // Sort data
        let sortedData = [...data];
        if (this.sortColumn) {
            sortedData.sort((a, b) => {
                const aVal = a[this.sortColumn];
                const bVal = b[this.sortColumn];

                if (aVal < bVal) return this.sortDirection === 'asc' ? -1 : 1;
                if (aVal > bVal) return this.sortDirection === 'asc' ? 1 : -1;
                return 0;
            });
        }

        const start = (this.currentPage - 1) * this.pageSize;
        const end = start + this.pageSize;
        return sortedData.slice(start, end);
    }

    handleAction(action, row) {
        // Emit custom event
        const event = new CustomEvent('datatable-action', {
            detail: { action, row }
        });
        document.dispatchEvent(event);
    }

    updateData(newData) {
        this.data = newData;
        this.currentPage = 1;
        this.render();
    }

    refresh() {
        this.render();
    }
}

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = DataTable;
}
