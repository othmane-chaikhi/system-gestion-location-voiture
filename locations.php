<?php
require_once 'config/database.php';
include 'includes/header.php';

$message = '';

if (isset($_POST['add_location'])) {
    $voiture_id = $_POST['voiture_id'];
    $client_id = $_POST['client_id'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];

    if (strtotime($date_fin) <= strtotime($date_debut)) {
        $message = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded shadow-sm">La date de fin doit être après le début.</div>';
    } else {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("SELECT prix_jour FROM voitures WHERE id = ? AND statut = 'Disponible'");
            $stmt->execute([$voiture_id]);
            $car = $stmt->fetch();

            if (!$car) throw new Exception("Voiture indisponible.");

            $days = (new DateTime($date_debut))->diff(new DateTime($date_fin))->days;
            $prix_total = $days * $car['prix_jour'];

            $stmt = $pdo->prepare("INSERT INTO locations (voiture_id, client_id, date_debut, date_fin, prix_total, statut) VALUES (?, ?, ?, ?, ?, 'En cours')");
            $stmt->execute([$voiture_id, $client_id, $date_debut, $date_fin, $prix_total]);

            $pdo->prepare("UPDATE voitures SET statut = 'Louée' WHERE id = ?")->execute([$voiture_id]);
            $pdo->commit();
            $message = '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded shadow-sm">Location créée. Total: <b>' . number_format($prix_total, 2) . ' DH</b></div>';
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded shadow-sm">Erreur : ' . $e->getMessage() . '</div>';
        }
    }
}

$available_cars = $pdo->query("SELECT * FROM voitures WHERE statut = 'Disponible'")->fetchAll();
$clients = $pdo->query("SELECT * FROM clients ORDER BY nom")->fetchAll();
$locations = $pdo->query("SELECT l.*, v.marque, v.modele, c.nom as client_nom FROM locations l JOIN voitures v ON l.voiture_id = v.id JOIN clients c ON l.client_id = c.id WHERE l.statut = 'En cours' ORDER BY l.date_debut DESC")->fetchAll();
?>

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Gestion des Locations</h1>
    <p class="text-gray-500 text-sm mt-1">Créez de nouveaux contrats et suivez les locations en cours.</p>
</div>

<?php echo $message; ?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <!-- Form Card -->
    <div class="col-span-1 bg-white rounded-xl shadow-md border border-gray-100 p-6 h-fit sticky top-24">
        <h2 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b flex items-center">
            <i class="fas fa-file-signature text-indigo-500 mr-2"></i> Nouvelle Location
        </h2>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-gray-700 text-xs font-bold mb-1 uppercase tracking-wide">Voiture</label>
                <div class="relative">
                    <select name="voiture_id" required class="block appearance-none w-full bg-gray-50 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-indigo-500 transition">
                        <option value="">-- Choisir véhicule --</option>
                        <?php foreach ($available_cars as $car): ?>
                            <option value="<?php echo $car['id']; ?>"><?php echo htmlspecialchars($car['marque'] . ' ' . $car['modele']); ?> (<?php echo $car['prix_jour']; ?> DH/j)</option>
                        <?php endforeach; ?>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>

            <div>
                 <label class="block text-gray-700 text-xs font-bold mb-1 uppercase tracking-wide">Client</label>
                 <div class="relative">
                    <select name="client_id" required class="block appearance-none w-full bg-gray-50 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-indigo-500 transition">
                        <option value="">-- Choisir client --</option>
                        <?php foreach ($clients as $client): ?>
                            <option value="<?php echo $client['id']; ?>"><?php echo htmlspecialchars($client['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                     <label class="block text-gray-700 text-xs font-bold mb-1 uppercase tracking-wide">Début</label>
                    <input type="date" name="date_debut" required value="<?php echo date('Y-m-d'); ?>" class="appearance-none block w-full bg-gray-50 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-indigo-500 transition">
                </div>
                <div>
                     <label class="block text-gray-700 text-xs font-bold mb-1 uppercase tracking-wide">Fin</label>
                    <input type="date" name="date_fin" required class="appearance-none block w-full bg-gray-50 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-indigo-500 transition">
                </div>
            </div>

            <button type="submit" name="add_location" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5 mt-4">
                Valider Contrat
            </button>
        </form>
    </div>

    <!-- Active List -->
    <div class="col-span-1 md:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-sm font-bold text-gray-700 uppercase tracking-wide">Locations en cours</h2>
                <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full"><?php echo count($locations); ?> Actives</span>
            </div>
            
            <?php if (count($locations) > 0): ?>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <tbody class="text-gray-700 text-sm">
                        <?php foreach ($locations as $loc): ?>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-500 mr-4">
                                        <i class="fas fa-key"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900"><?php echo htmlspecialchars($loc['marque'] . ' ' . $loc['modele']); ?></div>
                                        <div class="text-gray-500 text-xs">Client: <?php echo htmlspecialchars($loc['client_nom']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-gray-500 uppercase font-semibold">Période</div>
                                <div class="flex flex-col text-xs mt-1">
                                    <span><i class="fas fa-arrow-right text-green-500 mr-1"></i> <?php echo $loc['date_debut']; ?></span>
                                    <span><i class="fas fa-arrow-left text-red-500 mr-1"></i> <?php echo $loc['date_fin']; ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="text-lg font-bold text-gray-800"><?php echo number_format($loc['prix_total'], 0); ?> DH</div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                    En cours
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="p-8 text-center text-gray-400">
                    <i class="fas fa-clipboard-list text-4xl mb-3 opacity-30"></i>
                    <p>Aucune location active actuellement.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
