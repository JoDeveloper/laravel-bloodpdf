<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1810 {
public static function run($l0, $l1) {
$l2 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l2 = 0;
$l3 = (namespace\__loadF64($l0));
$l4 = (namespace\__loadF64($l1));
$t2 = namespace\__loadF64($l1 + 16);
if (((((int)(($l3 < ($l4 + $t2)))) === 0))) { goto B5; }
$l5 = (namespace\__loadF64($l0 + 8));
$l6 = (namespace\__loadF64($l1 + 8));
$t6 = namespace\__loadF64($l1 + 24);
if (((((int)(($l5 < ($l6 + $t6)))) === 0))) { goto B5; }
$t8 = namespace\__loadF64($l0 + 16);
if (((((int)((($l3 + $t8) > $l4))) === 0))) { goto B5; }
$t10 = namespace\__loadF64($l0 + 24);
if (((((int)((($l5 + $t10) > $l6))) === 0))) { goto B5; }
$l2 = 1;
B5:
return $l2;
}
}
