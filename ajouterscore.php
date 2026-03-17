<?php
require 'connexion.php';
require 'head.php';
require 'menu.php';

if (isset($_POST['appliquerajouter'])) {
  
    $idmatch = $_POST['idmatch'];
    $score = $_POST['score'];
    $q = $bd->prepare("UPDATE matchs set score = ? where idmatch = ? ");
    $q->execute(array($score, $idmatch));
    header("location:ajouterscore.php");
}
?>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h1>Ajouter un Score</h1>
                <table class="table table-striped">
                    <thead>
                        <th>Date</th>
                        <th>Match</th>
                        <th>Score</th>
                        <th>Ajouter</th>
                    </thead>
                    <tbody>
                    <tbody>
                        <?php
                        // Récupérer les matchs avec les informations des équipes
                        $q = $bd->prepare("SELECT matchs.idmatch, equipe1.nomequipe AS equipe1,
                 equipe2.nomequipe AS equipe2, matchs.datematch,matchs.score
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
                                <td><?php echo $d['equipe1'] . " & " . $d['equipe2'] ?></td>
                                <td><?php echo $d['score']; ?></td>
                                <td>
                                    <form method="POST" action="">
                                        <input type="hidden" name="idmatch" value="<?php echo $d['idmatch']; ?>" />
                                        <input type="submit" value="Ajouter" name="ajouter" class="btn btn-success">
                                    </form>
                                </td>

                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
                   
            </div>
            <div class="col-md-4">

                <?php

                if (isset($_POST['ajouter'])) {
                    $idmatch = $_POST['idmatch'];


                    $q = $bd->prepare("SELECT * FROM matchs WHERE idmatch = ?");
                    $q->execute(array($idmatch));
                    $match = $q->fetch();

              $idequipe1 = $match['idequipe1'];
              $idequipe2 = $match['idequipe2'];
                ?>
                    <br><br>
                    <div class="card">
                        <div class="card-header">Saisir le score</div>
                        <div class="card-body">
                            <form action="" method="POST">

                            <input type="hidden" value="<?php  echo $match["idmatch"]; ?>" name="idmatch">
                                <label for="">Equipe 1</label>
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


                                <label for="">Equipe 2</label>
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

                                <label for="">Score</label>
                                <input type="text" name="score"  class="form-control" placeholder="Entrer le score">
                                <br>
                                <input type="submit" value="Ajouter" name="appliquerajouter" class="btn btn-success">
                            </form>
                        </div>
                    </div>
            </div>
        </div>
    </div>
<?php
                }
                
?>

</div>

</body>