document.addEventListener('DOMContentLoaded', function () {
    var ticketsList = document.getElementById('project-tickets-list');
    var ticketsMessage = document.getElementById('project-tickets-message');
    var csrfTokenTag = document.querySelector('meta[name="csrf-token"]');

    if (!ticketsList || !csrfTokenTag) {
        return;
    }

    function setMessage(text, isError) {
        if (!ticketsMessage) {
            return;
        }

        ticketsMessage.textContent = text;
        ticketsMessage.hidden = !text;
        ticketsMessage.style.color = isError ? '#e13636' : '';
    }

    function buildJoinUrl(ticketId) {
        var template = ticketsList.dataset.apiJoinUrlTemplate;

        if (!template) {
            return '/api/tickets/' + ticketId + '/join';
        }

        return template.replace('__TICKET_ID__', ticketId);
    }

    function buildRemoveUrl(ticketId) {
        var template = ticketsList.dataset.apiRemoveUrlTemplate;

        if (!template) {
            return '/api/tickets/' + ticketId + '/remove-from-project';
        }

        return template.replace('__TICKET_ID__', ticketId);
    }

    function replaceWithViewLink(joinLink, ticketId) {
        var actionsCell = joinLink.closest('td');

        if (!actionsCell) {
            return;
        }

        var viewLink = document.createElement('a');
        viewLink.href = '/tickets/' + ticketId;
        viewLink.textContent = 'Voir';
        viewLink.className = 'ui-link';

        actionsCell.innerHTML = '';
        actionsCell.appendChild(viewLink);
    }

    ticketsList.addEventListener('click', async function (event) {
        var joinLink = event.target.closest('[data-join-ticket="true"]');
        var removeButton = event.target.closest('[data-remove-from-project="true"]');

        if (removeButton) {
            var removeTicketId = removeButton.dataset.ticketId;
            var row = removeButton.closest('tr');
            var usersCount = row ? Number(row.dataset.usersCount || '0') : 0;

            event.preventDefault();

            if (!removeTicketId || !row) {
                alert('Ticket introuvable.');
                return;
            }

            if (usersCount > 0) {
                alert('Erreur lors de la suppression car il y a au moins un collaborateur associé à ce ticket.');
                return;
            }

            removeButton.disabled = true;
            setMessage('', false);

            try {
                var removeResponse = await fetch(buildRemoveUrl(removeTicketId), {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfTokenTag.content,
                    },
                });

                var removeData = await removeResponse.json();

                if (!removeResponse.ok) {
                    throw new Error(removeData.message || 'Erreur lors de la suppression du ticket du projet.');
                }

                row.remove();
                setMessage(removeData.message || 'Ticket supprime du projet avec succes.', false);
            } catch (error) {
                removeButton.disabled = false;
                alert(error.message || 'Impossible de supprimer ce ticket du projet.');
            }

            return;
        }

        if (!joinLink) {
            return;
        }

        event.preventDefault();

        var ticketId = joinLink.dataset.ticketId;

        if (!ticketId) {
            setMessage('Ticket introuvable.', true);
            return;
        }

        joinLink.style.pointerEvents = 'none';
        joinLink.textContent = 'Rejoindre...';
        setMessage('', false);

        try {
            var response = await fetch(buildJoinUrl(ticketId), {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfTokenTag.content,
                },
            });

            var data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Erreur lors de l association au ticket.');
            }

            replaceWithViewLink(joinLink, ticketId);
            setMessage(data.message || 'Ticket rejoint avec succes.', false);
        } catch (error) {
            joinLink.style.pointerEvents = '';
            joinLink.textContent = 'Rejoindre';
            setMessage(error.message || 'Impossible de contacter l API.', true);
        }
    });
});
