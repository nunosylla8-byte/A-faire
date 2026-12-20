<?php require_once 'ensemble.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etudiant221 - Liste des étudiants</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased">
    <?php include 'menu.php'; ?>

    <!-- Contenu principal -->
    <main class="max-w-5xl mx-auto px-6 py-8">

        <!-- En-tête de section + Bouton Ajouter -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Liste des étudiants</h1>
                <p class="text-sm text-slate-500">Gestion et consultation des étudiants inscrits</p>
            </div>

            <a href="ajouter.php" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                <span>+ Ajouter un étudiant</span>
            </a>
        </div>

        <!-- Carte contenant le tableau -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100 border-b border-slate-200 text-slate-600 text-xs uppercase tracking-wider">
                            <th class="py-3.5 px-6 font-semibold">Nom</th>
                            <th class="py-3.5 px-6 font-semibold">Prénom</th>
                            <th class="py-3.5 px-6 font-semibold">Email</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php if (empty($_SESSION['Etudiant'])): ?>
                            <tr>
                                <td colspan="3" class="py-10 px-6 text-center text-slate-400">
                                    Aucun étudiant enregistré pour le moment.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($_SESSION['Etudiant'] as $E): ?>
                                <tr class="hover:bg-blue-50/50 transition">
                                    <td class="py-4 px-6 font-semibold text-slate-900 uppercase"><?= $E['nom'] ?></td>
                                    <td class="py-4 px-6 text-slate-700"><?= $E['prenom'] ?></td>
                                    <td class="py-4 px-6">
                                        <span class="inline-block bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-medium">
                                            <?= $E['email'] ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</body>
</html>