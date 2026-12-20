<?php require_once 'ensemble.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etudiant221 - Ajouter une filière</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased">

    <?php include 'menu.php'; ?>

    <main class="max-w-xl mx-auto px-6 py-10">
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-900">Ajouter une filière</h1>
                <p class="text-sm text-slate-500 mt-1">Le code et le nom sont obligatoires. Le responsable et la description sont facultatifs.</p>
            </div>

            <?php if ($erreur != ""): ?>
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-lg mb-6 text-sm font-medium">
                    <?= $erreur ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Code</label>
                    <input type="text" name="code" value="<?= htmlspecialchars($_POST['code'] ?? '') ?>" placeholder="Ex: INFO"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nom de la filière</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" placeholder="Ex: Informatique"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Responsable <span class="font-normal text-slate-400">(facultatif)</span></label>
                    <input type="text" name="responsable" value="<?= htmlspecialchars($_POST['responsable'] ?? '') ?>" placeholder="Ex: Dr. Moussa Diallo"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Description <span class="font-normal text-slate-400">(facultative)</span></label>
                    <textarea name="description" rows="3" placeholder="Ex: Formation en développement logiciel"
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none transition"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>

                <div class="flex items-center gap-3 pt-3">
                    <button type="submit" name="btn_filiere"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-xl shadow-sm transition">
                        Enregistrer
                    </button>
                    <a href="filieres.php"
                       class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-sm transition">
                        Retour
                    </a>
                </div>
            </form>
        </div>
    </main>

</body>
</html>