<?php get_header(); ?>
<?php while (have_posts()) : the_post(); ?>
<?php
$slug = sanitize_file_name(get_post_field('post_name', get_post()));
$path = get_template_directory() . '/templates/content/' . $slug . '.php';
$has_template = is_file($path);
?>
<?php if (gpg_has_editor_content(get_the_ID())) : ?>
<main id="main" class="gpg-editor-content">
 <div class="container section">
  <?php if (!$has_template) : ?>
  <h1><?php echo esc_html(get_the_title()); ?></h1>
  <?php endif; ?>
  <?php the_content(); ?>
 </div>
</main>
<?php elseif ($has_template) : ?>
<?php include $path; ?>
<?php else : ?>
<main id="main" class="container section"><h1><?php echo esc_html(get_the_title()); ?></h1></main>
<?php endif; ?>
<?php endwhile; ?>
<?php get_footer(); ?>
