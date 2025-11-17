<?php
namespace models;

use Ramsey\Uuid\Uuid;

class Producto
{
    private $id;
    private $uuid;
    private $marca;
    private $modelo;
    private $descripcion;
    private $precio;
    private $stock;
    private $imagen;
    private $categoriaId;
    private $categoriaNombre;
    private $createdAt;
    private $updatedAt;
    private $isDeleted;

    public function __construct(
        $id = null,
        $uuid = null,
        $marca = null,
        $modelo = null,
        $descripcion = null,
        $precio = 0.0,
        $stock = 0,
        $imagen = 'https://via.placeholder.com/150',
        $categoriaId = null,
        $categoriaNombre = null,
        $createdAt = null,
        $updatedAt = null,
        $isDeleted = false
    ) {
        $this->id = $id;
        $this->uuid = $uuid ?? Uuid::uuid4()->toString();
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->stock = $stock;
        $this->imagen = $imagen;
        $this->categoriaId = $categoriaId;
        $this->categoriaNombre = $categoriaNombre;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
        $this->isDeleted = $isDeleted;
    }

    // Métodos mágicos para get/set
    public function __get($name)
    {
        return $this->$name;
    }

    public function __set($name, $value)
    {
        $this->$name = $value;
    }
}
