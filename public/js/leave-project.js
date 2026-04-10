document.addEventListener('DOMContentLoaded', function () {
    var leaveProjectButton = document.getElementById('leave-project-button');
    var csrfTokenTag = document.querySelector('meta[name="csrf-token"]');

    if (!leaveProjectButton || !csrfTokenTag) {
        return;
    }

    leaveProjectButton.addEventListener('click', async function () {
        var confirmed = window.confirm('Etes vous sur de quitter le projet ?');

        if (!confirmed) {
            return;
        }

        leaveProjectButton.disabled = true;

        try {
            var response = await fetch(leaveProjectButton.dataset.leaveProjectUrl, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfTokenTag.content,
                },
            });

            var data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Erreur lors de la sortie du projet.');
            }

            window.location.href = data.redirect_url || leaveProjectButton.dataset.redirectUrl || '/projects';
        } catch (error) {
            leaveProjectButton.disabled = false;
            alert(error.message || 'Impossible de quitter le projet.');
        }
    });
});
