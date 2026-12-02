<?php
/**
 * Portada del blog. La página 3464 sigue existiendo; este archivo sustituye la lista.
 *
 * @package Sashian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$notes = get_posts(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 9,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
$featured = $notes ? array_shift( $notes ) : null;
$shop_id  = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
$shop_url = $shop_id > 0 ? get_permalink( $shop_id ) : home_url( '/tienda/' );
?>
<main class="sashian-notes">
	<header class="sashian-notes__intro">
		<div class="sashian-notes__kicker">
			<p>Notas</p>
			<p>Oaxaca de Juárez</p>
		</div>
		<h1>Ideas para elegir flores</h1>
		<p class="sashian-notes__lead">Para preparar una dedicatoria y enviar un ramo en Oaxaca.</p>
	</header>

	<?php if ( $featured instanceof WP_Post ) : ?>
		<?php
		$featured_url   = get_permalink( $featured );
		$featured_image = sashian_blog_image_url( $featured );
		$featured_label = sashian_blog_label( $featured );
		?>
		<article class="sashian-notes__feature">
			<?php if ( $featured_image ) : ?>
				<a class="sashian-notes__photo sashian-notes__photo--feature" href="<?php echo esc_url( $featured_url ); ?>">
					<img
						src="<?php echo esc_url( $featured_image ); ?>"
						alt="<?php echo esc_attr( get_the_title( $featured ) ); ?>"
						width="928"
						height="1160"
						fetchpriority="high"
						decoding="async"
					>
				</a>
			<?php endif; ?>
			<div class="sashian-notes__copy">
				<p class="sashian-notes__meta">
					<time datetime="<?php echo esc_attr( wp_date( 'c', get_post_timestamp( $featured ) ) ); ?>">
						<?php echo esc_html( wp_date( 'j F Y', get_post_timestamp( $featured ) ) ); ?>
					</time>
					<?php if ( $featured_label ) : ?>
						<span><?php echo esc_html( $featured_label ); ?></span>
					<?php endif; ?>
				</p>
				<h2><a href="<?php echo esc_url( $featured_url ); ?>"><?php echo esc_html( get_the_title( $featured ) ); ?></a></h2>
				<p><?php echo esc_html( sashian_blog_excerpt( $featured, 32 ) ); ?></p>
				<a class="sashian-notes__more" href="<?php echo esc_url( $featured_url ); ?>">Leer la nota</a>
			</div>
		</article>
	<?php endif; ?>

	<?php if ( $notes ) : ?>
		<div class="sashian-notes__grid">
			<?php foreach ( $notes as $note ) : ?>
				<?php
				$note_url   = get_permalink( $note );
				$note_image = sashian_blog_image_url( $note );
				?>
				<article class="sashian-notes__card">
					<?php if ( $note_image ) : ?>
						<a class="sashian-notes__photo" href="<?php echo esc_url( $note_url ); ?>">
							<img
								src="<?php echo esc_url( $note_image ); ?>"
								alt="<?php echo esc_attr( get_the_title( $note ) ); ?>"
								width="928"
								height="1160"
								loading="lazy"
								decoding="async"
							>
						</a>
					<?php endif; ?>
					<p class="sashian-notes__meta">
						<time datetime="<?php echo esc_attr( wp_date( 'c', get_post_timestamp( $note ) ) ); ?>">
							<?php echo esc_html( wp_date( 'j F Y', get_post_timestamp( $note ) ) ); ?>
						</time>
					</p>
					<h2><a href="<?php echo esc_url( $note_url ); ?>"><?php echo esc_html( get_the_title( $note ) ); ?></a></h2>
					<p><?php echo esc_html( sashian_blog_excerpt( $note, 14 ) ); ?></p>
					<a class="sashian-notes__more" href="<?php echo esc_url( $note_url ); ?>">Leer la nota</a>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<section class="sashian-notes__close">
		<p>Flores para acompañar los momentos que importan.</p>
		<a href="<?php echo esc_url( $shop_url ); ?>">Ver la tienda</a>
	</section>
</main>
<?php
get_footer();
