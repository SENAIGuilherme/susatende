// Gerador de tom de teste para alto-falantes
function generateTestTone(frequency = 440, duration = 2, sampleRate = 44100) {
    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    const buffer = audioContext.createBuffer(1, duration * sampleRate, sampleRate);
    const data = buffer.getChannelData(0);
    
    for (let i = 0; i < data.length; i++) {
        const t = i / sampleRate;
        // Gerar um tom senoidal com fade in/out
        let amplitude = Math.sin(2 * Math.PI * frequency * t);
        
        // Fade in nos primeiros 0.1 segundos
        if (t < 0.1) {
            amplitude *= t / 0.1;
        }
        // Fade out nos últimos 0.1 segundos
        if (t > duration - 0.1) {
            amplitude *= (duration - t) / 0.1;
        }
        
        data[i] = amplitude * 0.3; // Volume moderado
    }
    
    return buffer;
}

// Função para criar e reproduzir tom de teste
function createTestAudio(deviceId = null) {
    return new Promise((resolve, reject) => {
        try {
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const buffer = generateTestTone(440, 3); // Tom de 440Hz por 3 segundos
            
            const source = audioContext.createBufferSource();
            source.buffer = buffer;
            
            // Conectar ao destino de áudio
            const destination = audioContext.destination;
            source.connect(destination);
            
            // Configurar eventos
            source.onended = () => {
                audioContext.close();
                resolve();
            };
            
            // Iniciar reprodução
            source.start(0);
            
            // Retornar controles
            resolve({
                stop: () => {
                    source.stop();
                    audioContext.close();
                },
                context: audioContext,
                source: source
            });
            
        } catch (error) {
            reject(error);
        }
    });
}

// Exportar para uso global
window.TestAudio = {
    generateTestTone,
    createTestAudio
};