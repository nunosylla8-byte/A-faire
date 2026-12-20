<?php require_once 'ensemble.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etudiant221 - Liste des classes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased">

    <?php include 'menu.php'; ?>

    <main class="max-w-5xl mx-auto px-6 py-8">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Liste des classes</h1>
                <p class="text-sm text-slate-500">
                    Nombre de classes : <?= count($_SESSION['Classe']) ?>
                </p>
            </div>
            <a href="ajouter_classe.php" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                <span>+ Ajouter une classe</span>
            </a>
        </div>

        <?php if (empty($_SESSION['Classe'])): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 py-12 px-6 text-center text-slate-400">
                Aucune classe enregistrée pour le moment.
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php foreach ($_SESSION['Classe'] as $c): ?>
                    <?php
                        // On retrouve le nom de la filiere grace a son code
                        $nom_filiere = "—";
                        foreach ($_SESSION['Filiere'] as $f) {
                            if ($f['code'] == $c['filiere']) {
                                $nom_filiere = $f['nom'];
                            }
                        }

                        // On retrouve le libelle du niveau grace a son code
                        $libelle_niveau = "—";
                        foreach ($_SESSION['Niveau'] as $n) {
                            if ($n['code'] == $c['niveau']) {
                                $libelle_niveau = $n['libelle'];
                            }
                        }
                    ?>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col gap-3">
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="text-lg font-bold text-slate-900"><?= $c['nom'] ?></h2>
                            <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1.5 rounded-lg"><?= $c['niveau'] ?></span>
                        </div>
                        <p class="text-xs font-semibold text-slate-400"><?= $c['code'] ?></p>

                        <div class="text-sm text-slate-600 space-y-1">
                            <p>Filière : <span class="font-semibold text-slate-900"><?= $nom_filiere ?></span></p>
                            <p>Niveau : <span class="font-semibold text-slate-900"><?= $libelle_niveau ?></span></p>
                            <p>Capacité : <span class="font-semibold text-slate-900"><?= $c['capacite'] ?> places</span></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>

</body>
</html>