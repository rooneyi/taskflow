import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['dropdown', 'button', 'assigneeDisplay'];
    static values = {
        taskId: Number,
        assignUrl: String,
        unassignUrl: String,
    };

    connect() {
        // Close dropdown when clicking outside
        this.boundCloseDropdown = this.closeDropdown.bind(this);
        document.addEventListener('click', this.boundCloseDropdown);
    }

    disconnect() {
        document.removeEventListener('click', this.boundCloseDropdown);
    }

    toggleDropdown(event) {
        event.stopPropagation();
        this.dropdownTarget.classList.toggle('hidden');
    }

    closeDropdown(event) {
        if (!this.element.contains(event.target)) {
            this.dropdownTarget.classList.add('hidden');
        }
    }

    async assignMember(event) {
        event.preventDefault();
        const userId = event.currentTarget.dataset.userId;
        const userEmail = event.currentTarget.dataset.userEmail;
        const userInitials = event.currentTarget.dataset.userInitials;

        const url = this.assignUrlValue.replace('USER_ID_PLACEHOLDER', userId);

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            const data = await response.json();

            if (data.status === 'success') {
                // Update UI
                this.updateAssigneeDisplay(userInitials, userEmail);
                this.dropdownTarget.classList.add('hidden');

                // Show success message (optional)
                this.showNotification('Task assigned successfully', 'success');
            } else {
                this.showNotification(data.message || 'Failed to assign task', 'error');
            }
        } catch (error) {
            console.error('Error assigning task:', error);
            this.showNotification('An error occurred', 'error');
        }
    }

    async unassignMember(event) {
        event.preventDefault();

        try {
            const response = await fetch(this.unassignUrlValue, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            const data = await response.json();

            if (data.status === 'success') {
                // Update UI
                this.updateAssigneeDisplay(null, null);
                this.dropdownTarget.classList.add('hidden');

                // Show success message (optional)
                this.showNotification('Task unassigned successfully', 'success');
            } else {
                this.showNotification(data.message || 'Failed to unassign task', 'error');
            }
        } catch (error) {
            console.error('Error unassigning task:', error);
            this.showNotification('An error occurred', 'error');
        }
    }

    updateAssigneeDisplay(initials, email) {
        if (this.hasAssigneeDisplayTarget) {
            if (initials) {
                this.assigneeDisplayTarget.innerHTML = `
                    <div class="h-5 w-5 rounded-full bg-indigo-100 border border-indigo-200 flex items-center justify-center text-[9px] font-bold text-indigo-700">
                        ${initials}
                    </div>
                    <span class="text-[10px] font-medium text-slate-500">Assigned</span>
                `;
                this.assigneeDisplayTarget.classList.remove('hidden');
            } else {
                this.assigneeDisplayTarget.innerHTML = '';
                this.assigneeDisplayTarget.classList.add('hidden');
            }
        }
    }

    showNotification(message, type) {
        // Simple notification - you can enhance this
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 px-4 py-3 rounded-lg shadow-lg z-50 ${type === 'success' ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white'
            }`;
        notification.textContent = message;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
}
