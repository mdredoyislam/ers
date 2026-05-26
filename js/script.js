document.addEventListener('DOMContentLoaded', () => {
    // Modal Logic
    const openModalButtons = document.querySelectorAll('[data-modal-target]');
    const closeModalButtons = document.querySelectorAll('[data-close-button]');
    const overlay = document.getElementById('modal-overlay');

    openModalButtons.forEach(button => {
        button.addEventListener('click', () => {
            const modal = document.querySelector(button.dataset.modalTarget);
            openModal(modal);
        });
    });

    closeModalButtons.forEach(button => {
        button.addEventListener('click', () => {
            const modal = button.closest('.modal-overlay');
            closeModal(modal);
        });
    });

    if (overlay) {
        overlay.addEventListener('click', e => {
            if (e.target === overlay) {
                closeModal(overlay);
            }
        });
    }

    function openModal(modal) {
        if (modal == null) return;
        modal.classList.add('active');
    }

    function closeModal(modal) {
        if (modal == null) return;
        modal.classList.remove('active');
    }

    // Confirm Delete
    const deleteForms = document.querySelectorAll('.delete-form');
    deleteForms.forEach(form => {
        form.addEventListener('submit', (e) => {
            if (!confirm('Are you sure you want to delete this event? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });

    // Populate Edit Modal
    const editButtons = document.querySelectorAll('.btn-edit');
    editButtons.forEach(button => {
        button.addEventListener('click', () => {
            const eventData = JSON.parse(button.dataset.event);
            document.getElementById('edit_event_id').value = eventData.id;
            document.getElementById('edit_title').value = eventData.title;
            document.getElementById('edit_description').value = eventData.description;
            document.getElementById('edit_date').value = eventData.event_date;
            document.getElementById('edit_time').value = eventData.event_time;
            document.getElementById('edit_location').value = eventData.location;
        });
    });
});
