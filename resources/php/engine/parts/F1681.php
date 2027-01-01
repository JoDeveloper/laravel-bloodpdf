<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1681 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$t0 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$l5 = $t0;
$t1 = __loadF64($l3);
$l6 = $t1;
$t2 = __loadF64($l3 + 16);
$l7 = $t2;
$t3 = __loadF64($l4);
$l8 = $t3;
$t4 = __loadF64($l4 + 16);
$l9 = $t4;
$t5 = F1141::run($l5, $l1, $l6, $l7, $l8, $l9);
$t6 = F1066::run($l0, $t5, $l2, $l6, $l7, $l8, $l9);
$l2 = $t6;
$t7 = F983::run($l0, ($l5) ? (((($l2 + $l6) + $l7) + $l8) + $l9) : $l2, $l3, $l4);
return $t7;
}
}
