<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1068 {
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
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 6160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI64($l0 + 2720);
$l5 = $t0;
$t1 = __loadI64($l0 + 2712);
$l6 = $t1;
$t2 = __loadI32($l0 + 2708);
$l7 = $t2;
$t3 = __loadI32($l0 + 2704);
$l8 = $t3;
$t4 = __loadI64($l0 + 2696);
$l9 = $t4;
$t5 = __loadI64($l0 + 2688);
$l10 = $t5;
$t6 = __loadI32($l0 + 2684);
$l11 = $t6;
$t7 = __loadI32($l0 + 2680);
$l12 = $t7;
$t8 = __loadI64($l0 + 2672);
$l13 = $t8;
$t9 = __loadI64($l0 + 2664);
$l14 = $t9;
$t10 = __loadI32($l0 + 2660);
$l15 = $t10;
$t11 = __loadI32($l0 + 2656);
$l16 = $t11;
$t12 = __loadI64($l0 + 2648);
$l17 = $t12;
$t13 = __loadI64($l0 + 2640);
$l18 = $t13;
$t14 = __loadI32($l0 + 2636);
$l19 = $t14;
$t15 = __loadI32($l0 + 2632);
$l20 = $t15;
$t16 = __loadI328U($l0);
$l21 = $t16;
$l22 = 0;
__storeI328($l0, 0);
do {
do {
do {
$t17 = $l21;
if ($t17) { break 1; }
$l20 = 0;
$l17 = 0;
$l23 = 0;
$l14 = 0;
$l24 = 0;
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 3536) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 2624);
$l25 = ($l0 + 2728) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l4 + 3456) & 0xFFFFFFFF, $l25, 80);
$l24 = 0;
$l23 = 0;
do {
do {
$t18 = (((int)(($l18 === 0))) === 0);
if ($t18) { break 1; }
$l26 = $l17;
$l27 = $l20;
$l17 = 0;
$l28 = 0;
$l20 = 0;
break 2;
} while (false);
$l26 = 0;
$l19 = 0;
F154::run(0, 0, 0);
$l27 = 0;
$l28 = $l18;
} while (false);
do {
do {
$t19 = (((int)(($l14 === 0))) === 0);
if ($t19) { break 1; }
$l22 = (int)(($l18 !== 0));
$l29 = $l13;
$l30 = $l16;
$l14 = 0;
break 2;
} while (false);
$l29 = 0;
$l30 = 0;
F154::run(0, 0, 0);
$l22 = 1;
$l15 = 0;
$l24 = $l13;
$l23 = $l16;
} while (false);
do {
do {
$t20 = (((int)(($l10 === 0))) === 0);
if ($t20) { break 1; }
$l31 = $l9;
break 2;
} while (false);
$l11 = ($l0 + 5808) & 0xFFFFFFFF;
$l13 = $l10;
$l21 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l13 === 0);
if ($t21) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 3232) & 0xFFFFFFFF, $l21, 224);
do {
$t22 = ($l9 !== 0);
if ($t22) { break 1; }
F403::run(($l4 + 3232) & 0xFFFFFFFF);
} while (false);
$t23 = F283::run($l11, 232, 1061456041);
$l16 = $t23;
__storeI328($l16, 1);
__copy($__bloodpdfEngineM, ($l16 + 8) & 0xFFFFFFFF, ($l4 + 3232) & 0xFFFFFFFF, 224);
$t24 = __loadI64($l0 + 5816);
__storeI64($l0 + 5816, __add64($t24, 1));
$l13 = __add64($l13, -1);
$l21 = ($l21 + 224) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = 0;
$t25 = __loadI64(0 + 1298392);
$l13 = $t25;
$l31 = $l13 & 4294967295;
__storeI64(0 + 1298392, ((($l31 === 4294967295)) ? 4294967295 : (__add64($l31, 1))) | ($l13 & -4294967296));
$l31 = 0;
F328::run($l12, ($l12) ? ((($l9 === 0)) ? $l10 : 0) : $l10, $l9);
__storeI6432(0 + 1298392, $l13);
$l22 = 1;
$l12 = 0;
} while (false);
do {
do {
$t26 = (((int)(($l6 === 0))) === 0);
if ($t26) { break 1; }
$l21 = (int)(($l10 !== 0));
break 2;
} while (false);
$l16 = ($l0 + 5856) & 0xFFFFFFFF;
$l13 = $l6;
$l21 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l13 === 0);
if ($t27) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 3096) & 0xFFFFFFFF, $l21, 136);
do {
$t28 = ($l5 !== 0);
if ($t28) { break 1; }
F1080::run(($l4 + 3096) & 0xFFFFFFFF);
} while (false);
$t29 = F74::run($l16, 136, 1061456041);
__copy($__bloodpdfEngineM, $t29, ($l4 + 3096) & 0xFFFFFFFF, 136);
$l13 = __add64($l13, -1);
$l21 = ($l21 + 136) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = 0;
$t30 = __loadI64(0 + 1298392);
$l13 = $t30;
$l9 = $l13 & 4294967295;
__storeI64(0 + 1298392, ((($l9 === 4294967295)) ? 4294967295 : (__add64($l9, 1))) | ($l13 & -4294967296));
F329::run($l8, ($l8) ? ((($l5 === 0)) ? $l6 : 0) : $l6, $l5);
__storeI6432(0 + 1298392, $l13);
$l22 = 1;
$l5 = 0;
$l8 = 0;
$l21 = 1;
} while (false);
$l16 = ($l0 + 1) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l4 + 120) & 0xFFFFFFFF, ($l4 + 3536) & 0xFFFFFFFF, 2624);
do {
$t31 = __loadI328U($l0);
$t32 = ($t31 !== 1);
if ($t32) { break 1; }
F430::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l16, ($l4 + 113) & 0xFFFFFFFF, 2631);
__storeI64($l0 + 2720, $l5);
__storeI64($l0 + 2712, 0);
__storeI32($l0 + 2708, $l7);
__storeI32($l0 + 2704, $l8);
__storeI64($l0 + 2696, $l31);
__storeI64($l0 + 2688, 0);
__storeI32($l0 + 2684, $l11);
__storeI32($l0 + 2680, $l12);
__storeI64($l0 + 2672, $l29);
__storeI64($l0 + 2664, 0);
__storeI32($l0 + 2660, $l15);
__storeI32($l0 + 2656, $l30);
__storeI64($l0 + 2648, $l26);
__storeI64($l0 + 2640, 0);
__storeI32($l0 + 2636, $l19);
__storeI32($l0 + 2632, $l27);
__copy($__bloodpdfEngineM, $l25, ($l4 + 3456) & 0xFFFFFFFF, 80);
do {
$t33 = ($l21 === 0);
if ($t33) { break 1; }
$t34 = __loadI64($l0 + 4856);
__storeI64($l0 + 7120, $t34);
$t35 = __loadI64($l0 + 4832);
__storeI64($l0 + 7112, $t35);
$t36 = __loadI64($l0 + 4808);
__storeI64($l0 + 7104, $t36);
$t37 = __loadI64($l0 + 4784);
__storeI64($l0 + 7096, $t37);
$t38 = __loadI64($l0 + 4936);
__storeI64($l0 + 7088, $t38);
$t39 = __loadI64($l0 + 4928);
__storeI64($l0 + 7080, $t39);
$t40 = __loadI64($l0 + 4920);
__storeI64($l0 + 7072, $t40);
$t41 = __loadI64($l0 + 5432);
__storeI64($l0 + 7432, $t41);
} while (false);
$t42 = ($l28 === 0);
if ($t42) { break 1; }
$t43 = __loadI32($l0 + 5448);
$l21 = $t43;
$t44 = __loadI64($l0 + 5456);
$l16 = (int)(($t44 === 0));
$t45 = __loadF64((($l16) ? (($l0 + 4648) & 0xFFFFFFFF) : (($l21 + 472) & 0xFFFFFFFF)));
$l32 = $t45;
$t46 = __loadF64((($l16) ? (($l0 + 4640) & 0xFFFFFFFF) : (($l21 + 464) & 0xFFFFFFFF)));
$l33 = $t46;
$l27 = ($l0 + 7272) & 0xFFFFFFFF;
$l30 = ($l0 + 2808) & 0xFFFFFFFF;
$l15 = ($l0 + 4952) & 0xFFFFFFFF;
$l19 = ($l0 + 4112) & 0xFFFFFFFF;
$l12 = ($l0 + 4704) & 0xFFFFFFFF;
$l16 = ($l0 + 5616) & 0xFFFFFFFF;
$l11 = ($l0 + 5424) & 0xFFFFFFFF;
$l21 = $l20;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l18 === 0);
if ($t47) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 2992) & 0xFFFFFFFF, $l21, 104);
do {
$t48 = ($l17 !== 0);
if ($t48) { break 1; }
F332::run(($l4 + 2992) & 0xFFFFFFFF);
} while (false);
$l8 = 2294967296;
do {
$t49 = __loadI32($l4 + 3084);
$l7 = $t49;
$t50 = ($l7 === 4294967295);
if ($t50) { break 1; }
$t51 = __loadI64($l0 + 5432);
$t52 = !__ltu64($l7, $t51);
if ($t52) { break 1; }
$t53 = __loadI32($l11);
$t54 = __loadI32((((($t53 + (__mul32($l7, 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l8 = $t54;
} while (false);
F455::run($l16, 0);
__storeI64($l4 + 2744, 0);
__storeI64($l4 + 2752, 0);
__storeI64($l4 + 2768, -4616189618054758400);
__storeI64($l4 + 2760, -4616189618054758400);
$t55 = __loadI64($l0 + 5432);
$l13 = $t55;
$t56 = __loadI64($l0 + 4920);
$l5 = $t56;
F697::run($l16, ($l4 + 2992) & 0xFFFFFFFF, $l19, $l15, $l12, $l11, $l1, $l2, $l3, ($l4 + 2744) & 0xFFFFFFFF);
do {
$t57 = __loadI64($l0 + 5672);
$l9 = $t57;
$t58 = ($l9 === 0);
if ($t58) { break 1; }
$l7 = ((int)(($l8 !== 2294967296))) & ((int)((__s32($l8) < __s32(0))));
$t59 = __loadI328U($l0 + 6044);
$l25 = $t59;
$t60 = __loadI32($l0 + 5664);
$l8 = $t60;
do {
$t61 = __loadI64($l0 + 5680);
$t62 = ($t61 !== 0);
if ($t62) { break 1; }
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, $l9);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l8);
F698::run($l4, $l9, $l9, 1061456041);
$t63 = __loadI32($l4);
$l8 = $t63;
$t64 = __loadI64($l4 + 8);
$l9 = $t64;
$t65 = __loadI64($l4 + 16);
__storeI64($l0 + 5680, $t65);
__storeI64($l0 + 5672, $l9);
__storeI32($l0 + 5668, 0);
__storeI32($l0 + 5664, $l8);
} while (false);
$t66 = F699::run($l30, $l8, $l33, $l32, $l16, $l1, $l25);
$l25 = $t66;
$t67 = F74::run($l27, 24, 1061456041);
$l8 = $t67;
__storeI328($l8 + 16, $l7);
__storeF64($l8 + 8, $l32);
__storeI32($l8, $l25);
} while (false);
F702::run($l12, $l5);
F461::run($l11, $l13);
$l18 = __add64($l18, -1);
$l21 = ($l21 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t68 = __loadI64(0 + 1298392);
$l13 = $t68;
$l5 = $l13 & 4294967295;
__storeI64(0 + 1298392, ((($l5 === 4294967295)) ? 4294967295 : (__add64($l5, 1))) | ($l13 & -4294967296));
F154::run($l20, ($l20) ? ((($l17 === 0)) ? $l28 : 0) : $l28, $l17);
__storeI6432(0 + 1298392, $l13);
break 2;
} while (false);
F154::run($l20, 0, $l17);
} while (false);
$l16 = (($l4 + 2776) & 0xFFFFFFFF) | 1;
$l11 = ($l4 + 7) & 0xFFFFFFFF;
$l13 = $l14;
$l21 = $l23;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l13 === 0);
if ($t69) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 2888) & 0xFFFFFFFF, $l21, 104);
do {
$t70 = ($l24 !== 0);
if ($t70) { break 1; }
F332::run(($l4 + 2888) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l11, ($l4 + 2888) & 0xFFFFFFFF, 104);
__storeI328($l4 + 2776, 1);
__copy($__bloodpdfEngineM, $l16, $l4, 111);
$t71 = __loadI32($l0 + 7128);
$t72 = __loadI64($l0 + 7136);
$l5 = $t72;
F564::run($l0, ($l4 + 2776) & 0xFFFFFFFF, 0.0, 0, 0.0, (($l5 === 0)) ? 1298624 : $t71, $l5, $l1, $l2, $l3);
do {
$t73 = __loadI328U($l4 + 2776);
$t74 = ($t73 !== 1);
if ($t74) { break 1; }
F574::run(($l4 + 2776) & 0xFFFFFFFF);
} while (false);
$l13 = __add64($l13, -1);
$l21 = ($l21 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t75 = __loadI64(0 + 1298392);
$l13 = $t75;
$l5 = $l13 & 4294967295;
__storeI64(0 + 1298392, ((($l5 === 4294967295)) ? 4294967295 : (__add64($l5, 1))) | ($l13 & -4294967296));
F154::run($l23, ($l23) ? ((($l24 === 0)) ? $l14 : 0) : $l14, $l24);
__storeI6432(0 + 1298392, $l13);
$__bloodpdfEngineG0 = ($l4 + 6160) & 0xFFFFFFFF;
return $l22;
}
}
