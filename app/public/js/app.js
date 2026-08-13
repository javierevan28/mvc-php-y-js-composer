import FormView from './views/FormView.js';
import FormController from './controllers/FormController.js';
import ConfirmModal from './components/ConfirmModal.js';

document.addEventListener('DOMContentLoaded', () => {

    // Solo hay .user-form en create.php y edit.php
    const formElement = document.querySelector('.user-form');

    if (formElement) {
        const view = new FormView(formElement);
        new FormController(view);
    }

    // Modal de confirmación para eliminar (solo existe en index.php)
    const modal = new ConfirmModal();

    document.querySelectorAll('.btn-delete').forEach(link => {
        link.addEventListener('click', (event) => {
            event.preventDefault();

            modal.open(() => {
                // Si el usuario confirma, ahí sí navegamos al link de eliminar
                window.location.href = link.href;
            });
        });
    });
});