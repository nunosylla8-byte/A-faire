<?php
session_start();

// 1. Les tableaux en session (crees une seule fois, a la premiere visite)
if (!isset($_SESSION['Etudiant'])) {
    $_SESSION['Etudiant'] = [];
}
if (!isset($_SESSION['Filiere'])) {
    $_SESSION['Filiere'] = [];
}
if (!isset($_SESSION['Niveau'])) {
    $_SESSION['Niveau'] = [];
}
if (!isset($_SESSION['Classe'])) {
    $_SESSION['Classe'] = [];
}

$erreur = "";

// 2. Ajouter un etudiant (avec Regex)
if (isset($_POST['btn_etudiant'])) {
    $nom  =  $_POST['nom'];
    $prenom  =  $_POST['prenom'];
    $email =  $_POST['email'];

   if (!preg_match('/^[a-zA-ZÀ-ÿ\s\-]{2,40}$/', $nom)) {
        $erreur = "Le nom est invalide (lettres uniquement, 2 à 40 caractères).";
    } elseif (!preg_match('/^[a-zA-ZÀ-ÿ\s\-]{2,40}$/', $prenom)) {
        $erreur = "Le prénom est invalide (lettres uniquement, 2 à 40 caractères).";
    } elseif (!preg_match('/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/', $email)){
        $erreur = "L'adresse email est invalide (ex: nom@exemple.com).";
    } else {
        // Enregistrement dans le tableau de session
        $_SESSION['Etudiant'][] = [
            'nom'    => htmlspecialchars($nom),
            'prenom' => htmlspecialchars($prenom),
            'email' => htmlspecialchars($email)
        ];

        header('Location: index.php');
        exit;
    }
}

// 3. Ajouter une filiere (avec Regex)
if (isset($_POST['btn_filiere'])) {
    $code        = strtoupper(trim($_POST['code']));
    $nom         = trim($_POST['nom']);
    $responsable = trim($_POST['responsable']);
    $description = trim($_POST['description']);

    // On regarde si ce code existe deja dans les filieres
    $code_existe = false;
    foreach ($_SESSION['Filiere'] as $f) {
        if ($f['code'] == $code) {
            $code_existe = true;
        }
    }

    if (!preg_match('/^[A-Z0-9\-]{2,10}$/', $code)) {
        $erreur = "Le code est invalide (2 à 10 caractères : lettres, chiffres ou tiret).";
    } elseif ($code_existe) {
        $erreur = "Ce code de filière existe déjà.";
    } elseif (!preg_match('/^[a-zA-ZÀ-ÿ\s\-]{2,40}$/', $nom)) {
        $erreur = "Le nom est invalide (lettres uniquement, 2 à 40 caractères).";
    } elseif ($responsable != "" && !preg_match('/^[a-zA-ZÀ-ÿ\s\-\.]{2,40}$/', $responsable)) {
        $erreur = "Le nom du responsable est invalide (lettres uniquement, 2 à 40 caractères).";
    } elseif (strlen($description) > 200) {
        $erreur = "La description est trop longue (200 caractères maximum).";
    } else {
        // Enregistrement dans le tableau de session
        $_SESSION['Filiere'][] = [
            'code'        => $code,
            'nom'         => htmlspecialchars($nom),
            'responsable' => htmlspecialchars($responsable),
            'description' => htmlspecialchars($description)
        ];

        header('Location: filieres.php');
        exit;
    }
}

// 4. Ajouter un niveau (avec Regex)
if (isset($_POST['btn_niveau'])) {
    $code    = strtoupper(trim($_POST['code']));
    $libelle = trim($_POST['libelle']);

    // On regarde si ce code existe deja dans les niveaux
    $code_existe = false;
    foreach ($_SESSION['Niveau'] as $n) {
        if ($n['code'] == $code) {
            $code_existe = true;
        }
    }

    if (!preg_match('/^[A-Z0-9\-]{2,10}$/', $code)) {
        $erreur = "Le code est invalide (2 à 10 caractères : lettres, chiffres ou tiret). Ex : L1";
    } elseif ($code_existe) {
        $erreur = "Ce code de niveau existe déjà.";
    } elseif (!preg_match('/^[a-zA-Z0-9À-ÿ\s\-]{2,30}$/', $libelle)) {
        $erreur = "Le libellé est invalide (2 à 30 caractères). Ex : Licence 1";
    } else {
        // Enregistrement dans le tableau de session
        $_SESSION['Niveau'][] = [
            'code'    => $code,
            'libelle' => htmlspecialchars($libelle)
        ];

        header('Location: niveaux.php');
        exit;
    }
}

// 5. Ajouter une classe (avec Regex)
if (isset($_POST['btn_classe'])) {
    $code     = strtoupper(trim($_POST['code']));
    $nom      = trim($_POST['nom']);
    $filiere  = $_POST['filiere'];
    $niveau   = $_POST['niveau'];
    $capacite = trim($_POST['capacite']);

    // Ce code de classe existe-t-il deja ?
    $code_existe = false;
    foreach ($_SESSION['Classe'] as $c) {
        if ($c['code'] == $code) {
            $code_existe = true;
        }
    }

    // La filiere choisie existe-t-elle vraiment ?
    $filiere_existe = false;
    foreach ($_SESSION['Filiere'] as $f) {
        if ($f['code'] == $filiere) {
            $filiere_existe = true;
        }
    }

    // Le niveau choisi existe-t-il vraiment ?
    $niveau_existe = false;
    foreach ($_SESSION['Niveau'] as $n) {
        if ($n['code'] == $niveau) {
            $niveau_existe = true;
        }
    }

    if (!preg_match('/^[A-Z0-9\-]{2,15}$/', $code)) {
        $erreur = "Le code est invalide (2 à 15 caractères : lettres, chiffres ou tiret). Ex : INFO-L1-A";
    } elseif ($code_existe) {
        $erreur = "Ce code de classe existe déjà.";
    } elseif (!preg_match('/^[a-zA-Z0-9À-ÿ\s\-]{2,40}$/', $nom)) {
        $erreur = "Le nom est invalide (2 à 40 caractères). Ex : INFO L1 Groupe A";
    } elseif (!$filiere_existe) {
        $erreur = "Choisissez une filière dans la liste.";
    } elseif (!$niveau_existe) {
        $erreur = "Choisissez un niveau dans la liste.";
    } elseif (!preg_match('/^[1-9][0-9]{0,2}$/', $capacite)) {
        $erreur = "La capacité doit être un nombre entier entre 1 et 999.";
    } else {
        // Enregistrement dans le tableau de session
        // On garde seulement le CODE de la filiere et du niveau
        $_SESSION['Classe'][] = [
            'code'     => $code,
            'nom'      => htmlspecialchars($nom),
            'filiere'  => $filiere,
            'niveau'   => $niveau,
            'capacite' => (int)$capacite
        ];

        header('Location: classes.php');
        exit;
    }
}
?>