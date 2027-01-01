<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2632 {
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
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l2 + 16);
$l5 = $t0;
$t1 = __loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1;
$t2 = __ltu64($l6, 2);
if ($t2) { break 1; }
$t3 = __loadI64($l3 + 16);
$l7 = $t3;
$t4 = __loadI64($l3 + 8);
$t5 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t4) !== $l6);
if ($t5) { break 1; }
do {
do {
do {
$t6 = __loadI64($l1 + 16);
$l8 = $t6;
$t7 = __loadI64($l1 + 8);
$l9 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t7;
$t8 = __ltu64($l9, $l6);
if ($t8) { break 1; }
$t9 = __loadI32($l2);
$l2 = (($l5 < -6917529027641081856)) ? $l2 : $t9;
$t10 = __loadI32($l3);
$l3 = (($l7 < -6917529027641081856)) ? $l3 : $t10;
$t11 = F21::run($l2, $l3, ($l6 & 0xFFFFFFFF));
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = __loadI32($l1);
$l10 = (($l8 < -6917529027641081856)) ? $l1 : $t13;
$t14 = F2638::run($l10, $l9, $l2, $l6, 0);
$l5 = $t14;
$t15 = ($l5 !== $l9);
if ($t15) { break 2; }
$t16 = __loadI64($l1 + 16);
$l7 = $t16;
__storeI64($l4 + 72, $l7);
$t17 = __loadI64($l1 + 8);
__storeI64($l4 + 64, $t17);
$t18 = __loadI64($l1);
__storeI64($l4 + 56, $t18);
do {
do {
$t19 = ($l7 > 0);
if ($t19) { break 1; }
$t20 = ($l7 !== -5764607523034234880);
if ($t20) { break 2; }
} while (false);
F73::run(($l4 + 56) & 0xFFFFFFFF);
$t21 = __loadI64($l4 + 72);
$l7 = $t21;
} while (false);
$t22 = __loadI64($l4 + 64);
$l9 = $t22;
$t23 = __loadI32($l4 + 60);
$l2 = $t23;
$t24 = __loadI32($l4 + 56);
$l1 = $t24;
break 3;
} while (false);
$t25 = __loadI64($l1 + 16);
$l7 = $t25;
__storeI64($l4 + 96, $l7);
$t26 = __loadI64($l1 + 8);
__storeI64($l4 + 88, $t26);
$t27 = __loadI64($l1);
__storeI64($l4 + 80, $t27);
do {
do {
$t28 = ($l7 > 0);
if ($t28) { break 1; }
$t29 = ($l7 !== -5764607523034234880);
if ($t29) { break 2; }
} while (false);
F73::run(($l4 + 80) & 0xFFFFFFFF);
$t30 = __loadI64($l4 + 96);
$l7 = $t30;
} while (false);
$t31 = __loadI64($l4 + 88);
$l9 = $t31;
$t32 = __loadI32($l4 + 84);
$l2 = $t32;
$t33 = __loadI32($l4 + 80);
$l1 = $t33;
break 2;
} while (false);
do {
$t34 = __ltu64(23, $l9);
if ($t34) { break 1; }
__storeI64($l4 + 120, 0);
__storeI64($l4 + 112, 0);
__storeI64($l4 + 104, 0);
F2636::run(($l4 + 104) & 0xFFFFFFFF, 0, $l10, $l9, 0, $l9);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = !__ltu64($l5, $l9);
if ($t35) { break 2; }
F2636::run(($l4 + 104) & 0xFFFFFFFF, $l5, $l3, $l6, 0, $l6);
$t36 = F2638::run($l10, $l9, $l2, $l6, __add64($l5, $l6));
$l5 = $t36;
continue 1;
}
} while (false);
F644::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF, $l9, 4284111841);
$t37 = __loadI64($l4 + 24);
$l7 = $t37;
$t38 = __loadI64($l4 + 16);
$l9 = $t38;
$t39 = __loadI32($l4 + 12);
$l2 = $t39;
$t40 = __loadI32($l4 + 8);
$l1 = $t40;
break 2;
} while (false);
F78::run(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 0, $l9, 1, 4284111841);
$t41 = !__ltu64($l9, 4294967296);
if ($t41) { break 3; }
$t42 = __loadI32($l4 + 32);
$l1 = $t42;
$t43 = __loadI64($l4 + 48);
$l7 = $t43;
do {
$l11 = ($l9 & 0xFFFFFFFF);
$t44 = ($l11 === 0);
if ($t44) { break 1; }
__copy($__bloodpdfEngineM, $l1, $l10, $l11);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = !__ltu64($l5, $l9);
if ($t45) { break 2; }
F2592::run($l1, $l9, $l5, $l3, $l6, 0, $l6);
$t46 = F2638::run($l10, $l9, $l2, $l6, __add64($l5, $l6));
$l5 = $t46;
continue 1;
}
} while (false);
$l2 = 0;
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l2);
__storeI64($l0 + 8, $l9);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return;
} while (false);
F49::run(2142055920);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2142055920, 105);
throw new \RuntimeException('wasm trap: unreachable');
}
}
