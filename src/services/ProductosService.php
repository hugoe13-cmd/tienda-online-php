<?php
namespace services;

use models\Producto;
use PDO;
use Ramsey\Uuid\Uuid;

require_once __DIR__ . '/../models/Producto.php';

class ProductosService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Obtener todos los productos con su categoría
    public function findAllWithCategoryName($searchTerm = null)
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE p.is_deleted = false";

        if ($searchTerm) {
            $sql .= " AND (LOWER(p.marca) LIKE LOWER(:term)
                      OR LOWER(p.modelo) LIKE LOWER(:term))";
        }

        //Aquí añadimos el orden
        $sql .= " ORDER BY p.id ASC";

        $stmt = $this->pdo->prepare($sql);
        if ($searchTerm) {
            $stmt->bindValue(':term', '%' . $searchTerm . '%', PDO::PARAM_STR);
        }
        $stmt->execute();

        $productos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $productos[] = new Producto(
                $row['id'],
                $row['uuid'],
                $row['marca'],
                $row['modelo'],
                $row['descripcion'],
                $row['precio'],
                $row['stock'],
                $row['imagen'],
                $row['categoria_id'],
                $row['categoria_nombre'],
                $row['created_at'],
                $row['updated_at'],
                $row['is_deleted']
            );
        }
        return $productos;
    }

    // Buscar producto por ID
    public function findById($id)
    {
        $stmt = $this->pdo->prepare("SELECT p.*, c.nombre AS categoria_nombre
                                     FROM productos p
                                     LEFT JOIN categorias c ON p.categoria_id = c.id
                                     WHERE p.id = :id AND p.is_deleted = false");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) return null;

        return new Producto(
            $row['id'],
            $row['uuid'],
            $row['marca'],
            $row['modelo'],
            $row['descripcion'],
            $row['precio'],
            $row['stock'],
            $row['imagen'],
            $row['categoria_id'],
            $row['categoria_nombre'],
            $row['created_at'],
            $row['updated_at'],
            $row['is_deleted']
        );
    }

    // Guardar nuevo producto
    public function save(Producto $producto)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO productos (uuid, marca, modelo, descripcion, precio, stock, imagen, categoria_id)
             VALUES (:uuid, :marca, :modelo, :descripcion, :precio, :stock, :imagen, :categoria_id)"
        );

        return $stmt->execute([
            ':uuid' => $producto->uuid,
            ':marca' => $producto->marca,
            ':modelo' => $producto->modelo,
            ':descripcion' => $producto->descripcion,
            ':precio' => $producto->precio,
            ':stock' => $producto->stock,
            ':imagen' => $producto->imagen,
            ':categoria_id' => $producto->categoriaId
        ]);
    }

    // Actualizar un producto existente
    public function update(Producto $producto)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE productos 
            SET marca = :marca,
                modelo = :modelo,
                descripcion = :descripcion,
                precio = :precio,
                stock = :stock,
                categoria_id = :categoria_id,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id"
        );

        return $stmt->execute([
            ':id' => $producto->id,
            ':marca' => $producto->marca,
            ':modelo' => $producto->modelo,
            ':descripcion' => $producto->descripcion,
            ':precio' => $producto->precio,
            ':stock' => $producto->stock,
            ':categoria_id' => $producto->categoriaId
        ]);
    }

    // Eliminar (marcar como borrado)
    public function deleteById($id)
    {
        $stmt = $this->pdo->prepare("UPDATE productos SET is_deleted = true WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Actualizar imagen de un producto
    public function updateImage($id, $filePath)
    {
        $stmt = $this->pdo->prepare("UPDATE productos SET imagen = :imagen, updated_at = CURRENT_TIMESTAMP WHERE id = :id");
        return $stmt->execute([
            ':imagen' => $filePath,
            ':id' => $id
        ]);
    }
}
