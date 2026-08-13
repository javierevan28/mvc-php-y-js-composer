import User from '../models/User.js';

export default class FormController {
    constructor(view) {
        this.view = view;

        // Mapa de validaciones por campo (escalable, igual que en tu otro proyecto)
        this.validators = {
            name: (value) =>
                value.trim() ? '' : 'Nombre requerido',

            email: (value) => {
                const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return regex.test(value) ? '' : 'Correo inválido';
            },

            age: (value) => {
                const age = Number(value);
                if (!value) return 'Edad requerida';
                if (!Number.isInteger(age) || age < 1 || age > 120) {
                    return 'La edad debe ser entre 1 y 120';
                }
                return '';
            }
        };

        this.init();
    }

    init() {
        this.view.bindRealTimeValidation(this.validateField.bind(this));
        this.view.bindSubmit(this.handleSubmit.bind(this));
    }

    validateField(input) {
        const validator = this.validators[input.name];

        if (!validator) return;

        const errorMessage = validator(input.value);

        if (errorMessage) {
            this.view.showFieldError(input, errorMessage);
        } else {
            this.view.clearFieldError(input);
        }
    }

    handleSubmit() {
        const data = this.view.getFormData();
        const user = new User(data.name, data.email, data.age);

        let hasErrors = false;

        this.view.inputs.forEach(input => {
            this.validateField(input);
            if (input.classList.contains('error')) {
                hasErrors = true;
            }
        });

        if (hasErrors || !user.isValid()) {
            this.view.showMessage('Corrige los errores antes de enviar', 'error');
            return;
        }

        // Todo válido: se deja pasar la petición real hacia PHP (create/edit)
        this.view.submitToServer();
    }
}