<?php
require_once 'config/database.php';
include 'includes/header.php';

$message = '';

// Handle Delete
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM voitures WHERE id = ?");
        $stmt->execute([$id]);
        $message = '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded shadow-sm relative" role="alert"><span class="block sm:inline">Voiture supprimée avec succès.</span></div>';
    } catch (PDOException $e) {
        $message = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded shadow-sm relative" role="alert"><span class="block sm:inline">Erreur : ' . $e->getMessage() . '</span></div>';
    }
}

// Handle Add
if (isset($_POST['add_voiture'])) {
    $marque = $_POST['marque'];
    $modele = $_POST['modele'];
    $annee = $_POST['annee'];
    $prix_jour = $_POST['prix_jour'];
    $statut = $_POST['statut'];

    try {
        $stmt = $pdo->prepare("INSERT INTO voitures (marque, modele, annee, prix_jour, statut) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$marque, $modele, $annee, $prix_jour, $statut]);
        $message = '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded shadow-sm relative" role="alert"><span class="block sm:inline">Voiture ajoutée avec succès.</span></div>';
    } catch (PDOException $e) {
        $message = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded shadow-sm relative" role="alert"><span class="block sm:inline">Erreur : ' . $e->getMessage() . '</span></div>';
    }
}

$voitures = $pdo->query("SELECT * FROM voitures ORDER BY created_at DESC")->fetchAll();
?>

<?php echo $message; ?>

<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Voitures</h1>
        <p class="text-gray-500 text-sm mt-1">Ajoutez et gérez votre parc automobile.</p>
    </div>
    <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 flex items-center">
        <i class="fas fa-plus mr-2"></i> Nouvelle Voiture
    </button>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider font-semibold border-b border-gray-200">
                    <th class="px-6 py-4 text-left">Marque & Modèle</th>
                    <th class="px-6 py-4 text-center">Année</th>
                    <th class="px-6 py-4 text-center">Prix / Jour</th>
                    <th class="px-6 py-4 text-center">Statut</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                <?php foreach ($voitures as $v): ?>
                <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors duration-150 table-row-hover bg-white">
                    <td class="px-6 py-4 flex items-center whitespace-nowrap">
                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 mr-3">
                            <i class="fas fa-car"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-base"><?php echo htmlspecialchars($v['marque']); ?></p>
                            <p class="text-xs text-gray-500"><?php echo htmlspecialchars($v['modele']); ?></p>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-gray-100 text-gray-600 py-1 px-3 rounded text-xs font-medium border border-gray-200"><?php echo htmlspecialchars($v['annee']); ?></span>
                    </td>
                    <td class="px-6 py-4 text-center font-bold text-gray-700">
                        <?php echo number_format($v['prix_jour'], 2); ?> <span class="text-xs font-normal text-gray-500">DH</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <?php if ($v['statut'] == 'Disponible'): ?>
                            <span class="bg-emerald-100 text-emerald-700 py-1 px-3 rounded-full text-xs font-semibold flex items-center justify-center w-24 mx-auto border border-emerald-200">
                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5"></span> Disponible
                            </span>
                        <?php else: ?>
                            <span class="bg-rose-100 text-rose-700 py-1 px-3 rounded-full text-xs font-semibold flex items-center justify-center w-24 mx-auto border border-rose-200">
                                <span class="w-1.5 h-1.5 bg-rose-500 rounded-full mr-1.5"></span> Louée
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <form method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette voiture ?');" class="inline-block">
                            <input type="hidden" name="delete_id" value="<?php echo $v['id']; ?>">
                            <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors duration-200 p-2 rounded-full hover:bg-red-50">
                                <i class="far fa-trash-alt text-lg"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modern Modal -->
<div id="addModal" class="fixed inset-0 z-50 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity backdrop-filter backdrop-blur-sm" onclick="document.getElementById('addModal').classList.add('hidden')"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100 sm:mx-0 sm:h-10 sm:w-10">
                        <i class="fas fa-car text-indigo-600"></i>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Ajouter une Voiture</h3>
                        <div class="mt-4">
                            <form method="POST" class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-1">Marque</label>
                                        <input type="text" name="marque" required class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-1">Modèle</label>
                                        <input type="text" name="modele" required class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-1">Année</label>
                                        <input type="number" name="annee" required class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-1">Prix/Jour (DH)</label>
                                        <input type="number" step="0.01" name="prix_jour" required class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Statut Initial</label>
                                    <select name="statut" class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition bg-white">
                                        <option value="Disponible">Disponible</option>
                                        <option value="Louée">Louée</option>
                                    </select>
                                </div>
                                
                                <div class="mt-5 sm:mt-8 sm:flex sm:flex-row-reverse pt-4 border-t">
                                    <button type="submit" name="add_voiture" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                                        Ajouter
                                    </button>
                                    <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Annuler
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
