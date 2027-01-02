<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F944 {
public static function run($l0, $l1) {
$l2 = 0;
$l8 = 0.0;
$l2 = 0;
$l3 = (namespace\__loadF64($l1));
$l4 = (namespace\__loadF64($l1 + 24));
$l5 = (namespace\__loadF64($l1 + 8));
$l6 = (namespace\__loadF64($l1 + 16));
$l7 = ($l3 * $l4) - ($l5 * $l6);
if ((((\abs($l7)) < (1.0E-12)))) { goto B4; }
$l7 = namespace\__fdiv((1.0), $l7);
namespace\__storeF64($l0 + 32, $l3 * $l7);
namespace\__storeF64($l0 + 24, $l7 * (-$l6));
namespace\__storeF64($l0 + 16, $l7 * (-$l5));
namespace\__storeF64($l0 + 8, $l4 * $l7);
$l8 = (namespace\__loadF64($l1 + 32));
$t6 = namespace\__loadF64($l1 + 40);
$t7 = $l5 * $l8;
$l5 = $t6;
namespace\__storeF64($l0 + 48, $l7 * ($t7 - ($l3 * $l5)));
namespace\__storeF64($l0 + 40, $l7 * (($l6 * $l5) - ($l4 * $l8)));
$l2 = 1;
B4:
namespace\__storeI328($l0, $l2);
}
}
