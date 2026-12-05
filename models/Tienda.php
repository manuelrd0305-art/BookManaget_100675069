<?php
declare(strict_types=1);

class Tienda
{
    private PDO $conn;
    private string $table = 'tiendas';

    public string $id_tienda = '';
    public string $nombre_tienda = '';
    public string $direcc_tienda = '';
    public string $ciudad = '';
    public string $estado = '';
    public string $pais = '';
    public string $cod_postal = '';
    public string $terminos = '';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function leerTodos(): array
    {
        $query = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                  FROM {$this->table}
                  ORDER BY nombre_tienda ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function leerPorId(string $id_tienda): ?array
    {
        $query = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                  FROM {$this->table}
                  WHERE id_tienda = :id_tienda
                  LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_tienda', $id_tienda, PDO::PARAM_STR);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function crear(): bool
    {
        $query = "INSERT INTO {$this->table}
                  (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                  VALUES
                  (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindValue(':id_tienda', $this->id_tienda, PDO::PARAM_STR);
        $stmt->bindValue(':nombre_tienda', $this->nombre_tienda, PDO::PARAM_STR);
        $stmt->bindValue(':direcc_tienda', $this->direcc_tienda, PDO::PARAM_STR);
        $stmt->bindValue(':ciudad', $this->ciudad, PDO::PARAM_STR);
        $stmt->bindValue(':estado', $this->estado, PDO::PARAM_STR);
        $stmt->bindValue(':pais', $this->pais, PDO::PARAM_STR);
        $stmt->bindValue(':cod_postal', $this->cod_postal, PDO::PARAM_STR);
        $stmt->bindValue(':terminos', $this->terminos, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function actualizar(): bool
    {
        $query = "UPDATE {$this->table}
                  SET nombre_tienda = :nombre_tienda,
                      direcc_tienda = :direcc_tienda,
                      ciudad = :ciudad,
                      estado = :estado,
                      pais = :pais,
                      cod_postal = :cod_postal,
                      terminos = :terminos
                  WHERE id_tienda = :id_tienda";
        $stmt = $this->conn->prepare($query);

        $stmt->bindValue(':nombre_tienda', $this->nombre_tienda, PDO::PARAM_STR);
        $stmt->bindValue(':direcc_tienda', $this->direcc_tienda, PDO::PARAM_STR);
        $stmt->bindValue(':ciudad', $this->ciudad, PDO::PARAM_STR);
        $stmt->bindValue(':estado', $this->estado, PDO::PARAM_STR);
        $stmt->bindValue(':pais', $this->pais, PDO::PARAM_STR);
        $stmt->bindValue(':cod_postal', $this->cod_postal, PDO::PARAM_STR);
        $stmt->bindValue(':terminos', $this->terminos, PDO::PARAM_STR);
        $stmt->bindValue(':id_tienda', $this->id_tienda, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function eliminar(string $id_tienda): bool
    {
        $query = "DELETE FROM {$this->table} WHERE id_tienda = :id_tienda";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_tienda', $id_tienda, PDO::PARAM_STR);

        return $stmt->execute();
    }
}