<?php

header("Content-Type: application/json");
$api = file_get_contents("https://catfact.ninja/fact");
$cat = json_decode($api, true);



?>
<pre>
    <?php   
    echo var_dump($api);
    ?>
</pre>