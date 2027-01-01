<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2686 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
$t0 = F2655::run($l0, $l1, $l2);
$l8 = $t0;
$t1 = !__ltu64($l2, $l8);
if ($t1) { break 1; }
$t2 = !__ltu64($l8, $l1);
if ($t2) { break 1; }
$t3 = __loadI328U((($l0 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t3;
$t4 = F2684::run($l9, $l3);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
F644::run(($l6 + 8) & 0xFFFFFFFF, ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l8, $l2), 2414365139);
$t6 = __loadI64($l6 + 8);
$l2 = $t6;
$t7 = __loadI64($l6 + 16);
$l1 = $t7;
$t8 = __loadI64($l6 + 24);
$l7 = $t8;
$t9 = F74::run($l4, 56, 2414365139);
$l0 = $t9;
__storeI64($l0 + 24, $l7);
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l2);
__storeI328($l0, 2);
__storeI328($l5, $l9);
$l7 = $l8;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l7;
}
}
