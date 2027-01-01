<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1765 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l1 + 3416) & 0xFFFFFFFF;
do {
do {
$t0 = __loadI64($l1 + 3424);
$l6 = $t0;
$l7 = $l3;
$t1 = !__ltu64($l7, $l6);
if ($t1) { break 1; }
$t2 = __loadI32($l5);
$l8 = ($t2 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t3 = __loadI32($l8 + 16);
$t4 = ($t3 === 4294967295);
if ($t4) { break 1; }
$t5 = __loadI64($l8 + 16);
__storeI64($l0 + 16, $t5);
$t6 = __loadI64($l8 + 8);
__storeI64($l0 + 8, $t6);
$t7 = __loadI64($l8);
__storeI64($l0, $t7);
break 2;
} while (false);
do {
do {
$t8 = __loadI64($l1 + 264);
$t9 = !__ltu64($l7, $t8);
if ($t9) { break 1; }
$t10 = __loadI32($l1 + 256);
$l9 = ($t10 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t11 = F1328::run($l2, $l9);
$l8 = $t11;
$t12 = __loadF64($l9 + 2808);
$t13 = F117::run($l2, $l8, $t12);
$l10 = $t13;
$t14 = __loadF64($l9 + 2808);
$t15 = F118::run($l2, $l8, $t14);
$l11 = -$t15;
$t16 = F1127::run($l2, $l8, $l9);
$l12 = $t16;
$l9 = 0;
do {
$t17 = ($l8 < 14);
if ($t17) { break 1; }
$t18 = __loadI64($l2 + 32);
$l9 = (int)(__ltu64(((($l8 + 4294967282) & 0xFFFFFFFF)), $t18));
} while (false);
F140::run(($l4 + 32) & 0xFFFFFFFF, $l9, $l12, $l10, $l11);
__storeI64($l4 + 64, 0);
__storeI64($l4 + 56, 95);
__storeI32($l4 + 52, 0);
__storeI32($l4 + 48, 1049201);
$t19 = __loadF64($l4 + 32);
$l10 = $l10 + $t19;
$t20 = F1330::run($l2, $l8, ($l4 + 48) & 0xFFFFFFFF);
$l9 = $t20 & 1;
do {
$t21 = ($l3 > 2047);
if ($t21) { break 1; }
do {
$t22 = __ltu64($l7, $l6);
if ($t22) { break 1; }
do {
$t23 = __loadI64($l1 + 3432);
$l13 = $t23;
$t24 = __ltu64($l7, $l13);
if ($t24) { break 1; }
$t25 = __loadI6432U($l1 + 3416);
$l14 = __add64($l7, 1);
$l15 = $l13 << (1 & 63);
F78::run(($l4 + 8) & 0xFFFFFFFF, $t25, $l6, $l13, 24, (__ltu64($l15, $l14)) ? $l14 : $l15, 0, 1164100693);
$t26 = __loadI64($l4 + 8);
$l13 = $t26;
$t27 = __loadI64($l4 + 24);
__storeI64($l1 + 3432, $t27);
__storeI32($l1 + 3420, 0);
__storeI6432($l1 + 3416, $l13);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = __ltu64($l7, $l6);
if ($t28) { break 2; }
$t29 = F74::run($l5, 24, 233210267);
$l2 = $t29;
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
__storeI328($l2 + 20, 0);
__storeI32($l2 + 16, 4294967295);
$t30 = __loadI64($l1 + 3424);
$l6 = $t30;
continue 1;
}
} while (false);
$t31 = !__ltu64($l7, $l6);
if ($t31) { break 3; }
$t32 = __loadI32($l5);
$l2 = $t32;
do {
$t33 = __loadI64($l1 + 3432);
$t34 = ($t33 !== 0);
if ($t34) { break 1; }
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, $l6);
__storeI32($l4 + 76, 0);
__storeI32($l4 + 72, $l2);
F2079::run(($l4 + 72) & 0xFFFFFFFF, $l6, $l6);
$t35 = __loadI32($l4 + 72);
$l2 = $t35;
$t36 = __loadI64($l4 + 80);
$l6 = $t36;
$t37 = __loadI64($l4 + 88);
__storeI64($l1 + 3432, $t37);
__storeI64($l1 + 3424, $l6);
__storeI32($l1 + 3420, 0);
__storeI32($l1 + 3416, $l2);
} while (false);
$l2 = ($l2 + (__mul32($l3, 24))) & 0xFFFFFFFF;
__storeI328($l2 + 20, $l9);
__storeI32($l2 + 16, $l8);
__storeF64($l2 + 8, $l12);
__storeF64($l2, $l10);
} while (false);
__storeI328($l0 + 20, $l9);
__storeI32($l0 + 16, $l8);
__storeF64($l0 + 8, $l12);
__storeF64($l0, $l10);
break 3;
} while (false);
F48::run(116605133, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(116605133, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
