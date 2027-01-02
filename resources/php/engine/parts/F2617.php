<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2617 {
public static function run($l0, $l1) {
$l2 = (namespace\__loadF64($l0 + 40));
$t1 = namespace\__loadF64($l0 + 48);
$l1 = namespace\__fdiv(($l1 - $l2), ($t1 - $l2));
$l1 = (($l1 < (0.0))) ? (0.0) : ((($l1 > (1.0))) ? (1.0) : $l1);
$l1 = ((namespace\__loadI328U($l0 + 66))) ? ((1.0) - $l1) : $l1;
if ((((namespace\__loadI328U($l0 + 64)) !== 1))) { goto B8; }
$t5 = namespace\__loadF64($l0);
$t6 = namespace\__loadF64($l0 + 16);
$s0 = $t5 + ($l1 * $t6);
return $s0;
B8:
$t7 = namespace\__loadF64($l0 + 8);
$t8 = namespace\__loadF64($l0 + 24);
return $t7 + (((1.0) - $l1) * $t8);
}
}
