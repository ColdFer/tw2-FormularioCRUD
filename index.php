<?php
require 'users/users.php';
$users = getUsers();

include 'partials/header.php';
?>

<div class="container">
    <p>
        <a class="btn btn-success" href="create.php">
            <i class="bi bi-person-plus"></i> Nuevo Usuario
        </a>
    </p>

    <table class="table">
        <thead>
        <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Sitio Web</th>
            <th>Acciones</th>
        </tr>
        </thead>

        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>

                <td>
                    <?php if (isset($user['extension'])): ?>
                        <img style="width:60px"
                             src="<?php echo "users/images/{$user['id']}.{$user['extension']}" ?>">
                    <?php endif; ?>
                </td>

                <td><?php echo htmlspecialchars($user['name']) ?></td>
                <td><?php echo htmlspecialchars($user['username']) ?></td>
                <td><?php echo htmlspecialchars($user['email']) ?></td>
                <td><?php echo htmlspecialchars($user['phone']) ?></td>

                <td>
                    <?php if (!empty($user['website'])): ?>
                        <a target="_blank" href="http://<?php echo htmlspecialchars($user['website']) ?>">
                            <?php echo htmlspecialchars($user['website']) ?>
                        </a>
                    <?php endif; ?>
                </td>

                <td class="d-flex align-items-center" style="gap:8px;">

		    <!-- Ver -->
		    <a href="view.php?id=<?php echo $user['id'] ?>"
		       class="btn btn-sm btn-outline-info"
		       title="Ver">
			<i class="bi bi-eye"></i>
		    </a>

		    <!-- Editar -->
		    <a href="update.php?id=<?php echo $user['id'] ?>"
		       class="btn btn-sm btn-outline-secondary"
		       title="Editar">
			<i class="bi bi-pencil"></i>
		    </a>

		    <!-- Eliminar -->
		    <form method="POST" action="delete.php" style="margin:0;">
			<input type="hidden" name="id" value="<?php echo $user['id'] ?>">
			<button class="btn btn-sm btn-outline-danger"
				title="Eliminar"
				onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">
			    <i class="bi bi-trash"></i>
			</button>
		    </form>

		</td>

            </tr>
        <?php endforeach; ?>
        </tbody>

    </table>
</div>

<?php include 'partials/footer.php' ?>