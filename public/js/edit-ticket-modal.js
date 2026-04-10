document.addEventListener('DOMContentLoaded', function () {
    var editModal = document.getElementById('edit-ticket-modal');
    var openEditModalButton = document.getElementById('open-edit-ticket-modal');
    var closeEditModalButton = document.getElementById('close-edit-ticket-modal');
    var editForm = document.getElementById('edit-ticket-form');
    var editMessage = document.getElementById('edit-ticket-message');
    var titleDisplay = document.getElementById('ticket-title-display');
    var statusDisplay = document.getElementById('ticket-status-display');
    var priorityDisplay = document.getElementById('ticket-priority-display');
    var descriptionDisplay = document.getElementById('ticket-description-display');
    var facturableDisplay = document.getElementById('ticket-facturable-display');
    var csrfTokenTag = document.querySelector('meta[name="csrf-token"]');

    if (!editModal || !openEditModalButton || !closeEditModalButton || !editForm || !editMessage || !titleDisplay || !statusDisplay || !priorityDisplay || !descriptionDisplay || !facturableDisplay || !csrfTokenTag) {
        return;
    }

    openEditModalButton.addEventListener('click', function () {
        editModal.showModal();
    });

    closeEditModalButton.addEventListener('click', function () {
        editModal.close();
    });

    editForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        editMessage.hidden = true;
        editMessage.textContent = '';

        var formData = new FormData(editForm);

        try {
            var response = await fetch(editForm.dataset.apiUpdateUrl, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfTokenTag.content,
                },
                body: JSON.stringify({
                    title: formData.get('title'),
                    description: formData.get('description'),
                    priority: formData.get('priority'),
                    status: formData.get('status'),
                    facturable: formData.get('facturable'),
                }),
            });

            var data = await response.json();

            if (!response.ok) {
                editMessage.textContent = data.message || 'Erreur lors de la modification du ticket.';
                editMessage.hidden = false;
                return;
            }

            titleDisplay.textContent = data.ticket.title;
            statusDisplay.textContent = data.ticket.status;
            priorityDisplay.textContent = data.ticket.priority;
            descriptionDisplay.textContent = data.ticket.description;
            facturableDisplay.textContent = Number(data.ticket.facturable) ? 'Oui' : 'Non';

            editModal.close();
        } catch (error) {
            editMessage.textContent = 'Impossible de contacter l API.';
            editMessage.hidden = false;
        }
    });
});
