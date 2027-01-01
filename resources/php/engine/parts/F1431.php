<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1431 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = __loadI328U($l2);
$l3 = $t0;
do {
do {
do {
do {
$t1 = __loadI328U($l0 + 52);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
$t3 = __loadI328U($l0 + 56);
$t4 = (($t3 & 255) === ($l3 & 255));
if ($t4) { break 2; }
} while (false);
$t5 = __loadI328U($l2 + 1);
$l4 = $t5;
break 2;
} while (false);
$t6 = __loadI328U($l0 + 57);
$l5 = $t6;
$t7 = __loadI328U($l2 + 1);
$l4 = $t7;
$t8 = ($l5 !== $l4);
if ($t8) { break 1; }
$l4 = $l5;
$t9 = __loadI328U($l0 + 58);
$t10 = __loadI328U($l2 + 2);
$t11 = ($t9 === $t10);
if ($t11) { break 2; }
} while (false);
F1402::run($l1, $l2);
__storeI328($l0 + 57, $l4);
__storeI328($l0 + 56, $l3);
__storeI328($l0 + 52, 1);
$t12 = __loadI328U($l2 + 2);
__storeI328($l0 + 58, $t12);
} while (false);
}
}
