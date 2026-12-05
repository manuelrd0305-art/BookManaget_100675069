<?php
declare(strict_types=1);

class Venta
{
    private PDO $conn;
    private string $table = 'ventas';

    public string $id_tienda = '';
    public string $num_orden = '';
    public string $fecha = '';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function leerTodos(): array
    {
        $query = "SELECT v.id_tienda, v.num_orden, v.fecha, t.nombre_tienda
                  FROM {$this->table} v
                  LEFT JOIN tiendas t ON v.id_tienda = t.id_tienda
                  ORDER BY v.fecha DESC, v.num_orden DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function leerPorOrden(string $num_orden, string $id_tienda = ''): ?array
    {
        if ($id_tienda !== '') {
            $query = "SELECT id_tienda, num_orden, fecha
                      FROM {$this->table}
                      WHERE num_orden = :num_orden AND id_tienda = :id_tienda
                      LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':num_orden', $num_orden, PDO::PARAM_STR);
            $stmt->bindValue(':id_tienda', $id_tienda, PDO::PARAM_STR);
        } else {
            $query = "SELECT id_tienda, num_orden, fecha
                      FROM {$this->table}
                      WHERE num_orden = :num_orden
                      LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':num_orden', $num_orden, PDO::PARAM_STR);
        }

        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function crear(): bool
    {
        $query = "INSERT INTO {$this->table}
                  (id_tienda, num_orden, fecha)
                  VALUES
                  (:id_tienda, :num_orden, :fecha)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindValue(':id_tienda', $this->id_tienda, PDO::PARAM_STR);
        $stmt->bindValue(':num_orden', $this->num_orden, PDO::PARAM_STR);
        $stmt->bindValue(':fecha', $this->fecha, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function actualizar(string $num_orden_original, string $id_tienda_original): bool
    {
        $query = "UPDATE {$this->table}
                  SET id_tienda = :id_tienda,
                      num_orden = :num_orden,
                      fecha = :fecha
                  WHERE num_orden = :num_orden_original
                    AND id_tienda = :id_tienda_original";
        $stmt = $this->conn->prepare($query);

        $stmt->bindValue(':id_tienda', $this->id_tienda, PDO::PARAM_STR);
        $stmt->bindValue(':num_orden', $this->num_orden, PDO::PARAM_STR);
        $stmt->bindValue(':fecha', $this->fecha, PDO::PARAM_STR);
        $stmt->bindValue(':num_orden_original', $num_orden_original, PDO::PARAM_STR);
        $stmt->bindValue(':id_tienda_original', $id_tienda_original, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function eliminar(string $num_orden, string $id_tienda = ''): bool
    {
        if ($id_tienda !== '') {
            $query = "DELETE FROM {$this->table}
                      WHERE num_orden = :num_orden AND id_tienda = :id_tienda";
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':num_orden', $num_orden, PDO::PARAM_STR);
            $stmt->bindValue(':id_tienda', $id_tienda, PDO::PARAM_STR);
        } else {
            $query = "DELETE FROM {$this->table} WHERE num_orden = :num_orden";
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':num_orden', $num_orden, PDO::PARAM_STR);
        }

        return $stmt->execute();
    }

    public function leerDetallePorOrden(string $num_orden, string $id_tienda): array
    {
        $query = "SELECT dv.id_tienda, dv.num_orden, dv.id_titulo, dv.cantidad, dv.descuento,
                         ti.titulo, ti.precio
                  FROM detalle_venta dv
                  LEFT JOIN titulos ti ON dv.id_titulo = ti.id_titulo
                  WHERE dv.num_orden = :num_orden AND dv.id_tienda = :id_tienda
                  ORDER BY dv.id_titulo ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':num_orden', $num_orden, PDO::PARAM_STR);
        $stmt->bindValue(':id_tienda', $id_tienda, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}