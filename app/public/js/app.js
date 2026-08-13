import FormView from './views/FormView.js';
import FormController from './controllers/FormController.js';

document.addEventListener('DOMContentLoaded', () => {

    // Solo hay .user-form en create.php y edit.php; en index.php no existe, y está bien
    const formElement = document.querySelector('.user-form');

    if (formElement) {
        const view = new FormView(formElement);
        new FormController(view);
    }

    // Confirmación de borrado (reemplaza el onclick inline que tenía la vista index)
    document.querySelectorAll('.btn-delete').forEach(link => {
        link.addEventListener('click', (event) => {
            const confirmed = confirm('¿Eliminar este usuario?');
            if (!confirmed) {
                event.preventDefault();
            }
        });
    });
});