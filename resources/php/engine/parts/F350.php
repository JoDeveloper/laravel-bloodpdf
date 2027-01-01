<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F350 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l5 = ($__bloodpdfEngineG0 - 3712) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__fill($__bloodpdfEngineM, ($l5 + 2616) & 0xFFFFFFFF, 0, 176);
__fill($__bloodpdfEngineM, ($l5 + 2272) & 0xFFFFFFFF, 0, 176);
__fill($__bloodpdfEngineM, ($l5 + 1928) & 0xFFFFFFFF, 0, 176);
$t0 = __loadF64($l1 + 464);
$l6 = $t0;
__storeF64($l0 + 2024, $l6);
$t1 = __loadF64($l1 + 472);
$l7 = $t1;
__storeF64($l0 + 2032, $l7);
$t2 = __loadF64($l1 + 480);
$l8 = $t2;
__storeF64($l0 + 2040, $l8);
$t3 = __loadF64($l1 + 496);
$l9 = $t3;
__storeF64($l0 + 2048, $l9);
__storeI64($l5 + 3688, 0);
__storeI64($l5 + 3696, 0);
__storeI64($l5 + 3704, 0);
F189::run(($l5 + 3688) & 0xFFFFFFFF, 1217440);
F669::run(($l5 + 3688) & 0xFFFFFFFF, $l6);
F189::run(($l5 + 3688) & 0xFFFFFFFF, 1217488);
F669::run(($l5 + 3688) & 0xFFFFFFFF, $l7);
F189::run(($l5 + 3688) & 0xFFFFFFFF, 1217536);
F669::run(($l5 + 3688) & 0xFFFFFFFF, $l8);
F189::run(($l5 + 3688) & 0xFFFFFFFF, 1217512);
F669::run(($l5 + 3688) & 0xFFFFFFFF, $l9);
F189::run(($l5 + 3688) & 0xFFFFFFFF, 1217392);
F267::run($l5, ($l5 + 3688) & 0xFFFFFFFF);
__storeI32($l5 + 1524, 0);
$t4 = __loadI64($l5 + 16);
__storeI64($l5 + 1536, $t4);
$t5 = __loadI64($l5 + 8);
__storeI64($l5 + 1528, $t5);
$t6 = __loadI32($l5);
__storeI32($l5 + 1520, $t6);
F670::run(($l5 + 3408) & 0xFFFFFFFF, ($l5 + 1520) & 0xFFFFFFFF);
do {
$t7 = __loadI64($l5 + 1536);
$t8 = ($t7 < 1);
if ($t8) { break 1; }
F64::run(($l5 + 1520) & 0xFFFFFFFF);
} while (false);
$t9 = F671::run(($l5 + 3408) & 0xFFFFFFFF, 1232864);
$l1 = $t9;
$t10 = F671::run(($l5 + 3408) & 0xFFFFFFFF, 1232792);
$l10 = $t10;
F670::run(($l5 + 24) & 0xFFFFFFFF, ($l0 + 1880) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l5 + 3128) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, 280);
F670::run(($l5 + 24) & 0xFFFFFFFF, ($l0 + 1904) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l5 + 2848) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, 280);
F672::run(($l5 + 3408) & 0xFFFFFFFF, ($l5 + 3128) & 0xFFFFFFFF, $l1);
F672::run(($l5 + 3408) & 0xFFFFFFFF, ($l5 + 2848) & 0xFFFFFFFF, $l10);
$l11 = ($l0 + 1952) & 0xFFFFFFFF;
do {
$t11 = __loadI64($l0 + 1968);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = __loadI6432U($l11);
F85::run($t13);
} while (false);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, 0);
__storeI64($l11, 0);
$l1 = ($l0 + 1976) & 0xFFFFFFFF;
do {
$t14 = __loadI64($l0 + 1992);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l1);
F85::run($t16);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l12 = ($l0 + 1928) & 0xFFFFFFFF;
$l10 = ($l5 + 2824) & 0xFFFFFFFF;
$t17 = __loadI64($l5 + 3560);
$l13 = $t17;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t18 = ($l13 === 0);
if ($t18) { break 1; }
F673::run(($l5 + 2816) & 0xFFFFFFFF, ($l5 + 3408) & 0xFFFFFFFF, $l1, 1223992);
$t19 = __loadI328U($l5 + 2816);
$t20 = ($t19 === 0);
if ($t20) { break 5; }
$t21 = __loadI64($l5 + 2840);
$l14 = $t21;
do {
$t22 = F674::run($l10, 1217416);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 1; }
do {
$t24 = ($l14 < 1);
if ($t24) { break 1; }
F64::run($l10);
} while (false);
$t25 = F675::run(($l5 + 3408) & 0xFFFFFFFF, $l1, 1244952);
$l15 = $t25;
$t26 = F74::run($l11, 8, 1102528187);
$l16 = $t26;
__storeI328($l16 + 4, 0);
__storeI32($l16, $l15);
break 6;
} while (false);
$t27 = F674::run($l10, 1217464);
$t28 = $t27 & 1;
if ($t28) { break 2; }
$t29 = F674::run($l10, 1247592);
$l15 = $t29;
$t30 = ($l14 >= 1);
if ($t30) { break 3; }
break 4;
} while (false);
__storeI64($l5 + 2808, 0);
__storeI64($l5 + 2800, 0);
__storeI64($l5 + 2792, 0);
__storeI64($l5 + 1512, 0);
__storeI64($l5 + 1504, 490);
__storeI32($l5 + 1500, 0);
__storeI32($l5 + 1496, 1049297);
F356::run(($l5 + 2616) & 0xFFFFFFFF, ($l5 + 1496) & 0xFFFFFFFF, 1000, $l6, $l7);
$t31 = __loadI32($l5 + 2784);
$l1 = $t31;
__copy($__bloodpdfEngineM, ($l5 + 2448) & 0xFFFFFFFF, ($l5 + 2616) & 0xFFFFFFFF, 168);
$t32 = F74::run(($l5 + 2792) & 0xFFFFFFFF, 168, 1102528187);
__copy($__bloodpdfEngineM, $t32, ($l5 + 2448) & 0xFFFFFFFF, 168);
$t33 = __loadI64($l5 + 3376);
$l13 = $t33;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l13 === 0);
if ($t34) { break 2; }
$t35 = __loadI32($l5 + 3368);
F356::run(($l5 + 2272) & 0xFFFFFFFF, ($t35 + $l10) & 0xFFFFFFFF, $l1, $l6, $l7);
__copy($__bloodpdfEngineM, ($l5 + 2104) & 0xFFFFFFFF, ($l5 + 2272) & 0xFFFFFFFF, 168);
__fill($__bloodpdfEngineM, ($l5 + 2272) & 0xFFFFFFFF, 0, 168);
$t36 = __loadI32($l5 + 2440);
$l1 = $t36;
$t37 = F74::run(($l5 + 2792) & 0xFFFFFFFF, 168, 1102528187);
__copy($__bloodpdfEngineM, $t37, ($l5 + 2104) & 0xFFFFFFFF, 168);
$l13 = __add64($l13, -1);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F340::run(($l5 + 3128) & 0xFFFFFFFF);
$t38 = __loadI64($l5 + 3096);
$l13 = $t38;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l13 === 0);
if ($t39) { break 2; }
$t40 = __loadI32($l5 + 3088);
F356::run(($l5 + 1928) & 0xFFFFFFFF, ($t40 + $l10) & 0xFFFFFFFF, $l1, $l6, $l7);
__copy($__bloodpdfEngineM, ($l5 + 1760) & 0xFFFFFFFF, ($l5 + 1928) & 0xFFFFFFFF, 168);
__fill($__bloodpdfEngineM, ($l5 + 1928) & 0xFFFFFFFF, 0, 168);
$t41 = __loadI32($l5 + 2096);
$l1 = $t41;
$t42 = F74::run(($l5 + 2792) & 0xFFFFFFFF, 168, 1102528187);
__copy($__bloodpdfEngineM, $t42, ($l5 + 1760) & 0xFFFFFFFF, 168);
$l13 = __add64($l13, -1);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F340::run(($l5 + 2848) & 0xFFFFFFFF);
$t43 = __loadI32($l5 + 2792);
$l1 = $t43;
$t44 = __loadI64($l5 + 2800);
$l13 = $t44;
F357::run(($l5 + 1592) & 0xFFFFFFFF, $l1, $l13);
$t45 = __loadI64($l5 + 2808);
F358::run($l1, $l13, $t45);
do {
$t46 = (($l3 & 1) === 0);
if ($t46) { break 1; }
$t47 = __loadI32($l5 + 1640);
$t48 = __loadI64($l5 + 1648);
F286::run(($l5 + 1568) & 0xFFFFFFFF, $l2, $t47, $t48);
$t49 = __loadI64($l5 + 1576);
$l14 = $t49;
$l13 = $l14;
$t50 = __loadI32($l5 + 1568);
$l15 = $t50;
$l1 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l13 === 0);
if ($t51) { break 2; }
$t52 = __loadI64($l1 + 16);
__storeI64($l5 + 1560, $t52);
$t53 = __loadI64($l1 + 8);
__storeI64($l5 + 1552, $t53);
$t54 = __loadI64($l1);
__storeI64($l5 + 1544, $t54);
$t55 = F74::run($l4, 24, 1102528187);
$l10 = $t55;
$t56 = __loadI64($l5 + 1560);
__storeI64($l10 + 16, $t56);
$t57 = __loadI64($l5 + 1552);
__storeI64($l10 + 8, $t57);
$t58 = __loadI64($l5 + 1544);
__storeI64($l10, $t58);
$l13 = __add64($l13, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t59 = __loadI64(0 + 1298392);
$l13 = $t59;
$l17 = $l13 & 4294967295;
__storeI64(0 + 1298392, ((($l17 === 4294967295)) ? 4294967295 : (__add64($l17, 1))) | ($l13 & -4294967296));
$t60 = __loadI64($l5 + 1584);
$l17 = $t60;
F347::run($l15, ($l15) ? ((($l17 === 0)) ? $l14 : 0) : $l14, $l17);
__storeI6432(0 + 1298392, $l13);
} while (false);
F676::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 3408) & 0xFFFFFFFF, ($l5 + 1592) & 0xFFFFFFFF, $l6, $l7);
F362::run(($l5 + 1592) & 0xFFFFFFFF);
F341::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l5 + 24) & 0xFFFFFFFF, 1472);
__copy($__bloodpdfEngineM, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 3408) & 0xFFFFFFFF, 280);
$l1 = ($l0 + 1472) & 0xFFFFFFFF;
F340::run($l1);
__copy($__bloodpdfEngineM, $l1, ($l5 + 24) & 0xFFFFFFFF, 280);
$__bloodpdfEngineG0 = ($l5 + 3712) & 0xFFFFFFFF;
return;
} while (false);
do {
$t61 = ($l14 < 1);
if ($t61) { break 1; }
F64::run($l10);
} while (false);
$t62 = F675::run(($l5 + 3408) & 0xFFFFFFFF, $l1, 1244952);
$l15 = $t62;
$t63 = F74::run($l11, 8, 1102528187);
$l16 = $t63;
__storeI328($l16 + 4, 1);
__storeI32($l16, $l15);
break 3;
} while (false);
F64::run($l10);
} while (false);
$t64 = (($l15 & 1) === 0);
if ($t64) { break 1; }
$t65 = F675::run(($l5 + 3408) & 0xFFFFFFFF, $l1, $l12);
} while (false);
$l13 = __add64($l13, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
}
}
