<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1909 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = 0;
do {
do {
$t0 = __loadI32($l3 + 84);
$l5 = $t0;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l6 = $l5;
$t2 = !__ltu64($l6, $l2);
if ($t2) { break 1; }
$l5 = ($l1 + (__mul32($l5, 136))) & 0xFFFFFFFF;
$t3 = __loadI32($l5 + 76);
$t4 = __loadI32($l3 + 76);
$t5 = ($t3 !== $t4);
if ($t5) { break 1; }
$l2 = 0;
$t6 = __loadI32($l5 + 80);
$t7 = __loadI32($l3 + 80);
$t8 = ($t6 !== $t7);
if ($t8) { break 2; }
$t9 = __loadI328U($l5 + 88);
$t10 = __loadI328U($l3 + 88);
$l3 = (int)(($t9 === $t10));
$l2 = ($l3) ? $l6 : 0;
$l4 = $l3;
break 2;
} while (false);
$l2 = 0;
} while (false);
__storeI64($l0 + 8, $l2);
__storeI64($l0, $l4);
}
}
