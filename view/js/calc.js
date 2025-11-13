function calcular() {
    let v1 = parseFloat($('#v1').val());
    let v2 = parseFloat($('#v2').val());
    let op = $('#op').val();
    let resultado = 0.00;
    if (op == "+") {
        resultado = v1 + v2;
    } else if (op == "-") {
        resultado = v1 - v2;
    } else if (op == "*") {
        resultado = v1 * v2;
    } else if (op == "/") {
        resultado = v1 / v2;
    }
    $('#resultado').html(resultado);
}
