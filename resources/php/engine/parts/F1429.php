<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1429 {
public static function run($l0, $l1, $l2) {
$l7 = 0.0;
$l8 = 0.0;
$l3 = (namespace\__loadF64($l1 + 8));
$l4 = (namespace\__loadF64($l2 + 16));
$l5 = (namespace\__loadF64($l1 + 24));
$l6 = (namespace\__loadF64($l2 + 24));
namespace\__storeF64($l0 + 24, ($l3 * $l4) + ($l5 * $l6));
$l7 = (namespace\__loadF64($l1));
$t5 = namespace\__loadF64($l1 + 16);
$t6 = $l4 * $l7;
$l4 = $t5;
namespace\__storeF64($l0 + 16, $t6 + ($l6 * $l4));
$l6 = (namespace\__loadF64($l2));
$l8 = (namespace\__loadF64($l2 + 8));
namespace\__storeF64($l0 + 8, ($l3 * $l6) + ($l5 * $l8));
namespace\__storeF64($l0, ($l7 * $l6) + ($l4 * $l8));
$l6 = (namespace\__loadF64($l2 + 32));
$t10 = namespace\__loadF64($l2 + 40);
$t11 = $l3 * $l6;
$l3 = $t10;
$t12 = namespace\__loadF64($l1 + 40);
namespace\__storeF64($l0 + 40, ($t11 + ($l5 * $l3)) + $t12);
namespace\__storeF64($l0 + 32, (namespace\__loadF64($l1 + 32)) + (($l7 * $l6) + ($l4 * $l3)));
}
}
