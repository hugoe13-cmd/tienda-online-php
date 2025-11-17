<?php
namespace services;

use PDO;
use stdClass;

class CategoriasService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Obtener todas las categorías
    public function findAll()
    {
        $stmt = $this->pdo->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC");
        $categorias = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $cat = new stdClass();
            $cat->id = $row['id'];
            $cat->nombre = $row['nombre'];
            $categorias[] = $cat;
        }

        return $categorias;
    }

    // Buscar categoría por ID
    public function findById($id)
    {
        $stmt = $this->pdo->prepare("SELECT id, nombre FROM categorias WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}
