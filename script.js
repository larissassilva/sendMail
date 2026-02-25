function enviarEmail() {
    const email = document.getElementById('email').value.trim();
    const mensagem = document.getElementById('mensagem').value.trim();
    const btn = document.getElementById('btnEnviar');
    const alertBox = document.getElementById('alertBox');

    // Limpar alerta anterior
    alertBox.className = 'alert';
    alertBox.textContent = '';

    // Validações
    if (!email) {
        mostrarAlerta('error', 'Por favor, informe o email do destinatário.');
        return;
    }

    if (!validarEmail(email)) {
        mostrarAlerta('error', 'Por favor, informe um email válido.');
        return;
    }

    if (!mensagem) {
        mostrarAlerta('error', 'Por favor, digite uma mensagem.');
        return;
    }

    // Desabilitar botão e mostrar loading
    btn.classList.add('loading');
    btn.disabled = true;

    // Enviar via fetch para a rota PHP
    fetch('send.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            email: email,
            mensagem: mensagem
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            mostrarAlerta('success', data.message);
            // Limpar campos
            document.getElementById('email').value = '';
            document.getElementById('mensagem').value = '';
        } else {
            mostrarAlerta('error', data.message);
        }
    })
    .catch(error => {
        mostrarAlerta('error', 'Erro de conexão. Tente novamente.');
        console.error('Erro:', error);
    })
    .finally(() => {
        btn.classList.remove('loading');
        btn.disabled = false;
    });
}

function validarEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

function mostrarAlerta(tipo, mensagem) {
    const alertBox = document.getElementById('alertBox');
    alertBox.className = 'alert ' + tipo;
    alertBox.textContent = mensagem;
}
