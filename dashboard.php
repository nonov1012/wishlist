<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: auth.php');
    exit;
}

// Récupérer les informations de l'utilisateur
$stmt = $pdo->prepare("SELECT username, share_token FROM users WHERE id = ?");
$stmt->execute([getUserId()]);
$user = $stmt->fetch();

// Récupérer les items de la wishlist
$stmt = $pdo->prepare("SELECT * FROM wishlist_items WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([getUserId()]);
$items = $stmt->fetchAll();

// Obtenir le répertoire actuel de manière dynamique
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$script_dir = dirname($_SERVER['PHP_SELF']);
$share_url = $protocol . "://" . $host . $script_dir . "/view.php?token=" . $user['share_token'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Wishlist - Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">🎁 Ma Wishlist</h1>
            <div class="nav-menu">
                <span class="username">Bonjour, <?= htmlspecialchars($user['username']) ?></span>
                <a href="logout.php" class="btn btn-secondary">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h2>Ma liste de souhaits</h2>
            <button class="btn btn-primary" id="addItemBtn">+ Ajouter un souhait</button>
        </div>

        <div class="share-section">
            <p>Partagez votre liste avec ce lien :</p>
            <div class="share-link-container">
                <input type="text" id="shareLink" value="<?= htmlspecialchars($share_url) ?>" readonly>
                <button class="btn btn-secondary" id="copyBtn">Copier</button>
            </div>
        </div>

        <div class="items-grid">
            <?php if (empty($items)): ?>
                <div class="empty-state">
                    <p>Votre liste est vide. Ajoutez votre premier souhait !</p>
                </div>
            <?php else: ?>
                <?php foreach ($items as $item): ?>
                    <div class="item-card" data-item-id="<?= $item['id'] ?>">
                        <?php if ($item['photo']): ?>
                            <div class="item-image" style="background-image: url('<?= htmlspecialchars($item['photo']) ?>')"></div>
                        <?php else: ?>
                            <div class="item-image item-image-placeholder">📦</div>
                        <?php endif; ?>

                        <div class="item-content">
                            <?php if ($item['name']): ?>
                                <h3 class="item-name"><?= htmlspecialchars($item['name']) ?></h3>
                            <?php endif; ?>

                            <?php if ($item['description']): ?>
                                <p class="item-description"><?= htmlspecialchars($item['description']) ?></p>
                            <?php endif; ?>

                            <div class="item-footer">
                                <?php if ($item['price']): ?>
                                    <span class="item-price"><?= number_format($item['price'], 2, ',', ' ') ?> €</span>
                                <?php endif; ?>

                                <?php if ($item['link']): ?>
                                    <a href="<?= htmlspecialchars($item['link']) ?>" target="_blank" class="item-link">Voir le produit</a>
                                <?php endif; ?>
                            </div>

                            <div class="item-actions">
                                <button class="btn-icon edit-btn" data-id="<?= $item['id'] ?>">✏️</button>
                                <button class="btn-icon delete-btn" data-id="<?= $item['id'] ?>">🗑️</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal pour ajouter/éditer un item -->
    <div id="itemModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Ajouter un souhait</h2>
            <form id="itemForm" enctype="multipart/form-data">
                <input type="hidden" name="item_id" id="itemId">

                <div class="form-group">
                    <label for="itemName">Nom</label>
                    <input type="text" name="name" id="itemName" placeholder="Ex: Nintendo Switch">
                </div>

                <div class="form-group">
                    <label for="itemDescription">Description</label>
                    <textarea name="description" id="itemDescription" rows="3" placeholder="Ex: Console de jeux vidéo"></textarea>
                </div>

                <div class="form-group">
                    <label for="itemPhoto">Photo (URL)</label>
                    <input type="url" name="photo" id="itemPhoto" placeholder="https://exemple.com/image.jpg">
                </div>

                <div class="form-group">
                    <label for="itemPrice">Prix (€)</label>
                    <input type="number" name="price" id="itemPrice" step="0.01" placeholder="299.99">
                </div>

                <div class="form-group">
                    <label for="itemLink">Lien vers le produit</label>
                    <input type="url" name="link" id="itemLink" placeholder="https://exemple.com/produit">
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" id="cancelBtn">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
