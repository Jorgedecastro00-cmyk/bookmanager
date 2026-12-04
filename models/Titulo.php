<?php
/**
 * Modelo Titulo (Libro)
 * Representa la tabla "titulos" y su relación con "publicadores".
 * Todas las consultas usan sentencias preparadas (PDO).
 */
class Titulo
{
    private PDO $db;
    private string $tabla = 'titulos';

    /** Tipos (géneros) que usa la base dblibreria, con su etiqueta en español. */
    public const TIPOS = [
        'business'     => 'Negocios',
        'mod_cook'     => 'Cocina moderna',
        'trad_cook'    => 'Cocina tradicional',
        'popular_comp' => 'Informática',
        'psychology'   => 'Psicología',
        'UNDECIDED'    => 'Sin definir',
    ];

    // Propiedades de la entidad (encapsuladas)
    private string  $id_titulo    = '';
    private string  $titulo       = '';
    private string  $tipo         = 'UNDECIDED';
    private string  $id_pub       = '';
    private ?float  $precio       = null;
    private ?float  $avance       = null;
    private ?int    $total_ventas = null;
    private string  $notas        = '';
    private string  $fecha_pub    = '';
    private string  $contrato     = '0';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /* ===================== Getters ===================== */
    public function getId(): string      { return $this->id_titulo; }
    public function getTitulo(): string  { return $this->titulo; }
    public function getTipo(): string    { return $this->tipo; }
    public function getIdPub(): string   { return $this->id_pub; }
    public function getPrecio(): ?float  { return $this->precio; }

    /* ===================== CRUD ===================== */

    /** Lista todos los títulos con el nombre de su editorial (JOIN). */
    public function getAll(): array
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM {$this->tabla} t
                LEFT JOIN publicadores p ON p.id_pub = t.id_pub
                ORDER BY t.titulo ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Busca un título por su ID. */
    public function getById(string $id): ?array
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM {$this->tabla} t
                LEFT JOIN publicadores p ON p.id_pub = t.id_pub
                WHERE t.id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    /** Inserta un nuevo título. */
    public function create(array $datos): bool
    {
        $this->asignar($datos);
        $sql = "INSERT INTO {$this->tabla}
                    (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES (:id, :titulo, :tipo, :id_pub, :precio, :avance, :ventas, :notas, :fecha, :contrato)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->parametros());
    }

    /** Actualiza un título existente. */
    public function update(string $id, array $datos): bool
    {
        $datos['id_titulo'] = $id;
        $this->asignar($datos);
        $sql = "UPDATE {$this->tabla} SET
                    titulo       = :titulo,
                    tipo         = :tipo,
                    id_pub       = :id_pub,
                    precio       = :precio,
                    avance       = :avance,
                    total_ventas = :ventas,
                    notas        = :notas,
                    fecha_pub    = :fecha,
                    contrato     = :contrato
                WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->parametros());
    }

    /** Elimina un título. */
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->tabla} WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /* ===================== Relaciones / consultas ===================== */

    /** Editoriales para el <select> del formulario. */
    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare("SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Verifica que la editorial exista. */
    public function existePublicador(string $idPub): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM publicadores WHERE id_pub = :id");
        $stmt->execute([':id' => $idPub]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /** Número de líneas de venta registradas para el título (tabla detalle_venta). */
    public function contarVentas(string $id): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM detalle_venta WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);
        return (int)$stmt->fetchColumn();
    }

    /** Estadísticas para el dashboard. */
    public function estadisticas(): array
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total, AVG(precio) AS precio_promedio,
                    COALESCE(SUM(total_ventas), 0) AS ventas
             FROM {$this->tabla}"
        );
        $stmt->execute();
        $fila = $stmt->fetch();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM publicadores");
        $stmt->execute();
        $fila['publicadores'] = (int)$stmt->fetchColumn();
        return $fila;
    }

    /** Últimos títulos publicados. */
    public function recientes(int $limite = 5): array
    {
        $sql = "SELECT t.id_titulo, t.titulo, t.precio, t.fecha_pub, p.nombre_pub
                FROM {$this->tabla} t
                LEFT JOIN publicadores p ON p.id_pub = t.id_pub
                ORDER BY t.fecha_pub DESC
                LIMIT :limite";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /* ===================== Reglas de negocio ===================== */

    /**
     * Valida los datos del formulario.
     * @return array Lista de errores (vacía si todo es correcto).
     */
    public function validar(array $datos, bool $esNuevo = true): array
    {
        $errores = [];
        $id     = trim($datos['id_titulo'] ?? '');
        $titulo = trim($datos['titulo'] ?? '');
        $idPub  = trim($datos['id_pub'] ?? '');

        if ($esNuevo) {
            if ($id === '') {
                $errores['id_titulo'] = 'El ID del título es obligatorio.';
            } elseif (!preg_match('/^[A-Za-z0-9]{1,6}$/', $id)) {
                $errores['id_titulo'] = 'El ID debe tener máximo 6 caracteres alfanuméricos (ej. BU1032).';
            } elseif ($this->getById($id) !== null) {
                $errores['id_titulo'] = 'Ya existe un título con ese ID.';
            }
        }
        if ($titulo === '') {
            $errores['titulo'] = 'El título no puede estar vacío.';
        } elseif (mb_strlen($titulo) > 60) {
            $errores['titulo'] = 'El título no puede superar 60 caracteres.';
        }
        if (!array_key_exists($datos['tipo'] ?? '', self::TIPOS)) {
            $errores['tipo'] = 'Selecciona un tipo válido.';
        }
        if ($idPub === '') {
            $errores['id_pub'] = 'Selecciona una editorial.';
        } elseif (!$this->existePublicador($idPub)) {
            $errores['id_pub'] = 'La editorial seleccionada no existe.';
        }

        // Precio y avance son opcionales en la BD, pero nunca negativos
        foreach (['precio' => 'El precio', 'avance' => 'El avance'] as $campo => $etiqueta) {
            $v = trim((string)($datos[$campo] ?? ''));
            if ($v !== '' && !is_numeric($v)) {
                $errores[$campo] = "$etiqueta debe ser numérico.";
            } elseif ($v !== '' && (float)$v < 0) {
                $errores[$campo] = "$etiqueta no puede ser negativo.";
            }
        }

        $ven = trim((string)($datos['total_ventas'] ?? ''));
        if ($ven !== '' && !ctype_digit($ven)) {
            $errores['total_ventas'] = 'Las ventas deben ser un entero no negativo.';
        }
        if (mb_strlen(trim($datos['notas'] ?? '')) > 255) {
            $errores['notas'] = 'Las notas no pueden superar 255 caracteres.';
        }
        $fecha = trim($datos['fecha_pub'] ?? '');
        if ($fecha === '') {
            $errores['fecha_pub'] = 'La fecha de publicación es obligatoria.';
        } elseif (!DateTime::createFromFormat('Y-m-d', $fecha)) {
            $errores['fecha_pub'] = 'Fecha inválida.';
        }
        if (!in_array((string)($datos['contrato'] ?? '0'), ['0', '1'], true)) {
            $errores['contrato'] = 'Valor de contrato inválido.';
        }
        return $errores;
    }

    /* ===================== Métodos privados ===================== */

    private function asignar(array $datos): void
    {
        $vacio = fn($v) => trim((string)($v ?? '')) === '';

        $this->id_titulo    = strtoupper(trim($datos['id_titulo'] ?? ''));
        $this->titulo       = trim($datos['titulo'] ?? '');
        $this->tipo         = $datos['tipo'] ?? 'UNDECIDED';
        $this->id_pub       = trim($datos['id_pub'] ?? '');
        $this->precio       = $vacio($datos['precio'] ?? null) ? null : (float)$datos['precio'];
        $this->avance       = $vacio($datos['avance'] ?? null) ? null : (float)$datos['avance'];
        $this->total_ventas = $vacio($datos['total_ventas'] ?? null) ? null : (int)$datos['total_ventas'];
        $this->notas        = trim($datos['notas'] ?? '');
        // La columna es DATETIME: se guarda la fecha elegida a las 12:00, como en los datos originales
        $this->fecha_pub    = trim($datos['fecha_pub'] ?? '') . ' 12:00:00';
        $this->contrato     = (string)($datos['contrato'] ?? '0') === '1' ? '1' : '0';
    }

    private function parametros(): array
    {
        return [
            ':id'       => $this->id_titulo,
            ':titulo'   => $this->titulo,
            ':tipo'     => $this->tipo,
            ':id_pub'   => $this->id_pub,
            ':precio'   => $this->precio,
            ':avance'   => $this->avance,
            ':ventas'   => $this->total_ventas,
            ':notas'    => $this->notas,
            ':fecha'    => $this->fecha_pub,
            ':contrato' => $this->contrato,
        ];
    }
}
