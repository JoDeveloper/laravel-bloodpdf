<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F674 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l0 + 152);
$l4 = $t0;
$t1 = __loadI64($l0 + 200);
$l5 = $t1;
$t2 = __loadI64($l0 + 208);
$l6 = $t2;
$t3 = __loadI64($l2 + 8);
$l7 = $t3;
$t4 = __loadI64($l2 + 16);
$l8 = $t4;
$t5 = F74::run(($l0 + 144) & 0xFFFFFFFF, 28, 776222275);
$l9 = $t5;
__storeI64($l9 + 20, 562949953421312);
__storeI64($l9 + 4, -1);
__storeI32($l9, $l1);
$l10 = (int)(($l8 < -6917529027641081856));
$l8 = ($l10) ? ((__shru64($l8, 56)) & 31) : $l7;
__storeI6432($l9 + 16, $l8);
__storeI6432($l9 + 12, (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l5);
$t6 = __loadI32($l2);
F472::run(($l0 + 192) & 0xFFFFFFFF, ($l10) ? $l2 : $t6, $l8, 776222275);
do {
$t7 = __loadI64($l0 + 152);
$l6 = $t7;
$t8 = !__ltu64($l1, $l6);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 144);
$l2 = $t9;
do {
$t10 = __loadI64($l0 + 160);
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l6);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l2);
F680::run(($l3 + 8) & 0xFFFFFFFF, $l6, $l6, 776222275);
$t12 = __loadI32($l3 + 8);
$l2 = $t12;
$t13 = __loadI64($l3 + 16);
$l6 = $t13;
$t14 = __loadI64($l3 + 24);
__storeI64($l0 + 160, $t14);
__storeI64($l0 + 152, $l6);
__storeI32($l0 + 148, 0);
__storeI32($l0 + 144, $l2);
} while (false);
$l0 = ($l4 & 0xFFFFFFFF);
__storeI32((((($l2 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), $l0);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
F48::run(388111137, 27);
throw new \RuntimeException('wasm trap: unreachable');
}
}
