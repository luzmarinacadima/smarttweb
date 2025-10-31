import WebSocket from 'ws';

// IMPORTANTE: En la URL debe ir la KEY, NO el APP_ID
const wsUrl = 'ws://192.168.100.7:8080/app/app-key?protocol=7&client=js&version=8.4.0-rc2&flash=false';

console.log('🔗 URL Correcta (usando app-key):', wsUrl);

const ws = new WebSocket(wsUrl);

ws.on('open', function open() {
    console.log('✅ Conectado exitosamente!');
    console.log('⏳ Esperando mensaje de establecimiento de conexión...');
});

ws.on('message', function message(data) {
    console.log('📨 Mensaje recibido:', data.toString());
    
    try {
        const parsed = JSON.parse(data.toString());
        
        if (parsed.event === 'pusher:connection_established') {
            console.log('🎉 ¡CONEXIÓN ESTABLECIDA EXITOSAMENTE!');
            console.log('🆔 Socket ID:', parsed.data.socket_id);
            
            // Intentar suscribirse a un canal
            const subscribeMessage = {
                event: 'pusher:subscribe',
                data: {
                    channel: 'ruta.1'
                }
            };
            
            console.log('📤 Enviando suscripción:', JSON.stringify(subscribeMessage));
            ws.send(JSON.stringify(subscribeMessage));
        } else if (parsed.event === 'pusher_internal:subscription_succeeded') {
            console.log('🎊 ¡SUSCRIPCIÓN EXITOSA AL CANAL ruta.1!');
        } else if (parsed.event === 'pusher:error') {
            console.log('❌ Error del servidor:', parsed.data);
        } else {
            console.log('📨 Otro evento:', parsed.event);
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

// Cerrar después de 15 segundos
setTimeout(() => {
    console.log('⏰ Test completado, cerrando conexión...');
    ws.close();
}, 15000);
