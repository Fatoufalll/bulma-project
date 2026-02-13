<?php

?>
  </div>
</section>

<footer class="footer">
  <div class="content has-text-centered">
    
  </div>
</footer>

<script>

document.addEventListener('DOMContentLoaded', () => {
  const $burger = document.querySelector('.navbar-burger');
  const $menu = document.getElementById('navMenu');
  if ($burger) {
    $burger.addEventListener('click', () => {
      $burger.classList.toggle('is-active');
      $menu.classList.toggle('is-active');
    });
  }
});
</script>
</body>
</html>
