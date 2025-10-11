<?php

foreach( $owners as $owner ):
    $ownerId = $owner['OWNERID'];
    $optionContentText = $owner['OWNERNAME'] . " CONDOMINIO " . $owner['CONDOMINIUMNUMBER'];
    echo "<option value=$ownerId>$optionContentText</option>";
endforeach;

?>