<?php

/** 
 * @var stdClass $_ Raccourci pour la section texte de cette page. 
 * @var string $langue Code de langue en 2 lettres. 
 */

// Librairie du catalogue de produits. 
include('lib/sql.lib.php');
include('lib/catalogue.lib.php');

// Définir la variable $page pour indiquer la page affichée.
$page = 'teeshirts';

// Inclure la partie de haut de la page.
include('parties-communes/entete.php');

/******* GESTION DU TRI ************/
$tri = isset($_GET['tri']) ? $_GET['tri'] : "aleatoire";
$filtre = $_GET['filtre'] ?? 'tous';
$cnx = connexion();
$themes = obtenirThemes($cnx);
$produits = obtenirProduits($cnx, $filtre, $tri);
// Formatteur des montants d'argent
$formatteurMontants = new NumberFormatter($langue, NumberFormatter::CURRENCY);
?>
<main class="page-produits page-teeshirts">
	<article class="amorce">
		<h1><?= $_->titrePage ?></h1>
		<form class="controle">
			<div class="filtre">
				<label for="filtre">Filtrer par thème : </label>
				<select name="filtre" id="filtre">
					<option value="tous" <?= ($filtre === 'tous') ? 'selected' : ''; ?>>Tous les produits</option>

					<!-- Gabarit pour le choix d'un thème -->

					<?php foreach ($themes as $unTheme) : ?>
						<option 
							<?= ($unTheme->id == $filtre) ? ' selected ' : ''; ?>
							value="<?= $unTheme->id; ?>"
						>
							<?= $unTheme->nom; ?>
						</option>
					<?php endforeach; ?>

				</select>
			</div>
			<div class="tri">
				<label for="tri">Trier par : </label>
				<select name="tri" id="tri">
					<option <?= ($tri == 'aleatoire') ? ' selected ' : ''; ?> value="aleatoire">Aléatoire</option>
					<option <?= ($tri == 'ventes DESC') ? ' selected ' : ''; ?> value="prix ASC">Prix / ascendant</option>
					<option <?= ($tri == 'prix DESC') ? ' selected ' : ''; ?> value="prix DESC">Prix / descendant</option>

					<!-- Les trois options suivantes sont désactivées pour le moment -->
					<option <?= ($tri == 'nom Asc') ? ' selected ' : ''; ?> value="nom Asc">Alpha / ascendant</option>
					<option <?= ($tri == 'nom Desc') ? ' selected ' : ''; ?> value="nom Desc">Alpha / descendant</option>
					<option <?= ($tri == 'dac Desc') ? ' selected ' : ''; ?> value="dac Desc">Nouveauté</option> 
					

				</select>
			</div>
		</form>
	</article>
	<article class="principal">
		<!-- Gabarit -->
		<?php 
			foreach ($produits as $prd) :
				$image = ($prd->fichier_image!="") ? $prd->fichier_image : "blanc.png";
				if(!file_exists("images/produits/teeshirts/$image")){
					$image = "noir.png";
				}
		?>
			<div class="produit">
				<span class="image">
					<img
						src="images/produits/teeshirts/<?= $image; ?>"
						alt="<?= $prd->nom; ?>">
				</span>
				<span class="nom"><?= $prd->nom; ?></span>
				<span class="prix">
					<?= $formatteurMontants->formatCurrency($prd->prix, 'CAD'); ?>
				</span>
			</div>
		<?php endforeach; ?>
	</article>
</main>
<?php include('parties-communes/pied2page.php'); ?>