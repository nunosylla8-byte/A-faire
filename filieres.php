<?php require_once 'ensemble.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etudiant221 - Liste des filières</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased">

    <?php include 'menu.php'; ?>

    <main class="max-w-5xl mx-auto px-6 py-8">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Liste des filières</h1>
                <p class="text-sm text-slate-500">
                    Nombre de filières : <?= count($_SESSION['Filiere']) ?>
                </p>
            </div>
            <a href="ajouter_filiere.php" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                <span>+ Ajouter une filière</span>
            </a>
        </div>

        <?php if (empty($_SESSION['Filiere'])): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 py-12 px-6 text-center text-slate-400">
                Aucune filière enregistrée pour le moment.
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php foreach ($_SESSION['Filiere'] as $f): ?>
                    <?php
                        // On compte les classes de cette filiere
                        $nb = 0;
                        foreach ($_SESSION['Classe'] as $c) {
                            if ($c['filiere'] == $f['code']) {
                                $nb++;
                            }
                        }
                    ?>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col gap-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1.5 rounded-lg"><?= $f['code'] ?></span>
                            <span class="bg-slate-100 text-slate-600 text-xs font-medium px-3 py-1 rounded-full">
                                Classes : <?= $nb ?>
                            </span>
                        </div>
                        <h2 class="text-lg font-bold text-slate-900"><?= $f['nom'] ?></h2>
                        <?php if ($f['responsable'] != ""): ?>
                            <p class="text-sm font-medium text-blue-700">Responsable : <?= $f['responsable'] ?></p>
                        <?php endif; ?>
                        <?php if ($f['description'] != ""): ?>
                            <p class="text-sm text-slate-500"><?= $f['description'] ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>

</body>
</html>