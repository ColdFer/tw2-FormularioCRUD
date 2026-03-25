<div class="container">
    <div class="card">
        <div class="card-header">
            <h3>
                <?php if ($user['id']): ?>
                    Editar usuario: <?php echo htmlspecialchars($user['name']) ?>
                <?php else: ?>
                    Crear nuevo usuario
                <?php endif; ?>
            </h3>
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Nombre</label>
                    <input name="name" value="<?php echo $user['name'] ?>"
                           class="form-control <?php echo $errors['name'] ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?php echo $errors['name'] ?></div>
                </div>

                <div class="form-group">
                    <label>Usuario</label>
                    <input name="username" value="<?php echo $user['username'] ?>"
                           class="form-control <?php echo $errors['username'] ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?php echo $errors['username'] ?></div>
                </div>

                <div class="form-group">
                    <label>Correo</label>
                    <input name="email" value="<?php echo $user['email'] ?>"
                           class="form-control <?php echo $errors['email'] ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?php echo $errors['email'] ?></div>
                </div>

                <div class="form-group">
                    <label>Teléfono</label>
                    <input name="phone" value="<?php echo $user['phone'] ?>"
                           class="form-control <?php echo $errors['phone'] ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?php echo $errors['phone'] ?></div>
                </div>

                <div class="form-group">
                    <label>Sitio Web</label>
                    <input name="website" value="<?php echo $user['website'] ?>"
                           class="form-control <?php echo $errors['website'] ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?php echo $errors['website'] ?></div>
                </div>

                <div class="form-group">
                    <label>Imagen</label>
                    <input type="file" name="picture" class="form-control-file">
                </div>

                <button class="btn btn-success mt-2">Guardar</button>

            </form>
        </div>
    </div>
</div>