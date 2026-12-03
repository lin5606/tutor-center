document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.auto-hide-alert').forEach((el) => {
        setTimeout(() => {
            if (window.bootstrap) {
                bootstrap.Alert.getOrCreateInstance(el).close();
            }
        }, 4000);
    });

    document.querySelectorAll('.img-upload-input').forEach((input) => {
        input.addEventListener('change', (e) => {
            const file = e.target.files[0];
            const preview = document.querySelector(input.dataset.preview);
            if (file && preview) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    preview.src = ev.target.result;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        });
    });

    document.querySelectorAll('.check-all-module').forEach((master) => {
        master.addEventListener('change', () => {
            const moduleName = master.dataset.module;
            document.querySelectorAll(`.perm-item-${moduleName}`).forEach((cb) => {
                cb.checked = master.checked;
            });
        });
    });
});