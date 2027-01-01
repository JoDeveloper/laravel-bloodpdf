<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1071 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l6 = ($__bloodpdfEngineG0 - 2544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1072::run($l1, $l2, $l3);
do {
do {
do {
do {
$t0 = __loadI64($l2 + 2560);
$l7 = $t0;
$t1 = !__ltu64($l3, $l7);
if ($t1) { break 1; }
$t2 = __loadI32($l2 + 2552);
$l8 = $t2;
$t3 = __loadI64($l1 + 3352);
$l9 = $t3;
$l10 = ($l3 & 0xFFFFFFFF);
$l11 = 1;
do {
$t4 = __loadI64($l2 + 2568);
$t5 = ($t4 !== 0);
if ($t5) { break 1; }
__storeI64($l6 + 2536, 0);
__storeI64($l6 + 2528, $l7);
__storeI32($l6 + 2524, 0);
__storeI32($l6 + 2520, $l8);
F906::run(($l6 + 2520) & 0xFFFFFFFF, $l7, $l7, 3241625785);
$t6 = __loadI32($l6 + 2520);
$l8 = $t6;
$t7 = __loadI64($l6 + 2528);
$l7 = $t7;
$t8 = __loadI64($l6 + 2536);
__storeI64($l2 + 2568, $t8);
__storeI64($l2 + 2560, $l7);
__storeI32($l2 + 2556, 0);
__storeI32($l2 + 2552, $l8);
$l11 = (int)(__ltu64($l3, $l7));
} while (false);
$l8 = ($l8 + (__mul32($l10, 584))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 2440) & 0xFFFFFFFF, $l8, 80);
__storeI328($l8, 0);
$t9 = ($l11 === 0);
if ($t9) { break 2; }
$l11 = ($l8 + 128) & 0xFFFFFFFF;
$t10 = __loadI64((($l8 + 160) & 0xFFFFFFFF));
$l12 = (int)(($t10 === 0));
$t11 = __loadI64((((($l12) ? $l11 : (($l8 + 152) & 0xFFFFFFFF)) + 8) & 0xFFFFFFFF));
$l7 = $t11;
$t12 = __loadI64((($l8 + 208) & 0xFFFFFFFF));
$l13 = $t12;
$t13 = __loadI64((($l8 + 352) & 0xFFFFFFFF));
$l14 = $t13;
$t14 = __loadI32((($l8 + 80) & 0xFFFFFFFF));
$l15 = $t14;
$t15 = __loadI64((($l8 + 88) & 0xFFFFFFFF));
$l16 = $t15;
$t16 = __loadI32((($l8 + 104) & 0xFFFFFFFF));
$l17 = $t16;
$t17 = __loadI64((($l8 + 112) & 0xFFFFFFFF));
$l18 = $t17;
$t18 = __loadI32($l11);
$l11 = $t18;
$t19 = __loadI64((($l8 + 136) & 0xFFFFFFFF));
$l19 = $t19;
$t20 = __loadI32((($l8 + 176) & 0xFFFFFFFF));
$l20 = $t20;
$t21 = __loadI64((($l8 + 184) & 0xFFFFFFFF));
$l21 = $t21;
$t22 = __loadI32((($l8 + 224) & 0xFFFFFFFF));
$l22 = $t22;
$t23 = __loadI64((($l8 + 232) & 0xFFFFFFFF));
$l23 = $t23;
$t24 = __loadI32((($l8 + 368) & 0xFFFFFFFF));
$l24 = $t24;
$t25 = __loadI64((($l8 + 376) & 0xFFFFFFFF));
$l25 = $t25;
$t26 = __loadI32((($l8 + (($l12) ? 128 : 152)) & 0xFFFFFFFF));
$l12 = $t26;
$t27 = __loadI328U($l8 + 579);
$l26 = $t27;
$t28 = __loadI328U($l8 + 578);
$l27 = $t28;
$t29 = __loadI328U($l8 + 577);
$l28 = $t29;
$t30 = __loadI328U($l8 + 576);
$l29 = $t30;
$t31 = __loadF64($l8 + 520);
$l30 = $t31;
$t32 = __loadI32($l8 + 560);
$l31 = $t32;
$t33 = __loadI32($l8 + 344);
$l32 = $t33;
__copy($__bloodpdfEngineM, ($l6 + 1752) & 0xFFFFFFFF, $l8, 584);
F1082::run(($l6 + 1752) & 0xFFFFFFFF, $l8);
__copy($__bloodpdfEngineM, ($l6 + 1168) & 0xFFFFFFFF, $l8, 584);
F1082::run(($l6 + 1168) & 0xFFFFFFFF, $l8);
__copy($__bloodpdfEngineM, ($l6 + 584) & 0xFFFFFFFF, $l8, 584);
F1082::run(($l6 + 584) & 0xFFFFFFFF, $l8);
__copy($__bloodpdfEngineM, $l6, $l8, 584);
F1082::run($l6, $l8);
$t34 = __loadF64($l8 + 536);
$t35 = __loadF64($l8 + 544);
$t36 = __loadF64($l8 + 552);
$t37 = __loadI328U($l8 + 572);
F1083::run(($l6 + 2336) & 0xFFFFFFFF, $l1, $l5, (($l16 === 0)) ? 1298624 : $l15, $l16, $l4, (($l18 === 0)) ? 1298624 : $l17, $l18, (($l19 === 0)) ? 1298624 : $l11, $l19, (($l7 === 0)) ? 1298624 : $l12, $l7, (($l21 === 0)) ? 1298624 : $l20, $l21, $l13, (($l23 === 0)) ? 1298624 : $l22, $l23, $l31, $l30, $l29, $l28, $l27, $l26, (($l14 === 0)) ? 1298624 : $l32, $l14, (($l25 === 0)) ? 1298624 : $l24, $l25, ($l6 + 2168) & 0xFFFFFFFF, ($l6 + 1600) & 0xFFFFFFFF, ($l6 + 1032) & 0xFFFFFFFF, ($l6 + 464) & 0xFFFFFFFF, $t34, $t35, ($l8 + 392) & 0xFFFFFFFF, $t36, 0.0, ($l2 + 2576) & 0xFFFFFFFF, ($l6 + 2440) & 0xFFFFFFFF, $l4, $t37);
$t38 = __loadI64($l2 + 2560);
$l7 = $t38;
$t39 = !__ltu64($l3, $l7);
if ($t39) { break 3; }
$t40 = __loadI32($l2 + 2552);
$l11 = $t40;
$l5 = 0;
do {
$t41 = __loadI64($l2 + 2568);
$t42 = ($t41 !== 0);
if ($t42) { break 1; }
__storeI64($l6 + 2536, 0);
__storeI64($l6 + 2528, $l7);
__storeI32($l6 + 2524, 0);
__storeI32($l6 + 2520, $l11);
F906::run(($l6 + 2520) & 0xFFFFFFFF, $l7, $l7, 3241625785);
$t43 = __loadI32($l6 + 2520);
$l11 = $t43;
$t44 = __loadI64($l6 + 2528);
$l7 = $t44;
$t45 = __loadI64($l6 + 2536);
$l14 = $t45;
__storeI64($l2 + 2568, $l14);
__storeI64($l2 + 2560, $l7);
__storeI32($l2 + 2556, 0);
__storeI32($l2 + 2552, $l11);
$l5 = (int)(($l14 === 0));
} while (false);
do {
$l8 = ($l11 + (__mul32($l10, 584))) & 0xFFFFFFFF;
$t46 = __loadI328U($l8);
$t47 = ($t46 !== 1);
if ($t47) { break 1; }
F900::run($l8);
} while (false);
__copy($__bloodpdfEngineM, $l8, ($l6 + 2440) & 0xFFFFFFFF, 80);
$t48 = __loadI32((($l8 + 320) & 0xFFFFFFFF));
$t49 = __loadI64((($l8 + 328) & 0xFFFFFFFF));
$l14 = $t49;
F1078::run($l1, ($l6 + 2336) & 0xFFFFFFFF, (($l14 === 0)) ? 1298624 : $t48, $l14);
$t50 = !__ltu64($l3, $l7);
if ($t50) { break 4; }
do {
do {
$t51 = __loadI64((($l8 + 480) & 0xFFFFFFFF));
$t52 = !__ltu64($l4, $t51);
if ($t52) { break 1; }
F1075::run(($l1 + 3344) & 0xFFFFFFFF, $l9);
break 2;
} while (false);
$l3 = __add64($l4, 1);
do {
$t53 = ($l5 === 0);
if ($t53) { break 1; }
__storeI64($l6 + 2536, 0);
__storeI64($l6 + 2528, $l7);
__storeI32($l6 + 2524, 0);
__storeI32($l6 + 2520, $l11);
F906::run(($l6 + 2520) & 0xFFFFFFFF, $l7, $l7, 3241625785);
$t54 = __loadI32($l6 + 2520);
$l11 = $t54;
$t55 = __loadI64($l6 + 2528);
$l4 = $t55;
$t56 = __loadI64($l6 + 2536);
__storeI64($l2 + 2568, $t56);
__storeI64($l2 + 2560, $l4);
__storeI32($l2 + 2556, 0);
__storeI32($l2 + 2552, $l11);
} while (false);
__storeI64((((($l11 + (__mul32($l10, 584))) & 0xFFFFFFFF) + 480) & 0xFFFFFFFF), $l3);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l6 + 2336) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 2544) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1620812892, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1620812892, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1620812892, 170);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1620812892, 190);
throw new \RuntimeException('wasm trap: unreachable');
}
}
