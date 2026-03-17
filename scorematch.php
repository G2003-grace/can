<?php
require'connexion.php';
require'head.php';
require'menu.php';
?>


<body>
    <div class="container">
        <div class="row">
            <div class="col">
                <h1> Score des match</h1>
                <table class="table table-striped">
                    <thead>
                        <th>Date</th>
                        <th>Match</th>
                        <th>Score</th>
                      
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
                               

                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
             