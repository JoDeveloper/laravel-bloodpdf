<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1608 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l7 = ($__bloodpdfEngineG0 - 13328) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = __loadI328U($l0);
$l8 = $t0;
__storeI328($l0, 0);
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = ($l8 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 2848) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 2800);
$t2 = __loadF64($l0 + 7376);
$l9 = $t2;
__storeI64($l7 + 13304, 0);
__storeI64($l7 + 13312, 0);
__storeI64($l7 + 13320, 0);
$l10 = ($l0 + 4112) & 0xFFFFFFFF;
$l11 = ($l0 + 4952) & 0xFFFFFFFF;
$l12 = ($l0 + 4704) & 0xFFFFFFFF;
$l13 = ($l0 + 5424) & 0xFFFFFFFF;
F691::run(($l7 + 9632) & 0xFFFFFFFF, ($l7 + 2848) & 0xFFFFFFFF, $l10, $l11, $l12, $l13, $l6, 0);
$l8 = (int)(($l9 > (0.0)));
$l14 = 4294967295;
do {
$t3 = __loadI64($l7 + 11256);
$l15 = $t3;
$t4 = !__ltu64($l1, $l15);
if ($t4) { break 1; }
$t5 = __loadI32($l7 + 11248);
$t6 = __loadI32((((($t5 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l14 = $t6;
} while (false);
$l16 = ($l0 + 1) & 0xFFFFFFFF;
$l3 = ($l8) ? $l9 : $l3;
$l17 = ($l7 + 12784) & 0xFFFFFFFF;
$l18 = ($l7 + 12656) & 0xFFFFFFFF;
$l19 = ($l7 + 11632) & 0xFFFFFFFF;
$l20 = ($l7 + 12712) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l14;
$t7 = ($l8 === 4294967295);
if ($t7) { break 3; }
$l21 = $l8;
do {
$t8 = ($l8 < $l2);
if ($t8) { break 1; }
$t9 = !__ltu64($l21, $l15);
if ($t9) { break 6; }
$t10 = __loadI32($l7 + 11248);
$t11 = __loadI328U((((($t10 + (__mul32($l8, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t12 = ($t11 !== 1);
if ($t12) { break 1; }
$l14 = 0;
do {
$t13 = __loadI64($l7 + 11056);
$t14 = !__ltu64($l21, $t13);
if ($t14) { break 1; }
$t15 = __loadI32($l7 + 11048);
$t16 = __loadI32((($t15 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t16;
} while (false);
$t17 = __loadI64($l7 + 9896);
$t18 = !__ltu64($l14, $t17);
if ($t18) { break 7; }
$t19 = __loadI32($l7 + 9888);
$l1 = ($t19 + (__mul32($l14, 3128))) & 0xFFFFFFFF;
$t20 = __loadI328U($l1 + 3035);
$t21 = ($t20 === 20);
if ($t21) { break 1; }
do {
do {
do {
$t22 = __loadI328U($l1 + 3036);
$t23 = ($t22 + 4294967294) & 0xFFFFFFFF;
if ($t23 === 0) { break 1; } elseif ($t23 === 1) { break 3; } else { break 2; }
} while (false);
F1041::run(($l7 + 9424) & 0xFFFFFFFF, ($l7 + 9632) & 0xFFFFFFFF, $l5, $l8, $l18, 1244952, 1298624, 0, 0, 0, 0.0, 0.0, 0.0, 0.0);
$t24 = __loadI328U($l7 + 9527);
__storeI328($l7 + 9527, $t24 | 16);
F114::run(($l7 + 13304) & 0xFFFFFFFF, ($l7 + 9424) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t25 = __loadI64((($l1 + 2592) & 0xFFFFFFFF));
$l15 = $t25;
$t26 = __loadI64((($l1 + 2584) & 0xFFFFFFFF));
$t27 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t26) === 0);
if ($t27) { break 1; }
$t28 = F1327::run(($l7 + 9632) & 0xFFFFFFFF, $l5, $l8, $l14, 1244952);
$l1 = $t28;
F635::run(($l7 + 9320) & 0xFFFFFFFF, 0, $l14);
$t29 = F147::run(($l7 + 9320) & 0xFFFFFFFF, $l20);
$l15 = $t29;
$t30 = __loadI64($l7 + 12720);
$l22 = $t30;
$t31 = !__ltu64($l15, $l22);
if ($t31) { break 10; }
$t32 = __loadI32($l7 + 12712);
$l14 = $t32;
do {
$t33 = __loadI64($l7 + 12728);
$t34 = ($t33 !== 0);
if ($t34) { break 1; }
__storeI64($l7 + 5664, 0);
__storeI64($l7 + 5656, $l22);
__storeI32($l7 + 5652, 0);
__storeI32($l7 + 5648, $l14);
F148::run(($l7 + 5648) & 0xFFFFFFFF, $l22, $l22, 709401675);
__storeI32($l7 + 12716, 0);
$t35 = __loadI64($l7 + 5664);
__storeI64($l7 + 12728, $t35);
$t36 = __loadI64($l7 + 5656);
__storeI64($l7 + 12720, $t36);
$t37 = __loadI32($l7 + 5648);
$l14 = $t37;
__storeI32($l7 + 12712, $l14);
} while (false);
__storeI32((((($l14 + (__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 684) & 0xFFFFFFFF), $l1);
F114::run(($l7 + 13304) & 0xFFFFFFFF, ($l7 + 9320) & 0xFFFFFFFF);
break 3;
} while (false);
$t38 = __loadI64($l7 + 13312);
$l15 = $t38;
F694::run(($l7 + 9632) & 0xFFFFFFFF, $l5, $l8, $l3, $l4, 1244952, 0, 0.0, ($l7 + 13304) & 0xFFFFFFFF);
$t39 = __loadI64($l7 + 13312);
$l22 = $t39;
$l22 = (__ltu64($l22, $l15)) ? $l15 : $l22;
$l14 = __mul32((($l15 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l22 === $l15);
if ($t40) { break 3; }
$t41 = __loadI64($l7 + 13312);
$t42 = !__ltu64($l15, $t41);
if ($t42) { break 11; }
$t43 = __loadI32($l7 + 13304);
$t44 = __loadI32((((($t43 + $l14) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF));
F111::run(($l7 + 5648) & 0xFFFFFFFF, $t44, $l19);
$t45 = __loadI64($l7 + 13312);
$t46 = !__ltu64($l15, $t45);
if ($t46) { break 12; }
do {
$t47 = __loadF64($l7 + 5672);
$t48 = __loadI32($l7 + 13304);
$l1 = ($t48 + $l14) & 0xFFFFFFFF;
$t49 = __loadF64($l1);
$l9 = $t47 - $t49;
$t50 = (((int)(((\abs($l9)) > (0.0001)))) === 0);
if ($t50) { break 1; }
F113::run(($l7 + 9632) & 0xFFFFFFFF, $l1, $l9, 0.0);
} while (false);
$l15 = __add64($l15, 1);
$l14 = ($l14 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1041::run(($l7 + 9528) & 0xFFFFFFFF, ($l7 + 9632) & 0xFFFFFFFF, $l5, $l8, $l18, 1244952, 1298624, 0, 0, 0, 0.0, 0.0, 0.0, 0.0);
F114::run($l17, ($l7 + 9528) & 0xFFFFFFFF);
} while (false);
$l14 = 4294967295;
$t51 = __loadI64($l7 + 11256);
$l15 = $t51;
$t52 = !__ltu64($l21, $l15);
if ($t52) { continue 1; }
$t53 = __loadI32($l7 + 11248);
$t54 = __loadI32((((($t53 + (__mul32($l8, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l14 = $t54;
continue 1;
}
} while (false);
__storeI64($l7 + 2840, 0);
__storeI64($l7 + 2832, 0);
__storeI64($l7 + 2824, 0);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 5648) & 0xFFFFFFFF, ($l7 + 9632) & 0xFFFFFFFF, 3672);
F695::run(($l7 + 5648) & 0xFFFFFFFF, ($l7 + 2848) & 0xFFFFFFFF, $l10, $l11, $l12, $l13, $l6, $l5);
$t55 = __loadI64($l7 + 13304);
__storeI64($l7 + 2824, $t55);
$t56 = __loadI64($l7 + 13312);
__storeI64($l7 + 2832, $t56);
$t57 = __loadI64($l7 + 13320);
__storeI64($l7 + 2840, $t57);
__copy($__bloodpdfEngineM, ($l7 + 15) & 0xFFFFFFFF, ($l7 + 2848) & 0xFFFFFFFF, 2800);
do {
$t58 = __loadI328U($l0);
$t59 = ($t58 !== 1);
if ($t59) { break 1; }
F430::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l16, ($l7 + 8) & 0xFFFFFFFF, 2807);
} while (false);
$t60 = __loadI32($l6);
$t61 = __loadI64($l6 + 8);
$l21 = $t61;
$l8 = (($l21 === 0)) ? 1298624 : $t60;
$t62 = F1068::run($l0, $l5, $l8, $l21);
__storeI328($l7 + 2815, 0);
$t63 = __loadF64($l0 + 7496);
__storeF64($l7 + 2816, $t63);
$t64 = __loadF64($l0 + 7344);
$t65 = __loadF64($l0 + 7368);
F1609::run($l0, ($l7 + 2824) & 0xFFFFFFFF, $t64 + $t65, ($l7 + 2816) & 0xFFFFFFFF, ($l7 + 2815) & 0xFFFFFFFF, $l5, $l8, $l21);
$t66 = __loadF64($l7 + 2816);
__storeF64($l0 + 7496, $t66);
$__bloodpdfEngineG0 = ($l7 + 13328) & 0xFFFFFFFF;
return;
} while (false);
F48::run(354700837, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(354700837, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(354700837, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(354700837, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(354700837, 168);
throw new \RuntimeException('wasm trap: unreachable');
}
}
