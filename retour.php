<?php
require_once 'config/database.php';
include 'includes/header.php';

$message = '';

if (isset($_POST['return_id'])) {
    $location_id = $_POST['return_id'];
    $voiture_id = $_POST['voiture_id'];

    try {
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE locations SET statut = 'Terminée' WHERE id = ?")->execute([$location_id]);
        $pdo->prepare("UPDATE voitures SET statut = 'Disponible' WHERE id = ?")->execute([$voiture_id]);
        $pdo->commit();
        $message = '<div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-4 rounded shadow-sm">Véhicule retourné avec succès.</div>';
    } catch (PDOException $e) {
        $pdo->rollBack();
        $message = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded shadow-sm">Erreur : ' . $e->getMessage() . '</div>';
    }
}

$activeRentals = $pdo->query("SELECT l.*, v.marque, v.modele, c.nom as client_nom FROM locations l JOIN voitures v ON l.voiture_id = v.id JOIN clients c ON l.client_id = c.id WHERE l.statut = 'En cours' ORDER BY l.date_fin ASC")->fetchAll();
$historyRentals = $pdo->query("SELECT l.*, v.marque, v.modele, c.nom as client_nom FROM locations l JOIN voitures v ON l.voiture_id = v.id JOIN clients c ON l.client_id = c.id WHERE l.statut != 'En cours' ORDER BY l.date_fin DESC LIMIT 20")->fetchAll();
?>

<?php echo $message; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Returns Action Section -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <span class="bg-white p-2 rounded-lg shadow-sm mr-3 text-indigo-600"><i class="fas fa-undo-alt"></i></span>
            Retours en Attente
        </h2>
        
        <?php if (count($activeRentals) > 0): ?>
            <div class="space-y-4">
                <?php foreach ($activeRentals as $rental): ?>
                <?php 
                    $isLate = date('Y-m-d') > $rental['date_fin'];
                    $borderColor = $isLate ? 'border-red-400' : 'border-indigo-100';
                    $bgColor = $isLate ? 'bg-red-50' : 'bg-white';
                ?>
                <div class="<?php echo $bgColor; ?> rounded-xl shadow-sm border <?php echo $borderColor; ?> p-5 transition hover:shadow-md">
                    <div class="flex justify-between items-start">
                        <div class="flex items-center">
                             <div class="h-12 w-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 mr-4 font-bold text-xl">
                                <?php echo strtoupper(substr($rental['client_nom'], 0, 1)); ?>
                             </div>
                             <div>
                                 <h3 class="font-bold text-gray-800"><?php echo htmlspecialchars($rental['marque'] . ' ' . $rental['modele']); ?></h3>
                                 <p class="text-sm text-gray-600"><?php echo htmlspecialchars($rental['client_nom']); ?></p>
                             </div>
                        </div>
                        <div class="text-right">
                            <span class="block text-xs text-gray-400 uppercase font-semibold">Retour Prévu</span>
                            <span class="block font-bold <?php echo $isLate ? 'text-red-600' : 'text-gray-800'; ?>">
                                <?php echo date('d M', strtotime($rental['date_fin'])); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                            Début: <?php echo $rental['date_debut']; ?>
                        </span>
                        <form method="POST" onsubmit="return confirm('Confirmer le retour ?');">
                            <input type="hidden" name="return_id" value="<?php echo $rental['id']; ?>">
                            <input type="hidden" name="voiture_id" value="<?php echo $rental['voiture_id']; ?>">
                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-2 px-4 rounded-lg shadow-sm text-sm transition flex items-center">
                                <i class="fas fa-check mr-2"></i> Valider Retour
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-10 text-center">
                <i class="fas fa-check-circle text-5xl text-emerald-100 mb-4"></i>
                <p class="text-gray-500 font-medium">Aucun véhicule à retourner.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- History Section -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
             <span class="bg-white p-2 rounded-lg shadow-sm mr-3 text-gray-600"><i class="fas fa-history"></i></span>
             Historique Récent
        </h2>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="divide-y divide-gray-100">
                <?php foreach ($historyRentals as $h): ?>
                <div class="p-4 flex items-center hover:bg-gray-50 transition">
                    <div class="flex-shrink-0 mr-4">
                        <div class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">
                            <i class="fas fa-archive"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">
                            <?php echo htmlspecialchars($h['marque'] . ' ' . $h['modele']); ?>
                        </p>
                        <p class="text-xs text-gray-500 truncate">
                            Client: <?php echo htmlspecialchars($h['client_nom']); ?>
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="inline-block px-2 py-1 text-xs font-semibold leading-none text-gray-500 bg-gray-100 rounded-full">
                            Terminée
                        </span>
                        <p class="text-xs text-gray-400 mt-1"><?php echo $h['date_fin']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
