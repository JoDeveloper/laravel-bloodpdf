<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F483 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 1504) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
F603::run(($l12 + 1408) & 0xFFFFFFFF, $l9, $l10);
$l13 = 0;
$l14 = 0;
do {
$t0 = __loadI64((($l9 + 32) & 0xFFFFFFFF));
$l15 = $t0;
$t1 = ($l15 === 0);
if ($t1) { break 1; }
__storeI64($l12 + 1484, 0);
__storeI32($l12 + 1480, 309776);
__storeI64($l12 + 1492, 0);
__storeI32($l12 + 1500, 0);
F673::run(($l12 + 96) & 0xFFFFFFFF, $l9, $l10, 0, ($l12 + 1480) & 0xFFFFFFFF);
__storeI64($l12 + 1460, 0);
__storeI32($l12 + 1456, 309776);
__storeI64($l12 + 1468, 0);
__storeI32($l12 + 1476, 0);
$t2 = __loadF64($l12 + 96);
$l16 = $t2;
$l14 = 1;
F673::run(($l12 + 80) & 0xFFFFFFFF, $l9, $l10, 1, ($l12 + 1456) & 0xFFFFFFFF);
$t3 = __loadF64($l12 + 80);
$t4 = ((\abs(($t3 - $l16))) > (0.5));
if ($t4) { break 1; }
__storeI64($l12 + 1436, 0);
__storeI32($l12 + 1432, 309776);
__storeI64($l12 + 1444, 0);
__storeI32($l12 + 1452, 0);
F673::run(($l12 + 64) & 0xFFFFFFFF, $l9, $l10, 2, ($l12 + 1432) & 0xFFFFFFFF);
$t5 = __loadF64($l12 + 64);
$t6 = ((\abs(($t5 - $l16))) > (0.5));
if ($t6) { break 1; }
$l17 = 680;
$l18 = ($l9 + 24) & 0xFFFFFFFF;
$l19 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t7 = (((int)(($l19 === 0))) === 0);
if ($t7) { break 1; }
$l14 = 0;
break 3;
} while (false);
do {
$t8 = __loadI32($l18);
$l20 = ($t8 + $l17) & 0xFFFFFFFF;
$t9 = __loadI64($l20);
$l21 = $t9;
$t10 = __loadI64((($l20 + 4294967288) & 0xFFFFFFFF));
$t11 = (((($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $t10) === 0);
if ($t11) { break 1; }
$l14 = 1;
$l20 = ($l20 + 4294967280) & 0xFFFFFFFF;
F673::run(($l12 + 48) & 0xFFFFFFFF, $l9, $l10, 1, $l20);
$t12 = __loadF64($l12 + 48);
$t13 = ((\abs(($t12 - $l16))) > (0.5));
if ($t13) { break 3; }
F673::run(($l12 + 32) & 0xFFFFFFFF, $l9, $l10, 2, $l20);
$t14 = __loadF64($l12 + 32);
$t15 = ((\abs(($t14 - $l16))) > (0.5));
if ($t15) { break 3; }
} while (false);
$l19 = __add64($l19, -1);
$l17 = ($l17 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l12 + 508, 0);
__storeI32($l12 + 504, 309776);
__storeI64($l12 + 516, 0);
__storeI32($l12 + 524, 0);
F604::run(($l12 + 16) & 0xFFFFFFFF, $l9, $l10, 0, ($l12 + 504) & 0xFFFFFFFF);
$t16 = __loadF64($l12 + 16);
$l22 = $t16;
$l20 = ($l9 + 24) & 0xFFFFFFFF;
$l19 = $l15;
$l17 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l19 === 0);
if ($t17) { break 2; }
$l19 = __add64($l19, -1);
$t18 = __loadI32($l20);
$t19 = __loadI328U((($t18 + $l13) & 0xFFFFFFFF));
$l17 = $t19 | $l17;
$l13 = ($l13 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l16 = 0.0;
do {
$t20 = (($l17 & 1) === 0);
if ($t20) { break 1; }
__storeI64($l12 + 484, 0);
__storeI32($l12 + 480, 309776);
__storeI64($l12 + 492, 0);
__storeI32($l12 + 500, 0);
$l16 = 0.0;
$t21 = __loadI32((($l9 + 24) & 0xFFFFFFFF));
$t22 = __loadI328U($l10 + 274);
F1185::run(($l12 + 840) & 0xFFFFFFFF, $t21, $l15, ($l12 + 480) & 0xFFFFFFFF, 0, $l22, 792.0, 0.0, 0.0, 0.0, 0.0, $t22, 1, 1, 0);
$t23 = __loadI32($l12 + 1160);
$t24 = __loadI64($l12 + 1168);
$t25 = __loadI64($l12 + 1176);
F430::run($t23, $t24, $t25);
$t26 = __loadI32($l12 + 1184);
$t27 = __loadI64($l12 + 1192);
$t28 = __loadI64($l12 + 1200);
F431::run($t26, $t27, $t28);
$t29 = __loadI328U($l12 + 840);
$l13 = $t29;
__copy($__bloodpdfEngineM, ($l12 + 113) & 0xFFFFFFFF, (($l12 + 840) & 0xFFFFFFFF) | 1, 319);
$t30 = ($l13 === 0);
if ($t30) { break 1; }
__copy($__bloodpdfEngineM, ($l12 + 528) & 0xFFFFFFFF, ($l12 + 120) & 0xFFFFFFFF, 312);
$l23 = 0.0;
$l24 = 0.0;
do {
$t31 = __loadI328U($l12 + 828);
$t32 = ($t31 < 2);
if ($t32) { break 1; }
$l24 = 0.0;
$t33 = __loadF64($l12 + 816);
$l16 = $t33;
$t34 = ($l16 < (0.0));
if ($t34) { break 1; }
$t35 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807));
if ($t35) { break 1; }
$l24 = (($l16 > (0.0))) ? $l16 : (0.0);
} while (false);
do {
$t36 = __loadI328U($l12 + 796);
$t37 = ($t36 < 2);
if ($t37) { break 1; }
$l23 = 0.0;
$t38 = __loadF64($l12 + 784);
$l16 = $t38;
$t39 = ($l16 < (0.0));
if ($t39) { break 1; }
$t40 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807));
if ($t40) { break 1; }
$l23 = (($l16 > (0.0))) ? $l16 : (0.0);
} while (false);
$t41 = F934::run(($l12 + 600) & 0xFFFFFFFF, $l22);
$l25 = $t41;
$t42 = F934::run(($l12 + 552) & 0xFFFFFFFF, $l22);
$l16 = $t42;
$t43 = F934::run(($l12 + 696) & 0xFFFFFFFF, $l22);
$l26 = $t43;
$t44 = F934::run(($l12 + 648) & 0xFFFFFFFF, $l22);
$l22 = $t44;
$t45 = __loadI32($l12 + 744);
$t46 = __loadI64($l12 + 752);
$t47 = __loadI64($l12 + 760);
F1186::run($t45, $t46, $t47);
$l16 = $l23 + ($l24 + (((((($l25 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l25))[1]) & 9223372036854775807))) ? (0.0) : $l25) : (0.0)) + ((($l16 < (0.0))) ? (-0.0) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l16))[1]) & 9223372036854775807))) ? (-0.0) : ((($l16 > (0.0))) ? $l16 : (0.0))))) + ((($l26 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l26))[1]) & 9223372036854775807))) ? (0.0) : $l26) : (0.0))) + ((($l22 < (0.0))) ? (-0.0) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l22))[1]) & 9223372036854775807))) ? (-0.0) : ((($l22 > (0.0))) ? $l22 : (0.0))))));
} while (false);
__storeI64($l12 + 460, 0);
__storeI32($l12 + 456, 309776);
__storeI64($l12 + 468, 0);
__storeI32($l12 + 476, 0);
F604::run($l12, $l9, $l10, 0, ($l12 + 456) & 0xFFFFFFFF);
__storeI328($l12 + 432, 1);
$t48 = __loadF64($l12 + 8);
__storeF64($l12 + 448, $t48);
$t49 = __loadF64($l12);
__storeF64($l12 + 440, $t49);
$t50 = __loadF64($l10 + 264);
F605::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l12 + 432) & 0xFFFFFFFF, ($l12 + 1408) & 0xFFFFFFFF, 0, $t50, $l14, $l16, $l11);
$__bloodpdfEngineG0 = ($l12 + 1504) & 0xFFFFFFFF;
}
}
