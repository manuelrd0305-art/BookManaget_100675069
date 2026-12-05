<?php
declare(strict_types=1);

class Autor
{
    private PDO $comm;
    private string $table = "autores";

    public string $id_autor = '';
    public string $apellido = '';
    public string $nombre = '';
    public string $telefono = '';
    public string $direccion = '';
    public string $ciudad = '';
    public string $estado = '';
    public string $pais = '';
    public string $cod_postal = '';

    public function __construct(PDO $db)
    {
        $this->comm = $db;
    }

    public function leerTodos(): array
    {
        $query = "SELECT id_autor, apellido, nombre, telefono, direccion, ciudad, estado, pais, cod_postal
                  FROM {$this->table}
                  ORDER BY apellido ASC";
        $stmt = $this->comm->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function leerPorId(string $id_autor): ?array
    {
        $query = "SELECT id_autor, apellido, nombre, telefono, direccion, ciudad, estado, pais, cod_postal
                  FROM {$this->table}
                  WHERE id_autor = :id_autor
                  LIMIT 1";
        $stmt = $this->comm->prepare($query);
        $stmt->bindValue(':id_autor', $id_autor, PDO::PARAM_STR);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function crear(): bool
    {
        $query = "INSERT INTO {$this->table}
                  (id_autor, apellido, nombre, telefono, direccion, ciudad, estado, pais, cod_postal)
                  VALUES
                  (:id_autor, :apellido, :nombre, :telefono, :direccion, :ciudad, :estado, :pais, :cod_postal)";
        $stmt = $this->comm->prepare($query);

        $stmt->bindValue(':id_autor', $this->id_autor, PDO::PARAM_STR);
        $stmt->bindValue(':apellido', $this->apellido, PDO::PARAM_STR);
        $stmt->bindValue(':nombre', $this->nombre, PDO::PARAM_STR);
        $stmt->bindValue(':telefono', $this->telefono, PDO::PARAM_STR);
        $stmt->bindValue(':direccion', $this->direccion, PDO::PARAM_STR);
        $stmt->bindValue(':ciudad', $this->ciudad, PDO::PARAM_STR);
        $stmt->bindValue(':estado', $this->estado, PDO::PARAM_STR);
        $stmt->bindValue(':pais', $this->pais, PDO::PARAM_STR);
        $stmt->bindValue(':cod_postal', $this->cod_postal, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function actualizar(): bool
    {
        $query = "UPDATE {$this->table}
                  SET apellido = :apellido,
                      nombre = :nombre,
                      telefono = :telefono,
                      direccion = :direccion,
                      ciudad = :ciudad,
                      estado = :estado,
                      pais = :pais,
                      cod_postal = :cod_postal
                  WHERE id_autor = :id_autor";
        $stmt = $this->comm->prepare($query);

        $stmt->bindValue(':id_autor', $this->id_autor, PDO::PARAM_STR);
        $stmt->bindValue(':apellido', $this->apellido, PDO::PARAM_STR);
        $stmt->bindValue(':nombre', $this->nombre, PDO::PARAM_STR);
        $stmt->bindValue(':telefono', $this->telefono, PDO::PARAM_STR);
        $stmt->bindValue(':direccion', $this->direccion, PDO::PARAM_STR);
        $stmt->bindValue(':ciudad', $this->ciudad, PDO::PARAM_STR);
        $stmt->bindValue(':estado', $this->estado, PDO::PARAM_STR);
        $stmt->bindValue(':pais', $this->pais, PDO::PARAM_STR);
        $stmt->bindValue(':cod_postal', $this->cod_postal, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function eliminar(): bool
    {
        $query = "DELETE FROM {$this->table} WHERE id_autor = :id_autor";
        $stmt = $this->comm->prepare($query);
        $stmt->bindValue(':id_autor', $this->id_autor, PDO::PARAM_STR);
        return $stmt->execute();
    }
}