//blade affiche tous
//quand on appuie sur le filtre on fetch les ids des ticket qu'on doit garder
//le js compare les ids qu'on doit garder et les ids des tickets affiché pour les afficher ou les enlever de l'affichage 


document.addEventListener('DOMContentLoaded', function () {
    var facturableFilterSelect = document.getElementById('facturableFilter');
    var statusFilterSelect = document.getElementById('statusFilter');
    var priorityFilterSelect = document.getElementById('priorityFilter');
    var resetFiltersButton = document.getElementById('resetFiltersBtn');
    var ticketsTableBody = document.getElementById('tickets-table-body');
    var facturableFilterMode = 'all';
    var statusFilterMode = 'all';
    var priorityFilterMode = 'all';

    if (!facturableFilterSelect || !statusFilterSelect || !priorityFilterSelect || !resetFiltersButton || !ticketsTableBody) {
        return;
    }

    function getRows() {
        return ticketsTableBody.querySelectorAll('tr');
    }

    async function getFilteredTicketIds() {
        var params = new URLSearchParams();

        if (facturableFilterMode === 'facturable') {
            params.set('facturable', '1');
        } else if (facturableFilterMode === 'included') {
            params.set('facturable', '0');
        }

        if (statusFilterMode !== 'all') {
            params.set('status', statusFilterMode);
        }

        if (priorityFilterMode !== 'all') {
            params.set('priority', priorityFilterMode);
        }

        var fetchUrl = ticketsTableBody.dataset.fetchUrl;
        var queryString = params.toString();

        if (queryString) {
            fetchUrl += '?' + queryString;
        }

        var response = await fetch(fetchUrl, {
            headers: {
                Accept: 'application/json',
            },
        });

        if (!response.ok) {
            throw new Error('Erreur lors du filtre.');
        }

        var data = await response.json();
        var tickets = data.tickets || [];

        return tickets.map(function (ticket) {
            return String(ticket.id);
        });
    }

    async function applyActiveFilters() {
        var rows = getRows();
        var visibleTicketIds = [];

        if (facturableFilterMode !== 'all' || statusFilterMode !== 'all' || priorityFilterMode !== 'all') {
            visibleTicketIds = await getFilteredTicketIds();
        }

        rows.forEach(function (row) {
            var ticketId = row.dataset.ticketId;
            var shouldDisplayRow = true;

            if ((facturableFilterMode !== 'all' || statusFilterMode !== 'all' || priorityFilterMode !== 'all') && !visibleTicketIds.includes(ticketId)) {
                shouldDisplayRow = false;
            }

            row.style.display = shouldDisplayRow ? '' : 'none';
        });
    }

    facturableFilterSelect.addEventListener('change', async function () {
        var previousFacturableFilterMode = facturableFilterMode;
        facturableFilterMode = facturableFilterSelect.value;

        try {
            await applyActiveFilters();
        } catch (error) {
            facturableFilterMode = previousFacturableFilterMode;
            facturableFilterSelect.value = previousFacturableFilterMode;
        }
    });

    statusFilterSelect.addEventListener('change', async function () {
        var previousStatusFilterMode = statusFilterMode;
        statusFilterMode = statusFilterSelect.value;

        try {
            await applyActiveFilters();
        } catch (error) {
            statusFilterMode = previousStatusFilterMode;
            statusFilterSelect.value = previousStatusFilterMode;
        }
    });

    priorityFilterSelect.addEventListener('change', async function () {
        var previousPriorityFilterMode = priorityFilterMode;
        priorityFilterMode = priorityFilterSelect.value;

        try {
            await applyActiveFilters();
        } catch (error) {
            priorityFilterMode = previousPriorityFilterMode;
            priorityFilterSelect.value = previousPriorityFilterMode;
        }
    });

    resetFiltersButton.addEventListener('click', async function () {
        facturableFilterMode = 'all';
        statusFilterMode = 'all';
        priorityFilterMode = 'all';

        facturableFilterSelect.value = 'all';
        statusFilterSelect.value = 'all';
        priorityFilterSelect.value = 'all';

        await applyActiveFilters();
    });
});
