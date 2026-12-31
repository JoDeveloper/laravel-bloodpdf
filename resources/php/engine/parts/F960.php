<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F960 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, 0, 48);
do {
do {
$t0 = __loadI64($l0 + 2016);
$t1 = __loadI32($l2 + 88);
$l4 = $t1;
$t2 = !__ltu64($l4, $t0);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 2008);
__copy($__bloodpdfEngineM, ($l3 + 56) & 0xFFFFFFFF, ($t3 + (__mul32($l4, 96))) & 0xFFFFFFFF, 96);
$t4 = __loadI32($l2 + 84);
$t5 = __loadF64($l2 + 16);
$t6 = __loadF64($l2 + 24);
F986::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $t4, $t5, $t6, ($l3 + 56) & 0xFFFFFFFF);
$t7 = __loadI64($l3 + 48);
$l5 = $t7;
$t8 = __loadI32($l3 + 32);
$l6 = $t8;
$t9 = __loadI64($l3 + 24);
$l7 = $t9;
$t10 = __loadI32($l3 + 8);
$l1 = $t10;
do {
do {
$t11 = __loadI64($l3 + 16);
$l8 = $t11;
$t12 = ($l8 === 0);
if ($t12) { break 1; }
$t13 = __loadI32($l3 + 12);
$l9 = $t13;
$l4 = ($l0 + 2808) & 0xFFFFFFFF;
$t14 = F254::run($l2, $l4);
$l10 = $t14;
$t15 = __loadI64($l0 + 2816);
$l11 = $t15;
$t16 = !__ltu64($l10, $l11);
if ($t16) { break 4; }
$t17 = __loadI32($l0 + 2808);
$l2 = $t17;
do {
$t18 = __loadI64($l0 + 2824);
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
__storeI64($l3 + 152, 0);
__storeI64($l3 + 168, 0);
__storeI64($l3 + 160, $l11);
__storeI32($l3 + 152, $l2);
F255::run(($l3 + 152) & 0xFFFFFFFF, $l11, $l11, 268249465);
$t20 = __loadI32($l3 + 152);
$l2 = $t20;
__storeI32($l4, $l2);
$t21 = __loadI64($l3 + 160);
__storeI64($l4 + 8, $t21);
$t22 = __loadI64($l3 + 168);
__storeI64($l4 + 16, $t22);
} while (false);
$l4 = ($l3 + 36) & 0xFFFFFFFF;
$l12 = __mul32((($l10 & 0xFFFFFFFF)), 672);
$l0 = ($l2 + $l12) & 0xFFFFFFFF;
$t23 = __loadI32($l0 + 192);
$t24 = __loadI64($l0 + 200);
$t25 = __loadI64($l0 + 208);
F852::run($t23, $t24, $t25);
__storeI64($l0 + 208, $l7);
__storeI64($l0 + 200, $l8);
__storeI32($l0 + 196, $l9);
__storeI32($l0 + 192, $l1);
do {
$l0 = ($l2 + $l12) & 0xFFFFFFFF;
$t26 = __loadI64($l0 + 232);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$t28 = __loadI6432U($l0 + 216);
F70::run($t28);
} while (false);
__storeI32($l0 + 216, $l6);
__storeI64($l0 + 232, $l5);
$t29 = __loadI64($l4);
__storeI64($l0 + 220, $t29);
$t30 = __loadI32($l4 + 8);
__storeI32($l0 + 228, $t30);
break 2;
} while (false);
do {
$t31 = ($l5 === 0);
if ($t31) { break 1; }
F70::run($l6);
} while (false);
F852::run($l1, 0, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
return;
} while (false);
F41::run(134124732, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(134124732, 31);
throw new \RuntimeException('wasm trap: unreachable');
}
}
