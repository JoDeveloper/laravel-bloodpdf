<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F354 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 1776) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 1768, 0);
__storeI64($l3 + 1760, 0);
__storeI64($l3 + 1752, 0);
__storeI64($l3 + 1728, 0);
__storeI64($l3 + 1736, 0);
__storeI64($l3 + 1744, 0);
__storeI64($l3 + 1704, 0);
__storeI64($l3 + 1712, 0);
__storeI64($l3 + 1720, 0);
__storeI64($l3 + 1680, 0);
__storeI64($l3 + 1688, 0);
__storeI64($l3 + 1696, 0);
__storeI64($l3 + 1656, 0);
__storeI64($l3 + 1664, 0);
__storeI64($l3 + 1672, 0);
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 1528) & 0xFFFFFFFF, 0, 128);
__storeI64($l3 + 1520, 0);
__storeI64($l3 + 1512, 0);
__storeI64($l3 + 1504, 0);
__storeI32($l3 + 1500, 1);
$l5 = ((($l3 + 1384) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l6 = ((($l3 + 1440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l7 = ((($l3 + 1280) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l8 = ((($l3 + 1280) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l9 = ((($l3 + 1280) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l10 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l10 === $l2);
if ($t0) { break 2; }
$l11 = ($l1 + (__mul32((($l10 & 0xFFFFFFFF)), 168))) & 0xFFFFFFFF;
if (($addr = $l11 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t1;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l12 === 0);
if ($t2) { break 2; }
if (($addr = $l11 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F678::run(($l3 + 24) & 0xFFFFFFFF, ($t3 + $l13) & 0xFFFFFFFF, $l10);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t4;
__storeI64($l3 + 1488, $l14);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1480, $t5);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1472, $t6);
F679::run(($l3 + 1440) & 0xFFFFFFFF, ($l3 + 1528) & 0xFFFFFFFF, ($l3 + 1504) & 0xFFFFFFFF, ($l3 + 1500) & 0xFFFFFFFF, ($l3 + 1472) & 0xFFFFFFFF, 1244976);
do {
$t7 = ($l14 < 1);
if ($t7) { break 1; }
F64::run(($l3 + 1472) & 0xFFFFFFFF);
} while (false);
F64::run($l6);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l13 = ($l13 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l15 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l16 = ($l4 ^ 4294967295);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t8;
$l17 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l14 === 0);
if ($t9) { break 2; }
$l18 = 0;
do {
do {
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t10 + $l17) & 0xFFFFFFFF;
$t11 = __loadI64((($l13 + 64) & 0xFFFFFFFF));
$l12 = $t11;
$t12 = __loadI64((($l13 + 56) & 0xFFFFFFFF));
$t13 = (((int)((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t12) === 0))) === 0);
if ($t13) { break 1; }
$l19 = 0;
$l20 = 1097352;
$l21 = 0;
$l12 = 0;
break 2;
} while (false);
F678::run($l3, ($l13 + 48) & 0xFFFFFFFF, $l10);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t14;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t15;
if (($addr = $l3 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t16;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t17;
} while (false);
__storeI64($l3 + 1432, $l12);
__storeI64($l3 + 1424, $l19);
__storeI32($l3 + 1420, $l21);
__storeI32($l3 + 1416, $l20);
do {
$t18 = __loadI32((($l13 + 100) & 0xFFFFFFFF));
$l20 = $t18;
$t19 = ($l20 === 0);
if ($t19) { break 1; }
$l18 = $l20;
$t20 = (((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l19) === 0);
if ($t20) { break 1; }
F679::run(($l3 + 1384) & 0xFFFFFFFF, ($l3 + 1528) & 0xFFFFFFFF, ($l3 + 1504) & 0xFFFFFFFF, ($l3 + 1500) & 0xFFFFFFFF, ($l3 + 1416) & 0xFFFFFFFF, 1244976);
if (($addr = $l3 + 1384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t21;
F64::run($l5);
} while (false);
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t22;
__storeI64($l3 + 1296, $l12);
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1288, $t23);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 1280, $t24);
do {
do {
$t25 = ($l12 > 0);
if ($t25) { break 1; }
$t26 = ($l12 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F73::run(($l3 + 1280) & 0xFFFFFFFF);
} while (false);
$t27 = __loadI64((($l13 + 40) & 0xFFFFFFFF));
__storeI64($l9 + 16, $t27);
$t28 = __loadI64((($l13 + 32) & 0xFFFFFFFF));
__storeI64($l9 + 8, $t28);
$t29 = __loadI64((($l13 + 24) & 0xFFFFFFFF));
__storeI64($l9, $t29);
F680::run($l9);
if (($addr = $l3 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t30);
if (($addr = $l3 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t31);
if (($addr = $l3 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t32);
$t33 = __loadI64((($l13 + 72) & 0xFFFFFFFF));
__storeI64($l7, $t33);
$t34 = __loadI64((($l13 + 80) & 0xFFFFFFFF));
__storeI64($l7 + 8, $t34);
$t35 = __loadI64((($l13 + 88) & 0xFFFFFFFF));
__storeI64($l7 + 16, $t35);
F681::run($l7);
__storeI32($l3 + 1380, $l18);
__storeI32($l3 + 1376, $l4);
$t36 = F74::run(($l3 + 1752) & 0xFFFFFFFF, 104, 1029738173);
__copy($__bloodpdfEngineM, $t36, ($l3 + 1280) & 0xFFFFFFFF, 104);
$t37 = ($l16 === 0);
if ($t37) { break 5; }
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l17 = ($l17 + 104) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t38;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l12 === 0);
if ($t39) { break 2; }
if (($addr = $l11 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l3 + 360) & 0xFFFFFFFF, ($t40 + $l13) & 0xFFFFFFFF, 920);
F682::run(($l3 + 360) & 0xFFFFFFFF);
$t41 = F74::run(($l3 + 1728) & 0xFFFFFFFF, 920, 1029738173);
__copy($__bloodpdfEngineM, $t41, ($l3 + 360) & 0xFFFFFFFF, 920);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l13 = ($l13 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l11 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t42;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t43 = ($l12 === 0);
if ($t43) { break 2; }
if (($addr = $l11 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l3 + 248) & 0xFFFFFFFF, ($t44 + $l13) & 0xFFFFFFFF, 112);
F683::run(($l3 + 248) & 0xFFFFFFFF);
$t45 = F74::run(($l3 + 1704) & 0xFFFFFFFF, 112, 1029738173);
__copy($__bloodpdfEngineM, $t45, ($l3 + 248) & 0xFFFFFFFF, 112);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l13 = ($l13 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l11 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t46;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l12 === 0);
if ($t47) { break 2; }
if (($addr = $l11 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l3 + 168) & 0xFFFFFFFF, ($t48 + $l13) & 0xFFFFFFFF, 80);
F684::run(($l3 + 168) & 0xFFFFFFFF);
$t49 = F74::run(($l3 + 1680) & 0xFFFFFFFF, 80, 1029738173);
__copy($__bloodpdfEngineM, $t49, ($l3 + 168) & 0xFFFFFFFF, 80);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l13 = ($l13 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l11 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t50;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t51 = (((int)(($l12 === 0))) === 0);
if ($t51) { break 1; }
$l10 = $l15;
continue 3;
} while (false);
if (($addr = $l11 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l3 + 48) & 0xFFFFFFFF, ($t52 + $l13) & 0xFFFFFFFF, 120);
F685::run(($l3 + 48) & 0xFFFFFFFF);
$t53 = F74::run(($l3 + 1656) & 0xFFFFFFFF, 120, 1029738173);
__copy($__bloodpdfEngineM, $t53, ($l3 + 48) & 0xFFFFFFFF, 120);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l13 = ($l13 + 120) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
F316::run(($l3 + 1528) & 0xFFFFFFFF);
if (($addr = $l3 + 1504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t55;
if (($addr = $l3 + 1752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t56;
if (($addr = $l3 + 1760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t57;
F686::run((($l14 === 0)) ? 1298688 : $t54, $l14, $l13, $l12);
if (($addr = $l3 + 1728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F687::run((($l12 === 0)) ? 1298688 : $l13, $l12, $t58, $t59, 595.28, 841.89);
__storeI64($l0 + 160, 0);
__storeI64($l0 + 152, 0);
__storeI64($l0 + 144, 0);
if (($addr = $l3 + 1752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t60);
if (($addr = $l3 + 1760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t61);
if (($addr = $l3 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t62);
if (($addr = $l3 + 1728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t63);
if (($addr = $l3 + 1736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t64);
if (($addr = $l3 + 1744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t65);
if (($addr = $l3 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 72, $t66);
if (($addr = $l3 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 80, $t67);
if (($addr = $l3 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 88, $t68);
if (($addr = $l3 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t69);
if (($addr = $l3 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 56, $t70);
if (($addr = $l3 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t71);
if (($addr = $l3 + 1680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 96, $t72);
if (($addr = $l3 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 104, $t73);
if (($addr = $l3 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 112, $t74);
if (($addr = $l3 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 120, $t75);
if (($addr = $l3 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 128, $t76);
if (($addr = $l3 + 1672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 136, $t77);
$__bloodpdfEngineG0 = ($l3 + 1776) & 0xFFFFFFFF;
return;
} while (false);
F45::run(514869086, 96);
throw new \RuntimeException('wasm trap: unreachable');
}
}
