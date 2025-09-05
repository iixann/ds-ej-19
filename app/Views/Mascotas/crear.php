
    <h1>Registrar Mascotas</h1>
    <form action="<?= BASE_URL ?>/mascotas/guardar" method="POST">
        <label for="id">Id:</label>
        <input type="number" name="id" required><br>

        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" required><br>

        <label for="tipo">Tipo:</label>
        <input type="text" name="tipo" required><br>

        <label for="raza">Raza:</label>
        <input type="text" name="Raza" required><br>

        <label for="edad">Edad:</label>
        <input type="number" name="edad" required><br>

        <label for="nombreduenio">Nombre Duenio:</label>
        <input type="text" name="nombreduenio" required><br>

        <label for="telefono">Telefono:</label>
        <input type="number" name="telefono" required><br>

        <button type="submit">Registrar</button>
    </form>
