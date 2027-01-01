<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F972 {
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
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F65::run(($l3 + 72) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l3 + 88);
$l4 = $t0;
__storeI64($l3 + 136, $l4);
$t1 = __loadI64($l3 + 80);
$l5 = $t1;
__storeI64($l3 + 128, $l5);
$t2 = __loadI32($l3 + 76);
__storeI32($l3 + 124, $t2);
$t3 = __loadI32($l3 + 72);
$l1 = $t3;
__storeI32($l3 + 120, $l1);
F831::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF);
$t4 = __loadI64($l3 + 64);
$l6 = $t4;
__storeI64($l3 + 112, $l6);
$t5 = __loadI64($l3 + 56);
__storeI64($l3 + 104, $t5);
$t6 = __loadI64($l3 + 48);
__storeI64($l3 + 96, $t6);
F1003::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 96) & 0xFFFFFFFF, $l2);
do {
do {
do {
do {
$t7 = __loadI64($l3 + 32);
$t8 = ($t7 !== 0);
if ($t8) { break 1; }
$t9 = __loadI64($l3 + 40);
$l7 = $t9;
do {
$t10 = ($l6 < 1);
if ($t10) { break 1; }
F64::run(($l3 + 96) & 0xFFFFFFFF);
} while (false);
$t11 = __loadI64($l2 + 16);
$l6 = $t11;
$t12 = __loadI64($l2 + 8);
$l8 = __add64($l7, ((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t12));
$t13 = !__ltu64($l8, $l7);
if ($t13) { break 2; }
F45::run(787935644, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t14 = ($l6 < 1);
if ($t14) { break 1; }
F64::run(($l3 + 96) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t15 = ($l4 < 1);
if ($t15) { break 3; }
break 2;
} while (false);
$l2 = (int)(($l4 < -6917529027641081856));
$l6 = ($l2) ? ((__shru64($l4, 56)) & 31) : $l5;
$l2 = ((($l2) ? (($l3 + 120) & 0xFFFFFFFF) : $l1) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = $l8;
$l1 = 1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = !__ltu64($l7, $l6);
if ($t16) { break 2; }
$t17 = (__s32($l1) < __s32(1));
if ($t17) { break 2; }
do {
do {
do {
$t18 = __loadI328U($l2);
$t19 = ($t18 + 4294967256) & 0xFFFFFFFF;
if ($t19 === 0) { break 1; } elseif ($t19 === 1) { break 2; } else { break 3; }
} while (false);
$l9 = ($l1 + 1) & 0xFFFFFFFF;
$t20 = (__s32($l9) < __s32($l1));
if ($t20) { break 6; }
$l1 = $l9;
break 2;
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t21 = ($l1 === 0);
if ($t21) { break 4; }
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$t22 = ($l1 === 0);
if ($t22) { break 1; }
$l2 = 0;
$t23 = ($l4 >= 1);
if ($t23) { break 3; }
break 4;
} while (false);
F67::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l8, $l7);
$t24 = __loadI32($l3 + 8);
$l2 = $t24;
$t25 = __loadI32($l3 + 12);
$l1 = $t25;
$t26 = __loadI64($l3 + 16);
$l7 = $t26;
$t27 = __loadI64($l3 + 24);
__storeI64($l0 + 24, $t27);
__storeI64($l0 + 16, $l7);
__storeI32($l0 + 12, $l1);
__storeI32($l0 + 8, $l2);
$l2 = 1;
$t28 = ($l4 >= 1);
if ($t28) { break 2; }
break 3;
} while (false);
F45::run(787935644, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l3 + 120) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
}
}
