<?php

// Configuración exclusiva de PHPSESSID. Los valores iniciales conservan
// el comportamiento del laboratorio con la configuración estándar de PHP.
$sessionCookie = [
  'samesite' => 'None', // '', Lax, Strict o None. Vacío omite el atributo.
  'secure' => true,
  'httponly' => false,
];

if (!in_array($sessionCookie['samesite'], ['', 'Lax', 'Strict', 'None'], true)) {
  throw new LogicException('SameSite debe ser Lax, Strict, None o una cadena vacía.');
}

// Para usar None, activa Secure y accede al laboratorio mediante HTTPS.
if ($sessionCookie['samesite'] === 'None' && !$sessionCookie['secure']) {
  throw new LogicException('SameSite=None requiere Secure y acceso mediante HTTPS.');
}

session_set_cookie_params($sessionCookie);
session_start();
