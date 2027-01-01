<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F301 {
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
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F65::run($l3, $l2);
$t0 = __loadI64($l3 + 16);
$l4 = $t0;
__storeI64($l3 + 40, $l4);
$t1 = __loadI64($l3 + 8);
$l5 = $t1;
__storeI64($l3 + 32, $l5);
$t2 = __loadI32($l3 + 4);
__storeI32($l3 + 28, $t2);
$t3 = __loadI32($l3);
$l2 = $t3;
__storeI32($l3 + 24, $l2);
$l6 = (__shru64($l4, 56)) & 31;
do {
do {
do {
do {
do {
$t4 = F66::run(($l3 + 24) & 0xFFFFFFFF, 1233056);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
$l5 = (($l4 < -6917529027641081856)) ? $l6 : $l5;
$t6 = !__ltu64(10, $l5);
if ($t6) { break 3; }
do {
$t7 = ($l5 === 11);
if ($t7) { break 1; }
$t8 = __loadI328S(((((($l4 < -6917529027641081856)) ? (($l3 + 24) & 0xFFFFFFFF) : $l2) + 11) & 0xFFFFFFFF));
$t9 = (__s32($t8) <= __s32(4294967231));
if ($t9) { break 5; }
} while (false);
$l6 = __add64($l5, -11);
$l7 = (((($l4 < -6917529027641081856)) ? (($l3 + 24) & 0xFFFFFFFF) : $l2) + 11) & 0xFFFFFFFF;
break 2;
} while (false);
$l8 = (int)(($l4 < -6917529027641081856));
$l6 = ($l8) ? $l6 : $l5;
$l7 = ($l8) ? (($l3 + 24) & 0xFFFFFFFF) : $l2;
} while (false);
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l10 = ($l6 & 0xFFFFFFFF);
$l8 = 0;
$t10 = __loadI64($l1 + 32);
$l11 = $t10;
$l5 = $l11;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t11 = ($l5 !== 0);
if ($t11) { break 1; }
$l5 = __add64($l11, 1);
$l2 = 4294967248;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l5, -1);
$t12 = ($l5 === 0);
if ($t12) { break 5; }
$t13 = __loadI32($l1 + 24);
$l2 = ($l2 + 48) & 0xFFFFFFFF;
$l8 = ($t13 + $l2) & 0xFFFFFFFF;
$t14 = F2299::run($l8, $l7, $l6);
$t15 = (($t14 & 1) === 0);
if ($t15) { continue 1; }
break;
}
do {
$t16 = __loadI64($l3 + 40);
$t17 = ($t16 < 1);
if ($t17) { break 1; }
F64::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$t18 = __loadI64((($l8 + 40) & 0xFFFFFFFF));
__storeI64($l9 + 16, $t18);
$t19 = __loadI64((($l8 + 32) & 0xFFFFFFFF));
__storeI64($l9 + 8, $t19);
$t20 = __loadI64((($l8 + 24) & 0xFFFFFFFF));
__storeI64($l9, $t20);
$l2 = 1;
$t21 = __loadI64($l0 + 24);
$l5 = $t21;
$t22 = ($l5 > 0);
if ($t22) { break 3; }
$t23 = ($l5 === -5764607523034234880);
if ($t23) { break 3; }
break 7;
} while (false);
do {
do {
$t24 = __loadI32($l1 + 24);
$l2 = ($t24 + $l8) & 0xFFFFFFFF;
$t25 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l12 = $t25;
$t26 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
$t27 = ((($l13) ? ((__shru64($l12, 56)) & 31) : $t26) !== $l6);
if ($t27) { break 1; }
$t28 = ($l6 === 0);
if ($t28) { break 2; }
$t29 = __loadI32($l2);
$t30 = F21::run(($l13) ? $l2 : $t29, $l7, $l10);
$t31 = ($t30 === 0);
if ($t31) { break 2; }
} while (false);
$l5 = __add64($l5, -1);
$l8 = ($l8 + 48) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t32 = ($l4 < 1);
if ($t32) { break 1; }
F64::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$t33 = __loadI64((($l2 + 40) & 0xFFFFFFFF));
__storeI64($l9 + 16, $t33);
$t34 = __loadI64((($l2 + 32) & 0xFFFFFFFF));
__storeI64($l9 + 8, $t34);
$t35 = __loadI64((($l2 + 24) & 0xFFFFFFFF));
__storeI64($l9, $t35);
$l2 = 1;
$t36 = __loadI64($l0 + 24);
$l5 = $t36;
$t37 = ($l5 > 0);
if ($t37) { break 1; }
$t38 = ($l5 !== -5764607523034234880);
if ($t38) { break 5; }
} while (false);
F73::run($l9);
break 4;
} while (false);
$l2 = 0;
$t39 = __loadI64($l3 + 40);
$t40 = ($t39 < 1);
if ($t40) { break 3; }
F64::run(($l3 + 24) & 0xFFFFFFFF);
break 3;
} while (false);
F48::run(1689009211, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1689009211, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
