document.addEventListener('DOMContentLoaded', function () {
    var deleteForms = document.querySelectorAll('form[data-api-delete-url]');
    var csrfTokenTag = document.querySelector('meta[name="csrf-token"]');

    if (!deleteForms.length || !csrfTokenTag) {
        return;
    }

    function removeRow(ticketId) {
        const row = document.querySelector('[data-ticket-id="' + ticketId + '"]')
        if (row) {
            row.remove();
        }
    }
    deleteForms.forEach(function (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            var idInput = form.querySelector('input[name="ticket-id"]');
            var id = idInput ? idInput.value : null;
            var redirectUrl = form.dataset.redirectUrl;
            try {
                var response = await fetch(form.dataset.apiDeleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfTokenTag.content,
                    },
                });

                if (!response.ok) {
                    throw new Error('Erreur lors de la suppression du ticket.');
                }

                if (redirectUrl) {
                    window.location.href = redirectUrl;
                    return;
                }

                if (id) {
                    removeRow(id);
                }
            } catch (error) {
                alert('Impossible de supprimer le ticket avec l API.');
            }
        });
    });
});
