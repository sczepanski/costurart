export const mascaraSlug = (valor) =>
    valor
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');

export const mascaraCepOuTexto = (evento, alvo, campo) => {
    const bruto = evento.target.value;
    let resultado = bruto;

    if (/^[\d\s-]*$/.test(bruto)) {
        const digitos = bruto.replace(/\D/g, '').slice(0, 8);
        resultado = digitos.length > 5
            ? `${digitos.slice(0, 5)}-${digitos.slice(5)}`
            : digitos;
    }

    alvo[campo] = resultado;
    evento.target.value = resultado;
};
