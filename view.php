<?php
require_once 'config.php';

$token = $_GET['token'] ?? '';
$user = null;
$items = [];

if (!empty($token)) {
    try {
        $stmt = $pdo->prepare("SELECT id, username FROM users WHERE share_token = ?");
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if ($user) {
            $stmt = $pdo->prepare("SELECT * FROM wishlist_items WHERE user_id = ? ORDER BY created_at DESC");
            $stmt->execute([$user['id']]);
            $items = $stmt->fetchAll();
        }
    } catch (PDOException $e) {
        $user = null;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $user ? 'Wishlist de ' . htmlspecialchars($user['username']) : 'Wishlist non trouvée' ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">🎁 Ma Wishlist</h1>
            <div class="nav-menu">
                <?php if (!isLoggedIn()): ?>
                    <a href="auth.php" class="btn btn-primary">Créer ma liste</a>
                <?php else: ?>
                    <a href="dashboard.php" class="btn btn-primary">Mon dashboard</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if (!$user): ?>
            <div class="error-state">
                <h2>❌ Wishlist non trouvée</h2>
                <p>Le lien que vous avez utilisé est invalide ou a expiré.</p>
                <a href="auth.php" class="btn btn-primary">Créer ma propre liste</a>
            </div>
        <?php else: ?>
            <div class="view-header">
                <h2>🎄 Liste de souhaits de <?= htmlspecialchars($user['username']) ?></h2>
                <p>Découvrez ce que <?= htmlspecialchars($user['username']) ?> aimerait recevoir !</p>
            </div>

            <div class="items-grid">
                <?php if (empty($items)): ?>
                    <div class="empty-state">
                        <p>Cette liste est vide pour le moment.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <div class="item-card view-mode">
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
                                        <a href="<?= htmlspecialchars($item['link']) ?>" target="_blank" class="btn btn-primary btn-small">Voir le produit 🔗</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <p>Créez votre propre liste de souhaits gratuitement !</p>
        <a href="auth.php" class="btn btn-secondary">Commencer maintenant</a>
    </footer>

    <script src="script.js"></script>
</body>
</html>
