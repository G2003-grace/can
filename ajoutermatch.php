<?php
include "connexion.php";
include "head.php";
include "menu.php";
?>

<?php
// Ajouter un match
if (isset($_POST['ajouter'])) {
    $datematch = $_POST["datematch"];
    $idequipe1 = $_POST["idequipe1"];
    $idequipe2 = $_POST["idequipe2"];
    
    // Vérifier si les deux équipes sont identiques
    if ($idequipe1 == $idequipe2) {
        echo '<div class="alert alert-danger">Les deux équipes ne peuvent pas être identiques !</div>';
    } else {
        // Insertion dans la base de données
        $q = $bd->prepare("INSERT INTO matchs(datematch, idequipe1, idequipe2) VALUES (?, ?, ?)");
        $q->execute(array($datematch, $idequipe1, $idequipe2));
        
        // Redirection après l'ajout du match
        header("Location: ajoutermatch.php"); 
        exit();
    }
}
?>

<?php
// Modifier un match
if (isset($_POST['appliquermodifier'])) {
    // Récupération des données
    $idmatch = $_POST['idmatch'];
    $datematch = $_POST['datematch'];
    $idequipe1 = $_POST['idequipe1'];
    $idequipe2 = $_POST['idequipe2'];

    // Vérifier que les deux équipes ne sont pas les mêmes
    if ($idequipe1 == $idequipe2) {
        echo '<div class="alert alert-danger">Les deux équipes ne peuvent pas être identiques !</div>';
    } else {
        // Exécution de la requête SQL pour mettre à jour le match
        $q = $bd->prepare("UPDATE matchs SET datematch=?, idequipe1=?, idequipe2=? WHERE idmatch=?");
        $q->execute(array($datematch, $idequipe1, $idequipe2, $idmatch));

        // Message de confirmation
        echo '<div class="alert alert-success">Match modifié avec succès.</div>';

        // Rafraîchir la page après la mise à jour
        header("location: ajoutermatch.php");
        exit();
    }
}
?>
<?php 

if (isset($_POST ['supprimer'])) 
      {
      	$idmatch=$_POST['idmatch'];
      	$q=$bd->prepare("delete from matchs where idmatch=?");
      	$q->execute(array($idmatch));
      	header("location:ajoutermatch.php");
      	echo' <div class="alert alert-success">article supprime </div>';
      
}
?>

<?php
// Si on a cliqué sur "modifier", afficher le formulaire de modification
if (isset($_POST['modifier'])) {
    $idmatch = $_POST['idmatch'];

    // Récupérer les détails du match à modifier
    $q = $bd->prepare("SELECT * FROM matchs WHERE idmatch = ?");
    $q->execute(array($idmatch));
    $match = $q->fetch();

    $datematch = $match['datematch'];
    $idequipe1 = $match['idequipe1'];
    $idequipe2 = $match['idequipe2'];
    ?>

<div class="card">
    <div class="card-header">Modification du match</div>
    <div class="card-body">
        <form method="POST" action="">
            <input type="hidden" name="idmatch" value="<?php echo $idmatch; ?>">

            <label for="idequipe1">Equipe 1</label>
            <select name="idequipe1" id="idequipe1" class="form-control" required>
                <option value="">- Sélectionner -</option>
                <?php
                // Charger les équipes disponibles
                $q = $bd->prepare("SELECT * FROM equipe ORDER BY nomequipe");
                $q->execute();
                while ($d = $q->fetch()) {
                    $selected = ($d['idequipe'] == $idequipe1) ? 'selected' : '';
                    echo '<option value="' . $d['idequipe'] . '" ' . $selected . '>' . $d['nomequipe'] . '</option>';
                }
                ?>
            </select>

            <label for="idequipe2">Equipe 2</label>
            <select name="idequipe2" id="idequipe2" class="form-control" required>
                <option value="">- Sélectionner -</option>
                <?php
                // Charger les équipes disponibles
                $q = $bd->prepare("SELECT * FROM equipe ORDER BY nomequipe");
                $q->execute();
                while ($d = $q->fetch()) {
                    $selected = ($d['idequipe'] == $idequipe2) ? 'selected' : '';
                    echo '<option value="' . $d['idequipe'] . '" ' . $selected . '>' . $d['nomequipe'] . '</option>';
                }
                ?>
            </select>

            <label for="date_match">Date du match</label>
            <input type="date" name="datematch" class="form-control" value="<?php echo $datematch; ?>" required>

            <input type="submit" name="appliquermodifier" value="Modifier" class="btn btn-warning btn-lg">
        </form>
    </div>
</div>

<?php
} else {
?>

<div class="container"><br>
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">Ajouter un match</div>
                <div class="card-body">
                    <form action="" method="POST">
                        <label for="date_match">Date du match</label>
                        <input type="date" name="datematch" class="form-control" required>

                        <label for="idequipe1">Equipe 1</label>
                        <select name="idequipe1" class="form-control" required>
                            <option value="">- Sélectionner -</option>
                            <?php
                            $q = $bd->prepare("SELECT * FROM equipe ORDER BY nomequipe");
                            $q->execute();
                            while ($d = $q->fetch()) {
                                echo '<option value="' . $d['idequipe'] . '">' . $d['nomequipe'] . '</option>';
                            }
                            ?>
                        </select>

                        <label for="idequipe2">Equipe 2</label>
                        <select name="idequipe2" class="form-control" required>
                            <option value="">- Sélectionner -</option>
                            <?php
                            $q = $bd->prepare("SELECT * FROM equipe ORDER BY nomequipe");
                            $q->execute();
                            while ($d = $q->fetch()) {
                                echo '<option value="' . $d['idequipe'] . '">' . $d['nomequipe'] . '</option>';
                            }
                            ?>
                        </select>

                        <input type="submit" value="Ajouter" name="ajouter" class="btn btn-success">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
}
?>

<div class="card mt-4">
    <div class="card-header">Liste des matchs</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Equipe1</th>
                    <th>Equipe2</th>
                    <th>Modifier</th>
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
            <?php
                // Récupérer les matchs avec les informations des équipes
                $q = $bd->prepare("SELECT matchs.idmatch, equipe1.nomequipe AS equipe1,
                 equipe2.nomequipe AS equipe2, matchs.datematch
                                   FROM matchs
                                   INNER JOIN equipe AS equipe1 ON matchs.idequipe1 = equipe1.idequipe
                                   INNER JOIN equipe AS equipe2 ON matchs.idequipe2 = equipe2.idequipe
                                   ORDER BY matchs.datematch");

                // Exécuter la requête et afficher les résultats dans le tableau
                $q->execute();
                while ($d = $q->fetch()) {
            ?>
                    <tr>
                        <td><?php echo $d['datematch']; ?></td>
                        <td><?php echo $d['equipe1']; ?></td>
                        <td><?php echo $d['equipe2']; ?></td>
                        <td>
                            <form method="POST" action="">
                                <input type="hidden" name="idmatch" value="<?php echo $d['idmatch']; ?>" />
                                <input type="submit" value="Modifier" name="modifier" class="btn btn-warning">
                            </form>
                        </td>
                        <td>
                            <form method="POST" action="" onsubmit="return confirm('Voulez-vous supprimer ce match ?')">
                                <input type="hidden" name="idmatch" value="<?php echo $d['idmatch']; ?>" />
                                <input type="submit" value="Supprimer" name="supprimer" class="btn btn-danger">
                            </form>
                        </td>
                    </tr>
            <?php
                }
            ?>
            </tbody>
        </table>
    </div>
</div>
