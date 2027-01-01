<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1357 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l9 = ($__bloodpdfEngineG0 - 2912) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
__fill($__bloodpdfEngineM, ($l9 + 552) & 0xFFFFFFFF, 0, 376);
__storeI64($l9 + 48, 0);
__storeI64($l9 + 40, 0);
__storeI64($l9 + 32, 0);
__storeI64($l9 + 24, 0);
__storeI64($l9 + 2512, 0);
__storeI64($l9 + 2520, 0);
__storeI64($l9 + 2528, 0);
do {
do {
do {
$t0 = __loadI64($l1 + 152);
$l10 = $t0;
$t1 = !__ltu64($l2, $l10);
if ($t1) { break 1; }
$t2 = __loadF64($l3 + 16);
$l11 = $t2;
$t3 = ($l11 <= (0.0));
if ($t3) { break 1; }
$t4 = __loadF64($l3 + 24);
$l12 = $t4;
$t5 = ($l12 <= (0.0));
if ($t5) { break 1; }
$t6 = $l8 & 1;
if ($t6) { break 2; }
$t7 = F1863::run($l1, $l2);
$t8 = $t7 & 1;
if ($t8) { break 2; }
} while (false);
F2163::run($l7);
__fill($__bloodpdfEngineM, $l0, 0, 48);
break 2;
} while (false);
F1861::run(($l9 + 24) & 0xFFFFFFFF, $l1, $l2, 1231472);
do {
do {
$t9 = __loadI328U($l9 + 24);
$t10 = $t9;
if ($t10) { break 1; }
$l13 = 0;
$l14 = 13;
$l15 = 0;
$l16 = 1052020;
break 2;
} while (false);
$t11 = __loadI64($l9 + 48);
$l13 = $t11;
$t12 = __loadI64($l9 + 40);
$l14 = $t12;
$t13 = __loadI32($l9 + 36);
$l15 = $t13;
$t14 = __loadI32($l9 + 32);
$l16 = $t14;
} while (false);
__storeI64($l9 + 2504, $l13);
__storeI64($l9 + 2496, $l14);
__storeI32($l9 + 2492, $l15);
__storeI32($l9 + 2488, $l16);
F1945::run(($l9 + 2536) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t15 = __loadI328U($l9 + 2536);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
$t17 = __loadF64($l9 + 2544);
$l17 = $t17;
$t18 = __loadF64($l9 + 2552);
$l18 = $t18;
$t19 = __loadF64($l9 + 2560);
$l11 = $t19;
$t20 = __loadF64($l9 + 2568);
$l12 = $t20;
break 2;
} while (false);
do {
do {
$t21 = (($l8 & 1) === 0);
if ($t21) { break 1; }
do {
$t22 = ($l13 < 1);
if ($t22) { break 1; }
F64::run(($l9 + 2488) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 2504, 0);
__storeI64($l9 + 2496, 4);
__storeI32($l9 + 2492, 0);
__storeI32($l9 + 2488, 1058055);
F1198::run(($l9 + 976) & 0xFFFFFFFF, $l1, $l2, 1);
$t23 = __loadF64($l9 + 2456);
$l17 = $t23;
$t24 = __loadI328U($l9 + 2480);
$l11 = ($t24) ? ((($l17 > (0.0))) ? $l17 : $l11) : $l11;
do {
do {
$t25 = __loadI328U($l9 + 2481);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
$t27 = __loadF64($l9 + 2464);
$l17 = $t27;
$l12 = (($l17 > (0.0))) ? $l17 : $l12;
F1199::run(($l9 + 976) & 0xFFFFFFFF);
break 2;
} while (false);
F1199::run(($l9 + 976) & 0xFFFFFFFF);
} while (false);
$l12 = __fdiv($l12, (0.75));
$l11 = __fdiv($l11, (0.75));
$l17 = 0.0;
$l13 = 0;
break 2;
} while (false);
$l12 = __fdiv($l12, (0.75));
$l11 = __fdiv($l11, (0.75));
$l17 = 0.0;
} while (false);
$l18 = 0.0;
} while (false);
F2164::run(($l9 + 928) & 0xFFFFFFFF, $l17, $l18, $l11, $l12, $l3, ($l9 + 2488) & 0xFFFFFFFF);
do {
$t28 = ($l13 < 1);
if ($t28) { break 1; }
F64::run(($l9 + 2488) & 0xFFFFFFFF);
} while (false);
$l16 = ($l0 + 24) & 0xFFFFFFFF;
$l13 = 7;
F285::run(($l9 + 8) & 0xFFFFFFFF, 128, 7, 4097979915);
$t29 = __loadI64($l9 + 16);
$l14 = $t29;
$t30 = __loadI32($l9 + 8);
$l19 = $t30;
$l15 = $l19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l13 === 0);
if ($t31) { break 2; }
__fill($__bloodpdfEngineM, $l15, 0, 128);
$l13 = __add64($l13, -1);
$l15 = ($l15 + 128) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l9 + 2856, 0);
__storeI64($l9 + 2848, 0);
__storeI64($l9 + 2840, 0);
__fill($__bloodpdfEngineM, ((($l9 + 2536) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF, 0, 152);
__copy($__bloodpdfEngineM, ($l9 + 2536) & 0xFFFFFFFF, $l7, 128);
__storeI328($l9 + 2908, 0);
__storeI64($l9 + 2832, $l14);
__storeI64($l9 + 2824, 7);
__storeI32($l9 + 2820, 0);
__storeI32($l9 + 2816, $l19);
__storeI64($l9 + 2872, 0);
__storeI64($l9 + 2880, 0);
__storeI32($l9 + 2888, 0);
__storeI32($l9 + 2904, $l5);
__storeI64($l9 + 2864, 4625196817309499392);
__storeI32($l9 + 2900, 0);
__storeI64($l9 + 2892, 0);
do {
$t32 = __ltu64(4096, $l10);
if ($t32) { break 1; }
F2017::run($l1, ($l9 + 2536) & 0xFFFFFFFF);
} while (false);
F2165::run($l1, $l2, 0, ($l9 + 2536) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l9 + 552) & 0xFFFFFFFF, ($l9 + 2536) & 0xFFFFFFFF, 376);
F1519::run(($l9 + 56) & 0xFFFFFFFF, ($l9 + 928) & 0xFFFFFFFF, $l5);
$l15 = $l8 ^ 1;
F1946::run(($l9 + 56) & 0xFFFFFFFF, $l1, $l2, $l11, $l12, $l6, $l15);
do {
$t33 = $l15 & 1;
if ($t33) { break 1; }
$t34 = __loadF64($l1 + 264);
$l17 = $t34;
$t35 = ($l17 == (16.0));
if ($t35) { break 1; }
__storeF64($l9 + 496, $l17);
} while (false);
$t36 = __loadF64($l9 + 496);
__storeF64($l9 + 880, $t36);
do {
$t37 = __loadI328U($l9 + 542);
$t38 = $t37;
if ($t38) { break 1; }
$t39 = __loadF64($l9 + 472);
$t40 = ($t39 <= (0.0));
if ($t40) { break 1; }
$l13 = 0;
do {
$t41 = __loadI328U($l9 + 543);
$l7 = $t41;
$t42 = $l7;
if ($t42) { break 1; }
F919::run(($l9 + 2512) & 0xFFFFFFFF, $l3);
$t43 = __loadI64($l9 + 2520);
$l13 = $t43;
} while (false);
do {
do {
do {
$t44 = $l8 & 1;
if ($t44) { break 1; }
$l3 = 0;
$t45 = __loadI64((($l6 + 1424) & 0xFFFFFFFF));
$t46 = ($t45 !== 0);
if ($t46) { break 3; }
$t47 = __loadF64($l9 + 472);
$l17 = $t47;
$t48 = ($l17 < (1.0));
if ($t48) { break 2; }
break 3;
} while (false);
$l3 = 0;
$t49 = __loadF64($l9 + 472);
$l17 = $t49;
$t50 = (((int)(($l17 < (1.0)))) === 0);
if ($t50) { break 2; }
} while (false);
F1797::run(($l9 + 2512) & 0xFFFFFFFF, $l17);
$l3 = 1;
} while (false);
F2166::run($l1, $l2, ($l9 + 56) & 0xFFFFFFFF, $l11, $l12, ($l9 + 552) & 0xFFFFFFFF, $l6, 0, $l4, ($l9 + 2512) & 0xFFFFFFFF);
F1522::run(($l9 + 56) & 0xFFFFFFFF);
$t51 = __loadI32($l9 + 832);
$t52 = __loadI64($l9 + 840);
$t53 = __loadI64($l9 + 848);
F2167::run($t51, $t52, $t53);
__storeI64($l9 + 848, 0);
__storeI64($l9 + 840, 0);
__storeI64($l9 + 832, 0);
$l15 = ($l9 + 856) & 0xFFFFFFFF;
do {
$t54 = __loadI64($l9 + 872);
$t55 = ($t54 === 0);
if ($t55) { break 1; }
$t56 = __loadI6432U($l9 + 856);
F85::run($t56);
} while (false);
__storeI64($l15 + 16, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15, 0);
do {
$t57 = ($l3 === 0);
if ($t57) { break 1; }
F2168::run(($l9 + 2512) & 0xFFFFFFFF, $l13);
} while (false);
do {
$t58 = $l7;
if ($t58) { break 1; }
F1377::run(($l9 + 2512) & 0xFFFFFFFF);
} while (false);
$t59 = __loadI64($l9 + 2528);
__storeI64($l0 + 16, $t59);
$t60 = __loadI64($l9 + 2520);
__storeI64($l0 + 8, $t60);
$t61 = __loadI64($l9 + 2512);
__storeI64($l0, $t61);
$t62 = __loadI64($l9 + 808);
__storeI64($l16, $t62);
$t63 = __loadI64($l9 + 816);
__storeI64($l16 + 8, $t63);
$t64 = __loadI64($l9 + 824);
__storeI64($l16 + 16, $t64);
__storeI64($l9 + 808, 0);
__storeI64($l9 + 816, 0);
__storeI64($l9 + 824, 0);
F2169::run(($l9 + 552) & 0xFFFFFFFF);
break 2;
} while (false);
F1522::run(($l9 + 56) & 0xFFFFFFFF);
F2169::run(($l9 + 552) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, $l0, 0, 48);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 2912) & 0xFFFFFFFF;
}
}
