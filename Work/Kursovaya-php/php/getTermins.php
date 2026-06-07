<?php
    require_once "db-set/connection.php";
    
    $getTermins = $conn -> prepare("SELECT * from termins");
    $getTermins -> execute();
?>
    <div class="terminContainer"><? 
        foreach($getTermins as $termin){?>
            <div class="termin">
                <p>Название:<?=$termin["name"]?></p>
                <p>Значение:<?=$termin["description"]?></p>
            </div>
        <?};?>

    </div>

<??>