// Modelo del lado del cliente: valida los datos antes de enviarlos al backend
export default class User {
    constructor(name, email, age) {
        this.name = name.trim();
        this.email = email.trim();
        this.age = Number(age);
    }

    // Valida formato de correo con una expresión regular simple
    isValidEmail() {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(this.email);
    }

    // Edad debe ser un número entre 1 y 120 (igual que el backend en PHP)
    isValidAge() {
        return Number.isInteger(this.age) && this.age >= 1 && this.age <= 120;
    }

    isValid() {
        return (
            this.name !== '' &&
            this.isValidEmail() &&
            this.isValidAge()
        );
    }
}