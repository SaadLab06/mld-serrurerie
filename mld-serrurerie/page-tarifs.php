<?php
/** Tarifs (NEW). Highest commercial value. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

/* Grille tarifaire fournie par le client (maquette du 08/09/2026), en DONNEES et non en
   HTML : il revise ses prix a chaque tour de revue, et une table ecrite a la main
   obligerait a rouvrir le balisage a chaque euro change.

   Deux colonnes, dans l'ordre exact de la maquette : a gauche le forfait de base puis les
   ouvertures, a droite les remplacements. Les colonnes sont explicites plutot que laissees
   a un `column-count` : les quatre tableaux n'ont pas la meme hauteur, et une repartition
   automatique deplacerait « Changement de serrure » a gauche des que le client ajoute
   deux lignes d'ouverture.

   Chaque ligne : icone, libelle, prix. `note` ajoute la precision en petit sous le
   libelle (la maquette n'en a qu'une, le jeu de tringles). Le prix reste une CHAINE :
   « Sur devis » vit dans la meme colonne que « 49,99 € ». */
$tarifs = array(
	array(
		array(
			'titre'  => "Déplacement & main-d'œuvre",
			'lignes' => array(
				array( 'car',    'Déplacement',             '45,00 €' ),
				array( 'wrench', "Main-d'œuvre de l'heure", '75,00 €' ),
			),
		),
		array(
			'titre'  => 'Ouvertures de portes',
			'lignes' => array(
				array( 'mailbox', 'Forfait ouverture de boîte aux lettres',                        '110,00 €' ),
				array( 'door',    'Ouverture de porte simple à la radio',                          '90,00 €' ),
				array( 'door',    'Ouverture de porte blindée à la radio',                         '100,00 €' ),
				array( 'door',    'Ouverture de porte type tubulaire',                             '110,00 €' ),
				array( 'door',    'Ouverture de porte cylindre simple (percée)',                   '170,00 €' ),
				array( 'door',    'Ouverture de porte cylindre renforcé (percée fraisée)',         '190,00 €' ),
				array( 'door',    'Ouverture de porte cylindre renforcé avec pastille anti-perçage (percée fraisée)', '260,00 €' ),
				array( 'door',    'Ouverture de porte fermée (sans remplacement de serrure)',      '260,00 €' ),
			),
		),
	),
	array(
		array(
			'titre'  => 'Changement de cylindre / verrou',
			'lignes' => array(
				array( 'key', 'Changement cylindre européen simple',                        '49,99 €' ),
				array( 'key', 'Changement cylindre renforcé',                               '69,99 €' ),
				array( 'key', 'Changement cylindre renforcé A2P* / A2P** / A2P***',         'Sur devis' ),
				array( 'key', 'Changement de cylindre Cavith Iseo adaptable CYC avec 3 clés', '379,00 €' ),
				array( 'key', 'Changement verrou simple',                                   '90,00 €' ),
			),
		),
		array(
			'titre'  => 'Changement de serrure',
			'lignes' => array(
				array( 'lock', 'Changement serrure à lardée 1 coffre',                    'Sur devis' ),
				array( 'lock', 'Changement serrure à lardée 3 coffres (Vachette 5000)',   'Sur devis' ),
				array( 'lock', 'Changement serrure type tubulaire (Vachette 6500)',       'Sur devis' ),
				array( 'lock', 'Serrure en applique multipoints Iseo A2P*',               '284,00 €', '+ jeu de tringles 59,00 €' ),
				array( 'lock', 'Serrure en applique multipoints Polux 7 ailettes / Muel Vak', '1 076,00 €' ),
				array( 'lock', 'Serrure en applique multipoints Bricard sans bille',      '1 066,00 €' ),
				array( 'lock', 'Serrure en applique multipoints Bricard avec bille',      '1 440,50 €' ),
			),
		),
	),
);
?>

<?php /* Hero refait (2.2 du cahier client), meme gabarit que Contact et Services : chapeau,
         H1, accroche, bouton, note Google. L'ancienne accroche « devis gratuit a partir de
         1 € » (2.3, contradictoire) disparait avec elle. Photo : la cible montre des cles
         sur une porte, absente du theme ; en attendant, le cote « cles » de hero.jpg. */ ?>
<section class="hero reveal" style="--img: url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/hero.jpg' ); ?>'); background-position: left center">
	<div class="wrap">
		<div class="hero__inner">
			<p class="eyebrow"><span class="hero__dot"></span> Tarifs</p>
			<h1>Tarifs d'un serrurier au Kremlin-Bicêtre</h1>
			<p class="hero__sub">Ouverture de porte dès 90&nbsp;€. Le prix est annoncé et le devis signé avant intervention&nbsp;: vous ne payez que ce que vous avez accepté.</p>
			<div class="hero-cta">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/contact/#formulaire' ) ); ?>">Demander un devis gratuit <?php echo mld_icon( 'arrow' ); ?></a>
			</div>
			<?php echo mld_rating_badge(); ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="tarifs reveal">

			<div class="tarifs__visual reveal" style="--i:1">
				<picture><source srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/img/tarifs-visual.webp' ); ?>" type="image/webp"><img class="js-fade" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/tarifs-visual.jpg' ); ?>" width="793" height="1983" alt="Cadenas de sécurité sur une porte" loading="lazy"></picture>
				<div class="tarifs__lockup">
					<picture><source srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-white.webp' ); ?>" type="image/webp"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-white.png' ); ?>" width="613" height="233" alt="MLD Serrurerie" loading="lazy" decoding="async"></picture>
					<p>Sécuriser aujourd'hui,<br>votre tranquillité demain</p>
				</div>
			</div>

			<div class="tarifs__main reveal" style="--i:2">
				<?php /* 2.5 : titre entierement en noir (plus de « Tarifs » en bleu). 2.4 : texte au « je ». */ ?>
				<h2>Tarifs d'intervention</h2>
				<p class="lead">J'applique une politique tarifaire claire, honnête et sans surprise, conforme aux bonnes pratiques du secteur. Chaque intervention fait l'objet d'un diagnostic préalable afin de vous communiquer <strong>un prix précis avant tout déplacement</strong>.</p>
				<p>Mes tarifs peuvent varier selon le type de porte, le niveau de sécurité, la complexité de l'intervention ainsi que le créneau horaire choisi (jour, soir, nuit, week-end).</p>

				<div class="tarifs__notes">
					<div class="tnote">
						<span class="tnote__ic"><?php echo mld_icon( 'pin', 34 ); ?></span>
						<div class="tnote__body">
							<p class="tnote__kicker">Disponible sur toute</p>
							<p class="tnote__title">l'Île-de-France</p>
							<p class="tnote__meta">75 &middot; 77 &middot; 78 &middot; 91 &middot; 92 &middot; 93 &middot; 94 &middot; 95</p>
						</div>
					</div>
					<div class="tnote tnote--majorations">
						<span class="tnote__ic"><?php echo mld_icon( 'moon', 34 ); ?></span>
						<div class="tnote__body">
							<p class="tnote__kicker center">Majorations</p>
							<div class="tnote__split">
								<div>
									<b>+50&nbsp;%</b>
									<span>à partir de 20h jusqu'à 00h et les week-ends</span>
								</div>
								<div>
									<b>+100&nbsp;%</b>
									<span>de 00h à 7h et les jours fériés</span>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="tarifs__cols">
					<?php foreach ( $tarifs as $colonne ) : ?>
						<div class="tarifs__col">
							<?php foreach ( $colonne as $t ) : ?>
								<table class="price-table">
									<thead>
										<tr>
											<th scope="col"><?php echo esc_html( $t['titre'] ); ?></th>
											<th scope="col" class="price-table__ttc">Prix TTC</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ( $t['lignes'] as $l ) : ?>
											<tr>
												<td>
													<span class="price-table__ic"><?php echo mld_icon( $l[0], 15 ); ?></span>
													<span><?php echo esc_html( $l[1] ); ?><?php if ( ! empty( $l[3] ) ) : ?><small><?php echo esc_html( $l[3] ); ?></small><?php endif; ?></span>
												</td>
												<td><?php echo esc_html( $l[2] ); ?></td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>
				</div>

				<p class="tarifs__outro">Pour toute autre demande, n'hésitez pas à me contacter directement par <strong>téléphone / WhatsApp</strong> ou à faire une demande de <strong>devis</strong> en cliquant sur l'onglet «&nbsp;devis gratuit&nbsp;».</p>

				<div class="cta-row cta-row--center">
					<a class="btn btn--call" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> Appelez-moi</a>
					<a class="btn btn--wa" href="<?php echo esc_url( MLD_WHATSAPP ); ?>" target="_blank" rel="noopener"><?php echo mld_icon( 'chat' ); ?> WhatsApp</a>
				</div>
			</div>

		</div>
	</div>
</section>

<?php get_footer();
