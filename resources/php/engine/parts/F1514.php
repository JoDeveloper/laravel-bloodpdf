<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1514 {
public static function run($l0, $l1, $l2) {
$l3 = 0.0;
$l4 = 0.0;
$l7 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = $l2 + $l2;
$t0 = namespace\__loadF64($l1 + 16);
$l6 = $l5 + $t0;
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B6; }
$l4 = $l6;
if ((($l6 != (0.0)))) { goto B6; }
$l4 = 0.0;
B6:
$l6 = (namespace\__loadF64($l1 + 8));
$l7 = (namespace\__loadF64($l1));
$t5 = namespace\__loadF64($l1 + 24);
$l5 = $l5 + $t5;
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B21; }
$l3 = $l5;
if ((($l5 != (0.0)))) { goto B21; }
$l3 = 0.0;
B21:
namespace\__storeF64($l0 + 24, $l3);
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeF64($l0 + 8, $l6 - $l2);
namespace\__storeF64($l0, $l7 - $l2);
}
}
