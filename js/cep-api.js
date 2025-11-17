function buscarCEP() {
    var cep = document.getElementById('cep').value;

    if (cep.length === 8) { 
        var xhr = new XMLHttpRequest();
        var url = 'https://viacep.com.br/ws/' + cep + '/json/';

        xhr.open('GET', url, true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);

                if (!response.erro) {
                    document.getElementById('cidade').value = response.localidade;
                    document.getElementById('logradouro').value = response.logradouro;
                    document.getElementById('bairro').value = response.bairro;
                    document.getElementById('uf').value = response.uf;
                    document.getElementById('complemento').value = response.complemento;
                } else {
                    alert('CEP não encontrado.');
                }
            }
        };
        xhr.send();
    }
}
