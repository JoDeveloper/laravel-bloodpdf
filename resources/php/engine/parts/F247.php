<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F247 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l16 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
do {
do {
$t0 = __loadI64($l0 + 264);
$t1 = __loadI32($l0 + 304);
$l1 = (($l1 === 4294967295)) ? $t1 : $l1;
$t2 = !__ltu64($l1, $t0);
if ($t2) { break 1; }
__storeI64($l16 + 80, 0);
__storeI64($l16 + 88, 0);
__storeI64($l16 + 96, 0);
__storeI64($l16 + 104, 0);
$t3 = __loadI32($l0 + 256);
$l17 = ($t3 + (__mul32($l1, 2936))) & 0xFFFFFFFF;
F148::run(($l16 + 112) & 0xFFFFFFFF, $l17, $l14);
F149::run(($l16 + 144) & 0xFFFFFFFF, $l17);
$l17 = ($l0 + 1880) & 0xFFFFFFFF;
$t4 = F252::run($l17, ($l16 + 80) & 0xFFFFFFFF);
$l18 = $t4;
__storeI64($l16 + 224, 0);
__storeI64($l16 + 216, 0);
__storeI64($l16 + 208, 0);
__storeI3216($l16 + 278, 1);
__storeI32($l16 + 268, 4294967295);
__storeI32($l16 + 264, $l18);
__storeI32($l16 + 260, $l1);
__storeI32($l16 + 256, 0);
__storeI64($l16 + 232, -4167731427214848790);
__storeI3216($l16 + 276, $l13);
__storeI32($l16 + 272, $l12);
__storeF64($l16 + 192, $l10);
__storeF64($l16 + 176, $l3);
__storeI64($l16 + 248, -4167731427214848790);
__storeI64($l16 + 240, 0);
__storeF64($l16 + 64, $l11);
__storeF64($l16 + 48, $l4);
$l14 = $l5 - $l6;
__storeF64($l16 + 56, $l14);
__storeF64($l16 + 184, $l14 - $l8);
$l6 = $l6 + $l7;
__storeF64($l16 + 72, $l6);
__storeF64($l16 + 200, ($l6 + $l8) + $l9);
$l1 = ($l0 + 2808) & 0xFFFFFFFF;
F253::run(($l16 + 176) & 0xFFFFFFFF, ($l16 + 48) & 0xFFFFFFFF, $l17, $l1);
do {
$t5 = __loadI64($l2 + 16);
$l19 = $t5;
$t6 = __loadI64($l2 + 8);
$t7 = (((($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $t6) === 0);
if ($t7) { break 1; }
$t8 = F254::run(($l16 + 176) & 0xFFFFFFFF, $l1);
$l19 = $t8;
$t9 = __loadI64($l2 + 16);
$l20 = $t9;
__storeI64($l16 + 40, $l20);
$t10 = __loadI64($l2 + 8);
__storeI64($l16 + 32, $t10);
$t11 = __loadI64($l2);
__storeI64($l16 + 24, $t11);
do {
do {
$t12 = ($l20 > 0);
if ($t12) { break 1; }
$t13 = ($l20 !== -5764607523034234880);
if ($t13) { break 2; }
} while (false);
F179::run(($l16 + 24) & 0xFFFFFFFF);
} while (false);
$t14 = __loadI64($l0 + 2816);
$l20 = $t14;
$t15 = !__ltu64($l19, $l20);
if ($t15) { break 3; }
$t16 = __loadI32($l0 + 2808);
$l2 = $t16;
do {
$t17 = __loadI64($l0 + 2824);
$t18 = ($t17 !== 0);
if ($t18) { break 1; }
__storeI64($l16 + 280, 0);
__storeI64($l16 + 296, 0);
__storeI64($l16 + 288, $l20);
__storeI32($l16 + 280, $l2);
F255::run(($l16 + 280) & 0xFFFFFFFF, $l20, $l20, 1864564431);
$t19 = __loadI32($l16 + 280);
$l2 = $t19;
__storeI32($l1, $l2);
$t20 = __loadI64($l16 + 288);
__storeI64($l1 + 8, $t20);
$t21 = __loadI64($l16 + 296);
__storeI64($l1 + 16, $t21);
} while (false);
$l2 = ($l2 + (__mul32((($l19 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$l0 = ($l2 + 264) & 0xFFFFFFFF;
do {
$t22 = __loadI64($l2 + 280);
$t23 = ($t22 < 1);
if ($t23) { break 1; }
F61::run($l0);
} while (false);
$t24 = __loadI64($l16 + 40);
__storeI64($l0 + 16, $t24);
$t25 = __loadI64($l16 + 32);
__storeI64($l0 + 8, $t25);
$t26 = __loadI64($l16 + 24);
__storeI64($l0, $t26);
} while (false);
$t27 = __loadI32($l15);
$l0 = $t27;
do {
$t28 = __loadI64($l15 + 8);
$l19 = $t28;
$t29 = __loadI64($l15 + 16);
$l20 = $t29;
$t30 = __ltu64($l19, $l20);
if ($t30) { break 1; }
F68::run(($l16 + 8) & 0xFFFFFFFF, $l0, $l19, $l20, 104, 1864564431);
$t31 = __loadI32($l16 + 8);
$l0 = $t31;
$t32 = __loadI64($l16 + 16);
$l20 = $t32;
__storeI64($l15, 0);
__storeI64($l15 + 16, $l20);
__storeI32($l15, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l19 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l16 + 176) & 0xFFFFFFFF, 104);
__storeI64($l15 + 8, __add64($l19, 1));
$__bloodpdfEngineG0 = ($l16 + 304) & 0xFFFFFFFF;
return;
} while (false);
F41::run(932282215, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(932282215, 77);
throw new \RuntimeException('wasm trap: unreachable');
}
}
