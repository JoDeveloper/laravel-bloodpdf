<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2643 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 16);
$l5 = $t1;
$t2 = __loadI64($l1 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t2;
$t3 = __ltu64($l6, $l3);
if ($t3) { break 2; }
$t4 = __ltu64((__sub64($l6, $l3)), $l2);
if ($t4) { break 2; }
do {
$t5 = __loadI64($l0 + 8);
$l7 = $t5;
$l6 = __add64($l7, $l3);
$t6 = __loadI64($l0 + 16);
$l8 = $t6;
$t7 = !__ltu64($l8, $l6);
if ($t7) { break 1; }
$t8 = __loadI6432U($l0);
$l9 = $l8 << (1 & 63);
F78::run(($l4 + 8) & 0xFFFFFFFF, $t8, $l7, $l8, $l7, (($l8 < 1)) ? $l6 : ((__ltu64($l9, $l6)) ? $l6 : $l9), 1, 540636657);
$t9 = __loadI64($l4 + 8);
$l9 = $t9;
$t10 = __loadI64($l4 + 24);
$l8 = $t10;
__storeI64($l0 + 16, $l8);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l9);
} while (false);
__storeI64($l0 + 8, $l6);
$t11 = __ltu64(4294967295, (((($l2 | (__add64($l3, $l2))) | $l3) | $l7) | $l6));
if ($t11) { break 3; }
$t12 = __ltu64($l6, $l7);
if ($t12) { break 3; }
$l6 = (($l8 === 0)) ? $l6 : $l8;
$t13 = __ltu64($l6, $l3);
if ($t13) { break 3; }
$t14 = __ltu64((__sub64($l6, $l3)), $l7);
if ($t14) { break 3; }
$l10 = ($l3 & 0xFFFFFFFF);
$t15 = ($l10 === 0);
if ($t15) { break 1; }
$t16 = __loadI32($l0);
$t17 = __loadI32($l1);
__copy($__bloodpdfEngineM, ($t16 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (((($l5 < -6917529027641081856)) ? $l1 : $t17) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(270318328, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(270318328, 35);
throw new \RuntimeException('wasm trap: unreachable');
}
}
