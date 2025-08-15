<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
$usuario = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo Belleza Premium</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="dashboard-container">
    <div class="header">
        <h2>¡Hola, <?= $usuario ?>!</h2>
        <form method="post" action="logout.php">
            <button type="submit" class="btn-rosa">Cerrar Sesión</button>
        </form>
    </div>
    <h3 class="section-title">Nuestros Productos Estrella</h3>
    <div class="product-grid">
        <?php
        $productos = [
            ['img'=>'data:image/jpeg;base64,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','titulo'=>'Crema Hidratante','desc'=>'Hidratación profunda con ácido hialurónico','precio'=>'$299 MXN'],
            ['img'=>'https://beautycreationscosmetics.com.mx/cdn/shop/files/beauty-creations-cosmetics-mx-beauty-creations-paleta-de-sombras-nude-x-15-paleta-de-sombras-cosmetics-nxe15-410407.webp?v=1723557682','titulo'=>'Paleta de Sombras','desc'=>'Tonos mate y brillantes versátiles','precio'=>'$449 MXN'],
            ['img'=>'https://media.vogue.mx/photos/636c0904ac560490f3136dfa/master/w_1600%2Cc_limit/Mascarillas-Hidratantes-Garnier.jpg','titulo'=>'Mascarilla Facial','desc'=>'Colágeno y vitamina E para renovar tu piel','precio'=>'$199 MXN'],
        ];
        foreach ($productos as $p): ?>
        <div class="product-card">
            <div class="image-container">
                <img width="100%" src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['titulo']) ?>">
            </div>
            <h4><?= htmlspecialchars($p['titulo']) ?></h4>
            <p class="descripcion"><?= htmlspecialchars($p['desc']) ?></p>
            <p class="price"><?= htmlspecialchars($p['precio']) ?></p>
            <button class="btn-rosa">Agregar al carrito</button>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
