// Vista: se encarga solo de leer/mostrar cosas en el DOM, nada de lógica de validación aquí
export default class FormView {
    constructor(formElement) {
        this.form = formElement;

        // Todo por clase, nunca por id ni por selector de etiqueta suelto
        this.inputs = this.form.querySelectorAll('.form-input');
        this.messageContainer = this.form.querySelector('.form-message');
    }

    getFormData() {
        const formData = new FormData(this.form);
        return Object.fromEntries(formData.entries());
    }

    showFieldError(input, message) {
        input.classList.add('error');

        // El <span class="field-error"> siempre está justo después del input en el HTML
        const errorSpan = input.nextElementSibling;
        if (errorSpan) {
            errorSpan.textContent = message;
        }
    }

    clearFieldError(input) {
        input.classList.remove('error');

        const errorSpan = input.nextElementSibling;
        if (errorSpan) {
            errorSpan.textContent = '';
        }
    }

    showMessage(message, type) {
        if (!this.messageContainer) return;
        this.messageContainer.textContent = message;
        this.messageContainer.className = `form-message ${type}`;
    }

    /* ==========================
       EVENTOS UX
    ========================== */

    bindRealTimeValidation(callback) {
        this.inputs.forEach(input => {

            // Mientras escribe
            input.addEventListener('input', () => {
                callback(input);
            });

            // Al salir del campo
            input.addEventListener('blur', () => {
                callback(input);
            });

            // Al volver a entrar, limpia el error visual
            input.addEventListener('focus', () => {
                this.clearFieldError(input);
            });
        });
    }

    bindSubmit(handler) {
        this.form.addEventListener('submit', (e) => {
            e.preventDefault();
            handler();
        });
    }

    // Envía el formulario de verdad hacia el backend PHP (una vez validado)
    submitToServer() {
        this.form.submit();
    }
}