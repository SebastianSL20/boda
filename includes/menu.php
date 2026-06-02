<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand" href="/boda/index.php">
            Sistema Boda
        </a>

        <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/boda/index.php">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/boda/invitados/listar.php">
                        Invitados
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/boda/proveedores/listar.php">
                        Proveedores
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/boda/gastos/listar.php">
                        Gastos
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/boda/tareas/listar.php">
                        Tareas
                    </a>
                </li>

            </ul>

            <span class="navbar-text text-white me-3">
                <?php echo $_SESSION['nombre']; ?>
            </span>

            <a href="/boda/logout.php" class="btn btn-danger">
                Cerrar Sesión
            </a>

        </div>

    </div>

</nav>