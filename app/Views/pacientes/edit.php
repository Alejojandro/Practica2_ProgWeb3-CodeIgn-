<?php
/**
 * @var array $paciente
 */
?>
<form action="/pacientes/update/<?=$paciente['id']?>" method="post">
    <h2>Ingrese nombre completo del paciente: </h2> <br>
    <input type="text" name="nombre_completo" value="<?= $paciente['nombre_completo'] ?>">
    <h2>Ingrese diagnostico del paciente: </h2> <br>
    <input type="text" name="diagnostico" value="<?= $paciente['diagnostico'] ?>">
    <h2>Ingrese fecha de ingreso del paciente: </h2> <br>
    <input type="date" name="fecha_ingreso" value="<?= $paciente['fecha_ingreso'] ?>">
    <button class="btn btn-dark">Actualizar</button>
</form>