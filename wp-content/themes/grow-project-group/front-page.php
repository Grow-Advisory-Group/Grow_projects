<?php get_header(); ?>
<?php if (have_posts()) { the_post(); } ?>
<?php if (gpg_has_editor_content(get_queried_object_id())) : ?>
<main id="main" class="gpg-editor-content">
 <div class="container section"><?php the_content(); ?></div>
</main>
<?php else : ?>
<?php get_template_part('templates/content/home'); ?>
<?php endif; ?>
<?php get_footer(); ?>
