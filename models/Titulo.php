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

    /** Tipos (géneros) permitidos. */
    public const TIPOS = [
        'negocios'    => 'Negocios',
        'cocina'      => 'Cocina',
        'psicologia'  => 'Psicología',
        'informatica' => 'Informática',
        'novela'      => 'Novela',
        'sin_definir' => 'Sin definir',
    ];

    // Propiedades de la entidad (encapsuladas)
    private string  $id_titulo      = '';
    private string  $titulo         = '';
    private string  $tipo           = 'sin_definir';
    private ?string $id_pub         = null;
    private ?float  $precio         = null;
    private ?float  $avance         = null;
    private ?int    $regalias       = null;
    private ?int    $ventas_anuales = null;
    private ?string $notas          = null;
    private ?string $fecha_pub      = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /* ===================== Getters ===================== */
    public function getId(): string      { return $this->id_titulo; }
    public function getTitulo(): string  { return $this->titulo; }
    public function getTipo(): string    { return $this->tipo; }
    public function getIdPub(): ?string  { return $this->id_pub; }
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
                    (id_titulo, titulo, tipo, id_pub, precio, avance, regalias, ventas_anuales, notas, fecha_pub)
                VALUES (:id, :titulo, :tipo, :id_pub, :precio, :avance, :regalias, :ventas, :notas, :fecha)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->parametros());
    }

    /** Actualiza un título existente. */
    public function update(string $id, array $datos): bool
    {
        $datos['id_titulo'] = $id;
        $this->asignar($datos);
        $sql = "UPDATE {$this->tabla} SET
                    titulo         = :titulo,
                    tipo           = :tipo,
                    id_pub         = :id_pub,
                    precio         = :precio,
                    avance         = :avance,
                    regalias       = :regalias,
                    ventas_anuales = :ventas,
                    notas          = :notas,
                    fecha_pub      = :fecha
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

    /** Estadísticas para el dashboard. */
    public function estadisticas(): array
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total, AVG(precio) AS precio_promedio,
                    COALESCE(SUM(ventas_anuales), 0) AS ventas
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
        } elseif (mb_strlen($titulo) > 80) {
            $errores['titulo'] = 'El título no puede superar 80 caracteres.';
        }
        if (!array_key_exists($datos['tipo'] ?? '', self::TIPOS)) {
            $errores['tipo'] = 'Selecciona un tipo válido.';
        }
        if ($idPub === '') {
            $errores['id_pub'] = 'Selecciona una editorial.';
        } elseif (!$this->existePublicador($idPub)) {
            $errores['id_pub'] = 'La editorial seleccionada no existe.';
        }

        foreach (['precio' => 'El precio', 'avance' => 'El avance'] as $campo => $etiqueta) {
            $v = trim((string)($datos[$campo] ?? ''));
            if ($v !== '' && !is_numeric($v)) {
                $errores[$campo] = "$etiqueta debe ser numérico.";
            } elseif ($v !== '' && (float)$v < 0) {
                $errores[$campo] = "$etiqueta no puede ser negativo.";
            }
        }
        if (trim((string)($datos['precio'] ?? '')) === '' && !isset($errores['precio'])) {
            $errores['precio'] = 'El precio es obligatorio.';
        }

        $reg = trim((string)($datos['regalias'] ?? ''));
        if ($reg !== '' && (!ctype_digit($reg) || (int)$reg > 100)) {
            $errores['regalias'] = 'Las regalías deben ser un entero entre 0 y 100.';
        }
        $ven = trim((string)($datos['ventas_anuales'] ?? ''));
        if ($ven !== '' && !ctype_digit($ven)) {
            $errores['ventas_anuales'] = 'Las ventas deben ser un entero no negativo.';
        }
        if (mb_strlen(trim($datos['notas'] ?? '')) > 200) {
            $errores['notas'] = 'Las notas no pueden superar 200 caracteres.';
        }
        $fecha = trim($datos['fecha_pub'] ?? '');
        if ($fecha === '') {
            $errores['fecha_pub'] = 'La fecha de publicación es obligatoria.';
        } elseif (!DateTime::createFromFormat('Y-m-d', $fecha)) {
            $errores['fecha_pub'] = 'Fecha inválida.';
        }
        return $errores;
    }

    /* ===================== Métodos privados ===================== */

    private function asignar(array $datos): void
    {
        $num = fn($v) => trim((string)($v ?? '')) === '' ? null : $v;

        $this->id_titulo      = strtoupper(trim($datos['id_titulo'] ?? ''));
        $this->titulo         = trim($datos['titulo'] ?? '');
        $this->tipo           = $datos['tipo'] ?? 'sin_definir';
        $this->id_pub         = trim($datos['id_pub'] ?? '') ?: null;
        $this->precio         = $num($datos['precio'] ?? null) === null ? null : (float)$datos['precio'];
        $this->avance         = $num($datos['avance'] ?? null) === null ? null : (float)$datos['avance'];
        $this->regalias       = $num($datos['regalias'] ?? null) === null ? null : (int)$datos['regalias'];
        $this->ventas_anuales = $num($datos['ventas_anuales'] ?? null) === null ? null : (int)$datos['ventas_anuales'];
        $this->notas          = trim($datos['notas'] ?? '') ?: null;
        $this->fecha_pub      = trim($datos['fecha_pub'] ?? '') ?: null;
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
            ':regalias' => $this->regalias,
            ':ventas'   => $this->ventas_anuales,
            ':notas'    => $this->notas,
            ':fecha'    => $this->fecha_pub,
        ];
    }
}
