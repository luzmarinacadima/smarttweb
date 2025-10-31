import WebSocket from 'ws';

const wsUrl = 'ws://192.168.100.7:8080/app/app-key?protocol=7&client=js&version=8.4.0-rc2&flash=false';

console.log('Conectando a:', wsUrl);

const ws = new WebSocket(wsUrl);

ws.on('open', function open() {
    console.log('✅ Conectado exitosamente!');
    
    // Enviar mensaje de conexión
    const connectionData = JSON.stringify({
        event: 'pusher:connection_established'
    });
    
    console.log('Esperando mensaje de bienvenida...');
});

ws.on('message', function message(data) {
    console.log('📨 Mensaje recibido:', data.toString());
    
    try {
        const parsed = JSON.parse(data.toString());
        
        if (parsed.event === 'pusher:connection_established') {
            console.log('✅ Conexión establecida con socket_id:', parsed.data.socket_id);
            
            // Ahora intentar suscribirse
            const subscribeMessage = {
                event: 'pusher:subscribe',
                data: {
                    channel: 'linea.1'
                }
            };
            
            console.log('📤 Enviando suscripción:', JSON.stringify(subscribeMessage));
            ws.send(JSON.stringify(subscribeMessage));
        } else if (parsed.event === 'pusher_internal:subscription_succeeded') {
            console.log('✅ Suscripción exitosa al canal linea.1');
        } else if (parsed.event === 'pusher:error') {
            console.log('❌ Error del servidor:', parsed.data);
        }
    } catch (e) {
        console.log('📨 Mensaje no-JSON:', data.toString());
    }
});

ws.on('error', function error(err) {
    console.log('❌ Error de WebSocket:', err.message);
});

ws.on('close', function close(code, reason) {
    console.log('🔌 Conexión cerrada. Código:', code, 'Razón:', reason.toString());
});

// Cerrar después de 10 segundos
setTimeout(() => {
    console.log('⏰ Cerrando conexión...');
    ws.close();
}, 10000);
