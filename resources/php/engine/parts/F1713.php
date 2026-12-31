<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1713 {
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
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F59::run(($l3 + 40) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l3 + 56);
$l4 = $t0;
__storeI64($l3 + 152, $l4);
$t1 = __loadI64($l3 + 48);
$l5 = $t1;
__storeI64($l3 + 144, $l5);
$t2 = __loadI64($l3 + 40);
__storeI64($l3 + 136, $t2);
F60::run(($l3 + 16) & 0xFFFFFFFF, ($l3 + 136) & 0xFFFFFFFF);
$t3 = __loadI64($l3 + 32);
$l6 = $t3;
__storeI64($l3 + 80, $l6);
$t4 = __loadI64($l3 + 24);
$l7 = $t4;
__storeI64($l3 + 72, $l7);
$t5 = __loadI32($l3 + 20);
__storeI32($l3 + 68, $t5);
$t6 = __loadI32($l3 + 16);
$l8 = $t6;
__storeI32($l3 + 64, $l8);
$l1 = 0;
do {
$l9 = (int)(($l6 < -6917529027641081856));
$t7 = ((($l9) ? ((__shru64($l6, 56)) & 31) : $l7) !== 4);
if ($t7) { break 1; }
$t8 = __loadI32((($l9) ? (($l3 + 64) & 0xFFFFFFFF) : $l8));
$l1 = (int)(($t8 === 1701736302));
} while (false);
do {
$t9 = ($l6 < 1);
if ($t9) { break 1; }
F61::run(($l3 + 64) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t10 = $l1;
if ($t10) { break 1; }
$t11 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) !== 0);
if ($t11) { break 2; }
} while (false);
do {
$t12 = ($l4 < 1);
if ($t12) { break 1; }
F61::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F64::run(($l3 + 112) & 0xFFFFFFFF, ($l3 + 136) & 0xFFFFFFFF);
do {
$t13 = ($l4 < 1);
if ($t13) { break 1; }
F61::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
$t14 = __loadI32($l3 + 112);
$l11 = $t14;
$t15 = __loadI64($l3 + 120);
$l5 = $t15;
$l1 = 24;
$l6 = 0;
$l4 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t16 = !__ltu64($l6, $l5);
if ($t16) { break 1; }
$l8 = ($l11 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t17 = __loadI64($l8 + 16);
$l7 = $t17;
__storeI64($l3 + 104, $l7);
$t18 = __loadI64($l8 + 8);
__storeI64($l3 + 96, $t18);
$t19 = __loadI64($l8);
__storeI64($l3 + 88, $t19);
do {
do {
$t20 = ($l7 > 0);
if ($t20) { break 1; }
$t21 = ($l7 !== -5764607523034234880);
if ($t21) { break 2; }
} while (false);
F179::run(($l3 + 88) & 0xFFFFFFFF);
} while (false);
$l7 = __add64($l6, 1);
$t22 = __ltu64($l7, $l5);
if ($t22) { break 2; }
$l8 = $l2;
$l6 = $l7;
break 3;
} while (false);
$t23 = __loadI64($l3 + 128);
F69::run($l11, $l5, $t23);
__storeI64($l0 + 16, $l12);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
break 4;
} while (false);
$t24 = F1085::run(($l11 + (__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l13 = $t24;
$l8 = (int)((($l13 & 255) === 1));
$l6 = ($l8) ? (__add64($l6, 2)) : $l7;
$l8 = ($l8) ? (((__shru64($l13, 32)) & 0xFFFFFFFF)) : $l2;
} while (false);
do {
do {
$t25 = __ltu64($l4, $l12);
if ($t25) { break 1; }
$t26 = ($l4 === -1);
if ($t26) { break 2; }
F180::run($l3, $l10, $l4, $l12, 32, 1834559415);
$t27 = __loadI32($l3);
$l10 = $t27;
$t28 = __loadI64($l3 + 8);
$l12 = $t28;
} while (false);
$l9 = ($l10 + $l1) & 0xFFFFFFFF;
__storeI32($l9, $l8);
$l8 = ($l9 + 4294967272) & 0xFFFFFFFF;
$t29 = __loadI64($l3 + 104);
__storeI64($l8 + 16, $t29);
$t30 = __loadI64($l3 + 96);
__storeI64($l8 + 8, $t30);
$t31 = __loadI64($l3 + 88);
__storeI64($l8, $t31);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 2;
} while (false);
break;
}
F44::run(917279707, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 160) & 0xFFFFFFFF;
}
}
