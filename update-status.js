document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.status-toggle').forEach(function (toggle) {

        toggle.addEventListener('change', function () {

            const clientId = this.dataset.id;
            const status = this.checked ? 'Active' : 'Blocked';

            fetch('update-status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'id=' + clientId + '&status=' + status
            })
            .then(response => response.text())
            .then(result => {
                if (result !== 'success') {
                    alert('Failed to update status');
                    toggle.checked = !toggle.checked;
                } else {
                    alert('status updated');
                }
            })
            .catch(() => {
                alert('Network error');
                toggle.checked = !toggle.checked;
            });

        });

    });

});
