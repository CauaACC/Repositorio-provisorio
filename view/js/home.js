$(document).ready(function () {
    $('#btnLogout').on('click', function () {
        let success = function (result) {
            window.location.href = "/"
        }
        let dados = {};
        CallAPI("user/logout", dados, success, null);
    });
});