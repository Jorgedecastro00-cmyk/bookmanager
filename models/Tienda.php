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

    /** Términos de pago permitidos (columna terminos, varchar(6)). */
    public const TERMINOS = ['Net 30', 'Net 60', 'Net 90'];

    // Propiedades de la entidad (encapsuladas)
    private string $id_tienda     = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad        = '';
    private string $estado        = '';
    private string $pais          = 'USA';
    private string $cod_postal    = '';
    private string $terminos      = 'Net 30';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /* ===================== Getters ===================== */
    public function getId(): string        { return $this->id_tienda; }
    public function getNombre(): string    { return $this->nombre_tienda; }
    public function getDireccion(): string { return $this->direcc_tienda; }
    public function getCiudad(): string    { return $this->ciudad; }
    public function getEstado(): string    { return $this->estado; }
    public function getPais(): string      { return $this->pais; }
    public function getCodPostal(): string { return $this->cod_postal; }
    public function getTerminos(): string  { return $this->terminos; }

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
                    (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES (:id, :nombre, :direccion, :ciudad, :estado, :pais, :cp, :terminos)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->parametros());
    }

    /** Actualiza una tienda existente. */
    public function update(string $id, array $datos): bool
    {
        $datos['id_tienda'] = $id;
        $this->asignar($datos);
        $sql = "UPDATE {$this->tabla} SET
                    nombre_tienda = :nombre,
                    direcc_tienda = :direccion,
                    ciudad        = :ciudad,
                    estado        = :estado,
                    pais          = :pais,
                    cod_postal    = :cp,
                    terminos      = :terminos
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

    /** Número de órdenes de venta registradas para la tienda (tabla ventas). */
    public function contarVentas(string $id): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM ventas WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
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
        $pais   = trim($datos['pais'] ?? '');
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
        if (mb_strlen(trim($datos['direcc_tienda'] ?? '')) > 40) {
            $errores['direcc_tienda'] = 'La dirección no puede superar 40 caracteres.';
        }
        if (mb_strlen(trim($datos['ciudad'] ?? '')) > 15) {
            $errores['ciudad'] = 'La ciudad no puede superar 15 caracteres.';
        }
        if ($estado !== '' && !preg_match('/^[A-Za-z]{2}$/', $estado)) {
            $errores['estado'] = 'El estado debe ser un código de 2 letras (ej. CA).';
        }
        if ($pais !== '' && !preg_match('/^[A-Za-z]{2,3}$/', $pais)) {
            $errores['pais'] = 'El país debe ser un código de 2 o 3 letras (ej. USA).';
        }
        if ($cp !== '' && !preg_match('/^\d{5}$/', $cp)) {
            $errores['cod_postal'] = 'El código postal debe tener 5 dígitos.';
        }
        if (!in_array($datos['terminos'] ?? '', self::TERMINOS, true)) {
            $errores['terminos'] = 'Selecciona términos de pago válidos.';
        }
        return $errores;
    }

    /* ===================== Métodos privados ===================== */

    /** Carga los datos recibidos en las propiedades privadas. */
    private function asignar(array $datos): void
    {
        $this->id_tienda     = strtoupper(trim($datos['id_tienda'] ?? ''));
        $this->nombre_tienda = trim($datos['nombre_tienda'] ?? '');
        $this->direcc_tienda = trim($datos['direcc_tienda'] ?? '');
        $this->ciudad        = trim($datos['ciudad'] ?? '');
        $this->estado        = strtoupper(trim($datos['estado'] ?? ''));
        $this->pais          = strtoupper(trim($datos['pais'] ?? ''));
        $this->cod_postal    = trim($datos['cod_postal'] ?? '');
        $this->terminos      = $datos['terminos'] ?? 'Net 30';
    }

    /** Parámetros nombrados para las sentencias preparadas (columnas NOT NULL → cadena vacía). */
    private function parametros(): array
    {
        return [
            ':id'        => $this->id_tienda,
            ':nombre'    => $this->nombre_tienda,
            ':direccion' => $this->direcc_tienda,
            ':ciudad'    => $this->ciudad,
            ':estado'    => $this->estado,
            ':pais'      => $this->pais,
            ':cp'        => $this->cod_postal,
            ':terminos'  => $this->terminos,
        ];
    }
}
