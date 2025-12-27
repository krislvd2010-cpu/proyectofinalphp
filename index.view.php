<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Usuarios</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Gestión de Usuarios</h1>

<form action="index.php" method="POST">
  
  <?php if ($editando): ?>
    <input type="hidden" name="id" value="<?= $idEditar ?>">
  <?php endif; ?>

  <input
    type="text"
    name="nombre"
    placeholder="Nombre"
    required
    value="<?= $editando ? $nombreEditar : '' ?>"
  >

  <input
    type="email"
    name="email"
    placeholder="Correo Electrónico"
    required
    value="<?= $editando ? $emailEditar : '' ?>"
  >

  <button type="submit">
    <?= $editando ? 'Actualizar Usuario' : 'Agregar Usuario' ?>
  </button>

  <?php if ($editando): ?>
    <a href="index.php" style="margin-left:10px;">Cancelar</a>
  <?php endif; ?>

</form>

<h2>Lista de Usuarios</h2>

<table border="1" cellpadding="8">
  <tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Correo</th>
    <th>Acciones</th>
  </tr>

  <?php foreach ($usuarios as $usuario): ?>
    <tr>
      <td><?= $usuario['id'] ?></td>
      <td><?= $usuario['nombre'] ?></td>
      <td><?= $usuario['email'] ?></td>
      <td>
        <a href="index.php?editar=<?= $usuario['id'] ?>">Editar</a> |
        <a href="index.php?eliminar=<?= $usuario['id'] ?>"
           onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">
           Eliminar
        </a>
      </td>
    </tr>
  <?php endforeach; ?>

</table>

</body>
</html>
