import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = {
        max: Number,
        decimais: Boolean,
    };

    connect() {
        this.limitar();
    }

    limitar() {
        const campo = this.element;
        const original = campo.value;

        if ('' === original) {
            return;
        }

        let valor = this.decimaisValue
            ? original.replace(/[^\d.]/g, '')
            : original.replace(/\D/g, '');

        if (this.decimaisValue) {
            const partes = valor.split('.');
            valor = partes.shift();

            if (partes.length > 0) {
                valor += '.' + partes.join('').slice(0, 2);
            }
        }

        if (valor !== original) {
            campo.value = valor;
        }

        if ('' === valor || '.' === valor) {
            return;
        }

        if (this.hasMaxValue && Number(valor) > this.maxValue) {
            campo.value = String(this.maxValue);
        }
    }
}
