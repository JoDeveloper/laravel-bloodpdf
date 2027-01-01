<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1380 {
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
$t0 = F378::run($l12, $l3);
$l13 = $t0;
$t1 = (($l13 & 255) !== 1);
if ($t1) { break 1; }
$l14 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (($addr = $l1 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = (\is_int($v64 = $t2 + 1) ? $v64 : __add64($t2, 1));
if (($addr = $l1 + 3128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t3 + 72) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$t4 = ($l13 === 0);
if ($t4) { break 2; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l15 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ((float)$t7) * (0.75);
__storeF64($l10 + 1616, $l4);
if (($addr = $l15 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ((float)$t8) * (0.75);
__storeF64($l10 + 1608, $l18);
$l15 = $l9 & 1;
__storeF64($l10 + 1600, ($l15) ? (0.0) : ($l8 - $l4));
__storeF64($l10 + 1592, ($l15) ? (0.0) : (($l6 & 1) ? ($l7 + (5.25)) : (-($l18 + (5.25)))));
F1381::run(($l10 + 3864) & 0xFFFFFFFF, $l14, ($l10 + 1592) & 0xFFFFFFFF);
__storeF64($l0 + 40, $l4);
__storeF64($l0 + 32, $l18);
__storeI328($l0, 1);
if (($addr = $l10 + 3880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 16, $t9);
if (($addr = $l10 + 3872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t10);
if (($addr = $l10 + 3864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t11);
break 2;
} while (false);
F1382::run(($l10 + 3752) & 0xFFFFFFFF, $l1, $l3, 1);
do {
do {
do {
do {
if (($addr = $l10 + 3752) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
if (($addr = $l10 + 3760) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = $t14;
if ($t15 === 0) { break 3; } elseif ($t15 === 1) { break 4; } else { break 2; }
} while (false);
__storeI328($l0, 0);
break 4;
} while (false);
F286::run(($l10 + 3760) & 0xFFFFFFFF);
__storeI328($l0, 0);
break 3;
} while (false);
if (($addr = $l10 + 3848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ((float)$t16) * (0.75);
if (($addr = $l10 + 3844) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ((float)$t17) * (0.75);
if (($addr = $l10 + 3840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t18;
$l16 = ($l10 + 3768) & 0xFFFFFFFF;
do {
do {
$t19 = F378::run($l12, $l3);
$l13 = $t19;
$t20 = (($l13 & 255) !== 1);
if ($t20) { break 1; }
F1383::run($l16);
$l15 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t21;
__storeI64($l10 + 16, $l13);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t22);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t23);
do {
do {
$t24 = ($l13 > 0);
if ($t24) { break 1; }
$t25 = ($l13 !== -5764607523034234880);
if ($t25) { break 2; }
} while (false);
F73::run($l10);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t26;
} while (false);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F381::run($l12, $t27, $t28, $t29, $l13, $l15);
F621::run(($l1 + 3128) & 0xFFFFFFFF, $l16);
} while (false);
__storeI64($l10 + 1640, 0);
__storeI64($l10 + 1632, 0);
__storeI64($l10 + 1624, 0);
__storeF64($l10 + 1552, $l18);
__storeF64($l10 + 1544, $l4);
$l16 = $l9 & 1;
__storeF64($l10 + 1536, ($l16) ? (0.0) : ($l8 - $l18));
__storeF64($l10 + 1528, ($l16) ? (0.0) : (($l6 & 1) ? ($l7 + (5.25)) : (-($l4 + (5.25)))));
F1381::run(($l10 + 1624) & 0xFFFFFFFF, $l15, ($l10 + 1528) & 0xFFFFFFFF);
__storeI328($l0, 1);
__storeF64($l0 + 40, $l18);
__storeF64($l0 + 32, $l4);
if (($addr = $l10 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t30);
if (($addr = $l10 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t31);
if (($addr = $l10 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 16, $t32);
break 2;
} while (false);
if (($addr = $l10 + 3784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 3744, $t33);
if (($addr = $l10 + 3776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 3736, $t34);
if (($addr = $l10 + 3768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 3728, $t35);
F1384::run(($l10 + 3440) & 0xFFFFFFFF, ($l10 + 3728) & 0xFFFFFFFF);
do {
if (($addr = $l10 + 3744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 < 1);
if ($t37) { break 1; }
F64::run(($l10 + 3728) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 3160) & 0xFFFFFFFF, ($l10 + 3440) & 0xFFFFFFFF, 280);
do {
if (($addr = $l10 + 3720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t38;
$t39 = (($l13 & 255) !== 1);
if ($t39) { break 1; }
$l15 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
F1385::run(($l10 + 1648) & 0xFFFFFFFF, ($l10 + 3160) & 0xFFFFFFFF, $l15, 1);
$l18 = $l4;
do {
if (($addr = $l10 + 3152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
$l18 = $l4;
if (($addr = $l10 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t42;
$t43 = (((int)(($l19 > (0.0)))) === 0);
if ($t43) { break 1; }
$l18 = $l19;
} while (false);
do {
if (($addr = $l10 + 3153) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
$t45 = ($t44 !== 1);
if ($t45) { break 1; }
if (($addr = $l10 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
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
F1386::run(($l10 + 1648) & 0xFFFFFFFF);
F1387::run(($l10 + 24) & 0xFFFFFFFF, $l1, $l2, ($l10 + 3160) & 0xFFFFFFFF, $l15, ($l10 + 1560) & 0xFFFFFFFF, $l5, ($l10 + 48) & 0xFFFFFFFF);
F337::run(($l10 + 3160) & 0xFFFFFFFF);
__storeI328($l0, 1);
__storeF64($l0 + 40, $l4);
__storeF64($l0 + 32, $l18);
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t48);
if (($addr = $l10 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t49);
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 16, $t50);
break 2;
} while (false);
F337::run(($l10 + 3160) & 0xFFFFFFFF);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 3888) & 0xFFFFFFFF;
}
}
