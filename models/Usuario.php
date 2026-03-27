<?php

require_once __DIR__ . '/../config/Database.php';

class Usuario
{
    private $db;
    private $table = 'usuarios';

    public $id;
    public $nombre;
    public $apellido;
    public $correo;
    public $celular;
    public $creado_en;
    public $actualizado_en;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY nombre ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function buscarPorNombre($nombre)
    {
        $query = "SELECT * FROM {$this->table} WHERE nombre LIKE :nombre ORDER BY nombre ASC";
        $stmt = $this->db->prepare($query);
        $busqueda = "%{$nombre}%";
        $stmt->bindParam(':nombre', $busqueda, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create()
    {
        $query = "INSERT INTO {$this->table} (nombre, apellido, correo, celular) 
                  VALUES (:nombre, :apellido, :correo, :celular)";
        
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':nombre', $this->nombre, PDO::PARAM_STR);
        $stmt->bindParam(':apellido', $this->apellido, PDO::PARAM_STR);
        $stmt->bindParam(':correo', $this->correo, PDO::PARAM_STR);
        $stmt->bindParam(':celular', $this->celular, PDO::PARAM_STR);
        
        return $stmt->execute();
    }

    public function update()
    {
        $query = "UPDATE {$this->table} 
                  SET nombre = :nombre, apellido = :apellido, 
                      correo = :correo, celular = :celular 
                  WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $this->nombre, PDO::PARAM_STR);
        $stmt->bindParam(':apellido', $this->apellido, PDO::PARAM_STR);
        $stmt->bindParam(':correo', $this->correo, PDO::PARAM_STR);
        $stmt->bindParam(':celular', $this->celular, PDO::PARAM_STR);
        
        return $stmt->execute();
    }

    public function delete($id)
    {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function correoExiste($correo, $excludeId = null)
    {
        if ($excludeId) {
            $query = "SELECT id FROM {$this->table} WHERE correo = :correo AND id != :excludeId";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
            $stmt->bindParam(':excludeId', $excludeId, PDO::PARAM_INT);
        } else {
            $query = "SELECT id FROM {$this->table} WHERE correo = :correo";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
        }
        
        $stmt->execute();
        return $stmt->fetch() !== false;
    }
}
