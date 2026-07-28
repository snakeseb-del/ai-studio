function activateDashboardPage(pageName) {
    const pages = document.querySelectorAll('.dashboard-page');
    const tabs = document.querySelectorAll('.dashboard-tab');

    pages.forEach(page => {
        page.classList.toggle('is-active', page.dataset.page === pageName);
    });

    tabs.forEach(tab => {
        tab.classList.toggle('is-active', tab.dataset.page === pageName);
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const storageKey = 'ai_studio_dashboard_widget_preferences';
    const tabs = document.querySelectorAll('.dashboard-tab');
    const pages = document.querySelectorAll('.dashboard-page');
    const toggles = document.querySelectorAll('.widget-toggle');
    const cards = document.querySelectorAll('.dashboard-card.widget[data-widget]');

    function activatePage(pageName) {
        activateDashboardPage(pageName);
        document.querySelectorAll('.dashboard-page').forEach(page => {
            page.style.display = page.dataset.page === pageName ? 'block' : 'none';
        });
    }

    function savePreferences() {
        const preferences = {
            visibility: {},
            order: []
        };
        toggles.forEach(toggle => {
            preferences.visibility[toggle.dataset.widget] = toggle.checked;
        });
        cards.forEach(card => {
            preferences.order.push(card.dataset.widget);
        });
        localStorage.setItem(storageKey, JSON.stringify(preferences));
    }

    function loadPreferences() {
        try {
            return JSON.parse(localStorage.getItem(storageKey) || 'null');
        } catch (error) {
            return null;
        }
    }

    function applyPreferences() {
        const preferences = loadPreferences();
        if (!preferences) {
            return;
        }

        if (preferences.visibility) {
            toggles.forEach(toggle => {
                const visible = Boolean(preferences.visibility[toggle.dataset.widget]);
                toggle.checked = visible;
                const card = document.querySelector('.dashboard-card.widget[data-widget="' + toggle.dataset.widget + '"]');
                if (card) {
                    card.classList.toggle('widget-hidden', !visible);
                }
            });
        }

        if (Array.isArray(preferences.order)) {
            preferences.order.forEach(widgetId => {
                const card = document.querySelector('.dashboard-card.widget[data-widget="' + widgetId + '"]');
                if (card && card.parentElement) {
                    card.parentElement.appendChild(card);
                }
            });
        }
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function (event) {
            event.preventDefault();
            activatePage(this.dataset.page);
        });
    });

    toggles.forEach(toggle => {
        toggle.addEventListener('change', function () {
            const widgetId = this.dataset.widget;
            const card = document.querySelector('.dashboard-card.widget[data-widget="' + widgetId + '"]');
            if (card) {
                card.classList.toggle('widget-hidden', !this.checked);
            }
            savePreferences();
        });
    });

    let draggedCard = null;

    cards.forEach(card => {
        card.setAttribute('draggable', 'true');

        card.addEventListener('dragstart', function (event) {
            draggedCard = this;
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', this.dataset.widget || '');
            this.classList.add('is-dragging');
        });

        card.addEventListener('dragend', function () {
            this.classList.remove('is-dragging');
            draggedCard = null;
            savePreferences();
        });

        card.addEventListener('dragover', function (event) {
            event.preventDefault();
            event.dataTransfer.dropEffect = 'move';
            this.classList.add('drag-over');
        });

        card.addEventListener('dragleave', function () {
            this.classList.remove('drag-over');
        });

        card.addEventListener('drop', function (event) {
            event.preventDefault();
            this.classList.remove('drag-over');
            const sourceWidget = event.dataTransfer.getData('text/plain');
            if (!sourceWidget || sourceWidget === this.dataset.widget) {
                return;
            }
            const sourceCard = document.querySelector('.dashboard-card.widget[data-widget="' + sourceWidget + '"]');
            if (sourceCard && sourceCard.parentElement === this.parentElement) {
                this.parentElement.insertBefore(sourceCard, this.nextSibling);
            }
        });
    });

    applyPreferences();
    activatePage('overview');
});
