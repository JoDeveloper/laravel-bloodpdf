<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1172 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI32($l0 + 24);
$l3 = $t0;
$t1 = __loadI64($l0 + 32);
$l4 = $t1;
$l5 = ($l4 & 0xFFFFFFFF);
do {
$t2 = __loadI64($l0 + 40);
$l6 = $t2;
$t3 = __ltu64($l4, $l6);
if ($t3) { break 1; }
F68::run(($l2 + 16) & 0xFFFFFFFF, $l3, $l4, $l6, 6, 1186984719);
$t4 = __loadI32($l2 + 16);
$l3 = $t4;
$t5 = __loadI64($l2 + 24);
$l6 = $t5;
__storeI64($l0 + 24, 0);
__storeI64($l0 + 40, $l6);
__storeI32($l0 + 24, $l3);
} while (false);
__storeI64($l0 + 32, __add64($l4, 1));
$l3 = ($l3 + (__mul32($l5, 6))) & 0xFFFFFFFF;
__storeI328($l3 + 4, 0);
__storeI32($l3, 4294967295);
$t6 = __loadI32($l0 + 48);
$l3 = $t6;
do {
$t7 = __loadI64($l0 + 56);
$l4 = $t7;
$t8 = __loadI64($l0 + 64);
$l6 = $t8;
$t9 = __ltu64($l4, $l6);
if ($t9) { break 1; }
F68::run($l2, $l3, $l4, $l6, 4, 1186984719);
$t10 = __loadI32($l2);
$l3 = $t10;
$t11 = __loadI64($l2 + 8);
$l6 = $t11;
__storeI64($l0 + 48, 0);
__storeI64($l0 + 64, $l6);
__storeI32($l0 + 48, $l3);
} while (false);
__storeI64($l0 + 56, __add64($l4, 1));
__storeI32((($l3 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l5;
}
}
