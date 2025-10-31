<?php
// File: routes/channels.php
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('ruta.{ruta_id}', function ($user, $ruta_id) {
    // Puedes agregar lógica para permitir solo usuarios autenticados
    return true;
});