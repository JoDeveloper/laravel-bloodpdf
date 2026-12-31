<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2157 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l8 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
F2103::run($l8, $l1, $l2, $l3, $l4, $l7);
do {
$l9 = __add64($l7, $l4);
$t0 = __ltu64(4294967295, ($l4 | $l9));
if ($t0) { break 1; }
$t1 = __loadI64($l8 + 8);
$l3 = $t1;
$t2 = __ltu64($l3, $l4);
if ($t2) { break 1; }
$t3 = __ltu64($l6, $l7);
if ($t3) { break 1; }
$t4 = __loadI64($l8 + 16);
$l2 = $t4;
$l6 = (($l2 === 0)) ? $l3 : $l2;
$t5 = __ltu64($l6, $l7);
if ($t5) { break 1; }
$t6 = __ltu64((__sub64($l6, $l7)), $l4);
if ($t6) { break 1; }
$t7 = __loadI32($l8);
$l1 = $t7;
do {
do {
$t8 = ($l2 === 0);
if ($t8) { break 1; }
$l6 = $l3;
break 2;
} while (false);
__storeI64($l8 + 24, 0);
__storeI64($l8 + 40, 0);
__storeI64($l8 + 32, $l3);
__storeI32($l8 + 24, $l1);
F1638::run(($l8 + 24) & 0xFFFFFFFF, $l3, $l3, 2951491925);
$t9 = __loadI64($l8 + 40);
$l2 = $t9;
$t10 = __loadI64($l8 + 32);
$l6 = $t10;
$t11 = __loadI32($l8 + 24);
$l1 = $t11;
} while (false);
do {
$l10 = ($l7 & 0xFFFFFFFF);
$t12 = ($l10 === 0);
if ($t12) { break 1; }
__copy($__bloodpdfEngineM, ($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5, $l10);
} while (false);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, (__ltu64($l3, $l9)) ? $l9 : $l6);
__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l8 + 48) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1475745962, 6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
