<?php
/**
 * Clase Database
 * Encapsula la conexión a MySQL mediante PDO (patrón Singleton).
 *
 * Las credenciales se leen de config/credenciales.php (NO se sube a GitHub).
 * Si ese archivo no existe se usan los valores locales por defecto (XAMPP).
 */
class Database
{
    private string $host    = 'localhost';
    private string $dbname  = 'dblibreria';
    private string $user    = 'root';
    private string $pass    = '';
    private string $charset = 'utf8mb4';

    private static ?PDO $instancia = null;

    public function __construct()
    {
        $archivo = __DIR__ . '/credenciales.php';
        if (is_file($archivo)) {
            $cred = require $archivo;
            $this->host    = $cred['host']    ?? $this->host;
            $this->dbname  = $cred['dbname']  ?? $this->dbname;
            $this->user    = $cred['user']    ?? $this->user;
            $this->pass    = $cred['pass']    ?? $this->pass;
        }
    }

    /**
     * Devuelve la instancia PDO (la crea una sola vez por petición).
     */
    public function getConnection(): PDO
    {
        if (self::$instancia === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
            try {
                self::$instancia = new PDO($dsn, $this->user, $this->pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                die('<div style="font-family:sans-serif;padding:2rem">'
                    . '<h2>Error de conexión a la base de datos</h2>'
                    . '<p>Revisa las credenciales en <code>config/credenciales.php</code>.</p>'
                    . '</div>');
            }
        }
        return self::$instancia;
    }
}
