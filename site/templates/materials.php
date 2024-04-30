<?php
$kirby->response()->code(404);
echo $site->errorPage()->render();
?>
