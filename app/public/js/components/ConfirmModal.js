// Módulo genérico de modal de confirmación, reemplaza al confirm() nativo del navegador
export default class ConfirmModal {
    constructor() {
        this.overlay = document.querySelector('.modal-overlay');
        this.confirmBtn = this.overlay?.querySelector('.modal-confirm');
        this.cancelBtn = this.overlay?.querySelector('.modal-cancel');
        this.onConfirmCallback = null;

        this.cancelBtn?.addEventListener('click', () => this.close());

        // Cerrar si se hace clic fuera de la caja (en el fondo oscuro)
        this.overlay?.addEventListener('click', (event) => {
            if (event.target === this.overlay) {
                this.close();
            }
        });

        this.confirmBtn?.addEventListener('click', () => {
            if (this.onConfirmCallback) {
                this.onConfirmCallback();
            }
            this.close();
        });
    }

    // Abre el modal y guarda qué hacer si el usuario confirma
    open(onConfirm) {
        this.onConfirmCallback = onConfirm;
        this.overlay?.classList.add('is-open');
    }

    close() {
        this.overlay?.classList.remove('is-open');
        this.onConfirmCallback = null;
    }
}