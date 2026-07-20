<?php
// includes/navbar.php
// Assumes header.php already started the session.
$role = $_SESSION['role'] ?? null;
?>
<nav class="navbar">
    <div class="navbar-brand">Team5 Clinic</div>
    <ul class="navbar-links">
        <?php if ($role === 'admin'): ?>
            <li><a href="/S_ETEC/PHP + LARAVEL/PHP/TEAM-PROJECT/Team5-Clinic/modules/dashboard/dashboard.php">Dashboard</a></li>
            <li><a href="/S_ETEC/PHP + LARAVEL/PHP/TEAM-PROJECT/Team5-Clinic/modules/doctors/index.php">Doctors</a></li>
            <li><a href="/S_ETEC/PHP + LARAVEL/PHP/TEAM-PROJECT/Team5-Clinic/modules/patients/index.php">Patients</a></li>
            <li><a href="/S_ETEC/PHP + LARAVEL/PHP/TEAM-PROJECT/Team5-Clinic/modules/departments/index.php">Departments</a></li>
        <?php elseif ($role === 'doctor'): ?>
            <li><a href="/S_ETEC/PHP + LARAVEL/PHP/TEAM-PROJECT/Team5-Clinic/modules/doctors/dashboard.php">Dashboard</a></li>
            <li><a href="/S_ETEC/PHP + LARAVEL/PHP/TEAM-PROJECT/Team5-Clinic/modules/appointments/index.php">Appointments</a></li>
        <?php elseif ($role === 'patient'): ?>
            <li><a href="/S_ETEC/PHP + LARAVEL/PHP/TEAM-PROJECT/Team5-Clinic/modules/patients/dashboard.php">Dashboard</a></li>
            <li><a href="/S_ETEC/PHP + LARAVEL/PHP/TEAM-PROJECT/Team5-Clinic/modules/appointments/index.php">My Appointments</a></li>
        <?php endif; ?>
    </ul>
    <div class="navbar-user">
        <?php if ($role): ?>
            <span>Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="/S_ETEC/PHP + LARAVEL/PHP/TEAM-PROJECT/Team5-Clinic/auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="/S_ETEC/PHP + LARAVEL/PHP/TEAM-PROJECT/Team5-Clinic/auth/login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>