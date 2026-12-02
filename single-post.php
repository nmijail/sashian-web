<?php
/**
 * Lectura de una nota. Sustituye la plantilla del tema, con barra y comentarios.
 *
 * @package Sashian
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$image   = sashian_blog_image_url( get_post() );
	$label   = sashian_blog_label( get_post() );
	$content = apply_filters( 'the_content', get_the_content() );
	if ( $image ) {
		$content = sashian_note_insert_figure( $content, $image, get_the_title() );
	}
	$shop_id  = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
	$shop_url = $shop_id > 0 ? get_permalink( $shop_id ) : home_url( '/tienda/' );
	?>
	<main class="sashian-note">
		<a class="sashian-note__back" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Notas</a>
		<p class="sashian-note__meta">
			<time datetime="<?php echo esc_attr( wp_date( 'c', get_post_timestamp() ) ); ?>">
				<?php echo esc_html( wp_date( 'j F Y', get_post_timestamp() ) ); ?>
			</time>
			<?php if ( $label ) : ?>
				<span> · <?php echo esc_html( $label ); ?></span>
			<?php endif; ?>
		</p>
		<h1><?php the_title(); ?></h1>
		<div class="sashian-note__body">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content HTML, figure escaped in the helper. ?>
		</div>
		<section class="sashian-note__close">
			<p>Flores para acompañar los momentos que importan.</p>
			<a href="<?php echo esc_url( $shop_url ); ?>">Ver la tienda</a>
		</section>
	</main>
	<?php
endwhile;

get_footer();
