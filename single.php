<?php get_header(); ?>
<main class="site-main">
  <div class="container">
    <?php while (have_posts()) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <h1 class="entry-title"><?php the_title(); ?></h1>
        <div class="entry-meta">
          <?php echo get_the_date(); ?> by <?php the_author(); ?>
        </div>
        <div class="entry-content">
          <?php the_content(); ?>
        </div>
        <?php wp_link_pages(); ?>
      </article>
      <?php comments_template(); ?>
    <?php endwhile; ?>
  </div>
</main>
<?php get_footer(); ?>
