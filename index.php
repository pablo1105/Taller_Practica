<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería Dinámica</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

    <header class="site-header">
        <div class="header-inner">
            <span class="header-icon">⬡</span>
            <h1>Galería <span class="accent">Dinámica</span></h1>
            <p class="subtitle">Gestión de imágenes multimedia</p>
        </div>
    </header>

    <main class="container">

        <!-- Sección de carga -->
        <section class="upload-section">
            <div class="upload-card">
                <div class="upload-icon">↑</div>
                <h2 class="upload-title">Subir Imagen</h2>
                <p class="upload-hint">JPG, PNG o GIF — máx. 5MB</p>

                <?php if (isset($_GET['msg'])): ?>
                    <?php $msg = htmlspecialchars($_GET['msg']); ?>
                    <div class="alert <?= strpos($msg, 'Error') !== false ? 'alert-error' : 'alert-success' ?>">
                        <?= $msg ?>
                    </div>
                <?php endif; ?>

                <form action="upload.php" method="POST" enctype="multipart/form-data" class="upload-form">
                    <label class="file-label" for="imagen">
                        <span class="file-label-text">Elegir archivo…</span>
                        <input type="file" name="imagen" id="imagen" accept="image/*" required>
                    </label>
                    <button type="submit" name="subir" class="btn btn-primary">
                        <span>Subir</span>
                    </button>
                </form>
            </div>
        </section>

        <!-- Carrusel -->
        <section class="gallery-section">
            <?php
                $directorio = "uploads/";
                if (!is_dir($directorio)) {
                    mkdir($directorio, 0777, true);
                }
                $imagenes = glob($directorio . "*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);
                $total    = count($imagenes);
            ?>

            <?php if ($total === 0): ?>

                <div class="empty-state">
                    <div class="empty-icon">🖼</div>
                    <p>No hay imágenes todavía.</p>
                    <p class="empty-hint">¡Sube la primera!</p>
                </div>

            <?php else: ?>

                <div class="carousel-wrapper">
                    <div class="carousel" id="carousel">
                        <?php foreach ($imagenes as $index => $img): ?>
                            <div class="slide <?= $index === 0 ? 'active' : '' ?>">
                                <img src="<?= htmlspecialchars($img) ?>" alt="Imagen <?= $index + 1 ?>">
                                <div class="slide-overlay">
                                    <span class="slide-counter"><?= $index + 1 ?> / <?= $total ?></span>
                                    <form action="upload.php" method="POST" class="delete-form"
                                          onsubmit="return confirm('¿Eliminar esta imagen?');">
                                        <input type="hidden" name="archivo" value="<?= htmlspecialchars($img) ?>">
                                        <button type="submit" name="eliminar" class="btn btn-danger" title="Eliminar imagen">
                                            ✕
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="carousel-controls">
                        <button class="ctrl-btn" onclick="mover(-1)" aria-label="Anterior">&#8592;</button>
                        <div class="dots" id="dots">
                            <?php for ($i = 0; $i < $total; $i++): ?>
                                <span class="dot <?= $i === 0 ? 'active' : '' ?>"
                                      onclick="irA(<?= $i ?>)"></span>
                            <?php endfor; ?>
                        </div>
                        <button class="ctrl-btn" onclick="mover(1)" aria-label="Siguiente">&#8594;</button>
                    </div>
                </div>

            <?php endif; ?>
        </section>

        <!-- Miniaturas -->
        <?php if ($total > 0): ?>
        <section class="thumbnails-section">
            <h3 class="thumbnails-title">Todas las imágenes <span class="badge"><?= $total ?></span></h3>
            <div class="thumbnails">
                <?php foreach ($imagenes as $index => $img): ?>
                    <div class="thumb <?= $index === 0 ? 'active' : '' ?>"
                         onclick="irA(<?= $index ?>)"
                         title="Imagen <?= $index + 1 ?>">
                        <img src="<?= htmlspecialchars($img) ?>" alt="Miniatura <?= $index + 1 ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

    </main>

    <footer class="site-footer">
        <p>Taller 2 — Programación Web &copy; <?= date('Y') ?></p>
    </footer>

    <script src="scripts.js"></script>
</body>
</html>