import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    format() {
        const mask = this.element.dataset.mask;

        if (mask === 'uf') {
            this.element.value = this.element.value.replace(/[^a-zA-Z]/g, '').toUpperCase().slice(0, 2);
            return;
        }

        let value = this.element.value.replace(/\D/g, '');

        if (mask === 'cpf') {
            value = value.slice(0, 11)
                .replace(/(\d{3})(\d)/, '$1.$2')
                .replace(/(\d{3})(\d)/, '$1.$2')
                .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        } else if (mask === 'cep') {
            value = value.slice(0, 8).replace(/(\d{5})(\d)/, '$1-$2');
        } else if (mask === 'telefone') {
            value = value.slice(0, 11)
                .replace(/^(\d{2})(\d)/, '($1) $2')
                .replace(/(\d)(\d{4})$/, '$1-$2');
        }

        this.element.value = value;
    }
}