<?php
require 'connexion.php';
require 'head.php';
require 'menu.php';


if (isset($_POST['ajouter'])) {
    $idequipe1 = $_POST['idequipe1'];
    $idequipe2 = $_POST['idequipe2'];
    $datematch = $_POST['datematch'];

    $q =
        $bd->prepare("insert into matchs(idequipe1,idequipe2,datematch)value(?,?,?)");
    $q->execute(array($idequipe1, $idequipe2, $datematch));
    header("location:ajoutermatch.php");
} else {
    '<div class="alert alert-danger">Erreur </div>';
}

?>

<body>
    <div class="container"><br>
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header ">Ajouter un match</div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <label for="">Date du match</label>
                            <input type="date" name="datematch" class="form-control">

                            <label for="">Equipe1</label>
                            <select name="equipe1" id="" class="form-control" required>
                                <option value="">
                                    -Selectionner-
                                </option>
                                <?php
                                $q = $bd->prepare("SELECT idequipe ,nomequipe from equipe
                                order by nomequipe");
                                $q->execute();
                                while ($d = $q->fetch()) {
                                ?>
                                    <option value="<?php echo $d['idequipe'] ?>">
                                        <?php echo $d['nomequipe'] ?>
                                    </option>
                                <?php
                                }
                                ?>

                            </select>
                            <label for="">Equipe2</label>
                            <select name="equipe2" id="" class="form-control" required>
                                <option value="">
                                    -Selectionner-
                                </option>
                                <?php
                                $q = $bd->prepare("SELECT idequipe ,nomequipe from equipe
                                order by nomequipe");
                                $q->execute();
                                while ($d = $q->fetch()) {
                                ?>
                                    <option value="<?php echo $d['idequipe'] ?>">
                                        <?php echo $d['nomequipe'] ?>
                                    </option>
                                <?php
                                }
                                ?>
                            </select><br>


                            <input type="submit" value="Ajouter" name="ajouter" class="btn btn-success">
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Equipe1</th>
                    <th>Equipe2</th>
                    <th>Supprimer</th>
                    <th>Modifier</th>

                </tr>
            </thead>
            <tbody>
                <?php
                $q = $bd->prepare("SELECT e1.nomequipe as equipe1, e2.nomequipe as equipe2,
                 date_format(datematch, '%d/%m/%Y')
    as datematch, idequipe1, idequipe2, idmatch from equipe as e1 
    inner join `matchs` on e1.idequipe=`matchs`.idequipe1 inner join equipe
    as e2 on `matchs`.idequipe2=e2.idequipe");
                $q->execute();
                while ($d = $q->fetch()) {
                ?>
                    <tr>

                        <td><?php echo $d['datematch'] ?></td>
                        <td><?php echo $d['equipe1'] ?></td>
                        <td><?php echo $d['equipe2'] ?></td>

                        <td>
                            <form action="" method="post" onsubmit="return confirm('Voulez vous supprimer cette ligne ?')">
                                <input type="hidden" name="idmatch" value="<?php echo $d['idmatch'] ?>" />
                                <input type="submit" name="supprimer" value="supprimer" class="btn btn-danger">
                            </form>
                        </td>
                        <td>
                            <form action="" method="post" onsubmit="return confirm('Voulez vous modifier cette ligne ?')">
                                <input type="hidden" name="idmatch" value="<?php echo $d['idmatch']  ?>" />
                                <input type="hidden" name="datematch" value="<?php echo $d['datematch']  ?>" />
                                <input type="hidden" name="idequipe1" value="<?php echo $d['idequipe1']  ?>" />
                                <input type="hidden" name="idequipe2" value="<?php echo $d['idequipe2']  ?>" />

                                <input type="submit" name="modifier" value="modifier" class="btn btn-warning">
                            </form>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>

        </table>
</body>