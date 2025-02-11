<?php

use Kirby\Toolkit\Str;

?>
<?= Str::unhtml(str_replace(['<br>', '<br/>', '</p>'], "\n", $body)); ?>