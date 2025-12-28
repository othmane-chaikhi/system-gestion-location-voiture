<?php
require_once 'config/database.php';
include 'includes/header.php';

// Fetch Statistics with error handling
$stats = [
    'total_cars' => 0,
    'available_cars' => 0,
    'rented_cars' => 0,
    'active_rentals' => 0,
    'revenue' => 0
];

try {
    $stats['total_cars'] = $pdo->query("SELECT COUNT(*) FROM voitures")->fetchColumn();
    $stats['available_cars'] = $pdo->query("SELECT COUNT(*) FROM voitures WHERE statut = 'Disponible'")->fetchColumn();
    $stats['rented_cars'] = $pdo->query("SELECT COUNT(*) FROM voitures WHERE statut = 'Louée'")->fetchColumn();
    $stats['active_rentals'] = $pdo->query("SELECT COUNT(*) FROM locations WHERE statut = 'En cours'")->fetchColumn();
    $stats['revenue'] = $pdo->query("SELECT SUM(prix_total) FROM locations WHERE statut != 'Annulée'")->fetchColumn() ?: 0;
} catch (PDOException $e) {
    // Silent fail or log
}
?>

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Tableau de Bord</h1>
        <p class="text-gray-500 text-sm mt-1">Vue d'ensemble de votre flotte et de vos activités.</p>
    </div>
    <div class="text-sm bg-white px-4 py-2 rounded-full shadow text-gray-600 border">
        <i class="far fa-calendar-alt mr-2"></i> <?php echo date('d F Y'); ?>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card 1 -->
    <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 p-6 border border-gray-100 flex items-center justify-between relative overflow-hidden group">
        <div class="absolute right-0 top-0 h-full w-2 bg-blue-500"></div>
        <div>
            <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Total Voitures</p>
            <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $stats['total_cars']; ?></p>
            <p class="text-xs text-blue-500 mt-2 font-medium">Flotte complète</p>
        </div>
        <div class="bg-blue-50 p-4 rounded-full text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
            <i class="fas fa-car-side text-2xl"></i>
        </div>
    </div>

    <!-- Card 2 -->
    <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 p-6 border border-gray-100 flex items-center justify-between relative overflow-hidden group">
        <div class="absolute right-0 top-0 h-full w-2 bg-emerald-500"></div>
        <div>
            <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Disponibles</p>
            <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $stats['available_cars']; ?></p>
            <p class="text-xs text-emerald-500 mt-2 font-medium">Prêtes à louer</p>
        </div>
        <div class="bg-emerald-50 p-4 rounded-full text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
            <i class="fas fa-check-circle text-2xl"></i>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 p-6 border border-gray-100 flex items-center justify-between relative overflow-hidden group">
        <div class="absolute right-0 top-0 h-full w-2 bg-rose-500"></div>
        <div>
            <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Louées</p>
            <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $stats['rented_cars']; ?></p>
            <p class="text-xs text-rose-500 mt-2 font-medium">En circulation</p>
        </div>
        <div class="bg-rose-50 p-4 rounded-full text-rose-600 group-hover:bg-rose-600 group-hover:text-white transition-colors duration-300">
            <i class="fas fa-road text-2xl"></i>
        </div>
    </div>

    <!-- Card 4 (Revenue) -->
    <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 p-6 text-white flex items-center justify-between relative overflow-hidden">
        <div>
            <p class="text-indigo-100 text-xs font-semibold uppercase tracking-wider">Chiffre d'Affaires</p>
            <p class="text-3xl font-bold mt-1"><?php echo number_format($stats['revenue'], 2); ?> <span class="text-lg font-normal opacity-80">DH</span></p>
            <p class="text-xs text-indigo-200 mt-2">Cumul total</p>
        </div>
        <div class="bg-white bg-opacity-20 p-4 rounded-full text-white backdrop-blur-sm">
            <i class="fas fa-chart-line text-2xl"></i>
        </div>
    </div>
</div>

<!-- Quick Actions & Recent Activity (Placeholder) -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Quick Actions -->
    <div class="lg:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-bolt text-yellow-500 mr-2"></i> Actions Rapides
        </h2>
        <div class="space-y-3">
            <a href="locations.php" class="block w-full bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold py-3 px-4 rounded-lg transition flex items-center justify-between group">
                <span><i class="fas fa-plus-circle mr-2"></i> Nouvelle Location</span>
                <i class="fas fa-chevron-right text-sm opacity-0 group-hover:opacity-100 transition-opacity"></i>
            </a>
            <a href="voitures.php" class="block w-full bg-gray-50 hover:bg-gray-100 text-gray-700 font-semibold py-3 px-4 rounded-lg transition flex items-center justify-between group">
                <span><i class="fas fa-car mr-2"></i> Ajouter Voiture</span>
                <i class="fas fa-chevron-right text-sm opacity-0 group-hover:opacity-100 transition-opacity"></i>
            </a>
            <a href="clients.php" class="block w-full bg-gray-50 hover:bg-gray-100 text-gray-700 font-semibold py-3 px-4 rounded-lg transition flex items-center justify-between group">
                <span><i class="fas fa-user-plus mr-2"></i> Nouveau Client</span>
                <i class="fas fa-chevron-right text-sm opacity-0 group-hover:opacity-100 transition-opacity"></i>
            </a>
        </div>
    </div>

    <!-- Illustration or Instructions -->
    <div class="lg:col-span-2 bg-indigo-50 rounded-xl border border-indigo-100 p-8 flex flex-col md:flex-row items-center justify-between">
        <div class="mb-6 md:mb-0 md:mr-6">
            <h3 class="text-2xl font-bold text-indigo-900 mb-2">Prêt à gérer votre flotte ?</h3>
            <p class="text-indigo-700 mb-6">Utilisez le menu de navigation pour gérer vos véhicules, clients, et contrats de location. N'oubliez pas de mettre à jour régulièrement l'état des véhicules.</p>
            <a href="locations.php" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition transform hover:-translate-y-1">
                Gérer les Locations
            </a>
        </div>
        <div class="text-6xl text-indigo-300 opacity-80">
            <i class="fas fa-tasks"></i>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
