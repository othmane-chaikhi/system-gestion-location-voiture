<?php
// Protection de la page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Redirection si pas connecté (sauf si on est sur login.php)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoLoc - Gestion de Flotte</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .nav-active { @apply bg-white bg-opacity-20 text-white font-semibold; }
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .table-row-hover:hover {
            transform: scale(1.002);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            z-index: 10;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-indigo-700 to-blue-600 shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center justify-between h-auto md:h-16 py-2 md:py-0">
                <!-- Logo -->
                <a href="index.php" class="text-white text-2xl font-bold flex items-center gap-2 tracking-wide">
                    <i class="fas fa-car-side"></i> AutoLoc
                </a>
                
                <!-- Navigation -->
                <div class="flex flex-wrap justify-center gap-2 mt-2 md:mt-0 text-sm md:text-base">
                    <?php $page = basename($_SERVER['PHP_SELF']); ?>
                    
                    <a href="index.php" class="px-4 py-2 rounded-lg text-white hover:bg-white hover:bg-opacity-20 transition-all duration-300 flex items-center gap-2 <?php echo $page == 'index.php' ? 'bg-white bg-opacity-20 font-semibold' : ''; ?>">
                        <i class="fas fa-tachometer-alt"></i> <span class="hidden md:inline">Dashboard</span>
                    </a>
                    <a href="voitures.php" class="px-4 py-2 rounded-lg text-white hover:bg-white hover:bg-opacity-20 transition-all duration-300 flex items-center gap-2 <?php echo $page == 'voitures.php' ? 'bg-white bg-opacity-20 font-semibold' : ''; ?>">
                        <i class="fas fa-car"></i> <span class="hidden md:inline">Voitures</span>
                    </a>
                    <a href="clients.php" class="px-4 py-2 rounded-lg text-white hover:bg-white hover:bg-opacity-20 transition-all duration-300 flex items-center gap-2 <?php echo $page == 'clients.php' ? 'bg-white bg-opacity-20 font-semibold' : ''; ?>">
                        <i class="fas fa-users"></i> <span class="hidden md:inline">Clients</span>
                    </a>
                    <a href="locations.php" class="px-4 py-2 rounded-lg text-white hover:bg-white hover:bg-opacity-20 transition-all duration-300 flex items-center gap-2 <?php echo $page == 'locations.php' ? 'bg-white bg-opacity-20 font-semibold' : ''; ?>">
                        <i class="fas fa-file-contract"></i> <span class="hidden md:inline">Locations</span>
                    </a>
                    <a href="retour.php" class="px-4 py-2 rounded-lg text-white hover:bg-white hover:bg-opacity-20 transition-all duration-300 flex items-center gap-2 <?php echo $page == 'retour.php' ? 'bg-white bg-opacity-20 font-semibold' : ''; ?>">
                        <i class="fas fa-undo"></i> <span class="hidden md:inline">Retours</span>
                    </a>
                </div>

                <!-- User & Logout -->
                <div class="flex items-center gap-4 mt-2 md:mt-0">
                    <span class="text-indigo-100 text-sm hidden lg:block">Bonjour, <?php echo isset($_SESSION['admin_username']) ? htmlspecialchars($_SESSION['admin_username']) : 'Admin'; ?></span>
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded text-sm transition shadow-md flex items-center gap-1">
                        <i class="fas fa-sign-out-alt"></i> <span class="hidden md:inline">Déconnexion</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8 min-h-[calc(100vh-140px)]">
