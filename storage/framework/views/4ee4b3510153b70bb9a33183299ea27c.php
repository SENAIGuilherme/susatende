<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Captura de Imagem - SUS Atende</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #333;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            padding: 1rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            color: #4a5568;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .header p {
            color: #718096;
            font-size: 0.9rem;
        }

        .container {
            flex: 1;
            padding: 2rem 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            max-width: 500px;
            margin: 0 auto;
            width: 100%;
        }

        .upload-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            text-align: center;
        }

        .upload-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #4a5568;
        }

        .form-group input[type="text"] {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }

        .file-input-container {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-input-button {
            display: block;
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .file-input-button:hover {
            transform: translateY(-2px);
        }

        .camera-button {
            display: block;
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 1rem;
            transition: transform 0.2s ease;
        }

        .camera-button:hover {
            transform: translateY(-2px);
        }

        .upload-button {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            opacity: 0.5;
            pointer-events: none;
        }

        .upload-button.enabled {
            opacity: 1;
            pointer-events: auto;
        }

        .upload-button:hover.enabled {
            transform: translateY(-2px);
        }

        .preview-container {
            margin: 1rem 0;
            text-align: center;
        }

        .preview-image {
            max-width: 100%;
            max-height: 200px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .success-message {
            background: #f0fff4;
            border: 2px solid #68d391;
            color: #22543d;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            display: none;
        }

        .error-message {
            background: #fed7d7;
            border: 2px solid #fc8181;
            color: #742a2a;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            display: none;
        }

        .loading {
            display: none;
            text-align: center;
            padding: 1rem;
        }

        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .footer {
            background: rgba(255, 255, 255, 0.95);
            padding: 1rem;
            text-align: center;
            color: #718096;
            font-size: 0.8rem;
        }

        @media (max-width: 480px) {
            .container {
                padding: 1rem 0.5rem;
            }
            
            .upload-card {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📷 Captura de Imagem</h1>
        <p>Tire uma foto ou selecione uma imagem da galeria</p>
    </div>

    <div class="container">
        <div class="upload-card">
            <div class="upload-icon">
                📸
            </div>

            <div class="success-message" id="successMessage"></div>
            <div class="error-message" id="errorMessage"></div>
            <div class="loading" id="loading">
                <div class="spinner"></div>
                <p>Enviando imagem...</p>
            </div>

            <form id="uploadForm">
                <div class="form-group">
                    <label for="titulo">Título da Imagem:</label>
                    <input type="text" id="titulo" name="titulo" placeholder="Ex: Exame de sangue, Receita médica..." required>
                </div>

                <button type="button" class="camera-button" id="cameraButton">
                    📷 Tirar Foto
                </button>

                <div class="file-input-container">
                    <input type="file" id="imagemFile" name="imagem" accept="image/*" class="file-input">
                    <button type="button" class="file-input-button">
                        🖼️ Selecionar da Galeria
                    </button>
                </div>

                <div class="preview-container" id="previewContainer" style="display: none;">
                    <img id="previewImage" class="preview-image" alt="Preview">
                </div>

                <button type="submit" class="upload-button" id="uploadButton">
                    ⬆️ Enviar Imagem
                </button>
            </form>
        </div>
    </div>

    <div class="footer">
        <p>SUS Atende - Sistema de Anexos de Imagens</p>
    </div>

    <script>
        const token = '<?php echo e($token); ?>';
        const uploadForm = document.getElementById('uploadForm');
        const imagemFile = document.getElementById('imagemFile');
        const previewContainer = document.getElementById('previewContainer');
        const previewImage = document.getElementById('previewImage');
        const uploadButton = document.getElementById('uploadButton');
        const cameraButton = document.getElementById('cameraButton');
        const successMessage = document.getElementById('successMessage');
        const errorMessage = document.getElementById('errorMessage');
        const loading = document.getElementById('loading');

        // Configurar CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Função para mostrar mensagens
        function showMessage(type, message) {
            hideMessages();
            if (type === 'success') {
                successMessage.textContent = message;
                successMessage.style.display = 'block';
            } else {
                errorMessage.textContent = message;
                errorMessage.style.display = 'block';
            }
        }

        function hideMessages() {
            successMessage.style.display = 'none';
            errorMessage.style.display = 'none';
        }

        // Função para ativar câmera
        cameraButton.addEventListener('click', function() {
            imagemFile.setAttribute('capture', 'environment');
            imagemFile.click();
        });

        // Função para selecionar da galeria
        const fileInputButton = document.querySelector('.file-input-button');
        fileInputButton.addEventListener('click', function() {
            imagemFile.removeAttribute('capture');
            imagemFile.click();
        });

        // Preview da imagem selecionada
        imagemFile.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validar tipo de arquivo
                if (!file.type.match('image.*')) {
                    showMessage('error', 'Por favor, selecione apenas arquivos de imagem.');
                    return;
                }

                // Limitador de tamanho removido conforme solicitado

                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.style.display = 'block';
                    uploadButton.classList.add('enabled');
                };
                reader.readAsDataURL(file);
                hideMessages();
            }
        });

        // Envio do formulário
        uploadForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const titulo = document.getElementById('titulo').value.trim();
            const file = imagemFile.files[0];

            if (!titulo) {
                showMessage('error', 'Por favor, digite um título para a imagem.');
                return;
            }

            if (!file) {
                showMessage('error', 'Por favor, selecione uma imagem.');
                return;
            }

            // Mostrar loading
            loading.style.display = 'block';
            uploadButton.style.display = 'none';
            hideMessages();

            // Preparar FormData
            const formData = new FormData();
            formData.append('imagem', file);
            formData.append('titulo', titulo);
            formData.append('_token', csrfToken);

            // Enviar via AJAX
            fetch(`/mobile/upload-imagem/${token}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => response.json())
            .then(data => {
                loading.style.display = 'none';
                uploadButton.style.display = 'block';

                if (data.success) {
                    showMessage('success', data.message + ' A imagem foi anexada ao formulário de pré-consulta.');
                    
                    // Limpar formulário
                    uploadForm.reset();
                    previewContainer.style.display = 'none';
                    uploadButton.classList.remove('enabled');
                    
                    // Redirecionar após 3 segundos
                    setTimeout(() => {
                        window.close();
                    }, 3000);
                } else {
                    showMessage('error', data.message || 'Erro ao enviar imagem.');
                }
            })
            .catch(error => {
                loading.style.display = 'none';
                uploadButton.style.display = 'block';
                showMessage('error', 'Erro de conexão. Tente novamente.');
                console.error('Erro:', error);
            });
        });

        // Verificar se é um dispositivo móvel
        function isMobile() {
            return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        }

        // Ajustar interface para mobile
        if (isMobile()) {
            cameraButton.style.display = 'block';
        }
    </script>
</body>
</html><?php /**PATH C:\projetos\susatende\resources\views/mobile/captura-imagem.blade.php ENDPATH**/ ?>