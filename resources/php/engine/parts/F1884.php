<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1884 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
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
$l11 = 0;
$l12 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 4294967295;
do {
$t0 = __loadI64($l0 + 152);
$l5 = $t0;
$t1 = !__ltu64($l1, $l5);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 144);
$t3 = __loadI32((((($t2 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l4 = $t3;
} while (false);
$t4 = __loadI32($l2);
$l1 = $t4;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = 4294967295;
$t5 = ($l4 === 4294967295);
if ($t5) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t6 = ($l1 === 0);
if ($t6) { break 3; }
__storeI32($l2, $l1);
$t7 = !__ltu64($l4, $l5);
if ($t7) { break 4; }
do {
$t8 = __loadI32($l0 + 144);
$l7 = ($t8 + (__mul32($l4, 28))) & 0xFFFFFFFF;
$t9 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
F816::run(($l3 + 24) & 0xFFFFFFFF, $l0, $l4);
$t11 = __loadI64($l3 + 40);
$l8 = $t11;
__storeI64($l3 + 88, $l8);
$t12 = __loadI64($l3 + 32);
__storeI64($l3 + 80, $t12);
$t13 = __loadI64($l3 + 24);
__storeI64($l3 + 72, $t13);
F1706::run($l3, ($l3 + 72) & 0xFFFFFFFF);
__storeI32($l3 + 52, 0);
$t14 = __loadI64($l3 + 16);
$l9 = $t14;
__storeI64($l3 + 64, $l9);
$t15 = __loadI64($l3 + 8);
$l10 = $t15;
__storeI64($l3 + 56, $l10);
$t16 = __loadI32($l3);
$l11 = $t16;
__storeI32($l3 + 48, $l11);
do {
$t17 = ($l8 < 1);
if ($t17) { break 1; }
F64::run(($l3 + 72) & 0xFFFFFFFF);
} while (false);
$l6 = 1;
do {
$l12 = (int)(($l9 < -6917529027641081856));
$t18 = ((($l12) ? ((__shru64($l9, 56)) & 31) : $l10) !== 13);
if ($t18) { break 1; }
$t19 = F21::run(($l12) ? (($l3 + 48) & 0xFFFFFFFF) : $l11, 1052070, 13);
$l6 = (int)(($t19 !== 0));
} while (false);
do {
$t20 = ($l9 < 1);
if ($t20) { break 1; }
F64::run(($l3 + 48) & 0xFFFFFFFF);
} while (false);
$t21 = ($l6 === 0);
if ($t21) { break 1; }
$l6 = $l4;
$t22 = F1863::run($l0, $l4);
$t23 = $t22 & 1;
if ($t23) { break 3; }
} while (false);
$t24 = __loadI32((($l7 + 8) & 0xFFFFFFFF));
$l4 = $t24;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
$s0 = $l6;
return $s0;
} while (false);
F45::run(1703600517, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1703600517, 20);
throw new \RuntimeException('wasm trap: unreachable');
}
}
