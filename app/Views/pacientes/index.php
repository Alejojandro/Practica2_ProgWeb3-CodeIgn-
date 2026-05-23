<?php
/**
 * @var array $paciente
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pacientes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
</head>
<body>
    <h1>Pacientes</h1>
    <button class="btn btn-success"><a href="/pacientes/create">+ Nuevo Paciente</a></button>
    <table class="table table-success table-striped">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre Completo</th>
                <th>Diagnostico</th>
                <th>Fecha de ingreso</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($paciente as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['nombre_completo'] ?></td>
                <td><?= $p['diagnostico'] ?></td>
                <td><?= $p['fecha_ingreso'] ?></td>
                <td>
                    <a href="/pacientes/edit/<?= $p['id'] ?>" class="btn btn-warning">Editar</a>
                    <a href="/pacientes/delete/<?= $p['id'] ?>" class="btn btn-danger">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>