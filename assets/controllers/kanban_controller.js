import { Controller } from '@hotwired/stimulus';
import Sortable from 'sortablejs';

export default class extends Controller {
    static values = {
        updateUrl: String
    };

    connect() {
        this.element.querySelectorAll('[data-kanban-column]').forEach(column => {
            new Sortable(column, {
                group: 'tasks',
                animation: 150,
                ghostClass: 'bg-indigo-50',
                dragClass: 'rotate-2',
                onEnd: (event) => {
                    this.updateTaskStatus(event);
                }
            });
        });
    }

    async updateTaskStatus(event) {
        const taskId = event.item.dataset.taskId;
        const newStatus = event.to.dataset.kanbanColumn;

        // Re-construct the URL replacing placeholders
        const url = this.updateUrlValue
            .replace('ID_PLACEHOLDER', taskId)
            .replace('STATUS_PLACEHOLDER', newStatus);

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                console.error('Failed to update task status');
                // Optional: Revert DOM if failed
            }
        } catch (error) {
            console.error('Error updating task status:', error);
        }
    }
}
