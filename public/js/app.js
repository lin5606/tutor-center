document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-auto-dismiss]').forEach((alert) => {
        window.setTimeout(() => {
            alert.classList.remove('show');
            window.setTimeout(() => alert.remove(), 150);
        }, 4000);
    });

    document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
        input.addEventListener('change', () => {
            const preview = document.querySelector(input.dataset.previewTarget);
            const file = input.files && input.files[0];

            if (!(preview instanceof HTMLImageElement) || !file) {
                return;
            }

            if (preview.dataset.objectUrl) {
                URL.revokeObjectURL(preview.dataset.objectUrl);
            }

            const objectUrl = URL.createObjectURL(file);
            preview.dataset.objectUrl = objectUrl;
            preview.src = objectUrl;
            preview.hidden = false;
        });
    });

    document.querySelectorAll('[data-select-all]').forEach((selectAll) => {
        selectAll.addEventListener('change', () => {
            const group = selectAll.dataset.selectAll;
            document.querySelectorAll('[data-permission-group]').forEach((permission) => {
                if (permission.dataset.permissionGroup === group) {
                    permission.checked = selectAll.checked;
                }
            });
        });
    });
});