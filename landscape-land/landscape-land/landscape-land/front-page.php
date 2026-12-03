<?php
get_header();
?>
<main class="ld-front">
<?php
if (have_posts()) :
  while (have_posts()) :
    the_post();
    $post_id = get_the_ID();
    $use_elementor = false;
    if (class_exists('\Elementor\Plugin') && isset(\Elementor\Plugin::$instance->documents)) {
      $doc = \Elementor\Plugin::$instance->documents->get($post_id);
      if ($doc && $doc->is_built_with_elementor()) {
        $use_elementor = true;
      }
    }
    if ($use_elementor) {
      echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display($post_id);
    } elseif (function_exists('ld_sections')) {
      echo implode("\n", ld_sections());
    } else {
      the_content();
    }
  endwhile;
elseif (function_exists('ld_sections')) :
  echo implode("\n", ld_sections());
endif;
?>
</main>
<?php
get_footer();
