<?php
final class ContentController {
    public function __construct(private PDO $db) {}

    public function index(): never {
        $sql = 'SELECT * FROM contenidos WHERE 1=1';
        $params = [];
        $search = trim((string)($_GET['buscar'] ?? ''));
        if ($search !== '') {
            $sql .= ' AND (titulo LIKE :titulo_buscar OR descripcion LIKE :descripcion_buscar)';
            $params['titulo_buscar'] = '%' . $search . '%';
            $params['descripcion_buscar'] = '%' . $search . '%';
        }
        foreach (['tipo' => 'tipo', 'genero' => 'genero'] as $query => $column) {
            $value = trim((string)($_GET[$query] ?? ''));
            if ($value !== '') {
                $sql .= " AND $column = :$query";
                $params[$query] = $value;
            }
        }
        $sql .= ' ORDER BY id';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        Response::json(['contenidos' => $statement->fetchAll()]);
    }

    public function show(int $id, int $status = 200): never {
        $statement = $this->db->prepare('SELECT * FROM contenidos WHERE id = :id');
        $statement->execute(['id' => $id]);
        $item = $statement->fetch();
        if (!$item) Response::json(['mensaje' => 'Contenido no encontrado'], 404);
        Response::json(['contenido' => $item], $status);
    }

    public function create(array $body): never {
        $item = $this->validate($body);
        $statement = $this->db->prepare(
            'INSERT INTO contenidos (titulo, tipo, genero, anio, duracion_minutos, descripcion)
             VALUES (:titulo, :tipo, :genero, :anio, :duracion_minutos, :descripcion)'
        );
        $statement->execute($item);
        $this->show((int)$this->db->lastInsertId(), 201);
    }

    public function update(int $id, array $body): never {
        $statement = $this->db->prepare('SELECT * FROM contenidos WHERE id = :id');
        $statement->execute(['id' => $id]);
        $current = $statement->fetch();
        if (!$current) Response::json(['mensaje' => 'Contenido no encontrado'], 404);

        $item = $this->validate(array_merge($current, $body));
        $item['id'] = $id;
        $statement = $this->db->prepare(
            'UPDATE contenidos SET titulo = :titulo, tipo = :tipo, genero = :genero,
             anio = :anio, duracion_minutos = :duracion_minutos, descripcion = :descripcion
             WHERE id = :id'
        );
        $statement->execute($item);
        $this->show($id);
    }

    public function delete(int $id): never {
        $statement = $this->db->prepare('DELETE FROM contenidos WHERE id = :id');
        $statement->execute(['id' => $id]);
        if (!$statement->rowCount()) Response::json(['mensaje' => 'Contenido no encontrado'], 404);
        Response::json(['mensaje' => 'Contenido eliminado correctamente']);
    }

    private function validate(array $body): array {
        $item = [
            'titulo' => trim((string)($body['titulo'] ?? '')),
            'tipo' => strtolower(trim((string)($body['tipo'] ?? ''))),
            'genero' => trim((string)($body['genero'] ?? '')),
            'anio' => filter_var($body['anio'] ?? null, FILTER_VALIDATE_INT),
            'duracion_minutos' => filter_var($body['duracion_minutos'] ?? null, FILTER_VALIDATE_INT),
            'descripcion' => trim((string)($body['descripcion'] ?? '')),
        ];
        $titleLength = preg_match_all('/./us', $item['titulo']);
        $genreLength = preg_match_all('/./us', $item['genero']);
        if ($item['titulo'] === '' || $titleLength === false || $titleLength > 180) Response::json(['mensaje' => 'Título obligatorio (máximo 180 caracteres)'], 422);
        if (!in_array($item['tipo'], ['pelicula', 'serie'], true)) Response::json(['mensaje' => 'Tipo debe ser pelicula o serie'], 422);
        if ($item['genero'] === '' || $genreLength === false || $genreLength > 80) Response::json(['mensaje' => 'Género obligatorio (máximo 80 caracteres)'], 422);
        if ($item['anio'] === false || $item['anio'] < 1900 || $item['anio'] > (int)date('Y') + 5) Response::json(['mensaje' => 'Año fuera de rango'], 422);
        if ($item['duracion_minutos'] === false || $item['duracion_minutos'] < 1 || $item['duracion_minutos'] > 65535) Response::json(['mensaje' => 'Duración inválida'], 422);
        return $item;
    }
}
