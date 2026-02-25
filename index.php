<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar Email</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <div class="icon-mail">✉️</div>
        <h1>Enviar Email</h1>
        <p class="subtitle">Preencha os campos abaixo para enviar sua mensagem</p>

        <div class="form-group">
            <label for="email">Email do destinatário</label>
            <input type="email" id="email" placeholder="exemplo@email.com" required>
        </div>

        <div class="form-group">
            <label for="mensagem">Mensagem</label>
            <textarea id="mensagem" placeholder="Digite sua mensagem aqui..."></textarea>
        </div>

        <button class="btn-send" id="btnEnviar" onclick="enviarEmail()">
            <span class="btn-text">Enviar Mensagem</span>
            <span class="spinner"></span>
        </button>

        <div class="alert" id="alertBox"></div>
    </div>

    <script src="script.js"></script>
</body>
</html>
