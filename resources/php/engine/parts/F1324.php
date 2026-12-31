<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1324 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l8 = ($__bloodpdfEngineG0 - 2528) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI64($l8 + 1608, 0);
__storeI64($l8 + 1600, 0);
__storeI64($l8 + 1592, 0);
do {
do {
do {
$t0 = __loadI64($l1 + 152);
$l9 = $t0;
$t1 = !__ltu64($l2, $l9);
if ($t1) { break 1; }
$t2 = __loadF64($l3 + 16);
$l10 = $t2;
$t3 = ($l10 <= (0.0));
if ($t3) { break 1; }
$t4 = __loadF64($l3 + 24);
$l11 = $t4;
$t5 = (((int)(($l11 <= (0.0)))) === 0);
if ($t5) { break 2; }
} while (false);
F1327::run($l7);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F1328::run(($l8 + 1616) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t6 = __loadI328U($l8 + 1616);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$t8 = __loadF64($l8 + 1648);
$l11 = $t8;
$t9 = __loadF64($l8 + 1640);
$l10 = $t9;
$t10 = __loadF64($l8 + 1632);
$l12 = $t10;
$t11 = __loadF64($l8 + 1624);
$l13 = $t11;
break 2;
} while (false);
$l11 = __fdiv($l11, (0.75));
$l10 = __fdiv($l10, (0.75));
$l13 = 0.0;
$l12 = 0.0;
} while (false);
$l14 = 0;
__storeI64($l8 + 136, 0);
__storeI64($l8 + 128, 19);
$l15 = 0;
__storeI32($l8 + 124, 0);
__storeI32($l8 + 120, 267066);
F1005::run(($l8 + 1616) & 0xFFFFFFFF, $l1, $l2, ($l8 + 120) & 0xFFFFFFFF);
do {
do {
$t12 = __loadI328U($l8 + 1616);
$t13 = ($t12 === 1);
if ($t13) { break 1; }
$l16 = 264946;
$l17 = 13;
break 2;
} while (false);
$t14 = __loadI64($l8 + 1640);
$l14 = $t14;
$t15 = __loadI64($l8 + 1632);
$l17 = $t15;
$t16 = __loadI32($l8 + 1628);
$l15 = $t16;
$t17 = __loadI32($l8 + 1624);
$l16 = $t17;
} while (false);
__storeI64($l8 + 1576, $l17);
__storeI32($l8 + 1572, $l15);
__storeI32($l8 + 1568, $l16);
__storeI64($l8 + 1584, $l14);
F1329::run(($l8 + 1520) & 0xFFFFFFFF, $l13, $l12, $l10, $l11, $l3, ($l8 + 1568) & 0xFFFFFFFF);
do {
$t18 = ($l14 < 1);
if ($t18) { break 1; }
F61::run(($l8 + 1568) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ((($l8 + 1616) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF, 0, 768);
__copy($__bloodpdfEngineM, ($l8 + 1616) & 0xFFFFFFFF, $l7, 128);
__storeI64($l8 + 2517, 0);
__storeI64($l8 + 2512, 0);
do {
$t19 = __ltu64(4096, $l9);
if ($t19) { break 1; }
F1330::run($l1, ($l8 + 1616) & 0xFFFFFFFF);
} while (false);
F1331::run($l1, $l2, 0, ($l8 + 1616) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l8 + 608) & 0xFFFFFFFF, ($l8 + 1616) & 0xFFFFFFFF, 912);
F1332::run(($l8 + 144) & 0xFFFFFFFF, ($l8 + 1520) & 0xFFFFFFFF, $l5);
F1002::run(($l8 + 144) & 0xFFFFFFFF, $l1, $l2, $l10, $l11, $l6, 1);
do {
do {
$t20 = __loadI328U($l8 + 597);
$t21 = $t20;
if ($t21) { break 1; }
$t22 = __loadF64($l8 + 536);
$l12 = $t22;
$t23 = (((int)(($l12 <= (0.0)))) === 0);
if ($t23) { break 2; }
} while (false);
F1333::run(($l8 + 144) & 0xFFFFFFFF);
F1334::run(($l8 + 608) & 0xFFFFFFFF);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
do {
do {
$t24 = __loadI328U($l8 + 598);
$l5 = $t24;
$t25 = ($l5 === 0);
if ($t25) { break 1; }
$l7 = 0;
$l17 = 0;
$l14 = 0;
break 2;
} while (false);
F68::run(($l8 + 64) & 0xFFFFFFFF, 0, 0, 0, 584, 2249029191);
__storeI64($l8 + 1592, 0);
$t26 = __loadI64($l8 + 72);
$l17 = $t26;
__storeI64($l8 + 1608, $l17);
$t27 = __loadI64($l8 + 64);
$l14 = $t27;
$l7 = ($l14 & 0xFFFFFFFF);
__storeI32($l8 + 1592, $l7);
__storeI328($l7, 2);
$t28 = __loadI64($l3);
__storeI64($l8 + 88, $t28);
$t29 = __loadI64($l3 + 8);
__storeI64($l8 + 96, $t29);
$t30 = __loadI64($l3 + 16);
__storeI64($l8 + 104, $t30);
$t31 = __loadI64($l3 + 24);
__storeI64($l8 + 112, $t31);
do {
$t32 = __ltu64(1, $l17);
if ($t32) { break 1; }
F68::run(($l8 + 48) & 0xFFFFFFFF, $l14 & 4294967295, 1, $l17, 584, 2249029191);
__storeI64($l8 + 1592, 0);
$t33 = __loadI32($l8 + 48);
$l7 = $t33;
__storeI32($l8 + 1592, $l7);
$t34 = __loadI64($l8 + 56);
$l17 = $t34;
__storeI64($l8 + 1608, $l17);
} while (false);
__storeI328((($l7 + 584) & 0xFFFFFFFF), 12);
__copy($__bloodpdfEngineM, ($l7 + 585) & 0xFFFFFFFF, ($l8 + 81) & 0xFFFFFFFF, 39);
__storeI64((($l7 + 640) & 0xFFFFFFFF), 0);
__storeI64((($l7 + 632) & 0xFFFFFFFF), 0);
__storeI64((($l7 + 624) & 0xFFFFFFFF), 0);
__storeI64((($l7 + 672) & 0xFFFFFFFF), 0);
__storeI64((($l7 + 664) & 0xFFFFFFFF), -4647714812233515008);
__storeI64((($l7 + 656) & 0xFFFFFFFF), -4647714812233515008);
__storeI64((($l7 + 680) & 0xFFFFFFFF), 0);
__storeI64((($l7 + 648) & 0xFFFFFFFF), 0);
$l14 = 2;
__storeI64($l8 + 1600, 2);
$t35 = __loadF64($l8 + 536);
$l12 = $t35;
} while (false);
do {
$t36 = __loadI64($l6 + 1344);
$l15 = ((int)(($t36 === 0))) & ((int)(($l12 < (1.0))));
$t37 = ($l15 !== 1);
if ($t37) { break 1; }
do {
$t38 = __ltu64($l14, $l17);
if ($t38) { break 1; }
F68::run(($l8 + 32) & 0xFFFFFFFF, $l7, $l14, $l17, 584, 2249029191);
__storeI64($l8 + 1592, 0);
$t39 = __loadI32($l8 + 32);
$l7 = $t39;
__storeI32($l8 + 1592, $l7);
$t40 = __loadI64($l8 + 40);
__storeI64($l8 + 1608, $t40);
} while (false);
$l3 = ($l7 + (__mul32((($l14 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l3 + 8, $l12);
__storeI328($l3, 5);
__storeI64($l8 + 1600, $l14 | 1);
} while (false);
$t41 = __loadI32($l1 + 144);
$t42 = __loadI32((($t41 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4);
$l2 = $t42;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = $l2;
$t43 = ($l3 === 4294967295);
if ($t43) { break 2; }
F1335::run($l1, $l3, ($l8 + 144) & 0xFFFFFFFF, $l10, $l11, ($l8 + 608) & 0xFFFFFFFF, $l6, 0, $l4, ($l8 + 1592) & 0xFFFFFFFF);
$l2 = 4294967295;
$t44 = !__ltu64($l3, $l9);
if ($t44) { continue 1; }
$t45 = __loadI32($l1 + 144);
$t46 = __loadI32((($t45 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 8);
$l2 = $t46;
continue 1;
}
} while (false);
F1333::run(($l8 + 144) & 0xFFFFFFFF);
F1334::run(($l8 + 608) & 0xFFFFFFFF);
do {
$t47 = ($l15 === 0);
if ($t47) { break 1; }
do {
$t48 = __loadI64($l8 + 1600);
$l9 = $t48;
$t49 = !__ltu64(($l14 | 1), $l9);
if ($t49) { break 1; }
$t50 = __loadI32($l8 + 1592);
$l1 = $t50;
do {
$t51 = __loadI64($l8 + 1608);
$l14 = $t51;
$t52 = __ltu64($l9, $l14);
if ($t52) { break 1; }
F68::run(($l8 + 16) & 0xFFFFFFFF, $l1, $l9, $l14, 584, 2249029191);
__storeI64($l8 + 1592, 0);
$t53 = __loadI32($l8 + 16);
$l1 = $t53;
__storeI32($l8 + 1592, $l1);
$t54 = __loadI64($l8 + 24);
__storeI64($l8 + 1608, $t54);
} while (false);
__storeI328((($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 6);
__storeI64($l8 + 1600, __add64($l9, 1));
break 2;
} while (false);
F429::run(($l8 + 1592) & 0xFFFFFFFF, $l14);
} while (false);
do {
$t55 = $l5;
if ($t55) { break 1; }
$t56 = __loadI32($l8 + 1592);
$l1 = $t56;
do {
$t57 = __loadI64($l8 + 1600);
$l9 = $t57;
$t58 = __loadI64($l8 + 1608);
$l14 = $t58;
$t59 = __ltu64($l9, $l14);
if ($t59) { break 1; }
F68::run($l8, $l1, $l9, $l14, 584, 2249029191);
__storeI64($l8 + 1592, 0);
$t60 = __loadI32($l8);
$l1 = $t60;
__storeI32($l8 + 1592, $l1);
$t61 = __loadI64($l8 + 8);
__storeI64($l8 + 1608, $t61);
} while (false);
__storeI328((($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
__storeI64($l8 + 1600, __add64($l9, 1));
} while (false);
$t62 = __loadI64($l8 + 1608);
__storeI64($l0 + 16, $t62);
$t63 = __loadI64($l8 + 1600);
__storeI64($l0 + 8, $t63);
$t64 = __loadI64($l8 + 1592);
__storeI64($l0, $t64);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 2528) & 0xFFFFFFFF;
}
}
