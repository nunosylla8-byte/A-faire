<?php require_once 'ensemble.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etudiant221 - Ajouter une classe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased">

    <?php include 'menu.php'; ?>

    <main class="max-w-xl mx-auto px-6 py-10">
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-900">Ajouter une classe</h1>
                <p class="text-sm text-slate-500 mt-1">Une classe appartient à une filière et à un niveau.</p>
            </div>

            <?php if (empty($_SESSION['Filiere']) || empty($_SESSION['Niveau'])): ?>
                <!-- Impossible de créer une classe sans filière ni niveau -->
                <div class="bg-amber-50 border-l-4 border-amber-500 text-amber-800 p-4 rounded-r-lg text-sm font-medium space-y-2">
                    <p>Avant d'ajouter une classe, il faut au moins une filière et un niveau.</p>
                    <p>
                        <?php if (empty($_SESSION['Filiere'])): ?>
                            <a href="ajouter_filiere.php" class="underline font-semibold">Ajouter une filière</a>
                        <?php endif; ?>
                        <?php if (empty($_SESSION['Niveau'])): ?>
                            <a href="ajouter_niveau.php" class="underline font-semibold ml-3">Ajouter un niveau</a>
                        <?php endif; ?>
                    </p>
                </div>
            <?php else: ?>

                <?php if ($erreur != ""): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-lg mb-6 text-sm font-medium">
                        <?= $erreur ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Code</label>
                        <input type="text" name="code" value="<?= htmlspecialchars($_POST['code'] ?? '') ?>" placeholder="Ex: INFO-L1-A"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nom de la classe</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" placeholder="Ex: INFO L1 Groupe A"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Filière</label>
                        <select name="filiere"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition">
                            <option value="">-- Choisir une filière --</option>
                            <?php foreach ($_SESSION['Filiere'] as $f): ?>
                                <option value="<?= $f['code'] ?>" <?php if (isset($_POST['filiere']) && $_POST['filiere'] == $f['code']) { echo 'selected'; } ?>>
                                    <?= $f['nom'] ?> (<?= $f['code'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Niveau</label>
                        <select name="niveau"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition">
                            <option value="">-- Choisir un niveau --</option>
                            <?php foreach ($_SESSION['Niveau'] as $n): ?>
                                <option value="<?= $n['code'] ?>" <?php if (isset($_POST['niveau']) && $_POST['niveau'] == $n['code']) { echo 'selected'; } ?>>
                                    <?= $n['libelle'] ?> (<?= $n['code'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Capacité (nombre de places)</label>
                        <input type="number" name="capacite" min="1" value="<?= htmlspecialchars($_POST['capacite'] ?? '') ?>" placeholder="Ex: 35"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition">
                    </div>

                    <div class="flex items-center gap-3 pt-3">
                        <button type="submit" name="btn_classe"
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-xl shadow-sm transition">
                            Enregistrer
                        </button>
                        <a href="classes.php"
                           class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-sm transition">
                            Retour
                        </a>
                    </div>
                </form>

            <?php endif; ?>
        </div>
    </main>

</body>
</html>