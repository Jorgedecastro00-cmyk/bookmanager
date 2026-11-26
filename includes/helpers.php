<?php
/**
 * Funciones auxiliares de presentación y seguridad.
 */

/** Escapa texto para imprimirlo en HTML (evita XSS). */
function e(mixed $valor): string
{
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Redirige y termina la ejecución. */
function redirigir(string $url): void
{
    header("Location: $url");
    exit;
}

/** Guarda un mensaje para mostrarlo en la siguiente página. */
function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

/** Obtiene y elimina el mensaje flash. */
function obtenerFlash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/** Token CSRF para formularios POST. */
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfCampo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function csrfValido(): bool
{
    return isset($_POST['csrf']) && hash_equals(csrfToken(), (string)$_POST['csrf']);
}

/** Valor anterior de un campo (para re-poblar formularios). */
function old(array $datos, string $campo): string
{
    return e($datos[$campo] ?? '');
}

/** Formatea dinero. */
function dinero(mixed $valor): string
{
    return $valor === null || $valor === '' ? '—' : '$' . number_format((float)$valor, 2);
}
