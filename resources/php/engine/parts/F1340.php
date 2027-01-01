<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1340 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 3888) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__fill($__bloodpdfEngineM, ($l10 + 3440) & 0xFFFFFFFF, 0, 288);
$l11 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
$l12 = ($l1 + 2176) & 0xFFFFFFFF;
$t0 = F381::run($l12, $l3);
$l13 = $t0;
$t1 = (($l13 & 255) !== 1);
if ($t1) { break 1; }
$l14 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
$t2 = __loadI64($l1 + 3136);
$l13 = __add64($t2, 1);
$t3 = __loadI32($l1 + 3128);
$l15 = ($t3 + 72) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __add64($l13, -1);
$t4 = ($l13 === 0);
if ($t4) { break 2; }
$t5 = __loadI32($l15);
$l16 = $t5;
$l17 = ($l15 + 96) & 0xFFFFFFFF;
$l15 = $l17;
$t6 = ($l16 !== $l14);
if ($t6) { continue 1; }
break;
}
__storeI64($l10 + 3864, 0);
__storeI64($l10 + 3872, 0);
__storeI64($l10 + 3880, 0);
$l15 = ($l17 + 4294967128) & 0xFFFFFFFF;
$t7 = __loadI32($l15 + 80);
$l4 = ((float)$t7) * (0.75);
__storeF64($l10 + 1616, $l4);
$t8 = __loadI32($l15 + 76);
$l18 = ((float)$t8) * (0.75);
__storeF64($l10 + 1608, $l18);
$l15 = $l9 & 1;
__storeF64($l10 + 1600, ($l15) ? (0.0) : ($l8 - $l4));
__storeF64($l10 + 1592, ($l15) ? (0.0) : (($l6 & 1) ? ($l7 + (5.25)) : (-($l18 + (5.25)))));
F1341::run(($l10 + 3864) & 0xFFFFFFFF, $l14, ($l10 + 1592) & 0xFFFFFFFF);
__storeF64($l0 + 40, $l4);
__storeF64($l0 + 32, $l18);
__storeI328($l0, 1);
$t9 = __loadI64($l10 + 3880);
__storeI64($l11 + 16, $t9);
$t10 = __loadI64($l10 + 3872);
__storeI64($l11 + 8, $t10);
$t11 = __loadI64($l10 + 3864);
__storeI64($l11, $t11);
break 2;
} while (false);
F1342::run(($l10 + 3752) & 0xFFFFFFFF, $l1, $l3, 1);
do {
do {
do {
do {
$t12 = __loadI328U($l10 + 3752);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = __loadI328U($l10 + 3760);
$t15 = $t14;
if ($t15 === 0) { break 3; } elseif ($t15 === 1) { break 4; } else { break 2; }
} while (false);
__storeI328($l0, 0);
break 4;
} while (false);
F289::run(($l10 + 3760) & 0xFFFFFFFF);
__storeI328($l0, 0);
break 3;
} while (false);
$t16 = __loadI32($l10 + 3848);
$l18 = ((float)$t16) * (0.75);
$t17 = __loadI32($l10 + 3844);
$l4 = ((float)$t17) * (0.75);
$t18 = __loadI32($l10 + 3840);
$l15 = $t18;
$l16 = ($l10 + 3768) & 0xFFFFFFFF;
do {
do {
$t19 = F381::run($l12, $l3);
$l13 = $t19;
$t20 = (($l13 & 255) !== 1);
if ($t20) { break 1; }
F1343::run($l16);
$l15 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
$t21 = __loadI64($l3 + 16);
$l13 = $t21;
__storeI64($l10 + 16, $l13);
$t22 = __loadI64($l3 + 8);
__storeI64($l10 + 8, $t22);
$t23 = __loadI64($l3);
__storeI64($l10, $t23);
do {
do {
$t24 = ($l13 > 0);
if ($t24) { break 1; }
$t25 = ($l13 !== -5764607523034234880);
if ($t25) { break 2; }
} while (false);
F73::run($l10);
$t26 = __loadI64($l10 + 16);
$l13 = $t26;
} while (false);
$t27 = __loadI32($l10);
$t28 = __loadI32($l10 + 4);
$t29 = __loadI64($l10 + 8);
F384::run($l12, $t27, $t28, $t29, $l13, $l15);
F623::run(($l1 + 3128) & 0xFFFFFFFF, $l16);
} while (false);
__storeI64($l10 + 1640, 0);
__storeI64($l10 + 1632, 0);
__storeI64($l10 + 1624, 0);
__storeF64($l10 + 1552, $l18);
__storeF64($l10 + 1544, $l4);
$l16 = $l9 & 1;
__storeF64($l10 + 1536, ($l16) ? (0.0) : ($l8 - $l18));
__storeF64($l10 + 1528, ($l16) ? (0.0) : (($l6 & 1) ? ($l7 + (5.25)) : (-($l4 + (5.25)))));
F1341::run(($l10 + 1624) & 0xFFFFFFFF, $l15, ($l10 + 1528) & 0xFFFFFFFF);
__storeI328($l0, 1);
__storeF64($l0 + 40, $l18);
__storeF64($l0 + 32, $l4);
$t30 = __loadI64($l10 + 1624);
__storeI64($l11, $t30);
$t31 = __loadI64($l10 + 1632);
__storeI64($l11 + 8, $t31);
$t32 = __loadI64($l10 + 1640);
__storeI64($l11 + 16, $t32);
break 2;
} while (false);
$t33 = __loadI64($l10 + 3784);
__storeI64($l10 + 3744, $t33);
$t34 = __loadI64($l10 + 3776);
__storeI64($l10 + 3736, $t34);
$t35 = __loadI64($l10 + 3768);
__storeI64($l10 + 3728, $t35);
F1344::run(($l10 + 3440) & 0xFFFFFFFF, ($l10 + 3728) & 0xFFFFFFFF);
do {
$t36 = __loadI64($l10 + 3744);
$t37 = ($t36 < 1);
if ($t37) { break 1; }
F64::run(($l10 + 3728) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 3160) & 0xFFFFFFFF, ($l10 + 3440) & 0xFFFFFFFF, 280);
do {
$t38 = __loadI64($l10 + 3720);
$l13 = $t38;
$t39 = (($l13 & 255) !== 1);
if ($t39) { break 1; }
$l15 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
F1345::run(($l10 + 1648) & 0xFFFFFFFF, ($l10 + 3160) & 0xFFFFFFFF, $l15, 1);
$l18 = $l4;
do {
$t40 = __loadI328U($l10 + 3152);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
$l18 = $l4;
$t42 = __loadF64($l10 + 3128);
$l19 = $t42;
$t43 = (((int)(($l19 > (0.0)))) === 0);
if ($t43) { break 1; }
$l18 = $l19;
} while (false);
do {
$t44 = __loadI328U($l10 + 3153);
$t45 = ($t44 !== 1);
if ($t45) { break 1; }
$t46 = __loadF64($l10 + 3136);
$l19 = $t46;
$t47 = (((int)(($l19 > (0.0)))) === 0);
if ($t47) { break 1; }
$l4 = $l19;
} while (false);
__storeF64($l10 + 1584, $l4);
__storeF64($l10 + 1576, $l18);
$l16 = $l9 & 1;
__storeF64($l10 + 1568, ($l16) ? (0.0) : ($l8 - $l4));
__storeF64($l10 + 1560, ($l16) ? (0.0) : (($l6 & 1) ? ($l7 + (5.25)) : (-($l18 + (5.25)))));
__copy($__bloodpdfEngineM, ($l10 + 48) & 0xFFFFFFFF, ($l10 + 1648) & 0xFFFFFFFF, 1480);
__storeI328($l10 + 1648, 0);
F1346::run(($l10 + 1648) & 0xFFFFFFFF);
F1347::run(($l10 + 24) & 0xFFFFFFFF, $l1, $l2, ($l10 + 3160) & 0xFFFFFFFF, $l15, ($l10 + 1560) & 0xFFFFFFFF, $l5, ($l10 + 48) & 0xFFFFFFFF);
F340::run(($l10 + 3160) & 0xFFFFFFFF);
__storeI328($l0, 1);
__storeF64($l0 + 40, $l4);
__storeF64($l0 + 32, $l18);
$t48 = __loadI64($l10 + 24);
__storeI64($l11, $t48);
$t49 = __loadI64($l10 + 32);
__storeI64($l11 + 8, $t49);
$t50 = __loadI64($l10 + 40);
__storeI64($l11 + 16, $t50);
break 2;
} while (false);
F340::run(($l10 + 3160) & 0xFFFFFFFF);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 3888) & 0xFFFFFFFF;
}
}
