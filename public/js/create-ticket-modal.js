document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('create-ticket-modal');
    var form = document.getElementById('create-ticket-form');
    var closeButton = document.getElementById('close-ticket-modal');
    var message = document.getElementById('create-ticket-message');
    var titleInput = document.getElementById('ticket-title');
    var descriptionInput = document.getElementById('ticket-description');
    var projectInput = document.getElementById('ticket-project');
    var priorityInput = document.getElementById('ticket-priority');
    var facturableInput = document.getElementById('ticket-facturable');
    var csrfTokenTag = document.querySelector('meta[name="csrf-token"]');
    var ticketsTableBody = document.getElementById('tickets-table-body');

    if (!modal || !form || !closeButton || !message || !titleInput || !descriptionInput || !projectInput || !priorityInput || !facturableInput || !csrfTokenTag || !ticketsTableBody) {
        return;
    }

    closeButton.addEventListener('click', function () {
        modal.close();
        form.reset();
        message.hidden = true;
        message.textContent = '';
    });

    function bindDeleteHandler(deleteForm) { //delete ticket js bind le delete aux ticket déjà la au chargement de la page du coup faut bind une fonciton delete
        deleteForm.addEventListener('submit', async function (event) {
            event.preventDefault();

            var idInput = deleteForm.querySelector('input[name="ticket-id"]');
            var id = idInput ? idInput.value : null;

            try {
                var response = await fetch(deleteForm.dataset.apiDeleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfTokenTag.content,
                    },
                });

                if (!response.ok) {
                    throw new Error('Erreur lors de la suppression du ticket.');
                }

                var row = deleteForm.closest('tr');

                if (id && row) {
                    row.remove();
                }
            } catch (error) {
                alert('Impossible de supprimer le ticket avec l API.');
            }
        });
    }

    function escapeHtml(value) { // on evite l'injection html
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function addRow(ticket, projectTitle) {
        var row = document.createElement('tr');
        var facturable = Boolean(Number(ticket.facturable));
        var deleteUrl = '/api/tickets/' + ticket.id;

        row.dataset.ticketId = ticket.id;
        row.innerHTML = [
            '<td><a href="/tickets/' + ticket.id + '"><strong>' + escapeHtml(ticket.title.trim()) + '</strong></a></td>',
            '<td><span class="ticket-badge ' + escapeHtml(ticket.status) + '">' + escapeHtml(ticket.status) + '</span></td>',
            '<td><span class="ticket-priority ' + escapeHtml(ticket.priority) + '">' + escapeHtml(ticket.priority) + '</span></td>',
            '<td><span class="ticket-tag-type ' + (facturable ? 'facturable' : 'included') + '">' + (facturable ? 'Facturable' : 'Inclus') + '</span></td>',
            '<td><span class="ticket-time-spent">' + escapeHtml(projectTitle) + '</span></td>',
            '<td><form method="POST" data-api-delete-url="' + deleteUrl + '"><input type="hidden" name="ticket-id" value="' + ticket.id + '"><button type="submit" class="ticket-btn-delete">Supprimer</button></form></td>',
        ].join('');

        ticketsTableBody.appendChild(row);

        var deleteForm = row.querySelector('form[data-api-delete-url]');

        if (deleteForm) {
            bindDeleteHandler(deleteForm);
        }
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        message.hidden = true;
        message.textContent = '';

        try {
            var response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfTokenTag.content,
                },
                body: JSON.stringify({
                    title: titleInput.value,
                    description: descriptionInput.value,
                    project_id: projectInput.value,
                    priority: priorityInput.value,
                    facturable: facturableInput.value,
                }),
            });

            var data = await response.json();

            if (!response.ok) {
                message.textContent = data.message || 'Erreur lors de la creation du ticket.';
                message.hidden = false;
                return;
            }

            var projectTitle = projectInput.options[projectInput.selectedIndex] ? projectInput.options[projectInput.selectedIndex].text : '';

            addRow(data.ticket, projectTitle);
            form.reset();
            modal.close();
            //window.location.reload();
        } catch (error) {
            message.textContent = 'Impossible de contacter l API.';
            message.hidden = false;
        }
    });
});
