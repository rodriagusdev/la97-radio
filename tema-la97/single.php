<?php
/**
 * Plantilla para ver una noticia individual (TailwindCSS)
 *
 * @package tema-la97
 */

get_header(); ?>

<main id="main-content" class="flex-1 w-full px-6 lg:px-12 xl:px-16 py-12 text-white">
  <?php
  if (have_posts()) :
      while (have_posts()) : the_post();
          $categoria = get_the_category();
          $nombre_cat = !empty($categoria) ? esc_html($categoria[0]->name) : 'GENERAL';
  ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class('max-w-4xl mx-auto mk-glass rounded-3xl border border-white/15 p-7 sm:p-10 shadow-2xl'); ?>>
        <div class="text-xs font-black text-sky-300 uppercase tracking-widest mb-3">
          <?php echo $nombre_cat; ?>
        </div>

        <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight mb-4">
          <?php the_title(); ?>
        </h1>

        <div class="text-xs text-la97-gray font-semibold mb-8 pb-6 border-b border-white/10">
          Publicado el <?php echo esc_html(get_the_date()); ?>
        </div>

        <?php if (has_post_thumbnail()) : ?>
          <div class="mb-8 rounded-2xl overflow-hidden border border-white/10 shadow-xl">
            <?php the_post_thumbnail('large', array('class' => 'w-full h-auto object-cover', 'loading' => 'lazy', 'decoding' => 'async')); ?>
          </div>
        <?php endif; ?>

        <div class="space-y-4 text-base sm:text-lg text-la97-gray leading-relaxed [&_a]:text-sky-300 [&_a]:underline [&_h2]:text-white [&_h2]:font-black [&_h2]:text-2xl [&_h3]:text-white [&_h3]:font-black [&_strong]:text-white">
          <?php the_content(); ?>
        </div>
      </article>
  <?php
      endwhile;
  endif;
  ?>
</main>

<?php get_footer(); ?>
