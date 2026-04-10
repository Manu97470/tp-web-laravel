document.addEventListener('DOMContentLoaded', function () {
    var openButton = document.getElementById('newProject');
    var modal = document.getElementById('create-project-modal');
    var form = document.getElementById('create-project-form');
    var closeButton = document.getElementById('close-project-modal');
    var message = document.getElementById('create-project-message');
    var titleInput = document.getElementById('project-title');
    var clientInput = document.getElementById('project-client');
    var descriptionInput = document.getElementById('project-description');
    var csrfTokenTag = document.querySelector('meta[name="csrf-token"]');
    var projectsTableBody = document.getElementById('projects-table-body');

    if (!openButton || !modal || !form || !closeButton || !message || !titleInput || !clientInput || !descriptionInput || !csrfTokenTag || !projectsTableBody) {
        return;
    }

    function resetFormState() {
        form.reset();
        message.hidden = true;
        message.textContent = '';
    }

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function addRow(project) {
        var row = document.createElement('tr');

        row.innerHTML = [
            '<td><a class="ui-link" href="' + escapeHtml(project.show_url) + '">' + escapeHtml(project.title.trim()) + '</a></td>',
            '<td>' + escapeHtml(project.client) + '</td>',
            '<td>' + escapeHtml(project.tickets_count) + '</td>',
        ].join('');

        projectsTableBody.appendChild(row);
    }

    openButton.addEventListener('click', function () {
        resetFormState();
        modal.showModal();
    });

    closeButton.addEventListener('click', function () {
        modal.close();
        resetFormState();
    });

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
                    client: clientInput.value,
                    description: descriptionInput.value,
                }),
            });

            var data = await response.json();

            if (!response.ok) {
                message.textContent = data.message || 'Erreur lors de la creation du projet.';
                message.hidden = false;
                return;
            }

            addRow(data.project);
            modal.close();
            resetFormState();
        } catch (error) {
            message.textContent = 'Impossible de contacter l API.';
            message.hidden = false;
        }
    });
});
