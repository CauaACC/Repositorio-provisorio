function CallAPI(API, dados, sucesso, erro) {
    let headers = {
        'app-token': 'e73c6a96ffe1ac3156d304dc51aaa545'
    };
    $.ajax({
        url: API,
        type: 'POST',
        headers: headers,
        data: dados,
        success: sucesso,
        error: erro
    });
}