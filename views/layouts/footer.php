<?php if (!defined('APP_NAME')) exit; ?>
    </div>
  </main>
</div>

<div class="toast-container" id="toastContainer"></div>

<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<?= $extraJs ?? '' ?>

<?php if (!empty($initScript)): ?>
<script><?= $initScript ?></script>
<?php endif; ?>

</body>
</html>
