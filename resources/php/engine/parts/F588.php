<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F588 {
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
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 1360) & 0xFFFFFFFF;
F544::run(($l4 + 40) & 0xFFFFFFFF, $l5, $l2);
$l6 = 0;
do {
do {
do {
do {
$t0 = __loadI64($l4 + 40);
$l7 = $t0;
$t1 = (($l7 & 255) !== 1);
if ($t1) { break 1; }
__storeI64($l4 + 208, 4);
$l2 = 0;
__storeI32($l4 + 204, 0);
__storeI32($l4 + 200, 268280);
__storeI64($l4 + 216, 0);
$l6 = $l7 & -4294967295;
$t2 = F545::run($l5, ((__shru64($l7, 32)) & 0xFFFFFFFF), ($l4 + 200) & 0xFFFFFFFF);
$l7 = ($t2 & 1) ? $l6 : 0;
$t3 = (((int)((($l7 & 1) === 0))) === 0);
if ($t3) { break 2; }
$l6 = $l7;
} while (false);
$t4 = __loadI64($l0 + 264);
$t5 = __loadI32($l3 + 84);
$l2 = $t5;
$t6 = __ltu64($l2, $t4);
if ($t6) { break 2; }
F41::run(1241537793, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t7 = __loadI64($l0 + 1344);
$l7 = __shru64($l7, 32);
$t8 = !__ltu64($l7, $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 1336);
$t10 = __loadI32((($t9 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t10;
} while (false);
$t11 = __loadI64($l0 + 264);
$t12 = !__ltu64($l2, $t11);
if ($t12) { break 2; }
} while (false);
$t13 = __loadI32($l0 + 256);
$t14 = __loadI328U((($t13 + (__mul32($l2, 2936))) & 0xFFFFFFFF) + 2917);
$l8 = $t14;
$t15 = __loadI32($l3 + 88);
F233::run(($l4 + 672) & 0xFFFFFFFF, $t15, ($l0 + 1880) & 0xFFFFFFFF);
do {
$t16 = __loadI64($l0 + 2912);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$l9 = ($l0 + 2904) & 0xFFFFFFFF;
__storeI64($l4 + 648, 0);
$l5 = ($l4 + 168) & 0xFFFFFFFF;
$l10 = ($l4 + 64) & 0xFFFFFFFF;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = 0;
$l14 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l14 === 0);
if ($t18) { break 2; }
F282::run(($l4 + 56) & 0xFFFFFFFF, $l9);
do {
$t19 = __loadI328U($l4 + 56);
$t20 = $t19;
if ($t20) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 528) & 0xFFFFFFFF, $l10, 88);
$t21 = __loadI64($l5);
__storeI64($l4 + 616, $t21);
$t22 = __loadI64($l5 + 8);
__storeI64($l4 + 624, $t22);
$t23 = __loadI64($l5 + 16);
__storeI64($l4 + 632, $t23);
$t24 = __loadI64($l5 + 21);
__storeI64($l4 + 637, $t24);
$t25 = __loadF64($l4 + 160);
$l15 = $t25;
$t26 = __loadF64($l4 + 672);
$t27 = __loadI328U($l4 + 197);
$l16 = $t27;
$l2 = $l16 & 1;
$l15 = ($l2) ? ($l15 + $t26) : $l15;
$t28 = __loadF64($l4 + 152);
$l17 = $t28;
$t29 = __loadF64($l4 + 696);
$l17 = ($l2) ? ($l17 + $t29) : $l17;
$t30 = __loadI3216U($l4 + 198);
$l18 = $t30;
do {
$t31 = __ltu64($l7, $l13);
if ($t31) { break 1; }
F68::run(($l4 + 24) & 0xFFFFFFFF, $l11, $l7, $l13, 136, 2483075587);
__storeI64($l4 + 648, 0);
$t32 = __loadI32($l4 + 24);
$l11 = $t32;
__storeI32($l4 + 648, $l11);
$t33 = __loadI64($l4 + 32);
$l13 = $t33;
} while (false);
$l2 = ($l11 + (__mul32((($l7 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l2, ($l4 + 528) & 0xFFFFFFFF, 88);
__storeF64($l2 + 96, $l15);
__storeF64($l2 + 88, $l17);
$t34 = __loadI64($l4 + 616);
__storeI64($l2 + 104, $t34);
$t35 = __loadI64($l4 + 624);
__storeI64($l2 + 112, $t35);
$t36 = __loadI64($l4 + 632);
__storeI64($l2 + 120, $t36);
$t37 = __loadI64($l4 + 637);
__storeI64($l2 + 125, $t37);
__storeI3216($l2 + 134, $l18);
__storeI328($l2 + 133, $l16);
$l12 = __add64($l7, 1);
$l7 = $l12;
} while (false);
$t38 = __loadI64($l0 + 2912);
$l14 = $t38;
continue 1;
}
} while (false);
__storeI64($l4 + 656, $l12);
__storeI64($l4 + 664, $l13);
$t39 = __loadI64($l0 + 2776);
__storeI64($l4 + 496, $t39);
$t40 = __loadI64($l0 + 2784);
__storeI64($l4 + 504, $t40);
$t41 = __loadI64($l0 + 2792);
__storeI64($l4 + 512, $t41);
$t42 = __loadI64($l0 + 2800);
__storeI64($l4 + 520, $t42);
F975::run($l0, $l1, ($l4 + 648) & 0xFFFFFFFF, ($l4 + 496) & 0xFFFFFFFF, (int)((($l8 & 255) !== 0)), 0, 16, ($l3 + 32) & 0xFFFFFFFF);
} while (false);
do {
$t43 = __loadI64($l0 + 2936);
$l19 = $t43;
$t44 = ($l19 === 0);
if ($t44) { break 1; }
__storeI64($l0 + 2936, 0);
$t45 = __loadI32($l0 + 2928);
$l9 = $t45;
__storeI64($l0 + 2928, 0);
$t46 = __loadI64($l0 + 2944);
$l13 = $t46;
__storeI64($l0 + 2944, 0);
$l16 = ($l0 + 2776) & 0xFFFFFFFF;
$l18 = ($l4 + 400) & 0xFFFFFFFF;
$t47 = __loadF64($l4 + 672);
$l20 = $t47;
$t48 = __loadF64($l4 + 696);
$l21 = $t48;
$l11 = (int)((($l8 & 255) !== 0));
$l7 = $l19;
$l2 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l7 === 0);
if ($t49) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 224) & 0xFFFFFFFF, $l2, 136);
do {
$t50 = ($l13 !== 0);
if ($t50) { break 1; }
F284::run(($l4 + 224) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 360) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, 136);
$t51 = __loadF64($l4 + 456);
$l15 = $t51;
$t52 = __loadF64($l4 + 448);
$l17 = $t52;
do {
$t53 = __loadI328U($l4 + 493);
$l5 = $t53;
$t54 = ($l5 !== 1);
if ($t54) { break 1; }
$l15 = $l15 + $l20;
__storeF64($l4 + 456, $l15);
$l17 = $l17 + $l21;
__storeF64($l4 + 448, $l17);
} while (false);
$t55 = __loadI32($l4 + 480);
$t56 = __loadF64($l4 + 464);
$t57 = __loadF64($l4 + 472);
F976::run(($l4 + 56) & 0xFFFFFFFF, $l0, $l1, $t55, $l16, $l18, 437376, 0, $l11, $l5, $l17, $l15, $t56, $t57);
$t58 = __loadI32($l0 + 2880);
$l5 = $t58;
do {
$t59 = __loadI64($l0 + 2888);
$l14 = $t59;
$t60 = __loadI64($l0 + 2896);
$l12 = $t60;
$t61 = __ltu64($l14, $l12);
if ($t61) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l14, $l12, 104, 281223349);
$t62 = __loadI32($l4 + 8);
$l5 = $t62;
$t63 = __loadI64($l4 + 16);
$l12 = $t63;
__storeI64($l0 + 2880, 0);
__storeI64($l0 + 2896, $l12);
__storeI32($l0 + 2880, $l5);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + (__mul32((($l14 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF, 104);
__storeI64($l0 + 2888, __add64($l14, 1));
$l7 = __add64($l7, -1);
$l2 = ($l2 + 136) & 0xFFFFFFFF;
F977::run(($l4 + 360) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t64 = __loadI64(0 + 437080);
$l7 = $t64;
$l14 = $l7 & 4294967295;
__storeI64(0 + 437080, ((($l14 === 4294967295)) ? 4294967295 : (__add64($l14, 1))) | ($l7 & -4294967296));
F446::run($l9, ($l9) ? ((($l13 === 0)) ? $l19 : 0) : $l19, $l13);
__storeI6432(0 + 437080, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 704) & 0xFFFFFFFF;
$s0 = $l6;
return $s0;
} while (false);
F41::run(1241537793, 22);
throw new \RuntimeException('wasm trap: unreachable');
}
}
