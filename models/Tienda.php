<?php
/**
 * Modelo Tienda
 * Representa la tabla "tiendas" y encapsula todas sus operaciones CRUD.
 * Todas las consultas usan sentencias preparadas (PDO).
 */
class Tienda
{
    private PDO $db;
    private string $tabla = 'tiendas';

    // Propiedades de la entidad (encapsuladas)
    private string $id_tienda        = '';
    private string $nombre_tienda    = '';
    private string $direccion_tienda = '';
    private string $ciudad           = '';
    private string $estado           = '';
    private string $cod_postal       = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /* ===================== Getters ===================== */
    public function getId(): string        { return $this->id_tienda; }
    public function getNombre(): string    { return $this->nombre_tienda; }
    public function getDireccion(): string { return $this->direccion_tienda; }
    public function getCiudad(): string    { return $this->ciudad; }
    public function getEstado(): string    { return $this->estado; }
    public function getCodPostal(): string { return $this->cod_postal; }

    /* ===================== CRUD ===================== */

    /** Lista todas las tiendas. */
    public function getAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} ORDER BY nombre_tienda ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Busca una tienda por su ID. */
    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    /** Inserta una nueva tienda. */
    public function create(array $datos): bool
    {
        $this->asignar($datos);
        $sql = "INSERT INTO {$this->tabla}
                    (id_tienda, nombre_tienda, direccion_tienda, ciudad, estado, cod_postal)
                VALUES (:id, :nombre, :direccion, :ciudad, :estado, :cp)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->parametros());
    }

    /** Actualiza una tienda existente. */
    public function update(string $id, array $datos): bool
    {
        $datos['id_tienda'] = $id;
        $this->asignar($datos);
        $sql = "UPDATE {$this->tabla} SET
                    nombre_tienda    = :nombre,
                    direccion_tienda = :direccion,
                    ciudad           = :ciudad,
                    estado           = :estado,
                    cod_postal       = :cp
                WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->parametros());
    }

    /** Elimina una tienda. */
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->tabla} WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /** Total de registros (para el dashboard). */
    public function contar(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->tabla}");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    /* ===================== Reglas de negocio ===================== */

    /**
     * Valida los datos del formulario.
     * @return array Lista de errores (vacía si todo es correcto).
     */
    public function validar(array $datos, bool $esNuevo = true): array
    {
        $errores = [];
        $id     = trim($datos['id_tienda'] ?? '');
        $nombre = trim($datos['nombre_tienda'] ?? '');
        $estado = trim($datos['estado'] ?? '');
        $cp     = trim($datos['cod_postal'] ?? '');

        if ($esNuevo) {
            if ($id === '') {
                $errores['id_tienda'] = 'El ID de la tienda es obligatorio.';
            } elseif (!preg_match('/^[A-Za-z0-9]{1,4}$/', $id)) {
                $errores['id_tienda'] = 'El ID debe tener máximo 4 caracteres alfanuméricos.';
            } elseif ($this->getById($id) !== null) {
                $errores['id_tienda'] = 'Ya existe una tienda con ese ID.';
            }
        }
        if ($nombre === '') {
            $errores['nombre_tienda'] = 'El nombre de la tienda no puede estar vacío.';
        } elseif (mb_strlen($nombre) > 40) {
            $errores['nombre_tienda'] = 'El nombre no puede superar 40 caracteres.';
        }
        if (mb_strlen(trim($datos['direccion_tienda'] ?? '')) > 40) {
            $errores['direccion_tienda'] = 'La dirección no puede superar 40 caracteres.';
        }
        if (mb_strlen(trim($datos['ciudad'] ?? '')) > 20) {
            $errores['ciudad'] = 'La ciudad no puede superar 20 caracteres.';
        }
        if ($estado !== '' && !preg_match('/^[A-Za-z]{2}$/', $estado)) {
            $errores['estado'] = 'El estado debe ser un código de 2 letras (ej. CA).';
        }
        if ($cp !== '' && !preg_match('/^\d{5}$/', $cp)) {
            $errores['cod_postal'] = 'El código postal debe tener 5 dígitos.';
        }
        return $errores;
    }

    /* ===================== Métodos privados ===================== */

    /** Carga los datos recibidos en las propiedades privadas. */
    private function asignar(array $datos): void
    {
        $this->id_tienda        = strtoupper(trim($datos['id_tienda'] ?? ''));
        $this->nombre_tienda    = trim($datos['nombre_tienda'] ?? '');
        $this->direccion_tienda = trim($datos['direccion_tienda'] ?? '');
        $this->ciudad           = trim($datos['ciudad'] ?? '');
        $this->estado           = strtoupper(trim($datos['estado'] ?? ''));
        $this->cod_postal       = trim($datos['cod_postal'] ?? '');
    }

    /** Parámetros nombrados para las sentencias preparadas. */
    private function parametros(): array
    {
        return [
            ':id'        => $this->id_tienda,
            ':nombre'    => $this->nombre_tienda,
            ':direccion' => $this->direccion_tienda ?: null,
            ':ciudad'    => $this->ciudad ?: null,
            ':estado'    => $this->estado ?: null,
            ':cp'        => $this->cod_postal ?: null,
        ];
    }
}
