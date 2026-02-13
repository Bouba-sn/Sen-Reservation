<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= baseUrl() ?>">
            <i class="bi bi-calendar-check me-2"></i>Sen Reservation
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= baseUrl() ?>">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= baseUrl('/services') ?>">Services</a></li>
                <?php if (isAuth()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('/dashboard') ?>">Mon espace</a></li>
                    <?php if (isAdmin()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= baseUrl('/admin') ?>">Admin</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if (isAuth()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i><?= e($_SESSION['user_name'] ?? '') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= baseUrl('/dashboard') ?>">Mon espace</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= baseUrl('/auth/logout') ?>">Déconnexion</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('/auth/login') ?>">Connexion</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-primary ms-2 text-white" href="<?= baseUrl('/auth/register') ?>">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
