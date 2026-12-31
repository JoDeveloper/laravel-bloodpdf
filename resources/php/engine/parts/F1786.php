<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1786 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = ($l4 > 127);
if ($t0) { break 1; }
$l6 = ($l5 + 40) & 0xFFFFFFFF;
$l7 = ($l4 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l2 === 0);
if ($t1) { break 2; }
$t2 = __loadI64($l0 + 264);
$t3 = __loadI32((($l1 + 84) & 0xFFFFFFFF));
$l4 = $t3;
$t4 = !__ltu64($l4, $t2);
if ($t4) { break 3; }
do {
$t5 = __loadI32($l0 + 256);
$l4 = ($t5 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t6 = __loadI64((($l4 + 1192) & 0xFFFFFFFF));
$l8 = $t6;
$t7 = __loadI64((($l4 + 1184) & 0xFFFFFFFF));
$t8 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t7) === 0);
if ($t8) { break 1; }
$t9 = __loadI328U((($l1 + 102) & 0xFFFFFFFF));
$t10 = ($t9 === 3);
if ($t10) { break 1; }
$l4 = ($l4 + 1176) & 0xFFFFFFFF;
$t11 = __loadI64($l4 + 16);
$l8 = $t11;
__storeI64($l5 + 32, $l8);
$t12 = __loadI64($l4 + 8);
__storeI64($l5 + 24, $t12);
$t13 = __loadI64($l4);
__storeI64($l5 + 16, $t13);
do {
do {
$t14 = ($l8 > 0);
if ($t14) { break 1; }
$t15 = ($l8 !== -5764607523034234880);
if ($t15) { break 2; }
} while (false);
F179::run(($l5 + 16) & 0xFFFFFFFF);
} while (false);
$t16 = __loadI64($l1 + 24);
__storeI64($l6 + 24, $t16);
$t17 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t17);
$t18 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t18);
$t19 = __loadI64($l1);
__storeI64($l6, $t19);
$t20 = __loadI32((($l1 + 92) & 0xFFFFFFFF));
__storeI32($l5 + 72, $t20);
$t21 = __loadI32($l3);
$l4 = $t21;
do {
$t22 = __loadI64($l3 + 8);
$l8 = $t22;
$t23 = __loadI64($l3 + 16);
$l9 = $t23;
$t24 = __ltu64($l8, $l9);
if ($t24) { break 1; }
F180::run($l5, $l4, $l8, $l9, 64, 1448219727);
$t25 = __loadI32($l5);
$l4 = $t25;
$t26 = __loadI64($l5 + 8);
$l9 = $t26;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l9);
__storeI32($l3, $l4);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + (((($l8 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, 64);
__storeI64($l3 + 8, __add64($l8, 1));
} while (false);
$t27 = __loadI32((($l1 + 32) & 0xFFFFFFFF));
$t28 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l8 = $t28;
F1786::run($l0, (($l8 === 0)) ? 437376 : $t27, $l8, $l3, $l7);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
return;
} while (false);
F41::run(724109863, 17);
throw new \RuntimeException('wasm trap: unreachable');
}
}
