<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2633 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = (($l2 & 255) === ($l3 & 255));
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 16);
$l5 = $t1;
$t2 = __loadI64($l1 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t2;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$t4 = __loadI32($l1);
$l7 = (($l5 < -6917529027641081856)) ? $l1 : $t4;
$t5 = F2587::run($l7, $l6, 0, $l6, $l2);
$t6 = ($t5 !== $l6);
if ($t6) { break 2; }
$t7 = __loadI64($l1 + 16);
$l5 = $t7;
__storeI64($l4 + 88, $l5);
$t8 = __loadI64($l1 + 8);
__storeI64($l4 + 80, $t8);
$t9 = __loadI64($l1);
__storeI64($l4 + 72, $t9);
do {
do {
$t10 = ($l5 > 0);
if ($t10) { break 1; }
$t11 = ($l5 !== -5764607523034234880);
if ($t11) { break 2; }
} while (false);
F73::run(($l4 + 72) & 0xFFFFFFFF);
$t12 = __loadI64($l4 + 88);
$l5 = $t12;
} while (false);
$t13 = __loadI64($l4 + 80);
$l8 = $t13;
$t14 = __loadI32($l4 + 76);
$l2 = $t14;
$t15 = __loadI32($l4 + 72);
$l1 = $t15;
break 3;
} while (false);
$t16 = __loadI64($l1 + 16);
$l5 = $t16;
__storeI64($l4 + 112, $l5);
$t17 = __loadI64($l1 + 8);
__storeI64($l4 + 104, $t17);
$t18 = __loadI64($l1);
__storeI64($l4 + 96, $t18);
do {
do {
$t19 = ($l5 > 0);
if ($t19) { break 1; }
$t20 = ($l5 !== -5764607523034234880);
if ($t20) { break 2; }
} while (false);
F73::run(($l4 + 96) & 0xFFFFFFFF);
$t21 = __loadI64($l4 + 112);
$l5 = $t21;
} while (false);
$t22 = __loadI64($l4 + 104);
$l8 = $t22;
$t23 = __loadI32($l4 + 100);
$l2 = $t23;
$t24 = __loadI32($l4 + 96);
$l1 = $t24;
break 2;
} while (false);
__storeI64($l4 + 160, $l6);
__storeI32($l4 + 152, $l7);
__storeI64($l4 + 144, $l6);
__storeI328($l4 + 143, $l2);
__storeI328($l4 + 142, $l3);
__storeI32($l4 + 136, ($l4 + 142) & 0xFFFFFFFF);
__storeI32($l4 + 132, ($l4 + 143) & 0xFFFFFFFF);
__storeI32($l4 + 128, ($l4 + 144) & 0xFFFFFFFF);
__storeI32($l4 + 124, ($l4 + 152) & 0xFFFFFFFF);
do {
do {
do {
$t25 = __ltu64(23, $l6);
if ($t25) { break 1; }
__storeI64($l4 + 184, 0);
__storeI64($l4 + 176, 0);
__storeI64($l4 + 168, 0);
$t26 = F2639::run(($l4 + 168) & 0xFFFFFFFF, $l6, ($l4 + 124) & 0xFFFFFFFF);
$l5 = $t26;
$t27 = __ltu64($l6, $l5);
if ($t27) { break 2; }
F645::run($l4, ($l4 + 168) & 0xFFFFFFFF, $l5, 2095534377);
$t28 = __loadI64($l4 + 16);
$l5 = $t28;
$t29 = __loadI64($l4 + 8);
$l8 = $t29;
$t30 = __loadI32($l4 + 4);
$l2 = $t30;
$t31 = __loadI32($l4);
$l1 = $t31;
break 4;
} while (false);
F78::run(($l4 + 48) & 0xFFFFFFFF, 0, 0, 0, 0, $l6, 1, 2095534377);
$t32 = __loadI64($l4 + 64);
$l5 = $t32;
$t33 = __loadI64($l4 + 48);
$l9 = $t33;
$l1 = ($l9 & 0xFFFFFFFF);
$t34 = F2639::run($l1, $l6, ($l4 + 124) & 0xFFFFFFFF);
$l8 = $t34;
$t35 = __ltu64($l6, $l8);
if ($t35) { break 2; }
do {
$t36 = ($l8 !== 0);
if ($t36) { break 1; }
F85::run($l9 & 4294967295);
$l8 = 0;
$l2 = 0;
$l1 = 1097345;
$l5 = 0;
break 4;
} while (false);
do {
$t37 = __ltu64(23, $l8);
if ($t37) { break 1; }
F645::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l8, 2095534377);
$t38 = __loadI64($l4 + 40);
$l5 = $t38;
$t39 = __loadI64($l4 + 32);
$l8 = $t39;
$t40 = __loadI32($l4 + 28);
$l2 = $t40;
$t41 = __loadI32($l4 + 24);
$l1 = $t41;
F85::run($l9 & 4294967295);
break 4;
} while (false);
$l2 = 0;
break 3;
} while (false);
F51::run(1047767188, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l9 & 4294967295);
F51::run(1047767188, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l2);
__storeI64($l0 + 8, $l8);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
}
}
