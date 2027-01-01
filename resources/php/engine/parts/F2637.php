<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2637 {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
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
$l8 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t4;
$t5 = !__ltu64($l8, $l6);
if ($t5) { break 1; }
do {
do {
$t6 = __loadI64($l1 + 16);
$l9 = $t6;
$t7 = __loadI64($l1 + 8);
$l10 = (int)(($l9 < -6917529027641081856));
$l9 = ($l10) ? ((__shru64($l9, 56)) & 31) : $t7;
$t8 = !__ltu64($l9, $l6);
if ($t8) { break 1; }
$t9 = __loadI64($l1 + 16);
$l7 = $t9;
__storeI64($l4 + 96, $l7);
$t10 = __loadI64($l1 + 8);
__storeI64($l4 + 88, $t10);
$t11 = __loadI64($l1);
__storeI64($l4 + 80, $t11);
do {
do {
$t12 = ($l7 > 0);
if ($t12) { break 1; }
$t13 = ($l7 !== -5764607523034234880);
if ($t13) { break 2; }
} while (false);
F73::run(($l4 + 80) & 0xFFFFFFFF);
$t14 = __loadI64($l4 + 96);
$l7 = $t14;
} while (false);
$t15 = __loadI64($l4 + 88);
$l5 = $t15;
$t16 = __loadI32($l4 + 84);
$l10 = $t16;
$t17 = __loadI32($l4 + 80);
$l3 = $t17;
break 2;
} while (false);
do {
$t18 = __loadI32($l1);
$l10 = ($l10) ? $l1 : $t18;
$t19 = __loadI32($l2);
$l2 = (($l5 < -6917529027641081856)) ? $l2 : $t19;
$t20 = F2642::run($l10, $l9, $l2, $l6, 0);
$l11 = $t20;
$t21 = ($l11 !== $l9);
if ($t21) { break 1; }
$t22 = __loadI64($l1 + 16);
$l7 = $t22;
__storeI64($l4 + 72, $l7);
$t23 = __loadI64($l1 + 8);
__storeI64($l4 + 64, $t23);
$t24 = __loadI64($l1);
__storeI64($l4 + 56, $t24);
do {
do {
$t25 = ($l7 > 0);
if ($t25) { break 1; }
$t26 = ($l7 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F73::run(($l4 + 56) & 0xFFFFFFFF);
$t27 = __loadI64($l4 + 72);
$l7 = $t27;
} while (false);
$t28 = __loadI64($l4 + 64);
$l5 = $t28;
$t29 = __loadI32($l4 + 60);
$l10 = $t29;
$t30 = __loadI32($l4 + 56);
$l3 = $t30;
break 2;
} while (false);
$t31 = __loadI32($l3);
$l1 = (($l7 < -6917529027641081856)) ? $l3 : $t31;
do {
$t32 = __ltu64(23, $l9);
if ($t32) { break 1; }
__storeI64($l4 + 120, 0);
__storeI64($l4 + 112, 0);
__storeI64($l4 + 104, 0);
F2640::run(($l4 + 104) & 0xFFFFFFFF, 0, $l10, $l9, 0, $l11);
$l7 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F2640::run(($l4 + 104) & 0xFFFFFFFF, $l11, $l1, $l8, 0, $l8);
$l5 = __add64($l7, $l6);
$l11 = __add64($l11, $l8);
$t33 = F2642::run($l10, $l9, $l2, $l6, $l5);
$l7 = $t33;
$l12 = __sub64($l7, $l5);
F2640::run(($l4 + 104) & 0xFFFFFFFF, $l11, $l10, $l9, $l5, $l12);
$l11 = __add64($l12, $l11);
$t34 = ($l7 !== $l9);
if ($t34) { continue 1; }
break;
}
$t35 = !__ltu64($l11, 25);
if ($t35) { break 4; }
F645::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF, $l11, 2485271981);
$t36 = __loadI64($l4 + 24);
$l7 = $t36;
$t37 = __loadI64($l4 + 16);
$l5 = $t37;
$t38 = __loadI32($l4 + 12);
$l10 = $t38;
$t39 = __loadI32($l4 + 8);
$l3 = $t39;
break 2;
} while (false);
F78::run(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 0, $l9, 1, 2485271981);
$t40 = __loadI64($l4 + 48);
$l7 = $t40;
$t41 = __loadI64($l4 + 32);
$l13 = $t41;
$l3 = ($l13 & 0xFFFFFFFF);
F2596::run($l3, $l9, 0, $l10, $l9, 0, $l11);
do {
$l14 = (int)(($l8 === 0));
$t42 = $l14;
if ($t42) { break 1; }
F2596::run($l3, $l9, $l11, $l1, $l8, 0, $l8);
} while (false);
$l5 = __add64($l11, $l8);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __add64($l11, $l6);
do {
$t43 = F2642::run($l10, $l9, $l2, $l6, $l12);
$l11 = $t43;
$t44 = ($l12 === $l11);
if ($t44) { break 1; }
$l15 = __sub64($l11, $l12);
F2596::run($l3, $l9, $l5, $l10, $l9, $l12, $l15);
$l5 = __add64($l15, $l5);
} while (false);
do {
$t45 = ($l11 === $l9);
if ($t45) { break 1; }
$t46 = $l14;
if ($t46) { continue 2; }
F2596::run($l3, $l9, $l5, $l1, $l8, 0, $l8);
$l5 = __add64($l5, $l8);
continue 2;
} while (false);
break;
}
$t47 = __ltu64($l9, $l5);
if ($t47) { break 4; }
do {
$t48 = ($l5 !== 0);
if ($t48) { break 1; }
F85::run($l13 & 4294967295);
$l3 = 0;
$l7 = 0;
} while (false);
$l10 = 0;
} while (false);
__storeI32($l0, $l3);
__storeI32($l0 + 4, $l10);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return;
} while (false);
F49::run(1242635990);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1242635990, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1242635990, 224);
throw new \RuntimeException('wasm trap: unreachable');
}
}
