<?php

//inicialización
const CSV_FILE = __DIR__ . '/../data/users.csv';

function dump($var) {
    echo '<pre>' . print_r($var, true) . '</pre>';
}

//logica de negocio
function cargarUsuarios() {
    $usuarios = [];
    if (file_exists(CSV_FILE) && ($handle = fopen(CSV_FILE, 'r')) !== false) {
        $headers = fgetcsv($handle);
        while (($data = fgetcsv($handle)) !== false) {
            $usuarios[] = array_combine($headers, $data);
        }
        fclose($handle);
    }
    return $usuarios;
}

function guardarUsuarios(array $usuarios) {
    if (($handle = fopen(CSV_FILE, 'w')) !== false) {
        fputcsv($handle, ['id', 'nombre', 'email', 'rol', 'fecha_alta']);
        foreach ($usuarios as $user) {
            fputcsv($handle, $user);
        }
        fclose($handle);
    }
}

function buscarUsuarioPorId($id) {
    $usuarios = cargarUsuarios();
    foreach ($usuarios as $user) {
        if ($user['id'] == $id) {
            return $user;
        }
    }
    return null;
}

function crearUsuario($nombre, $email, $rol) {
    $usuarios = cargarUsuarios();
    $nextId = empty($usuarios) ? 1 : max(array_column($usuarios, 'id')) + 1;
    $nuevo = [
        'id' => $nextId,
        'nombre' => trim($nombre),
        'email' => trim($email),
        'rol' => trim($rol),
        'fecha_alta' => date('Y-m-d')
    ];
    $usuarios[] = $nuevo;
    guardarUsuarios($usuarios);
}

function actualizarUsuario($id, $nombre, $email, $rol, $fecha) {
    $usuarios = cargarUsuarios();
    foreach ($usuarios as &$user) {
        if ($user['id'] == $id) {
            $user['nombre'] = trim($nombre);
            $user['email'] = trim($email);
            $user['rol'] = trim($rol);
            $user['fecha_alta'] = trim($fecha);
            break;
        }
    }
    guardarUsuarios($usuarios);
}

function eliminarUsuario($id) {
    $usuarios = cargarUsuarios();
    $usuarios = array_filter($usuarios, fn($u) => $u['id'] != $id);
    guardarUsuarios($usuarios);
}

//logica de presentacion
function renderTablaUsuarios($usuarios) {
    if (empty($usuarios)) {
        return '<tr><td colspan="6" class="text-center">No hay usuarios registrados.</td></tr>';
    }

    $rows = '';
    foreach ($usuarios as $u) {
        $rows .= "
        <tr>
            <td>{$u['id']}</td>
            <td>" . htmlspecialchars($u['nombre']) . "</td>
            <td>" . htmlspecialchars($u['email']) . "</td>
            <td>" . htmlspecialchars($u['rol']) . "</td>
            <td>{$u['fecha_alta']}</td>
            <td>
                <a href='user_info.php?id={$u['id']}' class='btn btn-sm btn-info'>Ver</a>
                <a href='user_edit.php?id={$u['id']}' class='btn btn-sm btn-warning'>Editar</a>
                <a href='user_delete.php?id={$u['id']}' class='btn btn-sm btn-danger'
                   onclick=\"return confirm('¿Seguro que quieres eliminar este usuario?')\">Eliminar</a>
            </td>
        </tr>";
    }
    return $rows;
}

function renderFormularioUsuario($action, $user = null, $error = '') {
    $nombre = htmlspecialchars($user['nombre'] ?? '');
    $email = htmlspecialchars($user['email'] ?? '');
    $rol = htmlspecialchars($user['rol'] ?? '');
    $fecha = htmlspecialchars($user['fecha_alta'] ?? date('Y-m-d'));

    $fechaField = $action === 'editar' ? "
        <div class='mb-3'>
            <label class='form-label'>Fecha de alta</label>
            <input type='date' name='fecha_alta' class='form-control' value='{$fecha}' required>
        </div>" : '';

    $errorMarkup = $error ? "<div class='alert alert-danger'>{$error}</div>" : '';

    return "
    {$errorMarkup}
    <form method='POST'>
        <div class='mb-3'>
            <label class='form-label'>Nombre</label>
            <input type='text' name='nombre' value='{$nombre}' class='form-control' required>
        </div>
        <div class='mb-3'>
            <label class='form-label'>Email</label>
            <input type='email' name='email' value='{$email}' class='form-control' required>
        </div>
        <div class='mb-3'>
            <label class='form-label'>Rol</label>
            <select name='rol' class='form-select' required>
                <option value=''>Seleccionar...</option>
                <option " . ($rol === 'administrador' ? 'selected' : '') . ">administrador</option>
                <option " . ($rol === 'editor' ? 'selected' : '') . ">editor</option>
                <option " . ($rol === 'visitante' ? 'selected' : '') . ">visitante</option>
            </select>
        </div>
        {$fechaField}
        <button class='btn btn-primary'>Guardar</button>
        <a href='user_index.php' class='btn btn-secondary'>Volver</a>
    </form>";
}
