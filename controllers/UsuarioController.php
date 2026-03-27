<?php

require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController
{
    private $model;

    public function __construct()
    {
        $this->model = new Usuario();
    }

    public function index()
    {
        $busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
        
        if (!empty($busqueda)) {
            $usuarios = $this->model->buscarPorNombre($busqueda);
        } else {
            $usuarios = $this->model->getAll();
        }

        include __DIR__ . '/../views/usuarios/index.php';
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->nombre = trim($_POST['nombre'] ?? '');
            $this->model->apellido = trim($_POST['apellido'] ?? '');
            $this->model->correo = trim($_POST['correo'] ?? '');
            $this->model->celular = trim($_POST['celular'] ?? '');

            if (empty($this->model->nombre) || empty($this->model->apellido) || empty($this->model->correo)) {
                $error = "Los campos nombre, apellido y correo son obligatorios.";
                include __DIR__ . '/../views/usuarios/create.php';
                return;
            }

            if ($this->model->correoExiste($this->model->correo)) {
                $error = "El correo ya está registrado.";
                include __DIR__ . '/../views/usuarios/create.php';
                return;
            }

            if ($this->model->create()) {
                header('Location: index.php?accion=index');
                exit;
            } else {
                $error = "Error al crear el usuario.";
                include __DIR__ . '/../views/usuarios/create.php';
                return;
            }
        }

        include __DIR__ . '/../views/usuarios/create.php';
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php?accion=index');
            exit;
        }

        $usuario = $this->model->getById($id);
        
        if (!$usuario) {
            header('Location: index.php?accion=index');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->id = $id;
            $this->model->nombre = trim($_POST['nombre'] ?? '');
            $this->model->apellido = trim($_POST['apellido'] ?? '');
            $this->model->correo = trim($_POST['correo'] ?? '');
            $this->model->celular = trim($_POST['celular'] ?? '');

            if (empty($this->model->nombre) || empty($this->model->apellido) || empty($this->model->correo)) {
                $error = "Los campos nombre, apellido y correo son obligatorios.";
                include __DIR__ . '/../views/usuarios/edit.php';
                return;
            }

            if ($this->model->correoExiste($this->model->correo, $id)) {
                $error = "El correo ya está registrado por otro usuario.";
                include __DIR__ . '/../views/usuarios/edit.php';
                return;
            }

            if ($this->model->update()) {
                header('Location: index.php?accion=index');
                exit;
            } else {
                $error = "Error al actualizar el usuario.";
                include __DIR__ . '/../views/usuarios/edit.php';
                return;
            }
        }

        include __DIR__ . '/../views/usuarios/edit.php';
    }

    public function show()
    {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php?accion=index');
            exit;
        }

        $usuario = $this->model->getById($id);
        
        if (!$usuario) {
            header('Location: index.php?accion=index');
            exit;
        }

        include __DIR__ . '/../views/usuarios/show.php';
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        
        if ($id) {
            $this->model->delete($id);
        }

        header('Location: index.php?accion=index');
        exit;
    }
}
