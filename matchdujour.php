<?php
include "connexion.php";
include "head.php";
include "menu.php";
?>

<div class="container"><br>
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">Match du jour</div>
                <div class="card-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <label for="datematch">Date</label>
                        <input type="date" name="datematch" class="form-control" required><br>
                        <input type="submit" value="Afficher" name="afficher" class="btn btn-success">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div

<?php
if (isset($_POST['afficher'])) {
    $datematch = $_POST['datematch'];

    // Récupérer les matchs correspondant à la date spécifiée
    $q = $bd->prepare("SELECT matchs.idmatch, equipe1.nomequipe AS equipe1, equipe2.nomequipe AS equipe2, matchs.datematch
                       FROM matchs
                       INNER JOIN equipe AS equipe1 ON matchs.idequipe1 = equipe1.idequipe
                       INNER JOIN equipe AS equipe2 ON matchs.idequipe2 = equipe2.idequipe
                       WHERE matchs.datematch = ?
                       ORDER BY matchs.datematch");

    // Exécuter la requête avec la date saisie
    $q->execute(array($datematch));

    // Vérifier s'il y a des matchs pour la date
    if ($q->rowCount() > 0) { ?>
        <div class="card mt-4">
            <div class="card-header">Matchs du <?php echo $datematch; ?></div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Match</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Afficher les matchs
                        while ($d = $q->fetch()) { ?>
                            <tr>
                                <td><?php echo $d['equipe1'] . " vs " . $d['equipe2']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php
    } else {
        // Si aucun match n'est trouvé pour la date donnée
        echo '<div class="alert alert-warning mt-4">Aucun match trouvé pour cette date.</div>';
    }
}
?>
