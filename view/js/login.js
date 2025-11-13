$(document).ready(function () {
    $('#btnLogin').on('click', function () {
        let success = function (result) {
            json = result;
            if (json.access) {
                window.location.href = "main/index"
            } else {
                $('#msg').html(json.msg);
            }
        }
        let dados = {
            user: $('#inputEmail').val(),
            pass: $('#inputPassword').val()
        }
        CallAPI("user/login", dados, success, null);
    });
});