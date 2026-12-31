<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1311 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l4 = ($__bloodpdfEngineG0 - 4176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 1488, 0);
__storeI64($l4 + 1480, 4);
__storeI32($l4 + 1476, 0);
__storeI32($l4 + 1472, 265706);
F297::run(($l4 + 1672) & 0xFFFFFFFF, $l1, ($l4 + 1472) & 0xFFFFFFFF);
__storeI64($l4 + 1464, 0);
__storeI64($l4 + 1456, 9);
__storeI32($l4 + 1452, 0);
__storeI32($l4 + 1448, 270796);
F297::run(($l4 + 1616) & 0xFFFFFFFF, $l1, ($l4 + 1448) & 0xFFFFFFFF);
F317::run(($l4 + 1584) & 0xFFFFFFFF, $l1, $l2, $l3);
__storeI64($l4 + 1440, 0);
__storeI64($l4 + 1432, 11);
__storeI32($l4 + 1428, 0);
__storeI32($l4 + 1424, 267389);
F297::run(($l4 + 1368) & 0xFFFFFFFF, $l1, ($l4 + 1424) & 0xFFFFFFFF);
$t0 = F302::run(($l4 + 1368) & 0xFFFFFFFF, 10.0);
$l5 = $t0;
do {
$t1 = __loadI328U($l4 + 1368);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F292::run(($l4 + 1368) & 0xFFFFFFFF);
} while (false);
__storeI3216($l4 + 1582, 256);
$l6 = $l2 * (0.5);
$l7 = ($l4 + 2552) & 0xFFFFFFFF;
$l8 = ($l4 + 1864) & 0xFFFFFFFF;
$l9 = ($l4 + 1840) & 0xFFFFFFFF;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 1.0;
$l13 = 1.0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l11 + $l13;
$l16 = $l10 + $l12;
$l17 = $l11 + ($l13 * (0.5));
$l18 = $l10 + ($l12 * (0.5));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l14 === 2);
if ($t3) { break 2; }
$t4 = __loadI328U((((($l4 + 1582) & 0xFFFFFFFF) + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l19 = $t4;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = $l15 + $l20;
$l26 = $l11 - $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = $l16 + $l23;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t5 = F313::run(($l4 + 1672) & 0xFFFFFFFF);
$t6 = !__ltu64($l21, $t5);
if ($t6) { break 1; }
F305::run(($l4 + 1520) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF, $l21);
__storeI64($l4 + 3096, 0);
__storeI64($l4 + 3088, 4);
__storeI32($l4 + 3084, 0);
__storeI32($l4 + 3080, 263330);
F297::run(($l4 + 4008) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 3080) & 0xFFFFFFFF);
$t7 = __loadI328U($l4 + 4008);
$l28 = $t7;
$t8 = __loadI328U($l4 + 4016);
$l29 = ((int)(($l28 !== 1))) | $t8;
do {
$t9 = ($l28 < 2);
if ($t9) { break 1; }
F292::run(($l4 + 4008) & 0xFFFFFFFF);
} while (false);
$l21 = __add64($l21, 1);
do {
do {
$t10 = (($l29 & 1) === 0);
if ($t10) { break 1; }
__storeI64($l4 + 3016, 0);
__storeI64($l4 + 3008, 9);
__storeI32($l4 + 3004, 0);
__storeI32($l4 + 3000, 268375);
F297::run(($l4 + 4120) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 3000) & 0xFFFFFFFF);
__storeI64($l4 + 2912, 0);
__storeI64($l4 + 2904, 5);
__storeI32($l4 + 2900, 0);
__storeI32($l4 + 2896, 265654);
F297::run(($l4 + 4064) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 2896) & 0xFFFFFFFF);
__storeI64($l4 + 2832, 0);
__storeI64($l4 + 2824, 8);
__storeI32($l4 + 2820, 0);
__storeI32($l4 + 2816, 269864);
F297::run(($l4 + 3896) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 2816) & 0xFFFFFFFF);
__storeI64($l4 + 2752, 0);
__storeI64($l4 + 2744, 8);
__storeI32($l4 + 2740, 0);
__storeI32($l4 + 2736, 269864);
F297::run(($l4 + 3952) & 0xFFFFFFFF, ($l4 + 1616) & 0xFFFFFFFF, ($l4 + 2736) & 0xFFFFFFFF);
$t11 = F302::run(($l4 + 3952) & 0xFFFFFFFF, 12.0);
$l3 = $t11;
do {
$t12 = __loadI328U($l4 + 3952);
$t13 = ($t12 < 2);
if ($t13) { break 1; }
F292::run(($l4 + 3952) & 0xFFFFFFFF);
} while (false);
$t14 = F302::run(($l4 + 3896) & 0xFFFFFFFF, $l3);
$l3 = $t14;
do {
$t15 = __loadI328U($l4 + 3896);
$t16 = ($t15 < 2);
if ($t16) { break 1; }
F292::run(($l4 + 3896) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2672, 0);
__storeI64($l4 + 2664, 8);
__storeI32($l4 + 2660, 0);
__storeI32($l4 + 2656, 267239);
F297::run(($l4 + 3840) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF);
F314::run(($l4 + 792) & 0xFFFFFFFF, ($l4 + 3840) & 0xFFFFFFFF, 264762, 0, 4, 0);
$t17 = __loadI64($l4 + 808);
$l30 = $t17;
__storeI64($l4 + 2592, $l30);
$t18 = __loadI64($l4 + 800);
__storeI64($l4 + 2584, $t18);
$t19 = __loadI64($l4 + 792);
__storeI64($l4 + 2576, $t19);
do {
$t20 = __loadI328U($l4 + 3840);
$t21 = ($t20 < 2);
if ($t21) { break 1; }
F292::run(($l4 + 3840) & 0xFFFFFFFF);
} while (false);
$t22 = F1348::run(($l4 + 2576) & 0xFFFFFFFF);
$l31 = $t22;
do {
$t23 = ($l30 < 1);
if ($t23) { break 1; }
F61::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1984, 0);
__storeI64($l4 + 1976, 4);
__storeI32($l4 + 1972, 0);
__storeI32($l4 + 1968, 263330);
F297::run(($l4 + 3784) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
$t24 = __loadI328U($l4 + 3784);
$l28 = $t24;
$t25 = __loadI328U($l4 + 3792);
$l29 = ((int)(($l28 !== 1))) | $t25;
do {
$t26 = ($l28 < 2);
if ($t26) { break 1; }
F292::run(($l4 + 3784) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t27 = (($l29 & 1) === 0);
if ($t27) { break 1; }
$l30 = 0;
$t28 = F313::run(($l4 + 4064) & 0xFFFFFFFF);
$l32 = $t28;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l32 === $l30);
if ($t29) { break 3; }
F305::run(($l4 + 3728) & 0xFFFFFFFF, ($l4 + 4064) & 0xFFFFFFFF, $l30);
__storeI64($l4 + 1904, 0);
__storeI64($l4 + 1896, 5);
__storeI32($l4 + 1892, 0);
__storeI32($l4 + 1888, 268369);
F297::run(($l4 + 3240) & 0xFFFFFFFF, ($l4 + 3728) & 0xFFFFFFFF, ($l4 + 1888) & 0xFFFFFFFF);
do {
$t30 = __loadI328U($l4 + 3728);
$t31 = ($t30 < 2);
if ($t31) { break 1; }
F292::run(($l4 + 3728) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 3672) & 0xFFFFFFFF, ($l4 + 3240) & 0xFFFFFFFF, 56);
F314::run(($l4 + 768) & 0xFFFFFFFF, ($l4 + 3672) & 0xFFFFFFFF, 309776, 0, 0, 0);
$t32 = __loadI64($l4 + 784);
$l34 = $t32;
$t33 = __loadI64($l4 + 776);
$l35 = $t33;
$t34 = __loadI32($l4 + 772);
$l28 = $t34;
$t35 = __loadI32($l4 + 768);
$l29 = $t35;
do {
$t36 = __loadI328U($l4 + 3672);
$t37 = ($t36 < 2);
if ($t37) { break 1; }
F292::run(($l4 + 3672) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3168, $l35);
__storeI32($l4 + 3164, $l28);
__storeI32($l4 + 3160, $l29);
__storeI64($l4 + 3176, $l34);
$t38 = F331::run(($l4 + 3160) & 0xFFFFFFFF);
$l35 = $t38;
do {
$t39 = ($l34 < 1);
if ($t39) { break 1; }
F61::run(($l4 + 3160) & 0xFFFFFFFF);
} while (false);
$l33 = (__ltu64($l33, $l35)) ? $l35 : $l33;
$l30 = __add64($l30, 1);
continue 1;
}
} while (false);
do {
$t40 = __loadI328U($l4 + 4064);
$t41 = ($t40 < 2);
if ($t41) { break 1; }
F292::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
$l3 = 4.0;
$t42 = __loadI328U($l4 + 4120);
$t43 = ($t42 < 2);
if ($t43) { break 2; }
F292::run(($l4 + 4120) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t44 = __loadI328U($l4 + 4064);
$t45 = ($t44 < 2);
if ($t45) { break 1; }
F292::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1848, 0);
__storeI64($l4 + 1840, 6);
__storeI32($l4 + 1836, 0);
__storeI32($l4 + 1832, 270181);
F297::run(($l4 + 3616) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF);
$t46 = F302::run(($l4 + 3616) & 0xFFFFFFFF, 0.0);
$l36 = $t46;
do {
$t47 = __loadI328U($l4 + 3616);
$t48 = ($t47 < 2);
if ($t48) { break 1; }
F292::run(($l4 + 3616) & 0xFFFFFFFF);
} while (false);
$l36 = __fdiv(($l36 * (3.141592653589793)), (180.0));
$t49 = F323::run($l36);
$l37 = $t49;
$t50 = F332::run($l36);
$l36 = $t50;
__storeI64($l4 + 1768, 0);
__storeI64($l4 + 1760, 6);
__storeI32($l4 + 1756, 0);
__storeI32($l4 + 1752, 267382);
F297::run(($l4 + 3560) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 1752) & 0xFFFFFFFF);
do {
$t51 = __loadI328U($l4 + 4120);
$t52 = ($t51 < 2);
if ($t52) { break 1; }
F292::run(($l4 + 4120) & 0xFFFFFFFF);
} while (false);
$l38 = $l3 * (__u64tof($l33));
$t53 = F302::run(($l4 + 3560) & 0xFFFFFFFF, 7.0);
$l39 = $t53;
do {
$t54 = __loadI328U($l4 + 3560);
$t55 = ($t54 < 2);
if ($t55) { break 1; }
F292::run(($l4 + 3560) & 0xFFFFFFFF);
} while (false);
$l38 = $l38 * (0.6);
$l37 = \abs($l37);
$l36 = \abs($l36);
do {
do {
$t56 = (($l31 & 1) === 0);
if ($t56) { break 1; }
$l3 = ($l38 * $l37) + ($l3 * $l36);
break 2;
} while (false);
$l3 = ($l3 * $l37) + ($l38 * $l36);
} while (false);
$l3 = ($l39 + $l3) + (4.0);
} while (false);
__storeI64($l4 + 2544, 0);
__storeI64($l4 + 2536, 4);
__storeI32($l4 + 2532, 0);
__storeI32($l4 + 2528, 270674);
F297::run(($l4 + 3504) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 2528) & 0xFFFFFFFF);
F314::run(($l4 + 744) & 0xFFFFFFFF, ($l4 + 3504) & 0xFFFFFFFF, 309776, 0, 0, 0);
$t57 = __loadI64($l4 + 760);
$l30 = $t57;
__storeI64($l4 + 3496, $l30);
$t58 = __loadI64($l4 + 752);
$l33 = $t58;
__storeI64($l4 + 3488, $l33);
$t59 = __loadI64($l4 + 744);
__storeI64($l4 + 3480, $t59);
do {
$t60 = __loadI328U($l4 + 3504);
$t61 = ($t60 < 2);
if ($t61) { break 1; }
F292::run(($l4 + 3504) & 0xFFFFFFFF);
} while (false);
$l33 = (($l30 < -6917529027641081856)) ? ((__shru64($l30, 56)) & 31) : $l33;
do {
$t62 = ($l30 < 1);
if ($t62) { break 1; }
F61::run(($l4 + 3480) & 0xFFFFFFFF);
} while (false);
do {
$t63 = ($l33 === 0);
if ($t63) { break 1; }
__storeI64($l4 + 3416, 0);
__storeI64($l4 + 3408, 9);
__storeI32($l4 + 3404, 0);
__storeI32($l4 + 3400, 270836);
F297::run(($l4 + 3424) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF);
__storeI64($l4 + 3392, 0);
__storeI64($l4 + 3384, 8);
__storeI32($l4 + 3380, 0);
__storeI32($l4 + 3376, 269864);
F297::run(($l4 + 3320) & 0xFFFFFFFF, ($l4 + 3424) & 0xFFFFFFFF, ($l4 + 3376) & 0xFFFFFFFF);
do {
$t64 = __loadI328U($l4 + 3424);
$t65 = ($t64 < 2);
if ($t65) { break 1; }
F292::run(($l4 + 3424) & 0xFFFFFFFF);
} while (false);
$t66 = F302::run(($l4 + 3320) & 0xFFFFFFFF, 12.0);
$l36 = $t66;
do {
$t67 = __loadI328U($l4 + 3320);
$t68 = ($t67 < 2);
if ($t68) { break 1; }
F292::run(($l4 + 3320) & 0xFFFFFFFF);
} while (false);
$l3 = $l3 + ($l36 + (6.0));
} while (false);
$t69 = (((int)(($l3 <= (0.0)))) === 0);
if ($t69) { break 2; }
} while (false);
$t70 = __loadI328U($l4 + 1520);
$t71 = ($t70 < 2);
if ($t71) { continue 6; }
F292::run(($l4 + 1520) & 0xFFFFFFFF);
continue 6;
} while (false);
__storeI64($l4 + 1360, 0);
__storeI64($l4 + 1352, 8);
__storeI32($l4 + 1348, 0);
__storeI32($l4 + 1344, 267239);
F297::run(($l4 + 1288) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 1344) & 0xFFFFFFFF);
F314::run(($l4 + 720) & 0xFFFFFFFF, ($l4 + 1288) & 0xFFFFFFFF, 264762, 0, 4, 0);
$t72 = __loadI64($l4 + 736);
$l35 = $t72;
$t73 = __loadI64($l4 + 728);
$l30 = $t73;
$t74 = __loadI32($l4 + 724);
$l28 = $t74;
$t75 = __loadI32($l4 + 720);
$l40 = $t75;
do {
$t76 = __loadI328U($l4 + 1288);
$t77 = ($t76 < 2);
if ($t77) { break 1; }
F292::run(($l4 + 1288) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 1500, $l28);
__storeI32($l4 + 1496, $l40);
__storeI64($l4 + 1512, $l35);
__storeI64($l4 + 1504, $l30);
$l41 = (int)(($l35 < -6917529027641081856));
$l30 = __add64((($l41) ? ((__shru64($l35, 56)) & 31) : $l30), -3);
$l42 = ($l30 & 0xFFFFFFFF);
do {
do {
$l43 = (int)(__ltu64(2, $l30));
$t78 = $l43;
if ($t78) { break 1; }
do {
do {
do {
$t79 = $l42;
if ($t79 === 0) { break 3; } elseif ($t79 === 1) { break 1; } elseif ($t79 === 2) { break 2; } else { break 3; }
} while (false);
$t80 = __loadI32((($l41) ? (($l4 + 1496) & 0xFFFFFFFF) : $l40));
$t81 = ($t80 !== 1952867692);
if ($t81) { break 3; }
$l44 = $l10 - $l24;
break 4;
} while (false);
$t82 = F20::run(($l41) ? (($l4 + 1496) & 0xFFFFFFFF) : $l40, 264594, 5);
$t83 = $t82;
if ($t83) { break 2; }
$l44 = $l27;
break 3;
} while (false);
$t84 = F20::run(($l41) ? (($l4 + 1496) & 0xFFFFFFFF) : $l40, 266919, 3);
$t85 = $t84;
if ($t85) { break 1; }
$l44 = $l26;
break 2;
} while (false);
$l44 = $l25;
} while (false);
$t86 = (($l19 & 1) === 0);
if ($t86) { break 2; }
$l45 = 1.0;
$l29 = 0;
$t87 = F1348::run(($l4 + 1496) & 0xFFFFFFFF);
$l28 = $t87;
do {
$t88 = __ltu64(1, $l30);
if ($t88) { break 1; }
do {
do {
do {
$t89 = $l42;
if ($t89 === 0) { break 2; } elseif ($t89 === 1) { break 1; } else { break 2; }
} while (false);
$t90 = __loadI32((($l41) ? (($l4 + 1496) & 0xFFFFFFFF) : $l40));
$t91 = ($t90 === 1952867692);
if ($t91) { break 2; }
break 3;
} while (false);
$t92 = F20::run(($l41) ? (($l4 + 1496) & 0xFFFFFFFF) : $l40, 266919, 3);
$t93 = $t92;
if ($t93) { break 2; }
} while (false);
$l45 = -1.0;
$l29 = 1;
} while (false);
__storeI64($l4 + 3232, 0);
__storeI64($l4 + 3224, 8);
__storeI32($l4 + 3220, 0);
__storeI32($l4 + 3216, 270609);
F297::run(($l4 + 4120) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 3216) & 0xFFFFFFFF);
__storeI64($l4 + 3152, 0);
__storeI64($l4 + 3144, 9);
__storeI32($l4 + 3140, 0);
__storeI32($l4 + 3136, 270599);
F297::run(($l4 + 4064) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 3136) & 0xFFFFFFFF);
__storeI64($l4 + 3072, 0);
__storeI64($l4 + 3064, 8);
__storeI32($l4 + 3060, 0);
__storeI32($l4 + 3056, 268691);
F297::run(($l4 + 4008) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 3056) & 0xFFFFFFFF);
__storeI64($l4 + 2992, 0);
__storeI64($l4 + 2984, 9);
__storeI32($l4 + 2980, 0);
__storeI32($l4 + 2976, 268375);
F297::run(($l4 + 3952) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 2976) & 0xFFFFFFFF);
__storeI64($l4 + 2968, 0);
__storeI64($l4 + 2960, 6);
__storeI32($l4 + 2956, 0);
__storeI32($l4 + 2952, 267382);
F297::run(($l4 + 3560) & 0xFFFFFFFF, ($l4 + 3952) & 0xFFFFFFFF, ($l4 + 2952) & 0xFFFFFFFF);
$t94 = F302::run(($l4 + 3560) & 0xFFFFFFFF, 7.0);
$l36 = $t94;
do {
$t95 = __loadI328U($l4 + 3560);
$t96 = ($t95 < 2);
if ($t96) { break 1; }
F292::run(($l4 + 3560) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2888, 0);
__storeI64($l4 + 2880, 8);
__storeI32($l4 + 2876, 0);
__storeI32($l4 + 2872, 269864);
F297::run(($l4 + 3424) & 0xFFFFFFFF, ($l4 + 3952) & 0xFFFFFFFF, ($l4 + 2872) & 0xFFFFFFFF);
__storeI64($l4 + 2808, 0);
__storeI64($l4 + 2800, 8);
__storeI32($l4 + 2796, 0);
__storeI32($l4 + 2792, 269864);
F297::run(($l4 + 3504) & 0xFFFFFFFF, ($l4 + 1616) & 0xFFFFFFFF, ($l4 + 2792) & 0xFFFFFFFF);
$t97 = F302::run(($l4 + 3504) & 0xFFFFFFFF, 12.0);
$l37 = $t97;
do {
$t98 = __loadI328U($l4 + 3504);
$t99 = ($t98 < 2);
if ($t99) { break 1; }
F292::run(($l4 + 3504) & 0xFFFFFFFF);
} while (false);
$t100 = F302::run(($l4 + 3424) & 0xFFFFFFFF, $l37);
$l46 = $t100;
do {
$t101 = __loadI328U($l4 + 3424);
$t102 = ($t101 < 2);
if ($t102) { break 1; }
F292::run(($l4 + 3424) & 0xFFFFFFFF);
} while (false);
$l36 = $l45 * $l36;
__storeI64($l4 + 2728, 0);
__storeI64($l4 + 2720, 5);
__storeI32($l4 + 2716, 0);
__storeI32($l4 + 2712, 265654);
F297::run(($l4 + 3896) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 2712) & 0xFFFFFFFF);
__storeI64($l4 + 2648, 0);
__storeI64($l4 + 2640, 8);
__storeI32($l4 + 2636, 0);
__storeI32($l4 + 2632, 266962);
F297::run(($l4 + 3320) & 0xFFFFFFFF, ($l4 + 3952) & 0xFFFFFFFF, ($l4 + 2632) & 0xFFFFFFFF);
$t103 = __loadI328U($l4 + 3320);
$l31 = $t103;
$t104 = __loadI328U($l4 + 3328);
$l47 = ((int)(($l31 !== 1))) | $t104;
do {
$t105 = ($l31 < 2);
if ($t105) { break 1; }
F292::run(($l4 + 3320) & 0xFFFFFFFF);
} while (false);
$l48 = ($l29) ? 3 : 5;
$l49 = ($l29) ? 271677 : 263733;
$l50 = $l44 + $l36;
$l51 = $l50 + (($l45 * $l46) * (0.5));
$l52 = $l46 * (0.6);
$l53 = -100000.0;
$l54 = 0.0;
$l32 = 0;
$l47 = $l47 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l32;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t106 = F313::run(($l4 + 3896) & 0xFFFFFFFF);
$t107 = !__ltu64($l30, $t106);
if ($t107) { break 1; }
F305::run(($l4 + 3840) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, $l30);
__storeI64($l4 + 2520, 0);
__storeI64($l4 + 2512, 2);
__storeI32($l4 + 2508, 0);
__storeI32($l4 + 2504, 265126);
F297::run(($l4 + 3240) & 0xFFFFFFFF, ($l4 + 3840) & 0xFFFFFFFF, ($l4 + 2504) & 0xFFFFFFFF);
$t108 = F302::run(($l4 + 3240) & 0xFFFFFFFF, 0.0);
$l36 = $t108;
do {
$t109 = __loadI328U($l4 + 3240);
$t110 = ($t109 < 2);
if ($t110) { break 1; }
F292::run(($l4 + 3240) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2496, 0);
__storeI64($l4 + 2488, 4);
__storeI32($l4 + 2484, 0);
__storeI32($l4 + 2480, 263330);
$l37 = $l12 * $l36;
$l36 = $l13 * ((1.0) - $l36);
F297::run(($l4 + 3160) & 0xFFFFFFFF, ($l4 + 4064) & 0xFFFFFFFF, ($l4 + 2480) & 0xFFFFFFFF);
$t111 = __loadI328U($l4 + 3160);
$l29 = $t111;
$t112 = __loadI328U($l4 + 3168);
$l31 = ((int)(($l29 === 1))) & $t112;
do {
$t113 = ($l29 < 2);
if ($t113) { break 1; }
F292::run(($l4 + 3160) & 0xFFFFFFFF);
} while (false);
$l37 = $l10 + $l37;
$l36 = $l11 + $l36;
$t114 = ($l31 === 0);
if ($t114) { break 4; }
__storeI64($l4 + 2472, 0);
__storeI64($l4 + 2464, 9);
__storeI32($l4 + 2460, 0);
__storeI32($l4 + 2456, 270826);
F297::run(($l4 + 3784) & 0xFFFFFFFF, ($l4 + 4064) & 0xFFFFFFFF, ($l4 + 2456) & 0xFFFFFFFF);
$t115 = $l28 & 1;
if ($t115) { break 2; }
__storeI64($l4 + 2424, 0);
__storeI64($l4 + 2416, 7);
__storeI32($l4 + 2412, 0);
__storeI32($l4 + 2408, 272289);
F618::run($l0, $l37, $l11, $l37, $l15, ($l4 + 3784) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF);
$t116 = __loadI328U($l4 + 3784);
$t117 = ($t116 >= 2);
if ($t117) { break 3; }
break 4;
} while (false);
do {
$t118 = __loadI328U($l4 + 3896);
$t119 = ($t118 < 2);
if ($t119) { break 1; }
F292::run(($l4 + 3896) & 0xFFFFFFFF);
} while (false);
do {
$t120 = __loadI328U($l4 + 3952);
$t121 = ($t120 < 2);
if ($t121) { break 1; }
F292::run(($l4 + 3952) & 0xFFFFFFFF);
} while (false);
do {
$t122 = __loadI328U($l4 + 4008);
$t123 = ($t122 < 2);
if ($t123) { break 1; }
F292::run(($l4 + 4008) & 0xFFFFFFFF);
} while (false);
do {
$t124 = __loadI328U($l4 + 4064);
$t125 = ($t124 < 2);
if ($t125) { break 1; }
F292::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2160, 0);
__storeI64($l4 + 2152, 4);
__storeI32($l4 + 2148, 0);
__storeI32($l4 + 2144, 263330);
F297::run(($l4 + 2656) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 2144) & 0xFFFFFFFF);
$t126 = __loadI328U($l4 + 2656);
$l29 = $t126;
$t127 = __loadI328U($l4 + 2664);
$l31 = ((int)(($l29 !== 1))) | $t127;
do {
$t128 = ($l29 < 2);
if ($t128) { break 1; }
F292::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
$t129 = (($l31 & 1) === 0);
if ($t129) { break 5; }
__storeI64($l4 + 2136, 0);
__storeI64($l4 + 2128, 9);
__storeI32($l4 + 2124, 0);
__storeI32($l4 + 2120, 270826);
F297::run(($l4 + 3672) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 2120) & 0xFFFFFFFF);
do {
$t130 = __loadI328U($l4 + 4120);
$t131 = ($t130 < 2);
if ($t131) { break 1; }
F292::run(($l4 + 4120) & 0xFFFFFFFF);
} while (false);
$t132 = $l28 & 1;
if ($t132) { break 6; }
__storeI64($l4 + 2112, 0);
__storeI64($l4 + 2104, 7);
__storeI32($l4 + 2100, 0);
__storeI32($l4 + 2096, 300992);
F618::run($l0, $l10, $l44, $l16, $l44, ($l4 + 3672) & 0xFFFFFFFF, ($l4 + 2096) & 0xFFFFFFFF);
$t133 = __loadI328U($l4 + 3672);
$t134 = ($t133 < 2);
if ($t134) { break 8; }
$l29 = ($l4 + 3672) & 0xFFFFFFFF;
break 7;
} while (false);
__storeI64($l4 + 2448, 0);
__storeI64($l4 + 2440, 7);
__storeI32($l4 + 2436, 0);
__storeI32($l4 + 2432, 272289);
F618::run($l0, $l10, $l36, $l16, $l36, ($l4 + 3784) & 0xFFFFFFFF, ($l4 + 2432) & 0xFFFFFFFF);
$t135 = __loadI328U($l4 + 3784);
$t136 = ($t135 < 2);
if ($t136) { break 2; }
} while (false);
F292::run(($l4 + 3784) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2400, 0);
__storeI64($l4 + 2392, 4);
__storeI32($l4 + 2388, 0);
__storeI32($l4 + 2384, 263330);
F297::run(($l4 + 3080) & 0xFFFFFFFF, ($l4 + 4008) & 0xFFFFFFFF, ($l4 + 2384) & 0xFFFFFFFF);
$t137 = __loadI328U($l4 + 3080);
$l29 = $t137;
$t138 = __loadI328U($l4 + 3088);
$l31 = ((int)(($l29 !== 1))) | $t138;
do {
$t139 = ($l29 < 2);
if ($t139) { break 1; }
F292::run(($l4 + 3080) & 0xFFFFFFFF);
} while (false);
do {
$t140 = (($l31 & 1) === 0);
if ($t140) { break 1; }
__storeI64($l4 + 2376, 0);
__storeI64($l4 + 2368, 6);
__storeI32($l4 + 2364, 0);
__storeI32($l4 + 2360, 268899);
F297::run(($l4 + 3000) & 0xFFFFFFFF, ($l4 + 4008) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF);
$t141 = F302::run(($l4 + 3000) & 0xFFFFFFFF, 4.0);
$l38 = $t141;
do {
$t142 = __loadI328U($l4 + 3000);
$t143 = ($t142 < 2);
if ($t143) { break 1; }
F292::run(($l4 + 3000) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2352, 0);
__storeI64($l4 + 2344, 9);
__storeI32($l4 + 2340, 0);
__storeI32($l4 + 2336, 270826);
$l38 = $l44 + ($l45 * $l38);
F297::run(($l4 + 3728) & 0xFFFFFFFF, ($l4 + 4008) & 0xFFFFFFFF, ($l4 + 2336) & 0xFFFFFFFF);
do {
do {
$t144 = $l28 & 1;
if ($t144) { break 1; }
__storeI64($l4 + 2304, 0);
__storeI64($l4 + 2296, 7);
__storeI32($l4 + 2292, 0);
__storeI32($l4 + 2288, 300992);
F618::run($l0, $l37, $l44, $l37, $l38, ($l4 + 3728) & 0xFFFFFFFF, ($l4 + 2288) & 0xFFFFFFFF);
$t145 = __loadI328U($l4 + 3728);
$t146 = ($t145 >= 2);
if ($t146) { break 2; }
break 3;
} while (false);
__storeI64($l4 + 2328, 0);
__storeI64($l4 + 2320, 7);
__storeI32($l4 + 2316, 0);
__storeI32($l4 + 2312, 300992);
F618::run($l0, $l44, $l36, $l38, $l36, ($l4 + 3728) & 0xFFFFFFFF, ($l4 + 2312) & 0xFFFFFFFF);
$t147 = __loadI328U($l4 + 3728);
$t148 = ($t147 < 2);
if ($t148) { break 2; }
} while (false);
F292::run(($l4 + 3728) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2280, 0);
__storeI64($l4 + 2272, 4);
__storeI32($l4 + 2268, 0);
__storeI32($l4 + 2264, 263330);
F297::run(($l4 + 2896) & 0xFFFFFFFF, ($l4 + 3952) & 0xFFFFFFFF, ($l4 + 2264) & 0xFFFFFFFF);
$t149 = __loadI328U($l4 + 2896);
$l29 = $t149;
$t150 = __loadI328U($l4 + 2904);
$l31 = ((int)(($l29 !== 1))) | $t150;
do {
$t151 = ($l29 < 2);
if ($t151) { break 1; }
F292::run(($l4 + 2896) & 0xFFFFFFFF);
} while (false);
do {
do {
$t152 = (($l31 & 1) === 0);
if ($t152) { break 1; }
__storeI64($l4 + 2256, 0);
__storeI64($l4 + 2248, 5);
__storeI32($l4 + 2244, 0);
__storeI32($l4 + 2240, 268369);
F297::run(($l4 + 3672) & 0xFFFFFFFF, ($l4 + 3840) & 0xFFFFFFFF, ($l4 + 2240) & 0xFFFFFFFF);
do {
$t153 = __loadI328U($l4 + 3840);
$t154 = ($t153 < 2);
if ($t154) { break 1; }
F292::run(($l4 + 3840) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2816) & 0xFFFFFFFF, ($l4 + 3672) & 0xFFFFFFFF, 56);
F314::run(($l4 + 672) & 0xFFFFFFFF, ($l4 + 2816) & 0xFFFFFFFF, 309776, 0, 0, 0);
$t155 = __loadI64($l4 + 688);
$l33 = $t155;
$t156 = __loadI64($l4 + 680);
$l34 = $t156;
$t157 = __loadI32($l4 + 676);
$l29 = $t157;
$t158 = __loadI32($l4 + 672);
$l31 = $t158;
do {
$t159 = __loadI328U($l4 + 2816);
$t160 = ($t159 < 2);
if ($t160) { break 1; }
F292::run(($l4 + 2816) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3496, $l33);
__storeI64($l4 + 3488, $l34);
__storeI32($l4 + 3484, $l29);
__storeI32($l4 + 3480, $l31);
$t161 = F331::run(($l4 + 3480) & 0xFFFFFFFF);
$t162 = F318::run($l6, (($l46 * (__u64tof($t161))) * (0.3)) + (2.0));
$l38 = $t162;
$t163 = F620::run($l37, $l38, $l2 - $l38);
$l39 = $t163;
__storeI64($l4 + 2232, 0);
__storeI64($l4 + 2224, 6);
__storeI32($l4 + 2220, 0);
__storeI32($l4 + 2216, 270181);
F297::run(($l4 + 2736) & 0xFFFFFFFF, ($l4 + 3952) & 0xFFFFFFFF, ($l4 + 2216) & 0xFFFFFFFF);
$t164 = F302::run(($l4 + 2736) & 0xFFFFFFFF, 0.0);
$l55 = $t164;
do {
$t165 = __loadI328U($l4 + 2736);
$t166 = ($t165 < 2);
if ($t166) { break 1; }
F292::run(($l4 + 2736) & 0xFFFFFFFF);
} while (false);
$l37 = $l52;
do {
$l29 = $l28 & 1;
$t167 = $l29;
if ($t167) { break 1; }
$t168 = F323::run(__fdiv(($l55 * (3.141592653589793)), (180.0)));
$l37 = $l38 * (\abs($t168));
} while (false);
$t169 = $l47;
if ($t169) { break 2; }
$l30 = $l32;
break 8;
} while (false);
$t170 = __loadI328U($l4 + 3840);
$t171 = ($t170 < 2);
if ($t171) { break 8; }
F292::run(($l4 + 3840) & 0xFFFFFFFF);
break 8;
} while (false);
$t172 = (((int)(((\abs(((($l29) ? $l36 : $l39) - $l53))) < (($l54 + $l37) + (2.0))))) === 0);
if ($t172) { break 6; }
do {
$t173 = __loadI64($l4 + 3496);
$t174 = ($t173 < 1);
if ($t174) { break 1; }
F61::run(($l4 + 3480) & 0xFFFFFFFF);
} while (false);
$l30 = __add64($l30, 1);
continue 1;
}
} while (false);
$t175 = __loadI328U($l4 + 4120);
$t176 = ($t175 < 2);
if ($t176) { break 3; }
$l29 = ($l4 + 4120) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l4 + 2112, 0);
__storeI64($l4 + 2104, 7);
__storeI32($l4 + 2100, 0);
__storeI32($l4 + 2096, 300992);
F618::run($l0, $l44, $l11, $l44, $l15, ($l4 + 3672) & 0xFFFFFFFF, ($l4 + 2096) & 0xFFFFFFFF);
$t177 = __loadI328U($l4 + 3672);
$t178 = ($t177 < 2);
if ($t178) { break 2; }
$l29 = ($l4 + 3672) & 0xFFFFFFFF;
} while (false);
F292::run($l29);
} while (false);
__storeI64($l4 + 2088, 0);
__storeI64($l4 + 2080, 4);
__storeI32($l4 + 2076, 0);
__storeI32($l4 + 2072, 270674);
F297::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 2072) & 0xFFFFFFFF);
F314::run(($l4 + 696) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 309776, 0, 0, 0);
$t179 = __loadI64($l4 + 712);
$l34 = $t179;
__storeI64($l4 + 3312, $l34);
$t180 = __loadI64($l4 + 704);
$l33 = $t180;
__storeI64($l4 + 3304, $l33);
$t181 = __loadI64($l4 + 696);
__storeI64($l4 + 3296, $t181);
$l30 = $l34;
do {
$t182 = __loadI328U($l4 + 2576);
$t183 = ($t182 < 2);
if ($t183) { break 1; }
F292::run(($l4 + 2576) & 0xFFFFFFFF);
$t184 = __loadI64($l4 + 3312);
$l30 = $t184;
$t185 = __loadI64($l4 + 3304);
$l33 = $t185;
} while (false);
do {
do {
do {
$t186 = (((($l30 < -6917529027641081856)) ? ((__shru64($l30, 56)) & 31) : $l33) !== 0);
if ($t186) { break 1; }
$t187 = ($l34 < 1);
if ($t187) { break 3; }
break 2;
} while (false);
__storeI64($l4 + 2064, 0);
__storeI64($l4 + 2056, 9);
__storeI32($l4 + 2052, 0);
__storeI32($l4 + 2048, 270836);
F297::run(($l4 + 3616) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF, ($l4 + 2048) & 0xFFFFFFFF);
__storeI64($l4 + 2040, 0);
__storeI64($l4 + 2032, 8);
__storeI32($l4 + 2028, 0);
__storeI32($l4 + 2024, 269864);
F297::run(($l4 + 1968) & 0xFFFFFFFF, ($l4 + 3616) & 0xFFFFFFFF, ($l4 + 2024) & 0xFFFFFFFF);
$t188 = F302::run(($l4 + 1968) & 0xFFFFFFFF, 12.0);
$l36 = $t188;
do {
$t189 = __loadI328U($l4 + 1968);
$t190 = ($t189 < 2);
if ($t190) { break 1; }
F292::run(($l4 + 1968) & 0xFFFFFFFF);
} while (false);
$l36 = $l44 + ($l45 * (($l3 + ($l36 * (-0.5))) + (-3.0)));
do {
$t191 = $l28 & 1;
if ($t191) { break 1; }
__storeI64($l4 + 1904, 0);
__storeI64($l4 + 1896, 6);
__storeI32($l4 + 1892, 0);
__storeI32($l4 + 1888, 270936);
__storeI64($l4 + 1768, 0);
__storeI64($l4 + 1760, 7);
__storeI32($l4 + 1756, 0);
__storeI32($l4 + 1752, 300981);
F324::run($l0, ($l4 + 3296) & 0xFFFFFFFF, $l18, $l36, ($l4 + 1888) & 0xFFFFFFFF, ($l4 + 3616) & 0xFFFFFFFF, ($l4 + 1616) & 0xFFFFFFFF, 12.0, ($l4 + 1752) & 0xFFFFFFFF);
do {
$t192 = __loadI328U($l4 + 3616);
$t193 = ($t192 < 2);
if ($t193) { break 1; }
F292::run(($l4 + 3616) & 0xFFFFFFFF);
} while (false);
$t194 = __loadI64($l4 + 3312);
$t195 = ($t194 >= 1);
if ($t195) { break 2; }
break 3;
} while (false);
__fill($__bloodpdfEngineM, ($l4 + 2528) & 0xFFFFFFFF, 0, 48);
__storeI64($l4 + 1960, 0);
__storeI64($l4 + 1952, 6);
__storeI32($l4 + 1948, 0);
__storeI32($l4 + 1944, 270181);
F1312::run(($l4 + 1888) & 0xFFFFFFFF, $l45 * (-90.0));
F629::run(($l4 + 2528) & 0xFFFFFFFF, ($l4 + 1944) & 0xFFFFFFFF, ($l4 + 1888) & 0xFFFFFFFF);
do {
$t196 = __loadI328U($l4 + 1888);
$t197 = ($t196 < 2);
if ($t197) { break 1; }
F292::run(($l4 + 1888) & 0xFFFFFFFF);
} while (false);
$t198 = __loadI64($l4 + 2528);
__storeI64($l9, $t198);
$t199 = __loadI64($l4 + 2536);
__storeI64($l9 + 8, $t199);
$t200 = __loadI64($l4 + 2544);
__storeI64($l9 + 16, $t200);
$t201 = __loadI64($l7);
__storeI64($l8, $t201);
$t202 = __loadI64($l7 + 8);
__storeI64($l8 + 8, $t202);
$t203 = __loadI64($l7 + 16);
__storeI64($l8 + 16, $t203);
__storeI64($l4 + 1824, 0);
__storeI64($l4 + 1816, 6);
__storeI32($l4 + 1812, 0);
__storeI32($l4 + 1808, 270936);
__storeI328($l4 + 1832, 5);
F328::run(($l4 + 1752) & 0xFFFFFFFF, ($l4 + 3616) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF);
F292::run(($l4 + 1832) & 0xFFFFFFFF);
do {
$t204 = __loadI328U($l4 + 3616);
$t205 = ($t204 < 2);
if ($t205) { break 1; }
F292::run(($l4 + 3616) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1744, 0);
__storeI64($l4 + 1736, 7);
__storeI32($l4 + 1732, 0);
__storeI32($l4 + 1728, 300981);
F324::run($l0, ($l4 + 3296) & 0xFFFFFFFF, $l36, $l17, ($l4 + 1808) & 0xFFFFFFFF, ($l4 + 1752) & 0xFFFFFFFF, ($l4 + 1616) & 0xFFFFFFFF, 12.0, ($l4 + 1728) & 0xFFFFFFFF);
do {
$t206 = __loadI328U($l4 + 1752);
$t207 = ($t206 < 2);
if ($t207) { break 1; }
F292::run(($l4 + 1752) & 0xFFFFFFFF);
} while (false);
$t208 = __loadI64($l4 + 3312);
$t209 = ($t208 <= 0);
if ($t209) { break 2; }
} while (false);
F61::run(($l4 + 3296) & 0xFFFFFFFF);
} while (false);
$t210 = __loadI328U($l4 + 1520);
$t211 = ($t210 >= 2);
if ($t211) { break 6; }
break 7;
} while (false);
do {
do {
$t212 = ($l29 === 0);
if ($t212) { break 1; }
__storeI64($l4 + 3416, 0);
__storeI64($l4 + 3408, $l48);
__storeI32($l4 + 3404, 0);
__storeI32($l4 + 3400, $l49);
__storeI64($l4 + 2208, 0);
__storeI64($l4 + 2200, 7);
__storeI32($l4 + 2196, 0);
__storeI32($l4 + 2192, 301302);
F324::run($l0, ($l4 + 3480) & 0xFFFFFFFF, $l50, $l36, ($l4 + 3400) & 0xFFFFFFFF, ($l4 + 3952) & 0xFFFFFFFF, ($l4 + 1616) & 0xFFFFFFFF, $l46, ($l4 + 2192) & 0xFFFFFFFF);
do {
$t213 = __loadI64($l4 + 3416);
$t214 = ($t213 < 1);
if ($t214) { break 1; }
F61::run(($l4 + 3400) & 0xFFFFFFFF);
} while (false);
$t215 = __loadI64($l4 + 3496);
$t216 = ($t215 < 1);
if ($t216) { break 2; }
F61::run(($l4 + 3480) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 3392, 0);
__storeI32($l4 + 3380, 0);
__storeI64($l4 + 2184, 0);
__storeI64($l4 + 2176, 7);
__storeI32($l4 + 2172, 0);
__storeI32($l4 + 2168, 301302);
$l29 = (int)((($l45 * $l55) > (0.0)));
$l31 = (int)(($l55 == (0.0)));
__storeI64($l4 + 3384, ($l31) ? 6 : (($l29) ? 3 : 5));
__storeI32($l4 + 3376, ($l31) ? 270936 : (($l29) ? 271677 : 263733));
F324::run($l0, ($l4 + 3480) & 0xFFFFFFFF, $l39, $l51, ($l4 + 3376) & 0xFFFFFFFF, ($l4 + 3952) & 0xFFFFFFFF, ($l4 + 1616) & 0xFFFFFFFF, $l46, ($l4 + 2168) & 0xFFFFFFFF);
do {
$t217 = __loadI64($l4 + 3392);
$t218 = ($t217 < 1);
if ($t218) { break 1; }
F61::run(($l4 + 3376) & 0xFFFFFFFF);
} while (false);
do {
$t219 = __loadI64($l4 + 3496);
$t220 = ($t219 < 1);
if ($t220) { break 1; }
F61::run(($l4 + 3480) & 0xFFFFFFFF);
} while (false);
$l54 = $l37;
$l53 = $l39;
break 2;
} while (false);
$l54 = $l37;
$l53 = $l36;
} while (false);
$l32 = __add64($l30, 1);
continue 1;
}
} while (false);
$l14 = __add64($l14, 1);
$t221 = $l19 & 1;
if ($t221) { continue 9; }
$t222 = F319::run($l24, $l5);
$l3 = $t222;
$t223 = F319::run($l22, $l5);
$l36 = $t223;
$t224 = __loadF64($l4 + 1584);
$l37 = $t224;
$t225 = __loadF64($l4 + 1600);
$l10 = $l3 + $l37;
$t226 = F319::run($l23, $l5);
$t227 = F319::run(1.0, (($l37 + $t225) - $l10) - $t226);
$l12 = $t227;
$t228 = __loadF64($l4 + 1592);
$l3 = $t228;
$t229 = __loadF64($l4 + 1608);
$l11 = $l36 + $l3;
$t230 = F319::run($l20, $l5);
$t231 = F319::run(1.0, (($l3 + $t229) - $l11) - $t230);
$l13 = $t231;
continue 11;
} while (false);
$t232 = __loadI328U($l4 + 1520);
$t233 = ($t232 < 2);
if ($t233) { break 2; }
} while (false);
F292::run(($l4 + 1520) & 0xFFFFFFFF);
} while (false);
$l29 = 0;
$t234 = $l43;
if ($t234) { break 3; }
$l28 = ($l41) ? (($l4 + 1496) & 0xFFFFFFFF) : $l40;
do {
do {
$t235 = $l42;
if ($t235 === 0) { break 2; } elseif ($t235 === 1) { break 1; } elseif ($t235 === 2) { break 4; } else { break 2; }
} while (false);
$t236 = __loadI32($l28);
$t237 = ($t236 !== 1952867692);
if ($t237) { break 4; }
do {
$t238 = ($l35 < 1);
if ($t238) { break 1; }
F61::run(($l4 + 1496) & 0xFFFFFFFF);
} while (false);
$l24 = $l24 + $l3;
continue 2;
} while (false);
break;
}
$t239 = F20::run($l28, 266919, 3);
$l29 = (int)(($t239 === 0));
break 2;
} while (false);
$t240 = F20::run($l28, 264594, 5);
$t241 = $t240;
if ($t241) { break 1; }
do {
$t242 = ($l35 < 1);
if ($t242) { break 1; }
F61::run(($l4 + 1496) & 0xFFFFFFFF);
} while (false);
$l23 = $l23 + $l3;
continue 2;
} while (false);
break;
}
do {
$t243 = ($l35 < 1);
if ($t243) { break 1; }
F61::run(($l4 + 1496) & 0xFFFFFFFF);
} while (false);
$l22 = ($l29) ? ($l22 + $l3) : $l22;
$l20 = ($l29) ? $l20 : ($l20 + $l3);
continue 1;
}
break;
}
} while (false);
break;
}
do {
$t244 = __loadI328U($l4 + 1616);
$t245 = ($t244 < 2);
if ($t245) { break 1; }
F292::run(($l4 + 1616) & 0xFFFFFFFF);
} while (false);
do {
$t246 = __loadI328U($l4 + 1672);
$t247 = ($t246 < 2);
if ($t247) { break 1; }
F292::run(($l4 + 1672) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1272, 4607182418800017408);
__storeI64($l4 + 1264, 4607182418800017408);
__storeI64($l4 + 1256, 4607182418800017408);
__storeI64($l4 + 1248, 0);
__storeI64($l4 + 1240, 4607182418800017408);
__storeI64($l4 + 1232, 0);
__storeI3216($l4 + 1280, 0);
__storeF64($l4 + 1224, $l13);
__storeF64($l4 + 1216, $l12);
__storeF64($l4 + 1208, $l11);
__storeF64($l4 + 1200, $l10);
__storeI64($l4 + 960, 0);
__storeI64($l4 + 952, 11);
__storeI32($l4 + 948, 0);
__storeI32($l4 + 944, 265491);
F297::run(($l4 + 1144) & 0xFFFFFFFF, $l1, ($l4 + 944) & 0xFFFFFFFF);
F1349::run($l0, ($l4 + 1200) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, 1);
__storeI64($l4 + 936, 0);
__storeI64($l4 + 928, 18);
__storeI32($l4 + 924, 0);
__storeI32($l4 + 920, 263381);
F297::run(($l4 + 864) & 0xFFFFFFFF, $l1, ($l4 + 920) & 0xFFFFFFFF);
F325::run($l0, ($l4 + 864) & 0xFFFFFFFF);
do {
$t248 = __loadI328U($l4 + 864);
$t249 = ($t248 < 2);
if ($t249) { break 1; }
F292::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 856, 0);
__storeI64($l4 + 848, 6);
__storeI32($l4 + 844, 0);
__storeI32($l4 + 840, 265825);
F297::run(($l4 + 1088) & 0xFFFFFFFF, $l1, ($l4 + 840) & 0xFFFFFFFF);
__storeI64($l4 + 1080, 0);
__storeI64($l4 + 1072, 0);
__storeI64($l4 + 1064, 0);
__storeI64($l4 + 1056, 0);
__storeI64($l4 + 1024, 0);
__storeI64($l4 + 1032, 0);
__storeI64($l4 + 1040, 0);
__storeI64($l4 + 1048, 0);
$l56 = (($l4 + 3240) & 0xFFFFFFFF);
$l57 = (($l4 + 3320) & 0xFFFFFFFF);
$l58 = (($l4 + 2736) & 0xFFFFFFFF);
$l59 = (($l4 + 2816) & 0xFFFFFFFF);
$l60 = (($l4 + 2896) & 0xFFFFFFFF);
$l61 = (($l4 + 3000) & 0xFFFFFFFF);
$l62 = (($l4 + 3080) & 0xFFFFFFFF);
$l63 = (($l4 + 3160) & 0xFFFFFFFF);
$l48 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t250 = F313::run(($l4 + 1088) & 0xFFFFFFFF);
$t251 = !__ltu64($l48, $t250);
if ($t251) { break 1; }
F305::run(($l4 + 968) & 0xFFFFFFFF, ($l4 + 1088) & 0xFFFFFFFF, $l48);
__storeI64($l4 + 1536, 0);
__storeI64($l4 + 1528, 9);
__storeI32($l4 + 1524, 0);
__storeI32($l4 + 1520, 270846);
F297::run(($l4 + 4120) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF);
do {
$t252 = F1350::run(($l4 + 4120) & 0xFFFFFFFF);
$t253 = $t252 & 1;
if ($t253) { break 1; }
$t254 = __loadI328U($l4 + 4120);
$t255 = ($t254 < 2);
if ($t255) { break 4; }
F292::run(($l4 + 4120) & 0xFFFFFFFF);
break 4;
} while (false);
__storeI64($l4 + 1384, 0);
__storeI64($l4 + 1376, 10);
__storeI32($l4 + 1372, 0);
__storeI32($l4 + 1368, 268401);
F297::run(($l4 + 3952) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 1368) & 0xFFFFFFFF);
$t256 = __loadI328U($l4 + 3960);
$l28 = $t256;
do {
$t257 = __loadI328U($l4 + 3952);
$l29 = $t257;
$t258 = ($l29 < 2);
if ($t258) { break 1; }
F292::run(($l4 + 3952) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1304, 0);
__storeI64($l4 + 1296, 5);
__storeI32($l4 + 1292, 0);
__storeI32($l4 + 1288, 266142);
F297::run(($l4 + 3896) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 1288) & 0xFFFFFFFF);
F314::run(($l4 + 648) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, 272180, 0, 7, 0);
$t259 = __loadI64($l4 + 664);
$l21 = $t259;
__storeI64($l4 + 2672, $l21);
$t260 = __loadI64($l4 + 656);
__storeI64($l4 + 2664, $t260);
$t261 = __loadI64($l4 + 648);
__storeI64($l4 + 2656, $t261);
do {
$t262 = __loadI328U($l4 + 3896);
$t263 = ($t262 < 2);
if ($t263) { break 1; }
F292::run(($l4 + 3896) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2544, 0);
__storeI64($l4 + 2536, 7);
__storeI32($l4 + 2532, 0);
__storeI32($l4 + 2528, 262917);
F297::run(($l4 + 3840) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 2528) & 0xFFFFFFFF);
$t264 = F302::run(($l4 + 3840) & 0xFFFFFFFF, 1.0);
$l3 = $t264;
do {
$t265 = __loadI328U($l4 + 3840);
$t266 = ($t265 < 2);
if ($t266) { break 1; }
F292::run(($l4 + 3840) & 0xFFFFFFFF);
} while (false);
$l29 = (int)(($l29 === 1));
F303::run(($l4 + 624) & 0xFFFFFFFF, $l3);
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 5);
__storeI32($l4 + 1588, 0);
__storeI32($l4 + 1584, 270515);
$t267 = __loadI64($l4 + 640);
__storeI64($l4 + 2592, $t267);
$t268 = __loadI64($l4 + 632);
__storeI64($l4 + 2584, $t268);
$t269 = __loadI64($l4 + 624);
__storeI64($l4 + 2576, $t269);
F297::run(($l4 + 3784) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 1584) & 0xFFFFFFFF);
$t270 = __loadI328U($l4 + 3784);
$l31 = $t270;
$t271 = __loadI328U($l4 + 3792);
$l47 = ((int)(($l31 === 1))) & $t271;
do {
$t272 = ($l31 < 2);
if ($t272) { break 1; }
F292::run(($l4 + 3784) & 0xFFFFFFFF);
} while (false);
$l28 = $l29 & $l28;
do {
$t273 = ($l47 === 0);
if ($t273) { break 1; }
do {
$t274 = __loadI328U($l4 + 4120);
$t275 = ($t274 < 2);
if ($t275) { break 1; }
F292::run(($l4 + 4120) & 0xFFFFFFFF);
} while (false);
F1351::run(($l4 + 4064) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 1200) & 0xFFFFFFFF, $l28, 0, 0, 1);
do {
$t276 = __loadI64($l4 + 4088);
$t277 = ($t276 === 0);
if ($t277) { break 1; }
__storeI64($l4 + 3744, 0);
__storeI64($l4 + 3736, 9);
__storeI32($l4 + 3732, 0);
__storeI32($l4 + 3728, 303658);
F89::run($l0, ($l4 + 3728) & 0xFFFFFFFF);
F120::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 4064) & 0xFFFFFFFF);
$t278 = __loadI32($l4 + 320);
$t279 = __loadI64($l4 + 328);
F90::run($l0, $t278, $t279);
F118::run(($l4 + 4064) & 0xFFFFFFFF);
__storeI64($l4 + 4024, 0);
__storeI64($l4 + 4016, 8);
__storeI32($l4 + 4012, 0);
__storeI32($l4 + 4008, 303352);
F299::run(($l4 + 296) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF);
$t280 = __loadI64($l4 + 312);
$l30 = $t280;
__storeI64($l4 + 3688, $l30);
$t281 = __loadI64($l4 + 304);
__storeI64($l4 + 3680, $t281);
$t282 = __loadI64($l4 + 296);
__storeI64($l4 + 3672, $t282);
do {
$t283 = ($l21 < 1);
if ($t283) { break 1; }
F61::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
F300::run(($l4 + 3672) & 0xFFFFFFFF, ($l4 + 4008) & 0xFFFFFFFF);
do {
$t284 = ($l30 < 1);
if ($t284) { break 1; }
F61::run(($l4 + 3672) & 0xFFFFFFFF);
} while (false);
$t285 = __loadI64($l4 + 4016);
$l30 = $t285;
do {
do {
$t286 = __loadI64($l4 + 4024);
$l33 = $t286;
$t287 = ($l33 < 1);
if ($t287) { break 1; }
$l34 = __add64($l30, 16);
$t288 = __ltu64($l33, $l34);
if ($t288) { break 1; }
$t289 = __loadI32($l4 + 4008);
$l28 = ($t289 + (($l30 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t290 = __loadI64(0 + 302923);
__storeI64($l28, $t290);
$t291 = __loadI64(0 + 302931);
__storeI64($l28 + 8, $t291);
__storeI64($l4 + 4016, $l34);
break 2;
} while (false);
__storeI64($l4 + 3336, $l33);
__storeI64($l4 + 3328, $l30);
$t292 = __loadI64($l4 + 4008);
__storeI64($l4 + 3320, $t292);
F301::run(($l4 + 272) & 0xFFFFFFFF, $l57, 302923, 16, 3790236783);
$t293 = __loadI64($l4 + 288);
__storeI64($l4 + 4024, $t293);
$t294 = __loadI64($l4 + 280);
__storeI64($l4 + 4016, $t294);
$t295 = __loadI64($l4 + 272);
__storeI64($l4 + 4008, $t295);
} while (false);
F300::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 4008) & 0xFFFFFFFF);
do {
$t296 = __loadI64($l4 + 2592);
$t297 = ($t296 < 1);
if ($t297) { break 1; }
F61::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
$t298 = __loadI64($l4 + 4016);
$l30 = $t298;
do {
do {
$t299 = __loadI64($l4 + 4024);
$l33 = $t299;
$t300 = ($l33 < 1);
if ($t300) { break 1; }
$l34 = __add64($l30, 3);
$t301 = __ltu64($l33, $l34);
if ($t301) { break 1; }
$t302 = __loadI32($l4 + 4008);
$l28 = ($t302 + (($l30 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t303 = __loadI3216U(0 + 278598);
__storeI3216($l28, $t303);
$t304 = __loadI328U(0 + 278600);
__storeI328($l28 + 2, $t304);
__storeI64($l4 + 4016, $l34);
F89::run($l0, ($l4 + 4008) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 3256, $l33);
__storeI64($l4 + 3248, $l30);
$t305 = __loadI64($l4 + 4008);
__storeI64($l4 + 3240, $t305);
F301::run(($l4 + 248) & 0xFFFFFFFF, $l56, 278598, 3, 3790236783);
$t306 = __loadI64($l4 + 264);
$l30 = $t306;
__storeI64($l4 + 4024, $l30);
$t307 = __loadI64($l4 + 256);
__storeI64($l4 + 4016, $t307);
$t308 = __loadI64($l4 + 248);
__storeI64($l4 + 4008, $t308);
F89::run($l0, ($l4 + 4008) & 0xFFFFFFFF);
$t309 = ($l30 < 1);
if ($t309) { break 6; }
} while (false);
F61::run(($l4 + 4008) & 0xFFFFFFFF);
break 5;
} while (false);
F118::run(($l4 + 4064) & 0xFFFFFFFF);
do {
$t310 = __loadI64($l4 + 2592);
$t311 = ($t310 < 1);
if ($t311) { break 1; }
F61::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
$t312 = ($l21 < 1);
if ($t312) { break 4; }
F61::run(($l4 + 2656) & 0xFFFFFFFF);
break 4;
} while (false);
__storeI64($l4 + 3496, 0);
__storeI64($l4 + 3488, 6);
__storeI32($l4 + 3484, 0);
__storeI32($l4 + 3480, 264939);
F297::run(($l4 + 3728) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 3480) & 0xFFFFFFFF);
F1310::run(($l4 + 608) & 0xFFFFFFFF, ($l4 + 3728) & 0xFFFFFFFF);
$t313 = __loadI64($l4 + 616);
$l30 = $t313;
$t314 = __loadI64($l4 + 608);
$l34 = $t314;
do {
$t315 = __loadI328U($l4 + 3728);
$t316 = ($t315 < 2);
if ($t316) { break 1; }
F292::run(($l4 + 3728) & 0xFFFFFFFF);
} while (false);
do {
$t317 = ($l34 !== 1);
if ($t317) { break 1; }
F305::run(($l4 + 4008) & 0xFFFFFFFF, ($l4 + 1088) & 0xFFFFFFFF, $l30);
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 4008) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, 56);
$t318 = __loadI328U($l4 + 4008);
$t319 = ($t318 <= 1);
if ($t319) { break 2; }
F304::run(($l4 + 4008) & 0xFFFFFFFF);
break 2;
} while (false);
$t320 = __loadI328U($l4 + 1088);
$t321 = ($t320 >= 2);
if ($t321) { break 4; }
break 5;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 4064) & 0xFFFFFFFF, ($l4 + 4008) & 0xFFFFFFFF, 56);
__storeI64($l4 + 3416, 0);
__storeI64($l4 + 3408, 2);
__storeI32($l4 + 3404, 0);
__storeI32($l4 + 3400, 271830);
F297::run(($l4 + 3672) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF);
__storeI64($l4 + 1984, 0);
__storeI64($l4 + 1976, 8);
__storeI32($l4 + 1972, 0);
__storeI32($l4 + 1968, 301554);
F316::run(($l4 + 1968) & 0xFFFFFFFF, $l48);
F298::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 3672) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
$t322 = __loadI64($l4 + 600);
__storeI64($l4 + 3392, $t322);
$t323 = __loadI64($l4 + 592);
__storeI64($l4 + 3384, $t323);
$t324 = __loadI64($l4 + 584);
__storeI64($l4 + 3376, $t324);
do {
$t325 = __loadI328U($l4 + 3672);
$t326 = ($t325 < 2);
if ($t326) { break 1; }
F292::run(($l4 + 3672) & 0xFFFFFFFF);
} while (false);
do {
$t327 = __loadI64($l4 + 1984);
$t328 = ($t327 < 1);
if ($t328) { break 1; }
F61::run(($l4 + 1968) & 0xFFFFFFFF);
} while (false);
F299::run(($l4 + 560) & 0xFFFFFFFF, ($l4 + 3376) & 0xFFFFFFFF);
$t329 = __loadI64($l4 + 576);
__storeI64($l4 + 1904, $t329);
$t330 = __loadI64($l4 + 568);
__storeI64($l4 + 1896, $t330);
$t331 = __loadI64($l4 + 560);
__storeI64($l4 + 1888, $t331);
do {
$t332 = __loadI64($l4 + 3392);
$t333 = ($t332 < 1);
if ($t333) { break 1; }
F61::run(($l4 + 3376) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3312, 0);
__storeI64($l4 + 3304, 7);
__storeI32($l4 + 3300, 0);
__storeI32($l4 + 3296, 270266);
F297::run(($l4 + 3616) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 3296) & 0xFFFFFFFF);
$t334 = __loadI328U($l4 + 3616);
$l29 = $t334;
$t335 = __loadI328U($l4 + 3624);
$l31 = ((int)(($l29 === 1))) & $t335;
do {
$t336 = ($l29 < 2);
if ($t336) { break 1; }
F292::run(($l4 + 3616) & 0xFFFFFFFF);
} while (false);
$l31 = $l28 ^ $l31;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t337 = ($l30 === 2);
if ($t337) { break 1; }
__storeI64($l4 + 1848, 0);
__storeI64($l4 + 1840, 5);
__storeI32($l4 + 1836, 0);
$l29 = (int)(($l30 === 0));
__storeI32($l4 + 1832, ($l29) ? 269884 : 263324);
$l29 = $l31 ^ $l29;
F1351::run(($l4 + 3504) & 0xFFFFFFFF, ($l4 + 4064) & 0xFFFFFFFF, ($l4 + 1200) & 0xFFFFFFFF, $l28, $l29, (int)(($l34 === 0)), 0);
F1351::run(($l4 + 3424) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 1200) & 0xFFFFFFFF, $l28, $l29 ^ 1, 0, 0);
do {
$t338 = __loadI64($l4 + 3528);
$t339 = ($t338 === 0);
if ($t339) { break 1; }
$t340 = __loadI64($l4 + 3448);
$t341 = (((int)(($t340 === 0))) === 0);
if ($t341) { break 3; }
} while (false);
F118::run(($l4 + 3424) & 0xFFFFFFFF);
F118::run(($l4 + 3504) & 0xFFFFFFFF);
$t342 = __loadI64($l4 + 1848);
$t343 = ($t342 < 1);
if ($t343) { break 4; }
$l29 = ($l4 + 1832) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t344 = __loadI64($l4 + 1904);
$t345 = ($t344 < 1);
if ($t345) { break 1; }
F61::run(($l4 + 1888) & 0xFFFFFFFF);
} while (false);
do {
$t346 = __loadI328U($l4 + 4064);
$t347 = ($t346 < 2);
if ($t347) { break 1; }
F292::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
do {
$t348 = __loadI64($l4 + 2592);
$t349 = ($t348 < 1);
if ($t349) { break 1; }
F61::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
do {
$t350 = ($l21 < 1);
if ($t350) { break 1; }
F61::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
$t351 = __loadI328U($l4 + 4120);
$t352 = ($t351 < 2);
if ($t352) { break 5; }
F292::run(($l4 + 4120) & 0xFFFFFFFF);
break 5;
} while (false);
F297::run(($l4 + 3560) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF);
F298::run(($l4 + 536) & 0xFFFFFFFF, ($l4 + 3560) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF);
$t353 = __loadI64($l4 + 552);
$l33 = $t353;
$t354 = __loadI64($l4 + 544);
$l35 = $t354;
$t355 = __loadI32($l4 + 540);
$l29 = $t355;
$t356 = __loadI32($l4 + 536);
$l47 = $t356;
do {
$t357 = __loadI328U($l4 + 3560);
$t358 = ($t357 < 2);
if ($t358) { break 1; }
F292::run(($l4 + 3560) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3232, $l33);
__storeI64($l4 + 3224, $l35);
__storeI32($l4 + 3220, $l29);
__storeI32($l4 + 3216, $l47);
F299::run(($l4 + 512) & 0xFFFFFFFF, ($l4 + 3216) & 0xFFFFFFFF);
$t359 = __loadI64($l4 + 528);
$l33 = $t359;
$t360 = __loadI64($l4 + 520);
$l35 = $t360;
$t361 = __loadI32($l4 + 516);
$l29 = $t361;
$t362 = __loadI32($l4 + 512);
$l47 = $t362;
do {
$t363 = __loadI64($l4 + 3232);
$t364 = ($t363 < 1);
if ($t364) { break 1; }
F61::run(($l4 + 3216) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1768, $l33);
__storeI64($l4 + 1760, $l35);
__storeI32($l4 + 1756, $l29);
__storeI32($l4 + 1752, $l47);
__storeI64($l4 + 1688, 0);
__storeI64($l4 + 1680, 20);
__storeI32($l4 + 1676, 0);
__storeI32($l4 + 1672, 303604);
F300::run(($l4 + 1888) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF);
$t365 = __loadI64($l4 + 1680);
$l33 = $t365;
do {
do {
$t366 = __loadI64($l4 + 1688);
$l35 = $t366;
$t367 = ($l35 < 1);
if ($t367) { break 1; }
$t368 = !__ltu64($l33, $l35);
if ($t368) { break 1; }
$t369 = __loadI32($l4 + 1672);
__storeI328((($t369 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
$l33 = __add64($l33, 1);
break 2;
} while (false);
__storeI64($l4 + 3176, $l35);
__storeI64($l4 + 3168, $l33);
$t370 = __loadI64($l4 + 1672);
__storeI64($l4 + 3160, $t370);
F301::run(($l4 + 488) & 0xFFFFFFFF, $l63, 301597, 1, 3790236783);
$t371 = __loadI64($l4 + 504);
__storeI64($l4 + 1688, $t371);
$t372 = __loadI64($l4 + 488);
__storeI64($l4 + 1672, $t372);
$t373 = __loadI64($l4 + 496);
$l33 = $t373;
} while (false);
__storeI64($l4 + 1680, $l33);
F300::run(($l4 + 1832) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF);
$t374 = __loadI64($l4 + 1680);
$l33 = $t374;
do {
do {
do {
$t375 = __loadI64($l4 + 1688);
$l35 = $t375;
$t376 = ($l35 < 1);
if ($t376) { break 1; }
$l32 = __add64($l33, 11);
$t377 = __ltu64($l35, $l32);
if ($t377) { break 1; }
$t378 = __loadI32($l4 + 1672);
$l29 = ($t378 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t379 = __loadI64(0 + 303656);
__storeI64($l29, $t379);
$t380 = __loadI32(0 + 303663);
__storeI32($l29 + 7, $t380);
__storeI64($l4 + 1680, $l32);
F89::run($l0, ($l4 + 1672) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 3096, $l35);
__storeI64($l4 + 3088, $l33);
$t381 = __loadI64($l4 + 1672);
__storeI64($l4 + 3080, $t381);
F301::run(($l4 + 464) & 0xFFFFFFFF, $l62, 303656, 11, 3790236783);
$t382 = __loadI64($l4 + 480);
$l33 = $t382;
__storeI64($l4 + 1688, $l33);
$t383 = __loadI64($l4 + 472);
__storeI64($l4 + 1680, $t383);
$t384 = __loadI64($l4 + 464);
__storeI64($l4 + 1672, $t384);
F89::run($l0, ($l4 + 1672) & 0xFFFFFFFF);
$t385 = ($l33 < 1);
if ($t385) { break 2; }
} while (false);
F61::run(($l4 + 1672) & 0xFFFFFFFF);
} while (false);
F120::run(($l4 + 448) & 0xFFFFFFFF, ($l4 + 3504) & 0xFFFFFFFF);
$t386 = __loadI32($l4 + 448);
$t387 = __loadI64($l4 + 456);
F90::run($l0, $t386, $t387);
F118::run(($l4 + 3504) & 0xFFFFFFFF);
__storeI64($l4 + 3152, 0);
__storeI64($l4 + 3144, 30);
__storeI32($l4 + 3140, 0);
__storeI32($l4 + 3136, 303625);
F89::run($l0, ($l4 + 3136) & 0xFFFFFFFF);
F120::run(($l4 + 432) & 0xFFFFFFFF, ($l4 + 3424) & 0xFFFFFFFF);
$t388 = __loadI32($l4 + 432);
$t389 = __loadI64($l4 + 440);
F90::run($l0, $t388, $t389);
F118::run(($l4 + 3424) & 0xFFFFFFFF);
__storeI64($l4 + 1632, 0);
__storeI64($l4 + 1624, 8);
__storeI32($l4 + 1620, 0);
__storeI32($l4 + 1616, 303352);
F300::run(($l4 + 1752) & 0xFFFFFFFF, ($l4 + 1616) & 0xFFFFFFFF);
do {
$t390 = __loadI64($l4 + 1768);
$t391 = ($t390 < 1);
if ($t391) { break 1; }
F61::run(($l4 + 1752) & 0xFFFFFFFF);
} while (false);
$t392 = __loadI64($l4 + 1624);
$l33 = $t392;
do {
do {
$t393 = __loadI64($l4 + 1632);
$l35 = $t393;
$t394 = ($l35 < 1);
if ($t394) { break 1; }
$l32 = __add64($l33, 16);
$t395 = __ltu64($l35, $l32);
if ($t395) { break 1; }
$t396 = __loadI32($l4 + 1616);
$l29 = ($t396 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t397 = __loadI64(0 + 302923);
__storeI64($l29, $t397);
$t398 = __loadI64(0 + 302931);
__storeI64($l29 + 8, $t398);
__storeI64($l4 + 1624, $l32);
break 2;
} while (false);
__storeI64($l4 + 3016, $l35);
__storeI64($l4 + 3008, $l33);
$t399 = __loadI64($l4 + 1616);
__storeI64($l4 + 3000, $t399);
F301::run(($l4 + 408) & 0xFFFFFFFF, $l61, 302923, 16, 3790236783);
$t400 = __loadI64($l4 + 424);
__storeI64($l4 + 1632, $t400);
$t401 = __loadI64($l4 + 416);
__storeI64($l4 + 1624, $t401);
$t402 = __loadI64($l4 + 408);
__storeI64($l4 + 1616, $t402);
} while (false);
F300::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 1616) & 0xFFFFFFFF);
$t403 = __loadI64($l4 + 1624);
$l33 = $t403;
do {
do {
$t404 = __loadI64($l4 + 1632);
$l35 = $t404;
$t405 = ($l35 < 1);
if ($t405) { break 1; }
$l32 = __add64($l33, 18);
$t406 = __ltu64($l35, $l32);
if ($t406) { break 1; }
$t407 = __loadI32($l4 + 1616);
$l29 = ($t407 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t408 = __loadI64(0 + 302845);
__storeI64($l29, $t408);
$t409 = __loadI64(0 + 302853);
__storeI64($l29 + 8, $t409);
$t410 = __loadI3216U(0 + 302861);
__storeI3216($l29 + 16, $t410);
__storeI64($l4 + 1624, $l32);
break 2;
} while (false);
__storeI64($l4 + 2912, $l35);
__storeI64($l4 + 2904, $l33);
$t411 = __loadI64($l4 + 1616);
__storeI64($l4 + 2896, $t411);
F301::run(($l4 + 384) & 0xFFFFFFFF, $l60, 302845, 18, 3790236783);
$t412 = __loadI64($l4 + 400);
__storeI64($l4 + 1632, $t412);
$t413 = __loadI64($l4 + 392);
__storeI64($l4 + 1624, $t413);
$t414 = __loadI64($l4 + 384);
__storeI64($l4 + 1616, $t414);
} while (false);
F300::run(($l4 + 1888) & 0xFFFFFFFF, ($l4 + 1616) & 0xFFFFFFFF);
$t415 = __loadI64($l4 + 1624);
$l33 = $t415;
do {
do {
$t416 = __loadI64($l4 + 1632);
$l35 = $t416;
$t417 = ($l35 < 1);
if ($t417) { break 1; }
$t418 = !__ltu64($l33, $l35);
if ($t418) { break 1; }
$t419 = __loadI32($l4 + 1616);
__storeI328((($t419 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
$l33 = __add64($l33, 1);
break 2;
} while (false);
__storeI64($l4 + 2832, $l35);
__storeI64($l4 + 2824, $l33);
$t420 = __loadI64($l4 + 1616);
__storeI64($l4 + 2816, $t420);
F301::run(($l4 + 360) & 0xFFFFFFFF, $l59, 301597, 1, 3790236783);
$t421 = __loadI64($l4 + 376);
__storeI64($l4 + 1632, $t421);
$t422 = __loadI64($l4 + 360);
__storeI64($l4 + 1616, $t422);
$t423 = __loadI64($l4 + 368);
$l33 = $t423;
} while (false);
__storeI64($l4 + 1624, $l33);
F300::run(($l4 + 1832) & 0xFFFFFFFF, ($l4 + 1616) & 0xFFFFFFFF);
do {
$t424 = __loadI64($l4 + 1848);
$t425 = ($t424 < 1);
if ($t425) { break 1; }
F61::run(($l4 + 1832) & 0xFFFFFFFF);
} while (false);
$t426 = __loadI64($l4 + 1624);
$l33 = $t426;
do {
$t427 = __loadI64($l4 + 1632);
$l35 = $t427;
$t428 = ($l35 < 1);
if ($t428) { break 1; }
$l32 = __add64($l33, 4);
$t429 = __ltu64($l35, $l32);
if ($t429) { break 1; }
$t430 = __loadI32($l4 + 1616);
__storeI32((($t430 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1043276329);
__storeI64($l4 + 1624, $l32);
F89::run($l0, ($l4 + 1616) & 0xFFFFFFFF);
$l29 = ($l4 + 1616) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l4 + 2752, $l35);
__storeI64($l4 + 2744, $l33);
$t431 = __loadI64($l4 + 1616);
__storeI64($l4 + 2736, $t431);
F301::run(($l4 + 336) & 0xFFFFFFFF, $l58, 278597, 4, 3790236783);
$t432 = __loadI64($l4 + 352);
$l33 = $t432;
__storeI64($l4 + 1632, $l33);
$t433 = __loadI64($l4 + 344);
__storeI64($l4 + 1624, $t433);
$t434 = __loadI64($l4 + 336);
__storeI64($l4 + 1616, $t434);
F89::run($l0, ($l4 + 1616) & 0xFFFFFFFF);
$t435 = ($l33 <= 0);
if ($t435) { break 2; }
$l29 = ($l4 + 1616) & 0xFFFFFFFF;
} while (false);
F61::run($l29);
} while (false);
$l30 = __add64($l30, 1);
continue 1;
}
} while (false);
F326::run(($l4 + 224) & 0xFFFFFFFF, $l1, $l48);
$t436 = __loadI64($l4 + 240);
$l64 = $t436;
__storeI64($l4 + 832, $l64);
$t437 = __loadI64($l4 + 232);
__storeI64($l4 + 824, $t437);
$t438 = __loadI64($l4 + 224);
__storeI64($l4 + 816, $t438);
__storeI64($l4 + 1600, 0);
__storeI64($l4 + 1592, 10);
__storeI32($l4 + 1588, 0);
__storeI32($l4 + 1584, 268401);
F297::run(($l4 + 3504) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 1584) & 0xFFFFFFFF);
$t439 = __loadI328U($l4 + 3512);
$l28 = $t439;
do {
$t440 = __loadI328U($l4 + 3504);
$l29 = $t440;
$t441 = ($l29 < 2);
if ($t441) { break 1; }
F292::run(($l4 + 3504) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3496, 0);
__storeI64($l4 + 3488, 4);
__storeI32($l4 + 3484, 0);
__storeI32($l4 + 3480, 270504);
F297::run(($l4 + 3424) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 3480) & 0xFFFFFFFF);
F314::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 3424) & 0xFFFFFFFF, 309776, 0, 0, 0);
$t442 = __loadI64($l4 + 216);
$l32 = $t442;
$t443 = __loadI64($l4 + 208);
$l65 = $t443;
$t444 = __loadI32($l4 + 204);
$l31 = $t444;
$t445 = __loadI32($l4 + 200);
$l40 = $t445;
do {
$t446 = __loadI328U($l4 + 3424);
$t447 = ($t446 < 2);
if ($t447) { break 1; }
F292::run(($l4 + 3424) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1384, $l32);
__storeI64($l4 + 1376, $l65);
__storeI32($l4 + 1372, $l31);
__storeI32($l4 + 1368, $l40);
__storeI64($l4 + 3416, 0);
__storeI64($l4 + 3408, 9);
__storeI32($l4 + 3404, 0);
__storeI32($l4 + 3400, 270816);
F297::run(($l4 + 3728) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF);
__storeI64($l4 + 3392, 0);
__storeI64($l4 + 3384, 6);
__storeI32($l4 + 3380, 0);
__storeI32($l4 + 3376, 268204);
F297::run(($l4 + 3320) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 3376) & 0xFFFFFFFF);
F314::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 3320) & 0xFFFFFFFF, 270943, 0, 6, 0);
$t448 = __loadI64($l4 + 192);
$l66 = $t448;
__storeI64($l4 + 1304, $l66);
$t449 = __loadI64($l4 + 184);
__storeI64($l4 + 1296, $t449);
$t450 = __loadI64($l4 + 176);
__storeI64($l4 + 1288, $t450);
do {
$t451 = __loadI328U($l4 + 3320);
$t452 = ($t451 < 2);
if ($t452) { break 1; }
F292::run(($l4 + 3320) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3312, 0);
__storeI64($l4 + 3304, 10);
__storeI32($l4 + 3300, 0);
__storeI32($l4 + 3296, 269873);
F297::run(($l4 + 3240) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 3296) & 0xFFFFFFFF);
$t453 = F302::run(($l4 + 3240) & 0xFFFFFFFF, 6.0);
$l39 = $t453;
do {
$t454 = __loadI328U($l4 + 3240);
$t455 = ($t454 < 2);
if ($t455) { break 1; }
F292::run(($l4 + 3240) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3232, 0);
__storeI64($l4 + 3224, 12);
__storeI32($l4 + 3220, 0);
__storeI32($l4 + 3216, 270188);
F297::run(($l4 + 3160) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 3216) & 0xFFFFFFFF);
$t456 = F302::run(($l4 + 3160) & 0xFFFFFFFF, 0.0);
$l55 = $t456;
do {
$t457 = __loadI328U($l4 + 3160);
$t458 = ($t457 < 2);
if ($t458) { break 1; }
F292::run(($l4 + 3160) & 0xFFFFFFFF);
} while (false);
$l29 = (int)(($l29 === 1));
__storeI64($l4 + 3152, 0);
__storeI64($l4 + 3144, 12);
__storeI32($l4 + 3140, 0);
__storeI32($l4 + 3136, 265610);
F297::run(($l4 + 3080) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 3136) & 0xFFFFFFFF);
$t459 = __loadI328U($l4 + 3088);
$l47 = $t459;
do {
$t460 = __loadI328U($l4 + 3080);
$l31 = $t460;
$t461 = ($l31 < 2);
if ($t461) { break 1; }
F292::run(($l4 + 3080) & 0xFFFFFFFF);
} while (false);
$l19 = (int)(($l31 === 1));
$l31 = $l29 & $l28;
__storeI64($l4 + 3072, 0);
__storeI64($l4 + 3064, 4);
__storeI32($l4 + 3060, 0);
__storeI32($l4 + 3056, 263856);
F297::run(($l4 + 3000) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 3056) & 0xFFFFFFFF);
$t462 = F302::run(($l4 + 3000) & 0xFFFFFFFF, 0.0);
$l3 = $t462;
do {
$t463 = __loadI328U($l4 + 3000);
$t464 = ($t463 < 2);
if ($t464) { break 1; }
F292::run(($l4 + 3000) & 0xFFFFFFFF);
} while (false);
$l29 = $l19 & $l47;
$l35 = 0;
__storeI64($l4 + 2992, 0);
__storeI64($l4 + 2984, 4);
$l47 = 0;
__storeI32($l4 + 2980, 0);
__storeI32($l4 + 2976, 272415);
$l46 = $l3 * (($l31) ? $l13 : $l12);
F297::run(($l4 + 3672) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 2976) & 0xFFFFFFFF);
$l67 = 0;
$l14 = 0;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t465 = F313::run(($l4 + 3672) & 0xFFFFFFFF);
$l21 = $t465;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l34 = (__ltu64($l33, $l21)) ? $l21 : $l33;
$l19 = ((int)(($l47 === 0))) | ((int)(($l14 === 0)));
do {
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l33;
$t466 = ($l34 === $l30);
if ($t466) { break 2; }
F305::run(($l4 + 3616) & 0xFFFFFFFF, ($l4 + 3672) & 0xFFFFFFFF, $l30);
$l33 = __add64($l30, 1);
$t467 = __loadI328U($l4 + 3616);
$l28 = $t467;
$t468 = $l28;
if ($t468) { break 3; }
$t469 = $l29;
if ($t469) { continue 1; }
F1352::run($l0, ($l4 + 1056) & 0xFFFFFFFF, $l47, $l35, ($l4 + 968) & 0xFFFFFFFF, $l31, ($l4 + 816) & 0xFFFFFFFF);
$t470 = ($l19 === 0);
if ($t470) { break 10; }
continue 1;
}
} while (false);
do {
$t471 = __loadI328U($l4 + 3672);
$t472 = ($t471 < 2);
if ($t472) { break 1; }
F292::run(($l4 + 3672) & 0xFFFFFFFF);
} while (false);
do {
$t473 = ($l66 < 1);
if ($t473) { break 1; }
F61::run(($l4 + 1288) & 0xFFFFFFFF);
} while (false);
do {
$t474 = __loadI328U($l4 + 3728);
$t475 = ($t474 < 2);
if ($t475) { break 1; }
F292::run(($l4 + 3728) & 0xFFFFFFFF);
} while (false);
$t476 = ($l32 >= 1);
if ($t476) { break 2; }
break 3;
} while (false);
F1353::run(($l4 + 152) & 0xFFFFFFFF, $l31, ($l4 + 3616) & 0xFFFFFFFF, ($l4 + 1200) & 0xFFFFFFFF);
__storeI64($l4 + 2968, 0);
__storeI64($l4 + 2960, 9);
__storeI32($l4 + 2956, 0);
__storeI32($l4 + 2952, 270816);
$t477 = __loadF64($l4 + 160);
$l3 = $t477;
$t478 = __loadF64($l4 + 152);
$l36 = $t478;
$t479 = __loadF64($l4 + 168);
$l38 = $t479;
F297::run(($l4 + 2896) & 0xFFFFFFFF, ($l4 + 3616) & 0xFFFFFFFF, ($l4 + 2952) & 0xFFFFFFFF);
F328::run(($l4 + 4120) & 0xFFFFFFFF, ($l4 + 3728) & 0xFFFFFFFF, ($l4 + 2896) & 0xFFFFFFFF);
do {
$t480 = __loadI328U($l4 + 2896);
$t481 = ($t480 < 2);
if ($t481) { break 1; }
F292::run(($l4 + 2896) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 3560) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, 56);
do {
do {
do {
do {
do {
$l19 = (int)(($l32 < -6917529027641081856));
$l34 = __add64((($l19) ? ((__shru64($l32, 56)) & 31) : $l65), -3);
$t482 = __ltu64(3, $l34);
if ($t482) { break 1; }
do {
do {
$t483 = ($l34 & 0xFFFFFFFF);
if ($t483 === 0) { break 2; } elseif ($t483 === 1) { break 3; } elseif ($t483 === 2) { break 3; } elseif ($t483 === 3) { break 1; } else { break 2; }
} while (false);
$t484 = F20::run(($l19) ? (($l4 + 1368) & 0xFFFFFFFF) : $l40, 270966, 6);
$t485 = $t484;
if ($t485) { break 2; }
break 3;
} while (false);
$t486 = F20::run(($l19) ? (($l4 + 1368) & 0xFFFFFFFF) : $l40, 266776, 3);
$t487 = ($t486 === 0);
if ($t487) { break 3; }
} while (false);
do {
$t488 = __ltu64($l14, $l67);
if ($t488) { break 1; }
F68::run(($l4 + 120) & 0xFFFFFFFF, $l47, $l14, $l67, 24, 1799110705);
$t489 = __loadI32($l4 + 120);
$l47 = $t489;
$t490 = __loadI64($l4 + 128);
$l67 = $t490;
} while (false);
$l28 = ($l47 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeF64($l28 + 16, $l38);
__storeF64($l28 + 8, $l3);
__storeF64($l28, $l36);
$l35 = __add64($l14, 1);
$l14 = $l35;
} while (false);
__storeI64($l4 + 2888, 0);
__storeI64($l4 + 2880, 10);
__storeI32($l4 + 2876, 0);
__storeI32($l4 + 2872, 269873);
F297::run(($l4 + 2816) & 0xFFFFFFFF, ($l4 + 3616) & 0xFFFFFFFF, ($l4 + 2872) & 0xFFFFFFFF);
$t491 = F302::run(($l4 + 2816) & 0xFFFFFFFF, $l39);
$l37 = $t491;
do {
$t492 = __loadI328U($l4 + 2816);
$t493 = ($t492 < 2);
if ($t493) { break 1; }
F292::run(($l4 + 2816) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2808, 0);
__storeI64($l4 + 2800, 1);
__storeI32($l4 + 2796, 0);
__storeI32($l4 + 2792, 266781);
F297::run(($l4 + 2736) & 0xFFFFFFFF, ($l4 + 3616) & 0xFFFFFFFF, ($l4 + 2792) & 0xFFFFFFFF);
$t494 = F302::run(($l4 + 2736) & 0xFFFFFFFF, $l37 * (0.5));
$l37 = $t494;
do {
$t495 = __loadI328U($l4 + 2736);
$t496 = ($t495 < 2);
if ($t496) { break 1; }
F292::run(($l4 + 2736) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2728, 0);
__storeI64($l4 + 2720, 6);
__storeI32($l4 + 2716, 0);
__storeI32($l4 + 2712, 268204);
F297::run(($l4 + 2656) & 0xFFFFFFFF, ($l4 + 3616) & 0xFFFFFFFF, ($l4 + 2712) & 0xFFFFFFFF);
F298::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF, ($l4 + 1288) & 0xFFFFFFFF);
$t497 = __loadI64($l4 + 112);
$l34 = $t497;
$t498 = __loadI64($l4 + 104);
$l32 = $t498;
$t499 = __loadI32($l4 + 100);
$l28 = $t499;
$t500 = __loadI32($l4 + 96);
$l19 = $t500;
do {
$t501 = __loadI328U($l4 + 2656);
$t502 = ($t501 < 2);
if ($t502) { break 1; }
F292::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2544, $l34);
__storeI64($l4 + 2536, $l32);
__storeI32($l4 + 2532, $l28);
__storeI32($l4 + 2528, $l19);
__storeI64($l4 + 2648, 0);
__storeI64($l4 + 2640, 12);
__storeI32($l4 + 2636, 0);
__storeI32($l4 + 2632, 270188);
F297::run(($l4 + 4120) & 0xFFFFFFFF, ($l4 + 3616) & 0xFFFFFFFF, ($l4 + 2632) & 0xFFFFFFFF);
do {
$t503 = __loadI328U($l4 + 3616);
$t504 = ($t503 < 2);
if ($t504) { break 1; }
F292::run(($l4 + 3616) & 0xFFFFFFFF);
} while (false);
$l11 = ($l31) ? $l36 : $l3;
$l10 = ($l31) ? $l3 : $l36;
__copy($__bloodpdfEngineM, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, 56);
$t505 = F302::run(($l4 + 2576) & 0xFFFFFFFF, $l55);
$l44 = $t505;
do {
$t506 = __loadI328U($l4 + 2576);
$t507 = ($t506 < 2);
if ($t507) { break 1; }
F292::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
F310::run(($l4 + 1024) & 0xFFFFFFFF, $l10, $l11, $l37 + $l37, ($l4 + 2528) & 0xFFFFFFFF, $l44, ($l4 + 3560) & 0xFFFFFFFF, ($l4 + 816) & 0xFFFFFFFF);
do {
$t508 = ($l34 < 1);
if ($t508) { break 1; }
F61::run(($l4 + 2528) & 0xFFFFFFFF);
} while (false);
$t509 = __loadI328U($l4 + 3560);
$t510 = ($t509 < 2);
if ($t510) { break 3; }
break 2;
} while (false);
do {
$t511 = ($l28 === 1);
if ($t511) { break 1; }
F292::run(($l4 + 3616) & 0xFFFFFFFF);
} while (false);
F1354::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, $l36, $l46);
__storeI64($l4 + 3912, 0);
__storeI64($l4 + 3904, 8);
__storeI32($l4 + 3900, 0);
__storeI32($l4 + 3896, 269112);
$t512 = __loadF64($l4 + 144);
$l37 = $t512;
$t513 = __loadF64($l4 + 136);
$l11 = $t513;
F297::run(($l4 + 4064) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF);
__storeI64($l4 + 3856, 0);
__storeI64($l4 + 3848, 13);
__storeI32($l4 + 3844, 0);
__storeI32($l4 + 3840, 271227);
F297::run(($l4 + 4120) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 3840) & 0xFFFFFFFF);
$t514 = F302::run(($l4 + 4120) & 0xFFFFFFFF, 0.9);
$l10 = $t514;
do {
$t515 = __loadI328U($l4 + 4120);
$t516 = ($t515 < 2);
if ($t516) { break 1; }
F292::run(($l4 + 4120) & 0xFFFFFFFF);
} while (false);
$t517 = F302::run(($l4 + 4064) & 0xFFFFFFFF, $l37 * $l10);
$l37 = $t517;
do {
$t518 = __loadI328U($l4 + 4064);
$t519 = ($t518 < 2);
if ($t519) { break 1; }
F292::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3800, 0);
__storeI64($l4 + 3792, 15);
__storeI32($l4 + 3788, 0);
__storeI32($l4 + 3784, 265431);
F297::run(($l4 + 4008) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 3784) & 0xFFFFFFFF);
$t520 = F302::run(($l4 + 4008) & 0xFFFFFFFF, $l37);
$l10 = $t520;
do {
$t521 = __loadI328U($l4 + 4008);
$t522 = ($t521 < 2);
if ($t522) { break 1; }
F292::run(($l4 + 4008) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1984, 0);
__storeI64($l4 + 1976, 12);
__storeI32($l4 + 1972, 0);
__storeI32($l4 + 1968, 268906);
$t523 = F318::run($l37, $l10);
$l37 = $t523;
$l10 = $l37 * (-0.5);
F297::run(($l4 + 3952) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF);
$t524 = F302::run(($l4 + 3952) & 0xFFFFFFFF, 0.0);
$l44 = $t524;
$l53 = \abs(($l3 - $l38));
do {
$t525 = __loadI328U($l4 + 3952);
$t526 = ($t525 < 2);
if ($t526) { break 1; }
F292::run(($l4 + 3952) & 0xFFFFFFFF);
} while (false);
$l11 = $l11 + $l10;
$t527 = F319::run($l53, $l44);
$l10 = $t527;
$l44 = (($l3 < $l38)) ? ($l38 - $l10) : $l38;
do {
do {
$t528 = ($l31 === 0);
if ($t528) { break 1; }
F619::run($l0, $l44, $l11, $l10, $l37, ($l4 + 3560) & 0xFFFFFFFF, ($l4 + 816) & 0xFFFFFFFF);
break 2;
} while (false);
F619::run($l0, $l11, $l44, $l37, $l10, ($l4 + 3560) & 0xFFFFFFFF, ($l4 + 816) & 0xFFFFFFFF);
} while (false);
$l37 = 0.0;
$t529 = __loadI328U($l4 + 3560);
$t530 = ($t529 < 2);
if ($t530) { break 2; }
} while (false);
F292::run(($l4 + 3560) & 0xFFFFFFFF);
} while (false);
$l41 = 0;
do {
$t531 = __loadI64($l4 + 1384);
$l32 = $t531;
$t532 = __loadI64($l4 + 1376);
$l65 = $t532;
$l28 = (int)(($l32 < -6917529027641081856));
$t533 = ((($l28) ? ((__shru64($l32, 56)) & 31) : $l65) !== 3);
if ($t533) { break 1; }
$t534 = F20::run(($l28) ? (($l4 + 1368) & 0xFFFFFFFF) : $l40, 266776, 3);
$l41 = (int)(($t534 === 0));
} while (false);
__storeI64($l4 + 1848, 0);
__storeI64($l4 + 1840, 10);
__storeI32($l4 + 1836, 0);
__storeI32($l4 + 1832, 265643);
F297::run(($l4 + 4120) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF);
__storeI64($l4 + 1768, 0);
__storeI64($l4 + 1760, 4);
__storeI32($l4 + 1756, 0);
__storeI32($l4 + 1752, 263330);
F297::run(($l4 + 4064) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 1752) & 0xFFFFFFFF);
$t535 = __loadI328U($l4 + 4064);
$l28 = $t535;
$t536 = __loadI328U($l4 + 4072);
$l19 = ((int)(($l28 === 1))) & $t536;
do {
$t537 = ($l28 < 2);
if ($t537) { break 1; }
F292::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t538 = $l19;
if ($t538) { break 1; }
$t539 = __loadI328U($l4 + 4120);
$t540 = ($t539 < 2);
if ($t540) { break 3; }
break 2;
} while (false);
__storeI64($l4 + 1688, 0);
__storeI64($l4 + 1680, 13);
__storeI32($l4 + 1676, 0);
__storeI32($l4 + 1672, 263474);
F297::run(($l4 + 4008) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF);
F305::run(($l4 + 3952) & 0xFFFFFFFF, ($l4 + 4008) & 0xFFFFFFFF, $l30);
do {
$t541 = __loadI328U($l4 + 4008);
$t542 = ($t541 < 2);
if ($t542) { break 1; }
F292::run(($l4 + 4008) & 0xFFFFFFFF);
} while (false);
F314::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 3952) & 0xFFFFFFFF, 309776, 0, 0, 0);
$t543 = __loadI64($l4 + 88);
$l21 = $t543;
__storeI64($l4 + 1984, $l21);
$t544 = __loadI64($l4 + 80);
$l34 = $t544;
__storeI64($l4 + 1976, $l34);
$t545 = __loadI64($l4 + 72);
__storeI64($l4 + 1968, $t545);
$l30 = $l21;
do {
$t546 = __loadI328U($l4 + 3952);
$t547 = ($t546 < 2);
if ($t547) { break 1; }
F292::run(($l4 + 3952) & 0xFFFFFFFF);
$t548 = __loadI64($l4 + 1984);
$l30 = $t548;
$t549 = __loadI64($l4 + 1976);
$l34 = $t549;
} while (false);
do {
$t550 = (((($l30 < -6917529027641081856)) ? ((__shru64($l30, 56)) & 31) : $l34) !== 0);
if ($t550) { break 1; }
do {
$t551 = ($l21 < 1);
if ($t551) { break 1; }
F61::run(($l4 + 1968) & 0xFFFFFFFF);
} while (false);
$t552 = __loadI328U($l4 + 4120);
$t553 = ($t552 >= 2);
if ($t553) { break 2; }
break 3;
} while (false);
__storeI64($l4 + 1632, 0);
__storeI64($l4 + 1624, 6);
__storeI32($l4 + 1620, 0);
__storeI32($l4 + 1616, 266190);
F297::run(($l4 + 3896) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 1616) & 0xFFFFFFFF);
F314::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, 266334, 0, 6, 0);
$t554 = __loadI64($l4 + 64);
$l30 = $t554;
$t555 = __loadI64($l4 + 56);
$l34 = $t555;
$t556 = __loadI32($l4 + 52);
$l19 = $t556;
$t557 = __loadI32($l4 + 48);
$l28 = $t557;
do {
$t558 = __loadI328U($l4 + 3896);
$t559 = ($t558 < 2);
if ($t559) { break 1; }
F292::run(($l4 + 3896) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1904, $l30);
__storeI64($l4 + 1896, $l34);
__storeI32($l4 + 1892, $l19);
__storeI32($l4 + 1888, $l28);
$l11 = (($l3 < $l38)) ? (-1.0) : (1.0);
do {
do {
do {
do {
do {
do {
do {
do {
$t560 = $l41;
if ($t560) { break 1; }
$l19 = 0;
$l41 = (int)(($l30 < -6917529027641081856));
$l34 = __add64((($l41) ? ((__shru64($l30, 56)) & 31) : $l34), -3);
$t561 = __ltu64(3, $l34);
if ($t561) { break 4; }
$t562 = ($l34 & 0xFFFFFFFF);
if ($t562 === 0) { break 2; } elseif ($t562 === 1) { break 4; } elseif ($t562 === 2) { break 4; } elseif ($t562 === 3) { break 3; } else { break 2; }
} while (false);
F1354::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, $l36, $l46);
__storeI64($l4 + 1536, 0);
__storeI64($l4 + 1528, 12);
__storeI32($l4 + 1524, 0);
__storeI32($l4 + 1520, 268906);
$t563 = __loadF64($l4 + 32);
$l36 = $t563;
F297::run(($l4 + 3840) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, ($l4 + 1520) & 0xFFFFFFFF);
$t564 = F302::run(($l4 + 3840) & 0xFFFFFFFF, 0.0);
$l37 = $t564;
$l10 = \abs(($l3 - $l38));
do {
$t565 = __loadI328U($l4 + 3840);
$t566 = ($t565 < 2);
if ($t566) { break 1; }
F292::run(($l4 + 3840) & 0xFFFFFFFF);
} while (false);
$l3 = 0.5;
$t567 = F319::run($l10, $l37);
$l37 = $t567;
$l19 = (int)(($l30 < -6917529027641081856));
$l34 = __add64((($l19) ? ((__shru64($l30, 56)) & 31) : $l34), -3);
$t568 = __ltu64(2, $l34);
if ($t568) { break 4; }
do {
do {
$t569 = ($l34 & 0xFFFFFFFF);
if ($t569 === 0) { break 1; } elseif ($t569 === 1) { break 6; } elseif ($t569 === 2) { break 2; } else { break 1; }
} while (false);
$t570 = F20::run(($l19) ? (($l4 + 1888) & 0xFFFFFFFF) : $l28, 271677, 3);
$l3 = ($t570) ? (0.5) : (1.0);
break 5;
} while (false);
$t571 = F20::run(($l19) ? (($l4 + 1888) & 0xFFFFFFFF) : $l28, 263733, 5);
$t572 = $t571;
if ($t572) { break 4; }
$l3 = 0.0;
$t573 = ($l30 < 1);
if ($t573) { break 6; }
break 5;
} while (false);
$t574 = F20::run(($l41) ? (($l4 + 1888) & 0xFFFFFFFF) : $l28, 271677, 3);
$l19 = (int)(($t574 === 0));
break 2;
} while (false);
$t575 = F20::run(($l41) ? (($l4 + 1888) & 0xFFFFFFFF) : $l28, 266334, 6);
$t576 = $t575;
if ($t576) { break 1; }
$t577 = ($l30 < 1);
if ($t577) { break 5; }
F61::run(($l4 + 1888) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t578 = ($l30 < 1);
if ($t578) { break 1; }
F61::run(($l4 + 1888) & 0xFFFFFFFF);
} while (false);
$l3 = $l3 + ($l37 * (($l19) ? $l11 : (-$l11)));
break 4;
} while (false);
$t579 = ($l30 < 1);
if ($t579) { break 2; }
} while (false);
F61::run(($l4 + 1888) & 0xFFFFFFFF);
} while (false);
$l3 = $l38 + (($l11 * $l37) * $l3);
} while (false);
do {
$t580 = $l31;
if ($t580) { break 1; }
__storeI328($l4 + 3784, 0);
F334::run(($l4 + 1024) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF, $l36, $l3, 0.0, $l11, ($l4 + 3784) & 0xFFFFFFFF, ($l4 + 816) & 0xFFFFFFFF);
do {
$t581 = __loadI64($l4 + 1984);
$t582 = ($t581 < 1);
if ($t582) { break 1; }
F61::run(($l4 + 1968) & 0xFFFFFFFF);
} while (false);
$t583 = __loadI328U($l4 + 4120);
$t584 = ($t583 >= 2);
if ($t584) { break 2; }
break 3;
} while (false);
__storeI328($l4 + 3784, 0);
F334::run(($l4 + 1024) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF, $l3, $l36, $l11, 0.0, ($l4 + 3784) & 0xFFFFFFFF, ($l4 + 816) & 0xFFFFFFFF);
do {
$t585 = __loadI64($l4 + 1984);
$t586 = ($t585 < 1);
if ($t586) { break 1; }
F61::run(($l4 + 1968) & 0xFFFFFFFF);
} while (false);
$t587 = __loadI328U($l4 + 4120);
$t588 = ($t587 <= 1);
if ($t588) { break 2; }
} while (false);
F292::run(($l4 + 4120) & 0xFFFFFFFF);
} while (false);
$t589 = __loadI64($l0 + 24);
$l34 = $t589;
$t590 = __loadI64($l4 + 1080);
$l30 = __add64($l34, $t590);
$t591 = __ltu64($l30, $l34);
if ($t591) { break 3; }
$t592 = __loadI64($l4 + 1048);
$l34 = __add64($l30, $t592);
$t593 = __ltu64($l34, $l30);
if ($t593) { break 4; }
$t594 = __ltu64($l34, 16777217);
if ($t594) { continue 9; }
do {
$t595 = __loadI328U($l4 + 3672);
$t596 = ($t595 < 2);
if ($t596) { break 1; }
F292::run(($l4 + 3672) & 0xFFFFFFFF);
} while (false);
do {
$t597 = ($l66 < 1);
if ($t597) { break 1; }
F61::run(($l4 + 1288) & 0xFFFFFFFF);
} while (false);
do {
$t598 = __loadI328U($l4 + 3728);
$t599 = ($t598 < 2);
if ($t599) { break 1; }
F292::run(($l4 + 3728) & 0xFFFFFFFF);
} while (false);
$t600 = ($l32 < 1);
if ($t600) { break 2; }
} while (false);
F61::run(($l4 + 1368) & 0xFFFFFFFF);
} while (false);
F1352::run($l0, ($l4 + 1056) & 0xFFFFFFFF, $l47, $l35, ($l4 + 968) & 0xFFFFFFFF, $l31, ($l4 + 816) & 0xFFFFFFFF);
do {
$t601 = ($l67 === 0);
if ($t601) { break 1; }
F70::run($l47);
} while (false);
do {
$t602 = ($l64 < 1);
if ($t602) { break 1; }
F61::run(($l4 + 816) & 0xFFFFFFFF);
} while (false);
do {
$t603 = __loadI328U($l4 + 968);
$t604 = ($t603 < 2);
if ($t604) { break 1; }
F292::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
$t605 = __loadI64($l0 + 24);
$l33 = $t605;
$t606 = __loadI64($l4 + 1080);
$l30 = __add64($l33, $t606);
$t607 = __ltu64($l30, $l33);
if ($t607) { break 3; }
$t608 = __loadI64($l4 + 1048);
$l33 = __add64($l30, $t608);
$t609 = __ltu64($l33, $l30);
if ($t609) { break 4; }
$l48 = __add64($l48, 1);
$t610 = !__ltu64(16777216, $l33);
if ($t610) { continue 8; }
$t611 = __loadI328U($l4 + 1088);
$t612 = ($t611 < 2);
if ($t612) { break 10; }
break 9;
} while (false);
F38::run(899555352, 204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(899555352, 203);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(950505761, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(950505761, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l33 = __add64($l30, 1);
$l35 = 0;
$l14 = 0;
continue 1;
}
break;
}
break;
}
} while (false);
F292::run(($l4 + 1088) & 0xFFFFFFFF);
} while (false);
F120::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 1056) & 0xFFFFFFFF);
$t613 = __loadI32($l4 + 16);
$t614 = __loadI64($l4 + 24);
F90::run($l0, $t613, $t614);
F118::run(($l4 + 1056) & 0xFFFFFFFF);
F120::run($l4, ($l4 + 1024) & 0xFFFFFFFF);
$t615 = __loadI32($l4);
$t616 = __loadI64($l4 + 8);
F90::run($l0, $t615, $t616);
F118::run(($l4 + 1024) & 0xFFFFFFFF);
F1349::run($l0, ($l4 + 1200) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, 0);
do {
$t617 = __loadI328U($l4 + 1144);
$t618 = ($t617 < 2);
if ($t618) { break 1; }
F292::run(($l4 + 1144) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 4176) & 0xFFFFFFFF;
}
}
