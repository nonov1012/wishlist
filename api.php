<?php
require_once 'config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Ajouter un item
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $photo = trim($_POST['photo'] ?? '');
    $price = !empty($_POST['price']) ? floatval($_POST['price']) : null;
    $link = trim($_POST['link'] ?? '');

    try {
        $stmt = $pdo->prepare("INSERT INTO wishlist_items (user_id, name, description, photo, price, link) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            getUserId(),
            !empty($name) ? $name : null,
            !empty($description) ? $description : null,
            !empty($photo) ? $photo : null,
            $price,
            !empty($link) ? $link : null
        ]);

        echo json_encode([
            'success' => true,
            'message' => 'Item ajouté avec succès',
            'item_id' => $pdo->lastInsertId()
        ]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout']);
    }
}

// Modifier un item
elseif ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = intval($_POST['item_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $photo = trim($_POST['photo'] ?? '');
    $price = !empty($_POST['price']) ? floatval($_POST['price']) : null;
    $link = trim($_POST['link'] ?? '');

    try {
        $stmt = $pdo->prepare("UPDATE wishlist_items SET name = ?, description = ?, photo = ?, price = ?, link = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([
            !empty($name) ? $name : null,
            !empty($description) ? $description : null,
            !empty($photo) ? $photo : null,
            $price,
            !empty($link) ? $link : null,
            $item_id,
            getUserId()
        ]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Item modifié avec succès']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Item non trouvé ou non modifié']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la modification']);
    }
}

// Supprimer un item
elseif ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = intval($_POST['item_id'] ?? 0);

    try {
        $stmt = $pdo->prepare("DELETE FROM wishlist_items WHERE id = ? AND user_id = ?");
        $stmt->execute([$item_id, getUserId()]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Item supprimé avec succès']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Item non trouvé']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
    }
}

// Récupérer un item pour édition
elseif ($action === 'get' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $item_id = intval($_GET['item_id'] ?? 0);

    try {
        $stmt = $pdo->prepare("SELECT * FROM wishlist_items WHERE id = ? AND user_id = ?");
        $stmt->execute([$item_id, getUserId()]);
        $item = $stmt->fetch();

        if ($item) {
            echo json_encode(['success' => true, 'item' => $item]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Item non trouvé']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la récupération']);
    }
}

else {
    echo json_encode(['success' => false, 'message' => 'Action non valide']);
}
?>
