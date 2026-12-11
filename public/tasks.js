document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm('Hapus tugas ini secara permanen?')) {
            event.preventDefault();
        }
    });
});
