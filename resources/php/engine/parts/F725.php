<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F725 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0;
$t0 = __loadF64($l1 + 8);
$t1 = __loadI328U($l1 + 40);
$l3 = $l2 & $t1;
$l4 = $l3 & 1;
$l5 = ($l4) ? $t0 : (0.0);
$t2 = __loadF64($l1);
$l6 = $t2;
$l7 = ($l4) ? $l6 : (0.0);
$t3 = __loadI32($l1 + 32);
$l8 = $t3;
$l4 = ($l4) ? $l8 : 0;
do {
do {
$t4 = (($l2 & 255) < 2);
if ($t4) { break 1; }
$t5 = __loadI328U($l1 + 41);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
do {
do {
$t7 = __loadI32($l1 + 36);
$l4 = $t7;
$t8 = $l3 & ((int)(($l4 <= $l8)));
if ($t8) { break 1; }
$t9 = __loadF64($l1 + 16);
$l7 = $t9;
break 2;
} while (false);
$t10 = __loadF64($l1 + 16);
$l7 = $t10;
$l7 = (($l4 === $l8)) ? ((($l7 > $l6)) ? $l7 : $l6) : $l6;
$l4 = $l8;
} while (false);
$l2 = 1;
$t11 = __loadF64($l1 + 24);
$l6 = $t11;
$l5 = ($l3 & 1) ? ((($l6 > $l5)) ? $l6 : $l5) : $l6;
break 2;
} while (false);
$l2 = $l3;
} while (false);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l7);
__storeI32($l0 + 4, $l4);
__storeI328($l0, $l2 & 1);
}
}
