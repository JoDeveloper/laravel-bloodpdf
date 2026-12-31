<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1218 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l1 + 3104);
$l5 = $t0;
$l6 = $l3;
$t1 = !__ltu64($l6, $l5);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 3096);
$l7 = ($t2 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t3 = __loadI32($l7 + 16);
$t4 = ($t3 === 4294967295);
if ($t4) { break 1; }
$t5 = __loadI64($l7 + 16);
__storeI64($l0 + 16, $t5);
$t6 = __loadI64($l7 + 8);
__storeI64($l0 + 8, $t6);
$t7 = __loadI64($l7);
__storeI64($l0, $t7);
break 2;
} while (false);
do {
do {
$t8 = __loadI64($l1 + 264);
$t9 = !__ltu64($l6, $t8);
if ($t9) { break 1; }
$t10 = __loadI32($l1 + 256);
$l7 = ($t10 + (__mul32($l3, 2936))) & 0xFFFFFFFF;
$t11 = __loadI32($l7 + 1848);
$t12 = __loadI64((($l7 + 1856) & 0xFFFFFFFF));
$t13 = __loadI3216U($l7 + 2828);
$t14 = __loadI328U($l7 + 2865);
$t15 = __loadF64($l7 + 2784);
$t16 = F158::run($l2, $t11, $t12, $t13, $t14, $t15);
$l8 = $t16;
$t17 = __loadF64($l7 + 2632);
$t18 = F235::run($l2, $l8, $t17);
$l9 = $t18;
$t19 = __loadF64($l7 + 2632);
$t20 = F236::run($l2, $l8, $t19);
$l10 = -$t20;
$t21 = F159::run($l2, $l8, $l7);
$l11 = $t21;
$l7 = 0;
do {
$t22 = ($l8 < 14);
if ($t22) { break 1; }
$t23 = __loadI64($l2 + 32);
$l7 = (int)(__ltu64(((($l8 + 4294967282) & 0xFFFFFFFF)), $t23));
} while (false);
F229::run(($l4 + 48) & 0xFFFFFFFF, $l7, $l11, $l9, $l10);
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, 95);
__storeI32($l4 + 68, 0);
__storeI32($l4 + 64, 262278);
$t24 = __loadF64($l4 + 48);
$l9 = $l9 + $t24;
$t25 = F1219::run($l2, $l8, ($l4 + 64) & 0xFFFFFFFF);
$l12 = $t25 & 1;
do {
$t26 = ($l3 > 2047);
if ($t26) { break 1; }
do {
$t27 = __ltu64($l6, $l5);
if ($t27) { break 1; }
$t28 = __loadI32($l1 + 3096);
$l7 = $t28;
do {
$l13 = __add64($l6, 1);
$t29 = __loadI64($l1 + 3104);
$l14 = $t29;
$l13 = (__ltu64($l14, $l13)) ? $l13 : $l14;
$t30 = __loadI64($l1 + 3112);
$l15 = $t30;
$t31 = !__ltu64($l15, $l13);
if ($t31) { break 1; }
$l16 = $l15 << (1 & 63);
F138::run(($l4 + 24) & 0xFFFFFFFF, $l7, $l14, $l15, 24, (($l15 < 1)) ? $l13 : ((__ltu64($l16, $l13)) ? $l13 : $l16), 0, 3858361967);
$t32 = __loadI32($l4 + 24);
$l7 = $t32;
$t33 = __loadI64($l4 + 40);
__storeI64($l1 + 3112, $t33);
__storeI64($l1 + 3104, $l14);
__storeI32($l1 + 3096, $l7);
} while (false);
do {
do {
do {
$t34 = ($l7 === 0);
if ($t34) { break 1; }
$t35 = __ltu64($l5, $l14);
if ($t35) { break 2; }
} while (false);
$t36 = __loadI64($l1 + 3104);
$l5 = $t36;
break 2;
} while (false);
__storeI64($l1 + 3104, $l5);
} while (false);
$l2 = __mul32((($l5 & 0xFFFFFFFF)), 24);
$t37 = __loadI64($l1 + 3112);
$l14 = $t37;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = __ltu64($l6, $l5);
if ($t38) { break 2; }
$t39 = __loadI32($l1 + 3096);
$l7 = $t39;
do {
$t40 = __ltu64($l5, $l14);
if ($t40) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l5, $l14, 24, 233210267);
$t41 = __loadI32($l4 + 8);
$l7 = $t41;
$t42 = __loadI64($l4 + 16);
$l14 = $t42;
__storeI64($l1 + 3096, 0);
__storeI64($l1 + 3112, $l14);
__storeI32($l1 + 3096, $l7);
} while (false);
$l7 = ($l7 + $l2) & 0xFFFFFFFF;
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
$l5 = __add64($l5, 1);
__storeI64($l1 + 3104, $l5);
__storeI328((($l7 + 20) & 0xFFFFFFFF), 0);
__storeI32((($l7 + 16) & 0xFFFFFFFF), 4294967295);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t43 = !__ltu64($l6, $l5);
if ($t43) { break 3; }
$t44 = __loadI32($l1 + 3096);
$l7 = $t44;
do {
$t45 = __loadI64($l1 + 3112);
$t46 = ($t45 !== 0);
if ($t46) { break 1; }
__storeI64($l4 + 88, 0);
__storeI64($l4 + 104, 0);
__storeI64($l4 + 96, $l5);
__storeI32($l4 + 88, $l7);
F1220::run(($l4 + 88) & 0xFFFFFFFF, $l5, $l5);
$t47 = __loadI32($l4 + 88);
$l7 = $t47;
__storeI32($l1 + 3096, $l7);
$t48 = __loadI64($l4 + 96);
__storeI64($l1 + 3104, $t48);
$t49 = __loadI64($l4 + 104);
__storeI64($l1 + 3112, $t49);
} while (false);
$l7 = ($l7 + (__mul32($l3, 24))) & 0xFFFFFFFF;
__storeI328($l7 + 20, $l12);
__storeI32($l7 + 16, $l8);
__storeF64($l7 + 8, $l11);
__storeF64($l7, $l9);
} while (false);
__storeI328($l0 + 20, $l12);
__storeI32($l0 + 16, $l8);
__storeF64($l0 + 8, $l11);
__storeF64($l0, $l9);
break 3;
} while (false);
F41::run(116605133, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(116605133, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
}
}
