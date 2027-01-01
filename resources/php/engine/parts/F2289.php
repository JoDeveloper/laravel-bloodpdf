<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2289 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t0 = __loadI64($l4 + 16);
$l8 = $t0;
$t1 = __loadI64($l4 + 8);
$t2 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t1) !== 0);
if ($t2) { break 1; }
$t3 = __loadI32($l3);
$l1 = $t3;
$l4 = ($l1 + 1) & 0xFFFFFFFF;
$t4 = ($l4 === 0);
if ($t4) { break 2; }
__storeI32($l3, $l4);
do {
do {
$t5 = __loadI64($l5 + 16);
$l8 = $t5;
$t6 = __loadI64($l5 + 8);
$t7 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t6) !== 0);
if ($t7) { break 1; }
__storeI64($l6 + 136, 0);
__storeI64($l6 + 128, 7);
__storeI32($l6 + 124, 0);
__storeI32($l6 + 120, 1060259);
$l4 = ($l6 + 120) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l6 + 100, 0);
__storeI32($l6 + 96, 1097345);
__storeI64($l6 + 108, 0);
__storeI32($l6 + 116, 0);
F193::run($l5, ($l6 + 96) & 0xFFFFFFFF);
F188::run(($l6 + 96) & 0xFFFFFFFF, 1060258, 8, 527275745);
$l4 = ($l6 + 96) & 0xFFFFFFFF;
} while (false);
F814::run($l1, $l4);
$t8 = __loadI64($l4 + 16);
$l8 = $t8;
__storeI64($l6 + 88, $l8);
$t9 = __loadI64($l4 + 8);
$l9 = $t9;
__storeI64($l6 + 80, $l9);
$t10 = __loadI64($l4);
$l10 = $t10;
__storeI64($l6 + 72, $l10);
__storeI64($l6 + 64, $l8);
__storeI64($l6 + 48, $l10);
__storeI64($l6 + 56, $l9);
do {
do {
$t11 = ($l8 > 0);
if ($t11) { break 1; }
$t12 = ($l8 !== -5764607523034234880);
if ($t12) { break 2; }
} while (false);
F73::run(($l6 + 48) & 0xFFFFFFFF);
} while (false);
$t13 = F74::run($l2, 24, 527275745);
$l4 = $t13;
__storeI32($l0, $l1);
$t14 = __loadI64($l6 + 64);
__storeI64($l4 + 16, $t14);
$t15 = __loadI64($l6 + 56);
__storeI64($l4 + 8, $t15);
$t16 = __loadI64($l6 + 48);
__storeI64($l4, $t16);
$t17 = __loadI64($l6 + 72);
__storeI64($l7, $t17);
$t18 = __loadI64($l6 + 80);
__storeI64($l7 + 8, $t18);
$t19 = __loadI64($l6 + 88);
__storeI64($l7 + 16, $t19);
break 5;
} while (false);
$t20 = F381::run($l1, $l4);
$l8 = $t20;
$t21 = (($l8 & 255) === 1);
if ($t21) { break 3; }
$t22 = __loadI32($l3);
$l5 = $t22;
$l11 = ($l5 + 1) & 0xFFFFFFFF;
$t23 = ($l11 === 0);
if ($t23) { break 2; }
__storeI32($l3, $l11);
$t24 = __loadI64($l4);
__storeI64($l6 + 24, $t24);
$t25 = __loadI64($l4 + 8);
__storeI64($l6 + 32, $t25);
$t26 = __loadI64($l4 + 16);
$l8 = $t26;
__storeI64($l6 + 40, $l8);
do {
do {
$t27 = ($l8 > 0);
if ($t27) { break 1; }
$t28 = ($l8 !== -5764607523034234880);
if ($t28) { break 2; }
} while (false);
F73::run(($l6 + 24) & 0xFFFFFFFF);
$t29 = __loadI64($l6 + 40);
$l8 = $t29;
} while (false);
$t30 = __loadI32($l6 + 24);
$t31 = __loadI32($l6 + 28);
$t32 = __loadI64($l6 + 32);
F384::run($l1, $t30, $t31, $t32, $l8, $l5);
$t33 = __loadI64($l4 + 16);
$l8 = $t33;
__storeI64($l6 + 16, $l8);
$t34 = __loadI64($l4 + 8);
__storeI64($l6 + 8, $t34);
$t35 = __loadI64($l4);
__storeI64($l6, $t35);
do {
do {
$t36 = ($l8 > 0);
if ($t36) { break 1; }
$t37 = ($l8 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F73::run($l6);
} while (false);
$t38 = F74::run($l2, 24, 527275745);
$l3 = $t38;
$t39 = __loadI64($l4 + 16);
__storeI64($l7 + 16, $t39);
$t40 = __loadI64($l6 + 16);
__storeI64($l3 + 16, $t40);
$t41 = __loadI64($l6 + 8);
__storeI64($l3 + 8, $t41);
$t42 = __loadI64($l6);
__storeI64($l3, $t42);
$t43 = __loadI64($l4);
__storeI64($l7, $t43);
$t44 = __loadI64($l4 + 8);
__storeI64($l7 + 8, $t44);
do {
do {
$t45 = __loadI64($l0 + 24);
$l8 = $t45;
$t46 = ($l8 > 0);
if ($t46) { break 1; }
$t47 = ($l8 !== -5764607523034234880);
if ($t47) { break 2; }
} while (false);
F73::run($l7);
} while (false);
__storeI32($l0, $l5);
break 4;
} while (false);
F45::run(263637872, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(263637872, 62);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
$t48 = __loadI64($l4 + 16);
__storeI64($l7 + 16, $t48);
$t49 = __loadI64($l4 + 8);
__storeI64($l7 + 8, $t49);
$t50 = __loadI64($l4);
__storeI64($l7, $t50);
do {
do {
$t51 = __loadI64($l0 + 24);
$l8 = $t51;
$t52 = ($l8 > 0);
if ($t52) { break 1; }
$t53 = ($l8 !== -5764607523034234880);
if ($t53) { break 2; }
} while (false);
F73::run($l7);
} while (false);
__storeI32($l0, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 144) & 0xFFFFFFFF;
}
}
