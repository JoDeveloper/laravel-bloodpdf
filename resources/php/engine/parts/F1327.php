<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1327 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = __loadI32($l0 + 3652);
$l6 = $t0;
$t1 = __loadI32($l0 + 3472);
$l7 = ($l6 + $t1) & 0xFFFFFFFF;
$t2 = ($l7 < $l6);
if ($t2) { break 1; }
$l6 = ($l5 + 272) & 0xFFFFFFFF;
$t3 = __loadI64($l4 + 16);
$l8 = $t3;
__storeI64($l5 + 264, $l8);
$t4 = __loadI64($l4 + 8);
__storeI64($l5 + 256, $t4);
$t5 = __loadI64($l4);
__storeI64($l5 + 248, $t5);
do {
do {
$t6 = ($l8 > 0);
if ($t6) { break 1; }
$t7 = ($l8 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F73::run(($l5 + 248) & 0xFFFFFFFF);
} while (false);
$t8 = __loadI64($l0 + 3288);
__storeI64($l6 + 16, $t8);
$t9 = __loadI64($l0 + 3280);
__storeI64($l6 + 8, $t9);
$t10 = __loadI64($l0 + 3272);
__storeI64($l6, $t10);
F931::run($l6);
__storeI328($l0 + 3670, 0);
__storeI328($l0 + 3665, 0);
__storeI32($l5 + 304, $l3);
__storeI32($l5 + 300, $l2);
__storeI32($l5 + 296, $l7);
$t11 = __loadI64($l0 + 3596);
__storeI64($l5 + 308, $t11);
F529::run(($l5 + 144) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
do {
do {
do {
$t12 = __loadI328U($l0 + 3670);
$t13 = $t12;
if ($t13) { break 1; }
$t14 = __loadI328U($l0 + 3665);
$t15 = (($t14 & 1) === 0);
if ($t15) { break 2; }
} while (false);
$t16 = F74::run(($l0 + 3488) & 0xFFFFFFFF, 72, 3394356999);
__copy($__bloodpdfEngineM, $t16, ($l5 + 248) & 0xFFFFFFFF, 72);
break 2;
} while (false);
F1610::run(($l5 + 248) & 0xFFFFFFFF);
} while (false);
$t17 = __loadI64($l0 + 264);
$t18 = !__ltu64($l3, $t17);
if ($t18) { break 2; }
$l4 = ($l5 + 112) & 0xFFFFFFFF;
$t19 = __loadI32($l0 + 256);
$l3 = ($t19 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t20 = __loadI64((($l3 + 2592) & 0xFFFFFFFF));
__storeI64($l4 + 16, $t20);
$t21 = __loadI64((($l3 + 2576) & 0xFFFFFFFF));
__storeI64($l4, $t21);
$t22 = __loadI64((($l3 + 2584) & 0xFFFFFFFF));
__storeI64($l4 + 8, $t22);
do {
do {
$t23 = __loadI64($l5 + 128);
$l8 = $t23;
$t24 = ($l8 > 0);
if ($t24) { break 1; }
$t25 = ($l8 !== -5764607523034234880);
if ($t25) { break 2; }
} while (false);
F73::run($l4);
} while (false);
__storeI32($l5 + 136, $l7);
__copy($__bloodpdfEngineM, ($l5 + 8) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF, 104);
$t26 = F74::run(($l0 + 3464) & 0xFFFFFFFF, 136, 3394356999);
__copy($__bloodpdfEngineM, $t26, ($l5 + 8) & 0xFFFFFFFF, 136);
$__bloodpdfEngineG0 = ($l5 + 320) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F45::run(1697178499, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1697178499, 57);
throw new \RuntimeException('wasm trap: unreachable');
}
}
