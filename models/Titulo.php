<?php
declare(strict_types=1);

class Titulo
{
    private PDO $conn;
    private string $table = 'titulos';

    public string $id_titulo = '';
    public string $titulo = '';
    public string $tipo = '';
    public string $id_pub = '';
    public ?float $precio = null;
    public ?float $avance = null;
    public ?int $total_ventas = null;
    public string $notas = '';
    public string $fecha_pub = '';
    public string $contrato = '';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function leerTodos(): array
    {
        $query = "SELECT id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato
                  FROM {$this->table}
                  ORDER BY titulo ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function leerPorId(string $id_titulo): ?array
    {
        $query = "SELECT id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato
                  FROM {$this->table}
                  WHERE id_titulo = :id_titulo
                  LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_titulo', $id_titulo, PDO::PARAM_STR);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function crear(): bool
    {
        $query = "INSERT INTO {$this->table}
                  (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                  VALUES
                  (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindValue(':id_titulo', $this->id_titulo, PDO::PARAM_STR);
        $stmt->bindValue(':titulo', $this->titulo, PDO::PARAM_STR);
        $stmt->bindValue(':tipo', $this->tipo, PDO::PARAM_STR);
        $stmt->bindValue(':id_pub', $this->id_pub, PDO::PARAM_STR);
        $this->bindNullableFloat($stmt, ':precio', $this->precio);
        $this->bindNullableFloat($stmt, ':avance', $this->avance);
        $this->bindNullableInt($stmt, ':total_ventas', $this->total_ventas);
        $stmt->bindValue(':notas', $this->notas, PDO::PARAM_STR);
        $stmt->bindValue(':fecha_pub', $this->fecha_pub, PDO::PARAM_STR);
        $stmt->bindValue(':contrato', $this->contrato, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function actualizar(): bool
    {
        $query = "UPDATE {$this->table}
                  SET titulo = :titulo,
                      tipo = :tipo,
                      id_pub = :id_pub,
                      precio = :precio,
                      avance = :avance,
                      total_ventas = :total_ventas,
                      notas = :notas,
                      fecha_pub = :fecha_pub,
                      contrato = :contrato
                  WHERE id_titulo = :id_titulo";
        $stmt = $this->conn->prepare($query);

        $stmt->bindValue(':titulo', $this->titulo, PDO::PARAM_STR);
        $stmt->bindValue(':tipo', $this->tipo, PDO::PARAM_STR);
        $stmt->bindValue(':id_pub', $this->id_pub, PDO::PARAM_STR);
        $this->bindNullableFloat($stmt, ':precio', $this->precio);
        $this->bindNullableFloat($stmt, ':avance', $this->avance);
        $this->bindNullableInt($stmt, ':total_ventas', $this->total_ventas);
        $stmt->bindValue(':notas', $this->notas, PDO::PARAM_STR);
        $stmt->bindValue(':fecha_pub', $this->fecha_pub, PDO::PARAM_STR);
        $stmt->bindValue(':contrato', $this->contrato, PDO::PARAM_STR);
        $stmt->bindValue(':id_titulo', $this->id_titulo, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function eliminar(string $id_titulo): bool
    {
        $query = "DELETE FROM {$this->table} WHERE id_titulo = :id_titulo";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_titulo', $id_titulo, PDO::PARAM_STR);

        return $stmt->execute();
    }

    private function bindNullableFloat(PDOStatement $stmt, string $param, ?float $value): void
    {
        if ($value === null) {
            $stmt->bindValue($param, null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue($param, (string) $value, PDO::PARAM_STR);
        }
    }

    private function bindNullableInt(PDOStatement $stmt, string $param, ?int $value): void
    {
        if ($value === null) {
            $stmt->bindValue($param, null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue($param, $value, PDO::PARAM_INT);
        }
    }
}