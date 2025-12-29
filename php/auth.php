<?php
session_start();
require_once 'config.php';

// Assurer la connexion à la BDD
$db = connectDB();

$action = isset($_GET['action']) ? $_GET['action'] : '';

// Initialiser les messages d'erreur et de succès
if (!isset($_SESSION['errors'])) {
    $_SESSION['errors'] = [];
}
if (!isset($_SESSION['success_message'])) {
    $_SESSION['success_message'] = '';
}

switch ($action) {
    case 'register':
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validation simple
        if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
            $_SESSION['errors'][] = "Tous les champs sont obligatoires.";
            header('Location: ../register.php');
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['errors'][] = "L'adresse email n'est pas valide.";
            header('Location: ../register.php');
            exit();
        }

        // Vérifier si l'email existe déjà
        $stmt = $db->prepare("SELECT id FROM lecteurs WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $_SESSION['errors'][] = "Cette adresse email est déjà utilisée.";
            $stmt->close();
            header('Location: ../register.php');
            exit();
        }
        $stmt->close();

        // Hasher le mot de passe
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insérer l'utilisateur avec le rôle par défaut 'user'
        $stmt = $db->prepare("INSERT INTO lecteurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, 'user')");
        $stmt->bind_param('ssss', $nom, $prenom, $email, $hashed_password);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
            header('Location: ../login.php');
        } else {
            $_SESSION['errors'][] = "Une erreur est survenue lors de l'inscription.";
            header('Location: ../register.php');
        }
        $stmt->close();
        exit();

    case 'login':
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['errors'][] = "L'email et le mot de passe sont obligatoires.";
            header('Location: ../login.php');
            exit();
        }

        // Récupérer l'utilisateur
        $stmt = $db->prepare("SELECT id, nom, prenom, email, mot_de_passe, role FROM lecteurs WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        // Vérifier le mot de passe
        if ($user && password_verify($password, $user['mot_de_passe'])) {
            // Connexion réussie
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_prenom'] = $user['prenom'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role']; // Stocker le rôle dans la session
            
            // Redirection en fonction du rôle
            if ($user['role'] === 'admin') {
                header('Location: ../admin.php');
            } else {
                $redirect_url = $_SESSION['redirect_url'] ?? '../index.php';
                unset($_SESSION['redirect_url']);
                header("Location: $redirect_url");
            }

        } else {
            $_SESSION['errors'][] = "Email ou mot de passe incorrect.";
            header('Location: ../login.php');
        }
        exit();

    case 'logout':
        // Détruire toutes les variables de session
        $_SESSION = array();

        // Si vous voulez détruire complètement la session, effacez également
        // le cookie de session.
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Finalement, on détruit la session.
        session_destroy();

        header('Location: ../index.php');
        exit();

    default:
        header('Location: ../index.php');
        exit();
}

$db->close();
?>