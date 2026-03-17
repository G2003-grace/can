<?php
require'connexion.php';
require'head.php';
require'menu.php';
?>
<body>
    
    
    <div class="container mt-5">
        
        <div class="row">
            <?php
            // Requête pour récupérer les catégories et leurs images
            $q = $bd->prepare("SELECT idequipe, nomequipe, photodrapeau FROM equipe ORDER BY nomequipe");
            $q->execute();

            // Affichage des catégories
            while($d = $q->fetch()) {
                $photodrap = $d['photodrapeau']; // Nom du fichier photo associé à la catégorie
                $photoPath = "photodrapeau/" . $photodrap; // Répertoire où les photos sont stockées

                // Si la photo n'existe pas, afficher une image par défaut
                if (!file_exists($photoPath) || empty($photodrap)) {
                    $photoPath = "photodrapeau/default.jpg"; // Image par défaut si la photo est manquante
                }
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="<?php echo $photoPath; ?>" alt="<?php echo $d['nomequipe']; ?>" class="card-img-bottom" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $d['nomequipe']; ?></h5>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>

    
</body>