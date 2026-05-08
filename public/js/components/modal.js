/**
 * Modal Component
 * نوافذ منبثقة للإضافة والتعديل والحذف
 * Modal windows for add, edit, and delete operations
 */

class Modal {
    constructor(config) {
        this.title = config.title || '';
        this.titleAr = config.titleAr || this.title;
        this.titleEn = config.titleEn || this.title;
        this.content = config.content || ''; // Direct HTML content
        this.fields = config.fields || [];
        this.onSubmit = config.onSubmit || (() => { });
        this.onConfirm = config.onConfirm || (() => { }); // Support onConfirm too
        this.onCancel = config.onCancel || (() => { });
        this.submitText = config.submitText;
        this.confirmText = config.confirmText; // Support confirmText
        this.cancelText = config.cancelText;
        this.showCancel = config.showCancel !== false; // Default true
        this.size = config.size || 'medium'; // small, medium, large
        this.type = config.type || 'primary'; // primary, danger, warning
        this.currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        this.modalId = 'modal-' + Date.now();
        this.data = config.data || {};
    }

    show() {
        this.render();
        this.attachEventListeners();

        // Show modal with animation
        setTimeout(() => {
            const modal = document.getElementById(this.modalId);
            if (modal) {
                modal.classList.add('show');
            }
        }, 10);
    }

    hide() {
        const modal = document.getElementById(this.modalId);
        if (modal) {
            modal.classList.remove('show');
            setTimeout(() => {
                modal.remove();
            }, 300);
        }
    }

    render() {
        const title = this.currentLang === 'ar' ? this.titleAr : this.titleEn;
        const submitText = this.submitText || this.confirmText || (this.currentLang === 'ar' ? 'حفظ' : 'Save');
        const cancelText = this.cancelText || (this.currentLang === 'ar' ? 'إلغاء' : 'Cancel');

        // Use direct content if provided, otherwise render fields
        const bodyContent = this.content || `
            <form class="modal-form" id="${this.modalId}-form">
                ${this.renderFields()}
            </form>
        `;

        const cancelButton = this.showCancel
            ? `<button type="button" class="btn btn-secondary modal-cancel">${cancelText}</button>`
            : '';

        const modalHTML = `
            <div class="modal-overlay" id="${this.modalId}">
                <div class="modal-container modal-${this.size}">
                    <div class="modal-header">
                        <h3 class="modal-title">${title}</h3>
                        <button class="modal-close" type="button">&times;</button>
                    </div>
                    <div class="modal-body">
                        ${bodyContent}
                    </div>
                    <div class="modal-footer">
                        ${cancelButton}
                        <button type="button" class="btn btn-${this.type} modal-submit">${submitText}</button>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }

    renderFields() {
        let html = '';

        this.fields.forEach(field => {
            const label = this.currentLang === 'ar' ? field.labelAr : field.labelEn;
            const placeholder = field.placeholderAr && this.currentLang === 'ar'
                ? field.placeholderAr
                : field.placeholderEn || '';
            const required = field.required ? 'required' : '';
            const value = this.data[field.name] || '';

            html += '<div class="form-group">';
            html += `<label for="${field.name}">${label}${field.required ? ' <span class="required">*</span>' : ''}</label>`;

            switch (field.type) {
                case 'text':
                case 'email':
                case 'number':
                case 'date':
                case 'password':
                    html += `
                        <input 
                            type="${field.type}" 
                            id="${field.name}" 
                            name="${field.name}" 
                            class="form-control" 
                            placeholder="${placeholder}"
                            value="${value}"
                            ${required}
                        >
                    `;
                    break;

                case 'textarea':
                    const rows = field.rows || 4;
                    html += `
                        <textarea 
                            id="${field.name}" 
                            name="${field.name}" 
                            class="form-control" 
                            rows="${rows}"
                            placeholder="${placeholder}"
                            ${required}
                        >${value}</textarea>
                    `;
                    break;

                case 'select':
                    html += `<select id="${field.name}" name="${field.name}" class="form-control" ${required}>`;
                    html += `<option value="">${this.currentLang === 'ar' ? 'اختر...' : 'Select...'}</option>`;

                    if (field.options) {
                        field.options.forEach(option => {
                            const optionValue = typeof option === 'object' ? option.value : option;
                            const optionLabel = typeof option === 'object'
                                ? (this.currentLang === 'ar' ? option.labelAr : option.labelEn)
                                : option;
                            const selected = value === optionValue ? 'selected' : '';
                            html += `<option value="${optionValue}" ${selected}>${optionLabel}</option>`;
                        });
                    }

                    html += '</select>';
                    break;

                case 'radio':
                    if (field.options) {
                        field.options.forEach(option => {
                            const optionValue = option.value;
                            const optionLabel = this.currentLang === 'ar' ? option.labelAr : option.labelEn;
                            const checked = value === optionValue ? 'checked' : '';
                            html += `
                                <div class="form-check">
                                    <input 
                                        type="radio" 
                                        id="${field.name}-${optionValue}" 
                                        name="${field.name}" 
                                        value="${optionValue}"
                                        class="form-check-input"
                                        ${checked}
                                        ${required}
                                    >
                                    <label for="${field.name}-${optionValue}" class="form-check-label">
                                        ${optionLabel}
                                    </label>
                                </div>
                            `;
                        });
                    }
                    break;

                case 'checkbox':
                    const checked = value ? 'checked' : '';
                    html += `
                        <div class="form-check">
                            <input 
                                type="checkbox" 
                                id="${field.name}" 
                                name="${field.name}" 
                                class="form-check-input"
                                ${checked}
                            >
                            <label for="${field.name}" class="form-check-label">
                                ${placeholder}
                            </label>
                        </div>
                    `;
                    break;

                case 'file':
                    html += `
                        <input 
                            type="file" 
                            id="${field.name}" 
                            name="${field.name}" 
                            class="form-control" 
                            accept="${field.accept || '*'}"
                            ${required}
                        >
                    `;
                    break;
            }

            html += '</div>';
        });

        return html;
    }

    attachEventListeners() {
        const modal = document.getElementById(this.modalId);
        if (!modal) return;

        // Close button
        const closeBtn = modal.querySelector('.modal-close');
        closeBtn.addEventListener('click', () => {
            this.onCancel();
            this.hide();
        });

        // Cancel button (if exists)
        const cancelBtn = modal.querySelector('.modal-cancel');
        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => {
                this.onCancel();
                this.hide();
            });
        }

        // Click outside to close
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                this.onCancel();
                this.hide();
            }
        });

        // Submit button
        const submitBtn = modal.querySelector('.modal-submit');
        submitBtn.addEventListener('click', (e) => {
            e.preventDefault();

            // If using onConfirm (for content-based modals)
            if (this.onConfirm && this.content) {
                const shouldClose = this.onConfirm();
                if (shouldClose !== false) {
                    this.hide();
                }
                return;
            }

            // If using onSubmit (for fields-based modals)
            const form = modal.querySelector('.modal-form');
            if (form) {
                const formData = new FormData(form);
                const data = {};

                for (let [key, value] of formData.entries()) {
                    data[key] = value;
                }

                // Handle checkboxes
                this.fields.forEach(field => {
                    if (field.type === 'checkbox') {
                        data[field.name] = form.querySelector(`[name="${field.name}"]`).checked;
                    }
                });

                this.onSubmit(data);
                this.hide();
            }
        });

        // Form submit (if form exists)
        const form = modal.querySelector('.modal-form');
        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                submitBtn.click();
            });
        }

        // ESC key to close
        const escHandler = (e) => {
            if (e.key === 'Escape') {
                this.onCancel();
                this.hide();
                document.removeEventListener('keydown', escHandler);
            }
        };
        document.addEventListener('keydown', escHandler);
    }
}

/**
 * Confirmation Modal
 * نافذة تأكيد للحذف أو الإجراءات الحساسة
 */
class ConfirmModal {
    constructor(config) {
        this.title = config.title;
        this.titleAr = config.titleAr || this.title;
        this.titleEn = config.titleEn || this.title;
        this.message = config.message;
        this.messageAr = config.messageAr || this.message;
        this.messageEn = config.messageEn || this.message;
        this.onConfirm = config.onConfirm || (() => { });
        this.onCancel = config.onCancel || (() => { });
        this.confirmText = config.confirmText;
        this.cancelText = config.cancelText;
        this.type = config.type || 'danger'; // danger, warning, info
        this.currentLang = document.body.classList.contains('rtl') ? 'ar' : 'en';
        this.modalId = 'confirm-modal-' + Date.now();
    }

    show() {
        const title = this.currentLang === 'ar' ? this.titleAr : this.titleEn;
        const message = this.currentLang === 'ar' ? this.messageAr : this.messageEn;
        const confirmText = this.confirmText || (this.currentLang === 'ar' ? 'تأكيد' : 'Confirm');
        const cancelText = this.cancelText || (this.currentLang === 'ar' ? 'إلغاء' : 'Cancel');

        const modalHTML = `
            <div class="modal-overlay" id="${this.modalId}">
                <div class="modal-container modal-small">
                    <div class="modal-header">
                        <h3 class="modal-title">${title}</h3>
                        <button class="modal-close" type="button">&times;</button>
                    </div>
                    <div class="modal-body">
                        <p class="confirm-message">${message}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary modal-cancel">${cancelText}</button>
                        <button type="button" class="btn btn-${this.type} modal-confirm">${confirmText}</button>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHTML);

        setTimeout(() => {
            const modal = document.getElementById(this.modalId);
            if (modal) {
                modal.classList.add('show');
                this.attachEventListeners();
            }
        }, 10);
    }

    hide() {
        const modal = document.getElementById(this.modalId);
        if (modal) {
            modal.classList.remove('show');
            setTimeout(() => {
                modal.remove();
            }, 300);
        }
    }

    attachEventListeners() {
        const modal = document.getElementById(this.modalId);
        if (!modal) return;

        const closeBtn = modal.querySelector('.modal-close');
        const cancelBtn = modal.querySelector('.modal-cancel');
        const confirmBtn = modal.querySelector('.modal-confirm');

        closeBtn.addEventListener('click', () => {
            this.onCancel();
            this.hide();
        });

        cancelBtn.addEventListener('click', () => {
            this.onCancel();
            this.hide();
        });

        confirmBtn.addEventListener('click', () => {
            this.onConfirm();
            this.hide();
        });

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                this.onCancel();
                this.hide();
            }
        });
    }
}

// Export
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { Modal, ConfirmModal };
}
