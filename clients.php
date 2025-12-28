<?php
require_once 'config/database.php';
include 'includes/header.php';

$message = '';

if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM clients WHERE id = ?");
        $stmt->execute([$id]);
        $message = '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded shadow-sm" role="alert">Client supprimé avec succès.</div>';
    } catch (PDOException $e) {
        $message = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded shadow-sm" role="alert">Erreur : ' . $e->getMessage() . '</div>';
    }
}

if (isset($_POST['add_client'])) {
    $nom = $_POST['nom'];
    $telephone = $_POST['telephone'];
    $cin = $_POST['cin'];

    try {
        $stmt = $pdo->prepare("INSERT INTO clients (nom, telephone, cin) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $telephone, $cin]);
        $message = '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded shadow-sm" role="alert">Client ajouté avec succès.</div>';
    } catch (PDOException $e) {
        $message = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded shadow-sm" role="alert">Erreur : ' . $e->getMessage() . '</div>';
    }
}

$clients = $pdo->query("SELECT * FROM clients ORDER BY created_at DESC")->fetchAll();
?>

<?php echo $message; ?>

<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Clients</h1>
        <p class="text-gray-500 text-sm mt-1">Base de données clientèle.</p>
    </div>
    <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 flex items-center">
        <i class="fas fa-user-plus mr-2"></i> Nouveau Client
    </button>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider font-semibold border-b border-gray-200">
                    <th class="px-6 py-4 text-left">Nom Complet</th>
                    <th class="px-6 py-4 text-center">Téléphone</th>
                    <th class="px-6 py-4 text-center">CIN</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                <?php foreach ($clients as $c): ?>
                <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors duration-150 table-row-hover bg-white">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 mr-3">
                                <span class="font-bold text-lg"><?php echo strtoupper(substr($c['nom'], 0, 1)); ?></span>
                            </div>
                            <div class="font-medium text-gray-900"><?php echo htmlspecialchars($c['nom']); ?></div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center font-mono text-gray-600 text-xs bg-gray-50 rounded mx-2 bg-opacity-50">
                        <?php echo htmlspecialchars($c['telephone']); ?>
                    </td>
                    <td class="px-6 py-4 text-center font-semibold text-gray-700">
                        <?php echo htmlspecialchars($c['cin']); ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <form method="POST" onsubmit="return confirm('Supprimer ce client ?');" class="inline-block">
                            <input type="hidden" name="delete_id" value="<?php echo $c['id']; ?>">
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

<!-- Add Modal -->
<div id="addModal" class="fixed inset-0 z-50 overflow-y-auto hidden" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity backdrop-filter backdrop-blur-sm" onclick="document.getElementById('addModal').classList.add('hidden')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                        <i class="fas fa-user-plus text-blue-600"></i>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Ajouter un Client</h3>
                        <div class="mt-4 space-y-4">
                            <form method="POST">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Nom Complet</label>
                                    <input type="text" name="nom" required class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">Téléphone</label>
                                    <input type="text" name="telephone" required class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-1">CIN</label>
                                    <input type="text" name="cin" required class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                                </div>
                                <div class="mt-5 sm:mt-8 sm:flex sm:flex-row-reverse pt-4 border-t border-gray-100">
                                    <button type="submit" name="add_client" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                                        Enregistrer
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
