<?php
/**
 * Flores para Día de Muertos. Fotos reales, sin precios ni promesa de mismo día.
 *
 * @package Sashian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$offer    = 'Hola, quiero un arreglo para una ofrenda. ¿Me pueden orientar?';
$whatsapp = 'https://wa.me/529516480419?text=' . rawurlencode( $offer );
$shop     = home_url( '/tienda/' );
$delivery = home_url( '/flores-a-domicilio-oaxaca/' );
$pieces   = array();

foreach (
	array(
		array(
			'file' => 'corona.jpg',
			'alt'  => 'Corona de cempasúchil y girasoles, Florería Sashian',
			'name' => 'Corona de cempasúchil',
		),
		array(
			'file' => 'ramo.jpg',
			'alt'  => 'Ramo de cempasúchil, girasoles y rosas, Florería Sashian',
			'name' => 'Ramo de cempasúchil',
		),
	) as $piece
) {
	if ( ! is_readable( sashian_theme_file_path( 'assets/muertos/' . $piece['file'] ) ) ) {
		continue;
	}
	$piece['src'] = sashian_theme_file_uri( 'assets/muertos/' . $piece['file'] );
	$pieces[]     = $piece;
}
?>
<main class="sashian-landing">
	<header class="sashian-landing__intro">
		<p class="sashian-landing__kicker">Día de Muertos · Oaxaca</p>
		<h1>Flores para Día de Muertos en Oaxaca</h1>
		<p>En Florería Sashian armamos coronas y ramos de cempasúchil para ofrenda. Llegamos a Oaxaca de Juárez y la zona metropolitana.</p>
		<a class="sashian-landing__button" href="<?php echo esc_url( $whatsapp ); ?>">Pedir por WhatsApp</a>
		<a class="sashian-landing__text-link" href="<?php echo esc_url( $shop ); ?>">Ver la tienda</a>
	</header>

	<div class="sashian-landing__picado" aria-hidden="true"></div>

	<?php if ( $pieces ) : ?>
		<section class="sashian-landing__section">
			<h2>Coronas y ramos de cempasúchil</h2>
			<p>Estos arreglos se arman para ofrenda. Cuéntanos el tamaño y lo preparamos contigo.</p>
			<ul class="sashian-landing__pieces">
				<?php foreach ( $pieces as $index => $piece ) : ?>
					<li>
						<img
							src="<?php echo esc_url( $piece['src'] ); ?>"
							width="1400"
							height="1050"
							alt="<?php echo esc_attr( $piece['alt'] ); ?>"
							data-no-lazy="1"
							<?php echo 0 === $index ? 'fetchpriority="high"' : 'loading="lazy"'; ?>
							decoding="async"
						>
						<h3><?php echo esc_html( $piece['name'] ); ?></h3>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<section class="sashian-landing__section sashian-landing__info">
		<h2>Cómo encargarlo</h2>
		<p>Escríbenos por WhatsApp. Te confirmamos disponibilidad y envío antes de preparar el arreglo.</p>
		<p>En la <a href="<?php echo esc_url( $shop ); ?>">tienda</a> están el resto de ramos y arreglos.</p>
	</section>

	<section class="sashian-landing__section sashian-landing__info">
		<h2>Horario</h2>
		<p>Lunes a sábado, de 9:00 a 19:00. Domingos, de 10:00 a 15:00.</p>
	</section>

	<section class="sashian-landing__section sashian-landing__info">
		<h2>Dónde llegamos</h2>
		<p>Oaxaca de Juárez y la zona metropolitana. <a href="<?php echo esc_url( $delivery ); ?>">Ver envíos</a>.</p>
	</section>

	<section class="sashian-landing__offer">
		<h2>Cuéntanos la ofrenda y lo armamos contigo.</h2>
		<a class="sashian-landing__button" href="<?php echo esc_url( $whatsapp ); ?>">WhatsApp</a>
	</section>
</main>
<?php
get_footer();
