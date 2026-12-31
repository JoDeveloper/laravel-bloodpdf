<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F827 {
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
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F59::run(($l3 + 8) & 0xFFFFFFFF, $l2);
__storeI64($l3 + 48, 0);
__storeI64($l3 + 40, 11);
__storeI32($l3 + 36, 0);
__storeI32($l3 + 32, 301450);
$t0 = __loadI64($l3 + 24);
$l4 = $t0;
__storeI64($l3 + 72, $l4);
$t1 = __loadI64($l3 + 16);
$l5 = $t1;
__storeI64($l3 + 64, $l5);
$t2 = __loadI32($l3 + 12);
__storeI32($l3 + 60, $t2);
$t3 = __loadI32($l3 + 8);
$l2 = $t3;
__storeI32($l3 + 56, $l2);
$l6 = (__shru64($l4, 56)) & 31;
do {
do {
do {
do {
do {
do {
$t4 = F165::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$t5 = $t4 & 1;
if ($t5) { break 1; }
$l7 = (int)(($l4 < -6917529027641081856));
$l8 = ($l7) ? (($l3 + 56) & 0xFFFFFFFF) : $l2;
$l6 = ($l7) ? $l6 : $l5;
$t6 = ($l6 === 0);
if ($t6) { break 2; }
$t7 = __loadI328S($l8);
$t8 = (__s32($t7) > __s32(4294967231));
if ($t8) { break 3; }
F46::run(1689009211, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = (($l4 < -6917529027641081856)) ? $l6 : $l5;
$t9 = !__ltu64(10, $l5);
if ($t9) { break 3; }
do {
$t10 = ($l5 === 11);
if ($t10) { break 1; }
$t11 = __loadI328S(((((($l4 < -6917529027641081856)) ? (($l3 + 56) & 0xFFFFFFFF) : $l2) + 11) & 0xFFFFFFFF));
$t12 = (__s32($t11) <= __s32(4294967231));
if ($t12) { break 5; }
} while (false);
$l6 = __add64($l5, -11);
$l8 = (((($l4 < -6917529027641081856)) ? (($l3 + 56) & 0xFFFFFFFF) : $l2) + 11) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = 0;
} while (false);
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l10 = ($l6 & 0xFFFFFFFF);
$l7 = 0;
$t13 = __loadI64($l1 + 32);
$l11 = $t13;
$l5 = $l11;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t14 = ($l5 !== 0);
if ($t14) { break 1; }
$l5 = __add64($l11, 1);
$l2 = 4294967248;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l5, -1);
$t15 = ($l5 === 0);
if ($t15) { break 5; }
$t16 = __loadI32($l1 + 24);
$l2 = ($l2 + 48) & 0xFFFFFFFF;
$l7 = ($t16 + $l2) & 0xFFFFFFFF;
$t17 = F1846::run($l7, $l8, $l6);
$t18 = (($t17 & 1) === 0);
if ($t18) { continue 1; }
break;
}
do {
$t19 = __loadI64($l3 + 72);
$t20 = ($t19 < 1);
if ($t20) { break 1; }
F61::run(($l3 + 56) & 0xFFFFFFFF);
} while (false);
$t21 = __loadI64($l7 + 40);
__storeI64($l9 + 16, $t21);
$t22 = __loadI64($l7 + 32);
__storeI64($l9 + 8, $t22);
$t23 = __loadI64($l7 + 24);
__storeI64($l9, $t23);
$l2 = 1;
$t24 = __loadI64($l0 + 24);
$l5 = $t24;
$t25 = ($l5 > 0);
if ($t25) { break 3; }
$t26 = ($l5 === -5764607523034234880);
if ($t26) { break 3; }
break 7;
} while (false);
do {
do {
$t27 = __loadI32($l1 + 24);
$l2 = ($t27 + $l7) & 0xFFFFFFFF;
$t28 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l12 = $t28;
$t29 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
$t30 = ((($l13) ? ((__shru64($l12, 56)) & 31) : $t29) !== $l6);
if ($t30) { break 1; }
$t31 = ($l6 === 0);
if ($t31) { break 2; }
$t32 = __loadI32($l2);
$t33 = F20::run(($l13) ? $l2 : $t32, $l8, $l10);
$t34 = ($t33 === 0);
if ($t34) { break 2; }
} while (false);
$l5 = __add64($l5, -1);
$l7 = ($l7 + 48) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t35 = ($l4 < 1);
if ($t35) { break 1; }
F61::run(($l3 + 56) & 0xFFFFFFFF);
} while (false);
$t36 = __loadI64($l2 + 40);
__storeI64($l9 + 16, $t36);
$t37 = __loadI64($l2 + 32);
__storeI64($l9 + 8, $t37);
$t38 = __loadI64($l2 + 24);
__storeI64($l9, $t38);
$l2 = 1;
$t39 = __loadI64($l0 + 24);
$l5 = $t39;
$t40 = ($l5 > 0);
if ($t40) { break 1; }
$t41 = ($l5 !== -5764607523034234880);
if ($t41) { break 5; }
} while (false);
F179::run($l9);
break 4;
} while (false);
$l2 = 0;
$t42 = __loadI64($l3 + 72);
$t43 = ($t42 < 1);
if ($t43) { break 3; }
F61::run(($l3 + 56) & 0xFFFFFFFF);
break 3;
} while (false);
F41::run(1689009211, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1689009211, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
