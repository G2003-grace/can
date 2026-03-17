<?php
require'connexion.php';
require'head.php';
require'menu.php';

if (isset($_POST['ajouter'])) {
    
    $nomequipe = $_POST['nomequipe'];
    $photodrapeau = basename($_FILES['photodrapeau']['name']);
    $q =
        $bd->prepare("insert into equipe(nomequipe,photodrapeau)value(?,?)");
    $q->execute(array( $nomequipe, $photodrapeau));

    if ($q) {
        move_uploaded_file($_FILES['photodrapeau']['tmp_name'], 'photodrapeau/' . $photodrapeau);

        header("location:creerequipe.php");
    } else {
        echo '<div class="alert alert-danger">Erreur </div>';
    }
}

if (isset($_POST['supprimer'])) {
    //Récupération des données
    $idequipe= $_POST['idequipe'];
    //Code sql pour la suppression
    $q = $bd->prepare("DELETE from equipe where idequipe=?");
    $q->execute(array($idequipe));
    //Rafraichir la page
    header("Refresh:3");
    //Message de confirmation de la suppression
    echo '<div class="alert alert-success">Equipe supprimé ...</div>';
}
else if(isset($_POST["appliquermodifier"])) {
    $idequipe = $_POST["idequipe"];
    $nomequipe = $_POST["nomequipe"];

    $q=$bd->prepare("UPDATE equipe SET nomequipe = ? WHERE idequipe = ?");
    $q->execute(array($nomequipe, $idequipe));

    if (move_uploaded_file($_FILES['photodrapeau']['tmp_name'], 'photodrapeau/'
     . basename($_FILES['photodrapeau']['name']))) {
        $photodrapeau = basename($_FILES['photodrapeau']['name']);

        $q=$bd->prepare("UPDATE equipe SET photodrapeau = ? WHERE nomequipe = ?");
        $q->execute(array($photodrapeau, $nomequipe));
    }

    echo "<script>alert('".$nomequipe." modifié avec succès !');</script>";
}
?>

 
<body>
<?php
    require 'connexion.php';
                    
    if(isset($_POST["modifier"])) {
        $idequipe = $_POST["idequipe"];
        $nomequipe = $_POST["nomequipe"];
        $photodrapeau = $_POST["photodrapeau"];
?>

<div class="container"><br>
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header ">Modifier une équipe</div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="idequipe" value="<?php echo $idequipe?>">
                            <label for="">Nom de l'équipe</label>
                            <input type="text" name="nomequipe"value="<?php echo $nomequipe?>" class="form-control">
                
                            <label for="">Photo du drapeau </label>
                            <input type="file" name="photodrapeau" value="<?php echo $photodrapeau?>"class="form-control">
                            
                            <br>
                            <input type="submit" value="Modifier" name="appliquermodifier" class="btn btn-success">
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }else {
?>
    <div class="container"><br>
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header ">Ajouter une équipe</div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <label for="">Nom de l'équipe</label>
                            <input type="text" name="nomequipe" class="form-control">
                
                            <label for="">Photo du drapeau </label>
                            <input type="file" name="photodrapeau" class="form-control">
                            
                            <br>
                            <input type="submit" value="Ajouter" name="ajouter" class="btn btn-success">
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <?php
    }
?>
        <table class="table">
        <thead>
            <tr>

                <th>Equipe</th>
                <th>Drapeau</th>
                <th>Modifier</th>
                <th>Supprimer</th>

            </tr>
        </thead>
        <tbody>
        <?php
            $q = $bd->prepare("select nomequipe,photodrapeau,idequipe from equipe order by idequipe desc");
            $q->execute();
            while ($d = $q->fetch()) {
            ?>
                <tr>

                    <td><?php echo $d['nomequipe'] ?></td>
                    <td><img src="photodrapeau/<?php echo $d['photodrapeau'] ?>" width="50" alt=""></td>
                    <td>
                        <form action="" method="post" enctype="multipart/form-data" onsubmit="return confirm('Voulez vous supprimer cette ligne ?')">
                            <input type="hidden" name="idequipe" value="<?php echo $d['idequipe'] ?>" />
                            <input type="submit" name="supprimer" value="supprimer" class="btn btn-danger">
                        </form>
                    </td>
                    <td>
                        <form action="" method="post" enctype="multipart/form-data" onsubmit="return confirm('Voulez vous modifier cette ligne ?')">
                            <input type="hidden" name="idequipe" value="<?php echo $d['idequipe']  ?>" />
                            <input type="hidden" name="nomequipe" value="<?php echo $d['nomequipe']  ?>" >
                            <input type="hidden" name="photodrapeau" value="<?php echo $d['photodrapeau']  ?>" />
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

</html>