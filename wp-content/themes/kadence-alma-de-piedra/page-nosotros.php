<?php
get_header();
$uploads = wp_upload_dir();
$base_uploads = trailingslashit($uploads["baseurl"]) . "2026/11/";
$shop_url = function_exists("wc_get_page_permalink") ? wc_get_page_permalink("shop") : home_url("/coleccion/");
?>
<main id="primary" class="site-main">
  <section class="adp-section">
    <div class="adp-container">
      <div class="adp-split">
        <div class="adp-split-media">
          <img src="<?php echo esc_url($base_uploads . "alma-taller.jpg"); ?>" alt="Alma De Piedra — Seleccionado en Chile" />
        </div>
        <div class="adp-split-body">
          <p class="adp-eyebrow"><span class="adp-eyebrow-line"></span> Nuestra Historia • Sofi &amp; Fer</p>
          <h1>Alma de Piedra</h1>
          <p>Alma de Piedra nació de algo muy íntimo: dos amigas, Sofi y Fer, que encontraron en el tejido una forma de expresión durante sus propios momentos de pausa. Lo que comenzó como un espacio creativo fue creciendo hasta convertirse en este proyecto que hoy compartimos con ustedes.</p>
          <p>Creemos que las joyas van mucho más allá de adornar: son pequeñas expresiones de quienes somos, de lo que sentimos y de las etapas que vamos viviendo.</p>
          <p>Hoy combinamos piezas que creamos a mano con diseños que seleccionamos cuidadosamente, buscando propuestas que unan tendencias, belleza y originalidad. Nos atraen las joyas con personalidad, detalles especiales y una energía única.</p>
          <p>Nos encanta pensar que cada joya que eliges es una forma de expresar tu estilo, conectar con tu esencia y llevar contigo algo que refleje quién eres.</p>
          <div class="adp-stats">
            <div class="adp-stat">
              <strong>100%</strong>
              <span>Piedras Naturales &amp; Gemas</span>
            </div>
            <div class="adp-stat">
              <strong>Oro 18k &amp; Plata 925</strong>
              <span>Enchapados Nobles</span>
            </div>
          </div>
          <div class="adp-hero-actions">
            <a class="adp-btn-primary" href="<?php echo esc_url($shop_url); ?>">Explorar Colección &rarr;</a>
            <a class="adp-btn-secondary" href="https://www.instagram.com/almadepiedra.cl/" target="_blank" rel="noopener noreferrer">Personaliza tu collar por DM</a>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
