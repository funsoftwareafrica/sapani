<?php
session_start();
include 'includes/db.php';

// Rediriger si l'utilisateur n'est pas connecté ou si la requête n'est pas de type POST.
if (!isset($_SESSION['user']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: connexion.php');
    exit();
}

$userId = $_SESSION['user']['id'];
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$profilePicturePath = null;

// Gérer les messages de session
function setSessionMessage($type, $text) {
    $_SESSION['message'] = '<div class="alert alert-' . $type . '">' . $text . '</div>';
}

try {
    // Valider les champs obligatoires
    if (empty($name) || empty($email)) {
        setSessionMessage('danger', 'Veuillez remplir tous les champs obligatoires.');
        header('Location: modifier_profil.php');
        exit();
    }

    // Gérer l'upload de la photo de profil (facultatif)
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
        $fileName = $_FILES['profile_picture']['name'];
        $fileSize = $_FILES['profile_picture']['size'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $uploadFileDir = 'uploads/profiles/';
        if (!is_dir($uploadFileDir)) {
            mkdir($uploadFileDir, 0755, true);
        }

        $newFileName = uniqid() . '.' . $fileExtension;
        $destPath = $uploadFileDir . $newFileName;

        // Vérifier le type et la taille du fichier
        $allowedFileTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($fileExtension, $allowedFileTypes) || $fileSize > 5000000) {
            setSessionMessage('danger', 'Type de fichier non autorisé ou taille trop grande (max 5 Mo).');
            header('Location: modifier_profil.php');
            exit();
        }

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $profilePicturePath = $destPath;
        } else {
            setSessionMessage('danger', 'Erreur lors du téléchargement de l\'image.');
            header('Location: modifier_profil.php');
            exit();
        }
    }

    // Vérifier l'unicité de l'e-mail, sauf si l'e-mail n'a pas été modifié
    if ($email !== $_SESSION['user']['email']) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $userId]);
        if ($stmt->fetch()) {
            setSessionMessage('danger', 'Cette adresse e-mail est déjà utilisée par un autre compte.');
            header('Location: modifier_profil.php');
            exit();
        }
    }

    // Construire dynamiquement la requête SQL
    $updateFields = [];
    $updateParams = [];

    $updateFields[] = "name = ?";
    $updateParams[] = $name;

    $updateFields[] = "email = ?";
    $updateParams[] = $email;

    if (!empty($password)) {
        $updateFields[] = "password = ?";
        $updateParams[] = password_hash($password, PASSWORD_DEFAULT);
    }
    
    if ($profilePicturePath) {
        $updateFields[] = "profile_picture = ?";
        $updateParams[] = $profilePicturePath;
    }

    $sql = "UPDATE users SET " . implode(", ", $updateFields) . " WHERE id = ?";
    $updateParams[] = $userId;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($updateParams);

    // Mettre à jour les données de la session
    $_SESSION['user']['name'] = $name;
    $_SESSION['user']['email'] = $email;
    if ($profilePicturePath) {
        $_SESSION['user']['profile_picture'] = $profilePicturePath;
    }

    setSessionMessage('success', 'Votre profil a été mis à jour avec succès !');
    header('Location: profil.php');
    exit();

} catch (PDOException $e) {
    setSessionMessage('danger', 'Une erreur est survenue lors de la mise à jour du profil.');
    header('Location: modifier_profil.php');
    exit();
}