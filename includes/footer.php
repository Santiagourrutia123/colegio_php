<?php // includes/footer.php ?>

<!-- ════ FOOTER ════════════════════════════════════════════════ -->
<footer class="footer" role="contentinfo">
  <div class="container">
    <div class="footer-grid">

      <!-- Columna 1: Institución -->
      <div>
        <div class="footer-linea"></div>
        <h3 class="footer-titulo"><?= SITIO_NOMBRE ?></h3>
        <p class="footer-texto">
          Comprometidos con la formación integral de nuestros estudiantes,
          cultivando valores, conocimiento y liderazgo para la comunidad.
        </p>
        <p class="footer-texto" style="margin-top:1rem;">
          📍 <?= SITIO_DIRECCION ?><br>
          📞 <?= SITIO_TELEFONO ?><br>
          ✉ <?= SITIO_EMAIL ?>
        </p>
      </div>

      <!-- Columna 2: Navegación -->
      <div>
        <h4 class="footer-titulo">Navegación</h4>
        <ul class="footer-lista">
          <li><a href="<?= BASE_URL ?>/index.php">Inicio</a></li>
          <li><a href="<?= BASE_URL ?>/institucional.php">Institucional</a></li>
          <li><a href="<?= BASE_URL ?>/noticias.php">Noticias</a></li>
          <li><a href="<?= BASE_URL ?>/calendario.php">Calendario Académico</a></li>
          <li><a href="<?= BASE_URL ?>/documentos.php">Documentos</a></li>
          <li><a href="<?= BASE_URL ?>/contacto.php">Contacto</a></li>
        </ul>
      </div>

      <!-- Columna 3: Recursos -->
      <div>
        <h4 class="footer-titulo">Recursos</h4>
        <ul class="footer-lista">
          <li><a href="<?= BASE_URL ?>/documentos.php?cat=convivencia">Manual de Convivencia</a></li>
          <li><a href="<?= BASE_URL ?>/documentos.php?cat=circular">Circulares</a></li>
          <li><a href="<?= BASE_URL ?>/calendario.php">Fechas Importantes</a></li>
          <?php if (es_admin()): ?>
          <li><a href="<?= BASE_URL ?>/admin/index.php" style="color:var(--dorado)">Panel Admin</a></li>
          <?php endif; ?>
        </ul>
      </div>

    </div>
    <p class="footer-copy">
      © <?= date('Y') ?> <?= SITIO_NOMBRE ?>. Todos los derechos reservados.
    </p>
  </div>
</footer>

<script src="<?= BASE_URL ?>/public/js/main.js"></script>
<?php if (!empty($js_extra)): ?>
  <script src="<?= BASE_URL ?>/public/js/<?= e($js_extra) ?>"></script>
<?php endif; ?>
</body>
</html>
