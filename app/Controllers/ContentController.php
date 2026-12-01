<?php
final class ContentController {
    public function __construct(private PDO $db) {}

    public function index(): never {
        $sql = 'SELECT * FROM contenidos WHERE 1=1'; $p = [];
        foreach (['buscar'=>'titulo','tipo'=>'tipo','genero'=>'genero'] as $q=>$col) {
            $v = trim((string)($_GET[$q] ?? ''));
            if ($v !== '') {
                if ($q === 'buscar') { $sql .= ' AND (titulo LIKE :v OR descripcion LIKE :v)'; $p['v']="%$v%"; }
                else { $sql .= " AND $col = :$q"; $p[$q]=$v; }
            }
        }
        $sql .= ' ORDER BY id';
        $s=$this->db->prepare($sql); $s->execute($p);
        Response::json(['contenidos'=>$s->fetchAll()]);
    }
    public function show(int $id): never {
        $s=$this->db->prepare('SELECT * FROM contenidos WHERE id=?'); $s->execute([$id]); $row=$s->fetch();
        if (!$row) Response::json(['mensaje'=>'Contenido no encontrado'],404);
        Response::json(['contenido'=>$row]);
    }
    public function create(array $b): never {
        $d=$this->validate($b);
        $s=$this->db->prepare('INSERT INTO contenidos (titulo,tipo,genero,anio,duracion_minutos,descripcion) VALUES (:titulo,:tipo,:genero,:anio,:duracion_minutos,:descripcion)');
        $s->execute($d); $this->show((int)$this->db->lastInsertId());
    }
    public function update(int $id,array $b): never {
        $s=$this->db->prepare('SELECT * FROM contenidos WHERE id=?'); $s->execute([$id]); $old=$s->fetch();
        if (!$old) Response::json(['mensaje'=>'Contenido no encontrado'],404);
        $d=$this->validate(array_merge($old,$b)); $d['id']=$id;
        $s=$this->db->prepare('UPDATE contenidos SET titulo=:titulo,tipo=:tipo,genero=:genero,anio=:anio,duracion_minutos=:duracion_minutos,descripcion=:descripcion WHERE id=:id');
        $s->execute($d); $this->show($id);
    }
    public function delete(int $id): never {
        $s=$this->db->prepare('DELETE FROM contenidos WHERE id=?'); $s->execute([$id]);
        if (!$s->rowCount()) Response::json(['mensaje'=>'Contenido no encontrado'],404);
        Response::json(['mensaje'=>'Contenido eliminado correctamente']);
    }
    private function validate(array $b): array {
        $d=[
            'titulo'=>trim((string)($b['titulo']??'')),
            'tipo'=>strtolower(trim((string)($b['tipo']??''))),
            'genero'=>trim((string)($b['genero']??'')),
            'anio'=>filter_var($b['anio']??null,FILTER_VALIDATE_INT),
            'duracion_minutos'=>filter_var($b['duracion_minutos']??null,FILTER_VALIDATE_INT),
            'descripcion'=>trim((string)($b['descripcion']??'')),
        ];
        if ($d['titulo']==='' || mb_strlen($d['titulo'])>180) Response::json(['mensaje'=>'Título obligatorio (máximo 180 caracteres)'],422);
        if (!in_array($d['tipo'],['pelicula','serie'],true)) Response::json(['mensaje'=>'Tipo debe ser pelicula o serie'],422);
        if ($d['genero']==='' || mb_strlen($d['genero'])>80) Response::json(['mensaje'=>'Género obligatorio (máximo 80 caracteres)'],422);
        if ($d['anio']===false || $d['anio']<1900 || $d['anio']>(int)date('Y')+5) Response::json(['mensaje'=>'Año fuera de rango'],422);
        if ($d['duracion_minutos']===false || $d['duracion_minutos']<1 || $d['duracion_minutos']>65535) Response::json(['mensaje'=>'Duración inválida'],422);
        return $d;
    }
}
