<?php require_once 'ensemble.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etudiant221 - Liste des niveaux</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased">

    <?php include 'menu.php'; ?>

    <main class="max-w-5xl mx-auto px-6 py-8">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Liste des niveaux</h1>
                <p class="text-sm text-slate-500">
                    Nombre de niveaux : <?= count($_SESSION['Niveau']) ?>
                </p>
            </div>
            <a href="ajouter_niveau.php" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                <span>+ Ajouter un niveau</span>
            </a>
        </div>

        <?php if (empty($_SESSION['Niveau'])): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 py-12 px-6 text-center text-slate-400">
                Aucun niveau enregistré pour le moment.
            </div>
        <?php else: ?>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-5">
                <?php foreach ($_SESSION['Niveau'] as $n): ?>
                    <?php
                        // On compte les classes de ce niveau
                        $nb = 0;
                        foreach ($_SESSION['Classe'] as $c) {
                            if ($c['niveau'] == $n['code']) {
                                $nb++;
                            }
                        }
                    ?>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col items-center text-center gap-2">
                        <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-700 font-extrabold text-xl flex items-center justify-center">
                            <?= $n['code'] ?>
                        </div>
                        <h2 class="text-base font-bold text-slate-900"><?= $n['libelle'] ?></h2>
                        <p class="text-xs text-slate-500">Classes : <?= $nb ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>

</body>
</html>