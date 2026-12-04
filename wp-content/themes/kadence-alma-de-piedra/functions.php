<?php
if (!defined("ABSPATH")) { exit; }

add_action("wp_enqueue_scripts", function () {
    wp_enqueue_style("adp-google-fonts", "https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..700;1,6..96,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap", array(), null);
    wp_enqueue_style("kadence-alma-de-piedra-style", get_stylesheet_uri(), array("kadence-global"), "1.0.16");
}, 25);

/**
 * Registrar campo RUT en WooCommerce Checkout Block (Chile).
 */
add_action("woocommerce_init", function () {
    if (function_exists("woocommerce_register_additional_checkout_field")) {
        woocommerce_register_additional_checkout_field(array(
            "id"       => "adp/rut",
            "label"    => "RUT (para boleta y despacho)",
            "location" => "contact",
            "required" => true,
            "attributes" => array(
                "autocomplete" => "off",
                "placeholder"  => "12.345.678-9",
            ),
        ));
    }
});

/**
 * Adaptar etiqueta de Ciudad a Comuna en Chile.
 */
add_filter("woocommerce_get_country_locale", function ($locale) {
    if (isset($locale["CL"])) {
        $locale["CL"]["city"]["label"] = "Comuna";
        $locale["CL"]["city"]["placeholder"] = "Ej: Providencia, Viña del Mar";
    } else {
        $locale["CL"] = array(
            "city" => array(
                "label" => "Comuna",
            ),
        );
    }
    return $locale;
});

/**
 * Filtros rápidos por categoría en /coleccion/ y archivos de categoría.
 */
add_action("woocommerce_before_shop_loop", function () {
    if (!is_shop() && !is_product_category()) {
        return;
    }
    $shop_url = function_exists("wc_get_page_permalink") ? wc_get_page_permalink("shop") : home_url("/coleccion/");
    $cats = array(
        array("slug" => "", "label" => "Todas", "url" => $shop_url),
        array("slug" => "enchapado-en-oro", "label" => "Enchapado en oro", "url" => home_url("/product-category/enchapado-en-oro/")),
        array("slug" => "enchapado-en-plata", "label" => "Enchapado en plata", "url" => home_url("/product-category/enchapado-en-plata/")),
        array("slug" => "piedras-naturales", "label" => "Piedras naturales", "url" => home_url("/product-category/piedras-naturales/")),
        array("slug" => "chokers", "label" => "Chokers", "url" => home_url("/product-category/chokers/")),
        array("slug" => "otros", "label" => "Otros", "url" => home_url("/product-category/otros/")),
    );
    $current_slug = is_product_category() ? get_queried_object()->slug : "";
    echo '<nav class="adp-cat-filters" aria-label="Filtrar por categoría">';
    foreach ($cats as $cat) {
        $active = ($cat["slug"] === $current_slug) ? " is-active" : "";
        echo '<a class="adp-cat-chip' . $active . '" href="' . esc_url($cat["url"]) . '">' . esc_html($cat["label"]) . '</a>';
    }
    echo '</nav>';
}, 15);

/**
 * Acordeón de cuidados, despacho y personalización en la ficha de producto.
 */
add_action("woocommerce_single_product_summary", function () {
    ?>
    <div class="adp-product-accordion">
      <details open>
        <summary>Materiales y Cuidados del Enchapado</summary>
        <div class="adp-acc-body">
          <p>Nuestras joyas están seleccionadas en Chile con acabados enchapados en oro 18k o enchapados en plata 925 junto a piedras naturales y gemas.</p>
          <ul>
            <li>Evita el contacto directo con perfumes, cremas, alcohol gel o agua (ducha, mar o piscina).</li>
            <li>Guárdala seca y por separado en su bolsita para conservar su brillo por más tiempo.</li>
          </ul>
        </div>
      </details>
      <details>
        <summary>Despacho y Empaque</summary>
        <div class="adp-acc-body">
          <p><strong>Despacho fijo $3.500 CLP</strong> en Santiago (RM), V y VI Región. Envíos a otras regiones de Chile vía <strong>Blue Express</strong> con seguimiento.</p>
          <p>Cada pedido llega en una bolsita con nuestro diseño, lista para guardar o regalar.</p>
        </div>
      </details>
      <details>
        <summary>¿Quieres personalizar tu collar?</summary>
        <div class="adp-acc-body">
          <p>Si buscas un largo especial o combinar piedras naturales y gemas, escríbenos por mensaje directo y lo vemos juntas.</p>
          <p><a class="adp-inline-link" href="https://www.instagram.com/almadepiedra.cl/" target="_blank" rel="noopener noreferrer">Escribir por DM a @almadepiedra.cl &rarr;</a></p>
        </div>
      </details>
    </div>
    <?php
}, 35);

/**
 * Shortcode de formulario de contacto limpio para /contacto/.
 */
add_shortcode("adp_contact_form", function () {
    $sent = false;
    $error = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["adp_contact_nonce"])) {
        if (!wp_verify_nonce($_POST["adp_contact_nonce"], "adp_contact_submit")) {
            $error = "No pudimos validar tu envío. Por favor, recarga la página e inténtalo de nuevo.";
        } else {
            $name    = sanitize_text_field($_POST["adp_name"] ?? "");
            $email   = sanitize_email($_POST["adp_email"] ?? "");
            $subject = sanitize_text_field($_POST["adp_subject"] ?? "Consulta desde la web");
            $message = sanitize_textarea_field($_POST["adp_message"] ?? "");

            if (empty($name) || !is_email($email) || empty($message)) {
                $error = "Por favor completa tu nombre, un correo válido y tu mensaje.";
            } else {
                $to = get_option("adp_contact_email", get_option("admin_email"));
                $body = "Nombre: {$name}\nCorreo: {$email}\nAsunto: {$subject}\n\nMensaje:\n{$message}";
                $headers = array("Reply-To: {$name} <{$email}>");
                if (wp_mail($to, "[Alma De Piedra] " . $subject, $body, $headers)) {
                    $sent = true;
                } else {
                    $error = "Hubo un problema al enviar el mensaje. También puedes escribirnos por Instagram @almadepiedra.cl.";
                }
            }
        }
    }

    ob_start();
    ?>
    <div class="adp-contact-grid">
      <div class="adp-contact-card">
        <h3>Escríbenos</h3>
        <p class="adp-contact-intro">¿Tienes dudas sobre alguna piedra natural, un pedido o quieres personalizar tu collar? Te respondemos a la brevedad.</p>
        <?php if ($sent) : ?>
          <div class="adp-alert-success">¡Gracias por tu mensaje! Lo recibimos correctamente y te responderemos pronto.</div>
        <?php else : ?>
          <?php if ($error) : ?>
            <div class="adp-alert-error"><?php echo esc_html($error); ?></div>
          <?php endif; ?>
          <form method="post" class="adp-contact-form">
            <?php wp_nonce_field("adp_contact_submit", "adp_contact_nonce"); ?>
            <p>
              <label for="adp_name">Nombre *</label>
              <input id="adp_name" name="adp_name" type="text" required placeholder="Tu nombre" />
            </p>
            <p>
              <label for="adp_email">Correo electrónico *</label>
              <input id="adp_email" name="adp_email" type="email" required placeholder="tu@correo.cl" />
            </p>
            <p>
              <label for="adp_subject">Asunto</label>
              <input id="adp_subject" name="adp_subject" type="text" placeholder="Consulta sobre joya, pedido o personalización" />
            </p>
            <p>
              <label for="adp_message">Mensaje *</label>
              <textarea id="adp_message" name="adp_message" rows="5" required placeholder="Cuéntanos en qué te podemos ayudar..."></textarea>
            </p>
            <button type="submit" class="adp-btn-primary">Enviar mensaje &rarr;</button>
          </form>
        <?php endif; ?>
      </div>
      <div class="adp-contact-info">
        <h3>Canales directos</h3>
        <p><strong>Correo:</strong> <a class="adp-inline-link" href="mailto:ventas@almadepiedra.cl">ventas@almadepiedra.cl</a></p>
        <p><strong>Teléfono / WhatsApp:</strong> <a class="adp-inline-link" href="https://wa.me/56956077700" target="_blank" rel="noopener noreferrer">+56 9 5607 7700</a></p>
        <p><strong>Instagram DM:</strong> <a class="adp-inline-link" href="https://www.instagram.com/almadepiedra.cl/" target="_blank" rel="noopener noreferrer">@almadepiedra.cl</a></p>
        <p><strong>Despachos:</strong> Santiago (RM), V y VI Región ($3.500 CLP) y todo Chile vía Blue Express.</p>
        <p><strong>Preguntas frecuentes:</strong> Revisa nuestra guía rápida de materiales, cuidados y envíos en <a class="adp-inline-link" href="<?php echo esc_url(home_url("/preguntas-frecuentes/")); ?>">Preguntas Frecuentes</a>.</p>
      </div>
    </div>
    <?php
    return ob_get_clean();
});

/**
 * Barra legal y enlaces útiles en el footer.
 */
add_action("kadence_after_footer", function () {
    echo '<div class="adp-legal-bar"><div class="adp-container adp-legal-inner">';
    echo '<a href="' . esc_url(home_url("/preguntas-frecuentes/")) . '">Preguntas Frecuentes</a>';
    echo '<span aria-hidden="true">&middot;</span>';
    echo '<a href="' . esc_url(home_url("/contacto/")) . '">Contacto</a>';
    echo '<span aria-hidden="true">&middot;</span>';
    echo '<a href="' . esc_url(home_url("/terminos-y-condiciones/")) . '">Términos y Condiciones</a>';
    echo '<span aria-hidden="true">&middot;</span>';
    echo '<a href="' . esc_url(home_url("/cambios-y-devoluciones/")) . '">Cambios, Devoluciones y Garantía</a>';
    echo '<span aria-hidden="true">&middot;</span>';
    echo '<a href="' . esc_url(home_url("/politica-de-privacidad/")) . '">Política de Privacidad</a>';
    echo '</div></div>';
});

/**
 * Botón flotante de WhatsApp (se muestra automáticamente al configurar 'adp_whatsapp_number').
 */
add_action("wp_footer", function () {
    $phone = preg_replace("/[^0-9]/", "", (string) get_option("adp_whatsapp_number", ""));
    if (empty($phone)) {
        return;
    }
    $text = rawurlencode("Hola Alma De Piedra, tengo una consulta sobre sus joyas.");
    $url  = "https://wa.me/{$phone}?text={$text}";
    $wsp_icon = '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.59 5.96L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42zm-8.45 18.3h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.84 9.84 0 0 1-1.51-5.25c0-5.44 4.43-9.87 9.88-9.87 2.64 0 5.12 1.03 6.98 2.9a9.8 9.8 0 0 1 2.89 6.97c0 5.45-4.43 9.89-9.84 9.89zm5.41-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.05 1.03-1.05 2.5s1.08 2.9 1.23 3.1c.15.2 2.12 3.24 5.14 4.54.72.31 1.28.5 1.72.64.72.23 1.38.2 1.9.12.58-.09 1.76-.72 2.01-1.41.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/></svg>';
    echo '<a class="adp-wsp-float" href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer" aria-label="Escribir por WhatsApp a Alma De Piedra">' . $wsp_icon . '<span>WhatsApp</span></a>';
});

/**
 * Favicon SVG nítido en navegadores modernos.
 */
add_action("wp_head", function () {
    $svg_url = get_stylesheet_directory_uri() . "/favicon.svg";
    echo '<link rel="icon" href="' . esc_url($svg_url) . '" type="image/svg+xml">' . "\n";
}, 5);

/**
 * SEO base, Open Graph (WhatsApp/Instagram) y Schema JewelryStore si no hay plugin SEO activo.
 */
add_action("wp_head", function () {
    if (defined("WPSEO_VERSION") || defined("RANK_MATH_VERSION")) {
        return;
    }

    $site_name = get_bloginfo("name");
    $uploads   = wp_upload_dir();
    $default_img = trailingslashit($uploads["baseurl"]) . "2026/11/alma-hero.jpg";

    $title = wp_get_document_title();
    $desc  = "Joyas que habitan tu piel. Piezas seleccionadas en Chile enchapadas en oro 18k y plata 925 con piedras naturales y gemas. Envíos a todo Chile.";
    $url   = home_url(add_query_arg(array(), $GLOBALS["wp"]->request ?? ""));
    $type  = "website";
    $img   = $default_img;

    if (is_front_page()) {
        $url = home_url("/");
    } elseif (function_exists("is_product") && is_product()) {
        $type = "product";
        $post_id = get_the_ID();
        $url = get_permalink($post_id);
        $excerpt = wp_strip_all_tags(get_the_excerpt($post_id));
        if (!empty($excerpt)) {
            $desc = wp_trim_words($excerpt, 28, "...");
        }
        $thumb = get_the_post_thumbnail_url($post_id, "large");
        if ($thumb) {
            $img = $thumb;
        }
    } elseif (function_exists("is_product_category") && is_product_category()) {
        $term = get_queried_object();
        if ($term && !empty($term->description)) {
            $desc = wp_strip_all_tags($term->description);
        }
    } elseif (is_singular()) {
        $post_id = get_the_ID();
        $url = get_permalink($post_id);
        $content = wp_strip_all_tags(strip_shortcodes(get_post_field("post_content", $post_id)));
        if (!empty($content)) {
            $desc = wp_trim_words($content, 26, "...");
        }
    }

    echo '<meta name="description" content="' . esc_attr($desc) . '" />' . "\n";
    echo '<meta property="og:locale" content="es_CL" />' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr($site_name) . '" />' . "\n";
    echo '<meta property="og:type" content="' . esc_attr($type) . '" />' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '" />' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($desc) . '" />' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '" />' . "\n";
    echo '<meta property="og:image" content="' . esc_url($img) . '" />' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '" />' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($desc) . '" />' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($img) . '" />' . "\n";

    if (is_front_page()) {
        $schema = array(
            "@context" => "https://schema.org",
            "@type"    => "JewelryStore",
            "name"     => $site_name,
            "description" => $desc,
            "url"      => home_url("/"),
            "image"    => $default_img,
            "priceRange" => "$$",
            "address"  => array(
                "@type"           => "PostalAddress",
                "addressCountry"  => "CL",
                "addressLocality" => "Santiago",
            ),
            "sameAs"   => array("https://www.instagram.com/almadepiedra.cl/"),
        );
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    }
}, 5);

/**
 * Google Analytics 4 (gtag.js).
 */
add_action("wp_head", function () {
    if (is_admin()) {
        return;
    }
    ?>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-TSZ6XQJFBC"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-TSZ6XQJFBC');
    </script>
    <?php
}, 5);
