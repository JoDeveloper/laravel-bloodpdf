<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1605 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l17 = 0;
$l18 = 0;
$l7 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = ($l6 >= 32);
if ($t0) { break 1; }
do {
$t1 = __loadI64($l1 + 136);
$t2 = __loadI32($l0 + 88);
$l8 = $t2;
$t3 = !__ltu64($l8, $t1);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 128);
$l8 = ($t4 + (__mul32($l8, 96))) & 0xFFFFFFFF;
$t5 = __loadF64($l8 + 32);
$l9 = $t5;
$t6 = __loadF64($l8 + 64);
$l10 = $t6;
F1240::run(($l7 + 256) & 0xFFFFFFFF, $l0);
$t7 = __loadF64($l7 + 264);
$l11 = $l9 + ($l10 + $t7);
$t8 = __loadI64($l5 + 8);
$l12 = $t8;
$l8 = __mul32((($l12 & 0xFFFFFFFF)), 240);
$t9 = __loadI64($l5 + 16);
$l13 = $t9;
$t10 = __loadI6416U($l0 + 100);
$l14 = $t10;
$t11 = __loadI6432U($l0 + 96);
$l15 = $t11;
$l16 = ($l2 + 216) & 0xFFFFFFFF;
$l17 = $l4 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t12 = ($l14 === 0);
if ($t12) { break 1; }
$t13 = __loadI64($l16);
$t14 = !__ltu64($l15, $t13);
if ($t14) { break 1; }
F1193::run(($l7 + 16) & 0xFFFFFFFF, $l2, $l15);
$t15 = $l17;
if ($t15) { break 4; }
$t16 = __loadI32($l7 + 224);
$l18 = $t16;
$t17 = ($l18 < 14);
if ($t17) { break 4; }
$t18 = __loadI64($l3 + 32);
$t19 = !__ltu64(((($l18 + 4294967282) & 0xFFFFFFFF)), $t18);
if ($t19) { break 4; }
do {
$t20 = __loadI328U($l0 + 102);
$t21 = ($t20 !== 1);
if ($t21) { break 1; }
$t22 = ($l9 > (0.0));
if ($t22) { break 3; }
} while (false);
$t23 = __loadI328U($l7 + 241);
$t24 = ($t23 === 0);
if ($t24) { break 4; }
$t25 = __loadF64($l7 + 168);
$l10 = (\floor((($t25 * (1.3333333333333333)) + (0.5)))) * (0.75);
break 3;
} while (false);
$l18 = ($l6 + 1) & 0xFFFFFFFF;
$t26 = __loadI64($l0 + 40);
$l15 = $t26;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l15 === 0);
if ($t27) { break 7; }
$t28 = __loadI32($l0 + 32);
F1605::run(($t28 + $l8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l18);
$l15 = __add64($l15, -1);
$l8 = ($l8 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t29 = __loadF64($l7 + 176);
$t30 = F235::run($l3, $l18, $t29);
$l10 = $t30 + $l11;
} while (false);
__storeF64($l7 + 168, $l10);
} while (false);
$t31 = __loadI32($l5);
$l18 = $t31;
do {
$t32 = __ltu64($l12, $l13);
if ($t32) { break 1; }
F68::run($l7, $l18, $l12, $l13, 240, 4100367623);
$t33 = __loadI32($l7);
$l18 = $t33;
$t34 = __loadI64($l7 + 8);
$l13 = $t34;
__storeI64($l5, 0);
__storeI64($l5 + 16, $l13);
__storeI32($l5, $l18);
} while (false);
__copy($__bloodpdfEngineM, ($l18 + $l8) & 0xFFFFFFFF, ($l7 + 16) & 0xFFFFFFFF, 240);
$l12 = __add64($l12, 1);
__storeI64($l5 + 8, $l12);
$l14 = __add64($l14, -1);
$l15 = __add64($l15, 1);
$l8 = ($l8 + 240) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(2050183811, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 288) & 0xFFFFFFFF;
}
}
