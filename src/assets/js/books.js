const editForm = document.querySelector('[data-book-edit-form]');

if (editForm) {
    const requiredTextFields = editForm.querySelectorAll('input[required][type="text"]');

    requiredTextFields.forEach((field) => {
        field.addEventListener('input', () => {
            field.setCustomValidity('');
        });
    });

    editForm.addEventListener('submit', (event) => {
        requiredTextFields.forEach((field) => {
            field.setCustomValidity(field.value.trim() ? '' : 'This field is required.');
        });

        if (!editForm.checkValidity()) {
            event.preventDefault();
            editForm.reportValidity();
        }
    });
}

document.querySelectorAll('[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});
