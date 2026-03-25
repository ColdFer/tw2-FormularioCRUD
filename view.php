<?php
include 'partials/header.php';
require __DIR__ . '/users/users.php';

if (!isset($_GET['id'])) {
    include "partials/not_found.php";
    exit;
}

$user = getUserById($_GET['id']);

if (!$user) {
    include "partials/not_found.php";
    exit;
}
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h3>Ver Usuario: <?php echo htmlspecialchars($user['name']) ?></h3>
        </div>

        <div class="card-body">
            <a href="update.php?id=<?php echo $user['id'] ?>" class="btn btn-secondary">Editar</a>

            <form method="POST" action="delete.php" style="display:inline-block">
                <input type="hidden" name="id" value="<?php echo $user['id'] ?>">
                <button class="btn btn-danger">Eliminar</button>
            </form>
        </div>

        <table class="table">
            <tr><th>Nombre</th><td><?php echo htmlspecialchars($user['name']) ?></td></tr>
            <tr><th>Usuario</th><td><?php echo htmlspecialchars($user['username']) ?></td></tr>
            <tr><th>Email</th><td><?php echo htmlspecialchars($user['email']) ?></td></tr>
            <tr><th>Teléfono</th><td><?php echo htmlspecialchars($user['phone']) ?></td></tr>
        </table>
    </div>
</div>

<?php include 'partials/footer.php' ?>