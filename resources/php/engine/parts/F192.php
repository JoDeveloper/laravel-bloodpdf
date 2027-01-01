<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F192 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l2 = ($__bloodpdfEngineG0 - 1456) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 4);
if ($t1) { break 1; }
$l3 = (($l2 + 1376) & 0xFFFFFFFF) | 4;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = F184::run($l1);
$t3 = !(($l4 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
$t4 = ((4095 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
F193::run(($l2 + 704) & 0xFFFFFFFF, $l1, $l4);
F182::run(($l2 + 976) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1246128);
F189::run(($l2 + 680) & 0xFFFFFFFF, ($l2 + 976) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
if (($addr = $l2 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
if (($addr = $l2 + 684) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
if (($addr = $l2 + 680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
do {
if (($addr = $l2 + 976) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 < 2);
if ($t10) { break 1; }
F178::run(($l2 + 976) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 1084, $l7);
__storeI64($l2 + 1096, $l5);
__storeI64($l2 + 1088, $l6);
__storeI32($l2 + 1080, $l8);
$l9 = 0;
do {
do {
$l7 = (int)(($l5 < -6917529027641081856));
$l10 = ($l7) ? (((($l5 >> 56) & 255)) & 31) : $l6;
$l6 = (\is_int($v64 = $l10 + -4) ? $v64 : __add64($l10, -4));
$t11 = ((4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
$l7 = ($l7) ? (($l2 + 1080) & 0xFFFFFFFF) : $l8;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t12 = ($l6 & 0xFFFFFFFF);
if ($t12 === 0) { break 1; } elseif ($t12 === 1) { break 10; } elseif ($t12 === 2) { break 2; } elseif ($t12 === 3) { break 6; } elseif ($t12 === 4) { break 7; } else { break 1; }
} while (false);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t13;
$t14 = ($l8 === 1701734764);
if ($t14) { break 2; }
$t15 = ($l8 === 1752457584);
if ($t15) { break 3; }
$t16 = ($l8 !== 1952671090);
if ($t16) { break 4; }
do {
$t17 = ($l5 < 1);
if ($t17) { break 1; }
F64::run(($l2 + 1080) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1336, 0);
__storeI64($l2 + 1328, 9);
__storeI32($l2 + 1324, 0);
__storeI32($l2 + 1320, 1090359);
F239::run(($l2 + 512) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1243920, 0.0);
if (($addr = $l2 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t18;
__storeI64($l2 + 1224, $l6);
if (($addr = $l2 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1216, $t19);
if (($addr = $l2 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1208, $t20);
F191::run(($l2 + 1208) & 0xFFFFFFFF, ($l2 + 1320) & 0xFFFFFFFF);
do {
$t21 = ($l6 < 1);
if ($t21) { break 1; }
F64::run(($l2 + 1208) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1320) & 0xFFFFFFFF, 1090275, 5, 3254172899);
F239::run(($l2 + 488) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1243992, 0.0);
if (($addr = $l2 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t22;
__storeI64($l2 + 1144, $l6);
if (($addr = $l2 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1136, $t23);
if (($addr = $l2 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1128, $t24);
F191::run(($l2 + 1128) & 0xFFFFFFFF, ($l2 + 1320) & 0xFFFFFFFF);
do {
$t25 = ($l6 < 1);
if ($t25) { break 1; }
F64::run(($l2 + 1128) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1320) & 0xFFFFFFFF, 1090698, 9, 3254172899);
F239::run(($l2 + 464) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1246992, 0.0);
if (($addr = $l2 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t26;
__storeI64($l2 + 1392, $l6);
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1384, $t27);
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1376, $t28);
F191::run(($l2 + 1376) & 0xFFFFFFFF, ($l2 + 1320) & 0xFFFFFFFF);
do {
$t29 = ($l6 < 1);
if ($t29) { break 1; }
F64::run(($l2 + 1376) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1320) & 0xFFFFFFFF, 1090385, 10, 3254172899);
F239::run(($l2 + 440) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1240312, 0.0);
if (($addr = $l2 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t30;
__storeI64($l2 + 1200, $l6);
if (($addr = $l2 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1192, $t31);
if (($addr = $l2 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1184, $t32);
F191::run(($l2 + 1184) & 0xFFFFFFFF, ($l2 + 1320) & 0xFFFFFFFF);
do {
$t33 = ($l6 < 1);
if ($t33) { break 1; }
F64::run(($l2 + 1184) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1320) & 0xFFFFFFFF, 1091186, 1, 3254172899);
F187::run($l0, ($l2 + 1320) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 < 1);
if ($t35) { break 1; }
F64::run(($l2 + 1320) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1400) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1232128);
$t36 = F195::run(($l2 + 1400) & 0xFFFFFFFF, 0.0);
$l11 = $t36;
do {
if (($addr = $l2 + 1400) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = ($t37 < 2);
if ($t38) { break 1; }
F178::run(($l2 + 1400) & 0xFFFFFFFF);
} while (false);
do {
$t39 = (((int)(($l11 > (0.0)))) === 0);
if ($t39) { break 1; }
__storeI64($l2 + 1280, 0);
__storeI64($l2 + 1272, 5);
__storeI32($l2 + 1268, 0);
__storeI32($l2 + 1264, 1090282);
F208::run(($l2 + 416) & 0xFFFFFFFF, $l11);
if (($addr = $l2 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t40;
__storeI64($l2 + 1120, $l6);
if (($addr = $l2 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1112, $t41);
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1104, $t42);
F191::run(($l2 + 1104) & 0xFFFFFFFF, ($l2 + 1264) & 0xFFFFFFFF);
do {
$t43 = ($l6 < 1);
if ($t43) { break 1; }
F64::run(($l2 + 1104) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1264) & 0xFFFFFFFF, 1091186, 1, 3254172899);
F187::run($l0, ($l2 + 1264) & 0xFFFFFFFF);
if (($addr = $l2 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 < 1);
if ($t45) { break 1; }
F64::run(($l2 + 1264) & 0xFFFFFFFF);
} while (false);
F240::run($l0, ($l2 + 704) & 0xFFFFFFFF, 1247232);
F241::run($l0, ($l2 + 704) & 0xFFFFFFFF, 1232632);
F242::run($l0, ($l2 + 704) & 0xFFFFFFFF);
F187::run($l0, 1244832);
break 10;
} while (false);
$t46 = __loadI6432U((($l7 + 2) & 0xFFFFFFFF));
$t47 = __loadI6432U($l7);
$t48 = ((($t46 << (32 & 63)) | $t47) !== 7308325638261336419);
if ($t48) { break 8; }
do {
$t49 = ($l5 < 1);
if ($t49) { break 1; }
F64::run(($l2 + 1080) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1416, 0);
__storeI64($l2 + 1408, 12);
__storeI32($l2 + 1404, 0);
__storeI32($l2 + 1400, 1090295);
F239::run(($l2 + 584) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1228680, 0.0);
if (($addr = $l2 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t50;
__storeI64($l2 + 1336, $l6);
if (($addr = $l2 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1328, $t51);
if (($addr = $l2 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1320, $t52);
F191::run(($l2 + 1320) & 0xFFFFFFFF, ($l2 + 1400) & 0xFFFFFFFF);
do {
$t53 = ($l6 < 1);
if ($t53) { break 1; }
F64::run(($l2 + 1320) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1400) & 0xFFFFFFFF, 1090248, 6, 3254172899);
F239::run(($l2 + 560) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1228824, 0.0);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t54;
__storeI64($l2 + 1280, $l6);
if (($addr = $l2 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1272, $t55);
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1264, $t56);
F191::run(($l2 + 1264) & 0xFFFFFFFF, ($l2 + 1400) & 0xFFFFFFFF);
do {
$t57 = ($l6 < 1);
if ($t57) { break 1; }
F64::run(($l2 + 1264) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1400) & 0xFFFFFFFF, 1090520, 5, 3254172899);
F239::run(($l2 + 536) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1233768, 0.0);
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t58;
__storeI64($l2 + 1224, $l6);
if (($addr = $l2 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1216, $t59);
if (($addr = $l2 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1208, $t60);
F191::run(($l2 + 1208) & 0xFFFFFFFF, ($l2 + 1400) & 0xFFFFFFFF);
do {
$t61 = ($l6 < 1);
if ($t61) { break 1; }
F64::run(($l2 + 1208) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1400) & 0xFFFFFFFF, 1091186, 1, 3254172899);
F187::run($l0, ($l2 + 1400) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = ($t62 < 1);
if ($t63) { break 1; }
F64::run(($l2 + 1400) & 0xFFFFFFFF);
} while (false);
F240::run($l0, ($l2 + 704) & 0xFFFFFFFF, 1247232);
F241::run($l0, ($l2 + 704) & 0xFFFFFFFF, 1232632);
F242::run($l0, ($l2 + 704) & 0xFFFFFFFF);
F187::run($l0, 1244832);
break 9;
} while (false);
do {
$t64 = ($l5 < 1);
if ($t64) { break 1; }
F64::run(($l2 + 1080) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1416, 0);
__storeI64($l2 + 1408, 10);
__storeI32($l2 + 1404, 0);
__storeI32($l2 + 1400, 1090937);
F239::run(($l2 + 344) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1233984, 0.0);
if (($addr = $l2 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t65;
__storeI64($l2 + 1336, $l6);
if (($addr = $l2 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1328, $t66);
if (($addr = $l2 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1320, $t67);
F191::run(($l2 + 1320) & 0xFFFFFFFF, ($l2 + 1400) & 0xFFFFFFFF);
do {
$t68 = ($l6 < 1);
if ($t68) { break 1; }
F64::run(($l2 + 1320) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1400) & 0xFFFFFFFF, 1090930, 6, 3254172899);
F239::run(($l2 + 320) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1233504, 0.0);
if (($addr = $l2 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t69;
__storeI64($l2 + 1280, $l6);
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1272, $t70);
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1264, $t71);
F191::run(($l2 + 1264) & 0xFFFFFFFF, ($l2 + 1400) & 0xFFFFFFFF);
do {
$t72 = ($l6 < 1);
if ($t72) { break 1; }
F64::run(($l2 + 1264) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1400) & 0xFFFFFFFF, 1090923, 6, 3254172899);
F239::run(($l2 + 296) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1234464, 0.0);
if (($addr = $l2 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t73;
__storeI64($l2 + 1224, $l6);
if (($addr = $l2 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1216, $t74);
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1208, $t75);
F191::run(($l2 + 1208) & 0xFFFFFFFF, ($l2 + 1400) & 0xFFFFFFFF);
do {
$t76 = ($l6 < 1);
if ($t76) { break 1; }
F64::run(($l2 + 1208) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1400) & 0xFFFFFFFF, 1090916, 6, 3254172899);
F239::run(($l2 + 272) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1233744, 0.0);
if (($addr = $l2 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t77;
__storeI64($l2 + 1144, $l6);
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1136, $t78);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1128, $t79);
F191::run(($l2 + 1128) & 0xFFFFFFFF, ($l2 + 1400) & 0xFFFFFFFF);
do {
$t80 = ($l6 < 1);
if ($t80) { break 1; }
F64::run(($l2 + 1128) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1400) & 0xFFFFFFFF, 1090112, 13, 3254172899);
F187::run($l0, ($l2 + 1400) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t82 = ($t81 < 1);
if ($t82) { break 1; }
F64::run(($l2 + 1400) & 0xFFFFFFFF);
} while (false);
F241::run($l0, ($l2 + 704) & 0xFFFFFFFF, 1247232);
F242::run($l0, ($l2 + 704) & 0xFFFFFFFF);
F187::run($l0, 1244832);
break 8;
} while (false);
do {
$t83 = ($l5 < 1);
if ($t83) { break 1; }
F64::run(($l2 + 1080) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1336, 0);
__storeI64($l2 + 1328, 9);
__storeI32($l2 + 1324, 0);
__storeI32($l2 + 1320, 1090906);
F182::run(($l2 + 1400) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1225320);
F189::run(($l2 + 392) & 0xFFFFFFFF, ($l2 + 1400) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t84;
__storeI64($l2 + 1280, $l6);
if (($addr = $l2 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1272, $t85);
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1264, $t86);
do {
if (($addr = $l2 + 1400) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t87 = \ord($__bloodpdfEngineM[$addr]);
$t88 = ($t87 < 2);
if ($t88) { break 1; }
F178::run(($l2 + 1400) & 0xFFFFFFFF);
} while (false);
F190::run(($l2 + 368) & 0xFFFFFFFF, ($l2 + 1264) & 0xFFFFFFFF);
if (($addr = $l2 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t89;
__storeI64($l2 + 1224, $l5);
if (($addr = $l2 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1216, $t90);
if (($addr = $l2 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1208, $t91);
do {
$t92 = ($l6 < 1);
if ($t92) { break 1; }
F64::run(($l2 + 1264) & 0xFFFFFFFF);
} while (false);
F191::run(($l2 + 1208) & 0xFFFFFFFF, ($l2 + 1320) & 0xFFFFFFFF);
do {
$t93 = ($l5 < 1);
if ($t93) { break 1; }
F64::run(($l2 + 1208) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1320) & 0xFFFFFFFF, 1091186, 1, 3254172899);
F187::run($l0, ($l2 + 1320) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = ($t94 < 1);
if ($t95) { break 1; }
F64::run(($l2 + 1320) & 0xFFFFFFFF);
} while (false);
F240::run($l0, ($l2 + 704) & 0xFFFFFFFF, 1232632);
F241::run($l0, ($l2 + 704) & 0xFFFFFFFF, 1247232);
F242::run($l0, ($l2 + 704) & 0xFFFFFFFF);
F187::run($l0, 1244832);
break 7;
} while (false);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($t96 === 1954047348));
break 5;
} while (false);
$t97 = __loadI6432U((($l7 + 3) & 0xFFFFFFFF));
$t98 = __loadI6432U($l7);
$t99 = ((($t97 << (32 & 63)) | $t98) !== 7957692838012809072);
if ($t99) { break 4; }
$l8 = 1054648;
$t100 = F21::run($l7, 1054648, 7);
$t101 = $t100;
if ($t101) { break 2; }
$l6 = 7;
break 3;
} while (false);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t103 = ($t102 !== 7308895159883427696);
if ($t103) { break 3; }
} while (false);
$l6 = 8;
$l8 = 1058060;
} while (false);
__storeI64($l2 + 1072, 0);
__storeI64($l2 + 1064, $l6);
__storeI32($l2 + 1060, 0);
__storeI32($l2 + 1056, $l8);
__storeI64($l2 + 1048, 0);
__storeI32($l2 + 1036, 0);
__storeI32($l2 + 1032, 1068469);
__storeI64($l2 + 1040, 1);
F191::run(($l2 + 1056) & 0xFFFFFFFF, ($l2 + 1032) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = ($t104 < 1);
if ($t105) { break 1; }
F64::run(($l2 + 1056) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1032) & 0xFFFFFFFF, 1090471, 9, 3254172899);
F182::run(($l2 + 1400) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1225584);
__storeI64($l3, 0);
__storeI64($l3 + 8, 0);
__storeI32($l3 + 16, 0);
__storeI32($l2 + 1376, 1097352);
do {
do {
if (($addr = $l2 + 1400) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t106 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t106;
$t107 = ($l12 !== 4);
if ($t107) { break 1; }
$l6 = 0;
$t108 = F184::run(($l2 + 1400) & 0xFFFFFFFF);
$l13 = $t108;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t109 = ($l13 === $l6);
if ($t109) { break 1; }
$t110 = ($l6 !== 4096);
if ($t110) { break 2; }
} while (false);
F178::run(($l2 + 1400) & 0xFFFFFFFF);
if (($addr = $l2 + 1376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t111;
if (($addr = $l2 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t112;
if (($addr = $l2 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t113;
if (($addr = $l2 + 1380) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t114;
break 4;
} while (false);
F193::run(($l2 + 1320) & 0xFFFFFFFF, ($l2 + 1400) & 0xFFFFFFFF, $l6);
do {
do {
do {
do {
do {
if (($addr = $l2 + 1320) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t115 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t115;
$t116 = ($l8 !== 4);
if ($t116) { break 1; }
$t117 = F184::run(($l2 + 1320) & 0xFFFFFFFF);
$t118 = !((1 ^ \PHP_INT_MIN) < ($t117 ^ \PHP_INT_MIN));
if ($t118) { break 2; }
do {
$t119 = ($l6 === 0);
if ($t119) { break 1; }
F186::run(($l2 + 1376) & 0xFFFFFFFF, 1093912, 1, 2584349807);
} while (false);
F193::run(($l2 + 1264) & 0xFFFFFFFF, ($l2 + 1320) & 0xFFFFFFFF, 0);
$t120 = F195::run(($l2 + 1264) & 0xFFFFFFFF, 0.0);
$l11 = $t120;
do {
if (($addr = $l2 + 1264) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t121 = \ord($__bloodpdfEngineM[$addr]);
$t122 = ($t121 < 2);
if ($t122) { break 1; }
F178::run(($l2 + 1264) & 0xFFFFFFFF);
} while (false);
F208::run(($l2 + 656) & 0xFFFFFFFF, $l11);
if (($addr = $l2 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t123;
__storeI64($l2 + 1200, $l14);
if (($addr = $l2 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t124;
__storeI64($l2 + 1192, $l15);
if (($addr = $l2 + 660) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t125;
__storeI32($l2 + 1188, $l9);
if (($addr = $l2 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t126;
__storeI32($l2 + 1184, $l8);
if (($addr = $l2 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t127;
if (($addr = $l2 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t129 = ((int)(($l16 !== (PHP_INT_MIN)))) & ((int)((($l16 | $t128) !== 0)));
if ($t129) { break 3; }
$t130 = __ltu64(-6917529027641081857, $l14);
if ($t130) { break 3; }
__storeI64($l2 + 1392, $l14);
__storeI64($l2 + 1384, $l15);
__storeI32($l2 + 1380, $l9);
__storeI32($l2 + 1376, $l8);
break 4;
} while (false);
$t131 = ($l8 < 2);
if ($t131) { break 4; }
F178::run(($l2 + 1320) & 0xFFFFFFFF);
break 4;
} while (false);
F178::run(($l2 + 1320) & 0xFFFFFFFF);
break 3;
} while (false);
$l9 = (int)(($l14 < -6917529027641081856));
F92::run(($l2 + 1376) & 0xFFFFFFFF, ($l9) ? (($l2 + 1184) & 0xFFFFFFFF) : $l8, ($l9) ? (((($l14 >> 56) & 255)) & 31) : $l15, 2584349807);
$t132 = ($l14 < 1);
if ($t132) { break 1; }
if (($addr = $l2 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t134 = ($t133 < 1);
if ($t134) { break 1; }
F64::run(($l2 + 1184) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1376) & 0xFFFFFFFF, 1088762, 1, 2584349807);
F193::run(($l2 + 1128) & 0xFFFFFFFF, ($l2 + 1320) & 0xFFFFFFFF, 1);
F178::run(($l2 + 1320) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 1208) & 0xFFFFFFFF, ($l2 + 1128) & 0xFFFFFFFF, 56);
$t135 = F195::run(($l2 + 1208) & 0xFFFFFFFF, 0.0);
$l11 = $t135;
do {
if (($addr = $l2 + 1208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t136 = \ord($__bloodpdfEngineM[$addr]);
$t137 = ($t136 < 2);
if ($t137) { break 1; }
F178::run(($l2 + 1208) & 0xFFFFFFFF);
} while (false);
F208::run(($l2 + 632) & 0xFFFFFFFF, $l11);
if (($addr = $l2 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t138;
__storeI64($l2 + 1120, $l14);
if (($addr = $l2 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t139;
__storeI64($l2 + 1112, $l15);
if (($addr = $l2 + 636) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t140;
__storeI32($l2 + 1108, $l9);
if (($addr = $l2 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t141;
__storeI32($l2 + 1104, $l8);
do {
if (($addr = $l2 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t142;
if (($addr = $l2 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t144 = ((int)(($l16 !== (PHP_INT_MIN)))) & ((int)((($l16 | $t143) !== 0)));
if ($t144) { break 1; }
$t145 = __ltu64(-6917529027641081857, $l14);
if ($t145) { break 1; }
__storeI64($l2 + 1392, $l14);
__storeI64($l2 + 1384, $l15);
__storeI32($l2 + 1380, $l9);
__storeI32($l2 + 1376, $l8);
break 2;
} while (false);
$l9 = (int)(($l14 < -6917529027641081856));
F92::run(($l2 + 1376) & 0xFFFFFFFF, ($l9) ? (($l2 + 1104) & 0xFFFFFFFF) : $l8, ($l9) ? (((($l14 >> 56) & 255)) & 31) : $l15, 2584349807);
$t146 = ($l14 < 1);
if ($t146) { break 1; }
if (($addr = $l2 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t148 = ($t147 < 1);
if ($t148) { break 1; }
F64::run(($l2 + 1104) & 0xFFFFFFFF);
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
$l13 = 0;
$l9 = 0;
$l8 = 1097352;
do {
$t149 = ($l12 < 2);
if ($t149) { break 1; }
F178::run(($l2 + 1400) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
} while (false);
__storeI64($l2 + 1136, $l13);
__storeI32($l2 + 1132, $l9);
__storeI32($l2 + 1128, $l8);
__storeI64($l2 + 1144, $l6);
F190::run(($l2 + 608) & 0xFFFFFFFF, ($l2 + 1128) & 0xFFFFFFFF);
if (($addr = $l2 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t150;
__storeI64($l2 + 1416, $l13);
if (($addr = $l2 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1408, $t151);
if (($addr = $l2 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1400, $t152);
do {
$t153 = ($l6 < 1);
if ($t153) { break 1; }
F64::run(($l2 + 1128) & 0xFFFFFFFF);
} while (false);
F191::run(($l2 + 1400) & 0xFFFFFFFF, ($l2 + 1032) & 0xFFFFFFFF);
do {
$t154 = ($l13 < 1);
if ($t154) { break 1; }
F64::run(($l2 + 1400) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1032) & 0xFFFFFFFF, 1091186, 1, 3254172899);
F187::run($l0, ($l2 + 1032) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t156 = ($t155 < 1);
if ($t156) { break 1; }
F64::run(($l2 + 1032) & 0xFFFFFFFF);
} while (false);
do {
do {
$l9 = (int)(($l10 !== 7));
$t157 = $l9;
if ($t157) { break 1; }
$t158 = F21::run($l7, 1054648, 7);
$t159 = $t158;
if ($t159) { break 1; }
$l6 = 7;
$l12 = 1088030;
break 2;
} while (false);
$l6 = 4;
$l12 = 1058055;
} while (false);
__storeI64($l2 + 1336, 0);
__storeI64($l2 + 1328, $l6);
$l8 = 0;
__storeI32($l2 + 1324, 0);
__storeI32($l2 + 1320, $l12);
F240::run($l0, ($l2 + 704) & 0xFFFFFFFF, ($l2 + 1320) & 0xFFFFFFFF);
do {
$t160 = $l9;
if ($t160) { break 1; }
$t161 = F21::run($l7, 1054648, 7);
$l8 = (int)(($t161 === 0));
} while (false);
do {
$t162 = ($l5 < 1);
if ($t162) { break 1; }
F64::run(($l2 + 1080) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1280, 0);
__storeI32($l2 + 1268, 0);
__storeI64($l2 + 1272, ($l8) ? 4 : 7);
__storeI32($l2 + 1264, ($l8) ? 1058055 : 1088030);
F241::run($l0, ($l2 + 704) & 0xFFFFFFFF, ($l2 + 1264) & 0xFFFFFFFF);
F242::run($l0, ($l2 + 704) & 0xFFFFFFFF);
F187::run($l0, 1244832);
break 2;
} while (false);
do {
$t163 = ($l5 < 1);
if ($t163) { break 1; }
F64::run(($l2 + 1080) & 0xFFFFFFFF);
} while (false);
$t164 = ($l9 === 0);
if ($t164) { break 1; }
F182::run(($l2 + 1400) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1234200);
F189::run(($l2 + 248) & 0xFFFFFFFF, ($l2 + 1400) & 0xFFFFFFFF, 1050812, 0, 5, 0);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t165;
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t166;
if (($addr = $l2 + 252) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t167;
if (($addr = $l2 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t168;
do {
if (($addr = $l2 + 1400) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t169 = \ord($__bloodpdfEngineM[$addr]);
$t170 = ($t169 < 2);
if ($t170) { break 1; }
F178::run(($l2 + 1400) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 1380, $l7);
__storeI32($l2 + 1376, $l8);
__storeI64($l2 + 1392, $l6);
__storeI64($l2 + 1384, $l5);
do {
do {
$l9 = (int)(($l6 < -6917529027641081856));
$l13 = __add64((($l9) ? (((($l6 >> 56) & 255)) & 31) : $l5), -3);
$t171 = ((3 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t171) { break 1; }
do {
do {
$t172 = ($l13 & 0xFFFFFFFF);
if ($t172 === 0) { break 2; } elseif ($t172 === 1) { break 3; } elseif ($t172 === 2) { break 3; } elseif ($t172 === 3) { break 1; } else { break 2; }
} while (false);
$t173 = F21::run(($l9) ? (($l2 + 1376) & 0xFFFFFFFF) : $l8, 1058519, 6);
$t174 = $t173;
if ($t174) { break 2; }
break 3;
} while (false);
$t175 = F21::run(($l9) ? (($l2 + 1376) & 0xFFFFFFFF) : $l8, 1059339, 3);
$t176 = ($t175 === 0);
if ($t176) { break 2; }
} while (false);
$l9 = (int)(($l6 < 1));
$l6 = 0;
$l5 = 5;
$l7 = 0;
$l8 = 1050812;
$t177 = $l9;
if ($t177) { break 1; }
F64::run(($l2 + 1376) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1200, $l6);
__storeI64($l2 + 1192, $l5);
__storeI32($l2 + 1188, $l7);
__storeI32($l2 + 1184, $l8);
__storeI64($l2 + 1120, 0);
__storeI64($l2 + 1112, 9);
__storeI32($l2 + 1108, 0);
__storeI32($l2 + 1104, 1090349);
F239::run(($l2 + 224) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1243920, 0.0);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1048, $t178);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1040, $t179);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1032, $t180);
F191::run(($l2 + 1032) & 0xFFFFFFFF, ($l2 + 1104) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t182 = ($t181 < 1);
if ($t182) { break 1; }
F64::run(($l2 + 1032) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1104) & 0xFFFFFFFF, 1090275, 5, 3254172899);
F239::run(($l2 + 200) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1243992, 0.0);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 968, $t183);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 960, $t184);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 952, $t185);
F191::run(($l2 + 952) & 0xFFFFFFFF, ($l2 + 1104) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t187 = ($t186 < 1);
if ($t187) { break 1; }
F64::run(($l2 + 952) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1104) & 0xFFFFFFFF, 1090504, 15, 3254172899);
F191::run(($l2 + 1184) & 0xFFFFFFFF, ($l2 + 1104) & 0xFFFFFFFF);
do {
$t188 = ($l6 < 1);
if ($t188) { break 1; }
F64::run(($l2 + 1184) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1104) & 0xFFFFFFFF, 1090744, 13, 3254172899);
F239::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1245840, 12.0);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t189;
__storeI64($l2 + 944, $l6);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 936, $t190);
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 928, $t191);
F191::run(($l2 + 928) & 0xFFFFFFFF, ($l2 + 1104) & 0xFFFFFFFF);
do {
$t192 = ($l6 < 1);
if ($t192) { break 1; }
F64::run(($l2 + 928) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1104) & 0xFFFFFFFF, 1090225, 15, 3254172899);
F182::run(($l2 + 1320) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1235088);
F189::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 1320) & 0xFFFFFFFF, 1057012, 0, 10, 0);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t193;
__storeI64($l2 + 920, $l6);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 912, $t194);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 904, $t195);
do {
if (($addr = $l2 + 1320) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t196 = \ord($__bloodpdfEngineM[$addr]);
$t197 = ($t196 < 2);
if ($t197) { break 1; }
F178::run(($l2 + 1320) & 0xFFFFFFFF);
} while (false);
F190::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 904) & 0xFFFFFFFF);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t198;
__storeI64($l2 + 896, $l5);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 888, $t199);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 880, $t200);
do {
$t201 = ($l6 < 1);
if ($t201) { break 1; }
F64::run(($l2 + 904) & 0xFFFFFFFF);
} while (false);
F191::run(($l2 + 880) & 0xFFFFFFFF, ($l2 + 1104) & 0xFFFFFFFF);
do {
$t202 = ($l5 < 1);
if ($t202) { break 1; }
F64::run(($l2 + 880) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1104) & 0xFFFFFFFF, 1090369, 15, 3254172899);
F182::run(($l2 + 1264) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1233816);
F189::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 1264) & 0xFFFFFFFF, 1055763, 0, 6, 0);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t203;
__storeI64($l2 + 872, $l6);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 864, $t204);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 856, $t205);
do {
if (($addr = $l2 + 1264) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t206 = \ord($__bloodpdfEngineM[$addr]);
$t207 = ($t206 < 2);
if ($t207) { break 1; }
F178::run(($l2 + 1264) & 0xFFFFFFFF);
} while (false);
F190::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 856) & 0xFFFFFFFF);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t208;
__storeI64($l2 + 848, $l5);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 840, $t209);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 832, $t210);
do {
$t211 = ($l6 < 1);
if ($t211) { break 1; }
F64::run(($l2 + 856) & 0xFFFFFFFF);
} while (false);
F191::run(($l2 + 832) & 0xFFFFFFFF, ($l2 + 1104) & 0xFFFFFFFF);
do {
$t212 = ($l5 < 1);
if ($t212) { break 1; }
F64::run(($l2 + 832) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1104) & 0xFFFFFFFF, 1091186, 1, 3254172899);
F187::run($l0, ($l2 + 1104) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t214 = ($t213 < 1);
if ($t214) { break 1; }
F64::run(($l2 + 1104) & 0xFFFFFFFF);
} while (false);
F182::run(($l2 + 1208) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1245264);
F189::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 1208) & 0xFFFFFFFF, 1088030, 0, 7, 0);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t215;
__storeI64($l2 + 824, $l6);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 816, $t216);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 808, $t217);
do {
if (($addr = $l2 + 1208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t218 = \ord($__bloodpdfEngineM[$addr]);
$t219 = ($t218 < 2);
if ($t219) { break 1; }
F178::run(($l2 + 1208) & 0xFFFFFFFF);
} while (false);
F240::run($l0, ($l2 + 704) & 0xFFFFFFFF, ($l2 + 808) & 0xFFFFFFFF);
do {
$t220 = ($l6 < 1);
if ($t220) { break 1; }
F64::run(($l2 + 808) & 0xFFFFFFFF);
} while (false);
F242::run($l0, ($l2 + 704) & 0xFFFFFFFF);
__storeI64($l2 + 1072, 0);
__storeI64($l2 + 1064, 1);
__storeI32($l2 + 1060, 0);
__storeI32($l2 + 1056, 1068325);
F182::run(($l2 + 1128) & 0xFFFFFFFF, ($l2 + 704) & 0xFFFFFFFF, 1233720);
F189::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 1128) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t221;
__storeI64($l2 + 800, $l6);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 792, $t222);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 784, $t223);
do {
if (($addr = $l2 + 1128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t224 = \ord($__bloodpdfEngineM[$addr]);
$t225 = ($t224 < 2);
if ($t225) { break 1; }
F178::run(($l2 + 1128) & 0xFFFFFFFF);
} while (false);
F190::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 784) & 0xFFFFFFFF);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t226;
__storeI64($l2 + 776, $l5);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 768, $t227);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 760, $t228);
do {
$t229 = ($l6 < 1);
if ($t229) { break 1; }
F64::run(($l2 + 784) & 0xFFFFFFFF);
} while (false);
F191::run(($l2 + 760) & 0xFFFFFFFF, ($l2 + 1056) & 0xFFFFFFFF);
do {
$t230 = ($l5 < 1);
if ($t230) { break 1; }
F64::run(($l2 + 760) & 0xFFFFFFFF);
} while (false);
F186::run(($l2 + 1056) & 0xFFFFFFFF, 1067359, 7, 3254172899);
F187::run($l0, ($l2 + 1056) & 0xFFFFFFFF);
if (($addr = $l2 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t232 = ($t231 < 1);
if ($t232) { break 1; }
F64::run(($l2 + 1056) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 704) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t233 = \ord($__bloodpdfEngineM[$addr]);
$t234 = ($t233 < 2);
if ($t234) { break 1; }
F178::run(($l2 + 704) & 0xFFFFFFFF);
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t236 = !((16777216 ^ \PHP_INT_MIN) < ($t235 ^ \PHP_INT_MIN));
if ($t236) { continue 1; }
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 1456) & 0xFFFFFFFF;
}
}
