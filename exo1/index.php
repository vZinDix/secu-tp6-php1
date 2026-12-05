<?php // a php file must start with <?php from slide 58


$etudiantsNote = array( //declarring arrays from slide 64
    'JOHN'   => 9,
    'BOB'    => 15.5,
    'RAYANE' => 7,
    'ROSIE'  => 13
);




function estAdmissible($note) { // using and declaring functions from slide 71
    return $note >= 10;
}


?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>etudiantsNote</title>
</head>



<body>

    <table id="table1" border="1">
        <tr>    
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        
        <?php



        foreach ($etudiantsNote as $nom => $note) {  // using foreach loop from slide 69

            if (estAdmissible($note)) { // using php conditions statements from slide 67
                $couleur = 'RGB(251,173,173)';
            } else {
                $couleur = 'RGB(136,248,136)';
            }

            //echo html statements slide 58
            echo '<tr class="row">';
            echo '<td class="etud">' . $nom . '</td>';
            echo '<td class="note" style="background-color: ' . $couleur . ';">' . $note . '</td>';
            echo '</tr>';
        }



        ?>
    </table>

</body>



</html>