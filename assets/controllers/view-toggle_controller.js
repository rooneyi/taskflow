import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['view'];
    static classes = ['activeTab', 'inactiveTab'];

    switch(event) {
        const viewName = event.currentTarget.dataset.view;

        this.viewTargets.forEach(view => {
            view.classList.toggle('hidden', view.dataset.name !== viewName);
        });

        // Update button styles
        this.element.querySelectorAll('[data-view]').forEach(btn => {
            const isActive = btn.dataset.view === viewName;
            btn.classList.toggle('bg-white', isActive);
            btn.classList.toggle('shadow-sm', isActive);
            btn.classList.toggle('text-slate-900', isActive);
            btn.classList.toggle('text-slate-500', !isActive);
        });
    }
}
