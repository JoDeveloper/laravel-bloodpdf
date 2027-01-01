<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2450 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 1488) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI32(0 + 1298696);
$l6 = $t0;
$t1 = __loadI64(0 + 1297104);
$l7 = $t1;
F57::run(($l5 + 208) & 0xFFFFFFFF, (int)(($l6 === 0)), $l7);
$t2 = __loadI64(0 + 1298464);
$l8 = $t2;
__storeI64($l5 + 200, $l8);
do {
$t3 = ($l8 === 0);
if ($t3) { break 1; }
__storeI64(0 + 1298464, 0);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t4 = (($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < __s32(0));
if ($t4) { break 1; }
$l8 = $l2;
$t5 = !__ltu64(((\is_int($v64 = $l1 + $l8) ? $v64 : __add64($l1, $l8))), 4294967296);
if ($t5) { break 1; }
do {
$t6 = $l1;
if ($t6) { break 1; }
$t7 = $l2;
if ($t7) { break 3; }
} while (false);
$t8 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(0));
if ($t8) { break 3; }
$l9 = $l4;
$t9 = !__ltu64(((\is_int($v64 = $l3 + $l9) ? $v64 : __add64($l3, $l9))), 4294967296);
if ($t9) { break 3; }
do {
$t10 = $l3;
if ($t10) { break 1; }
$t11 = $l4;
if ($t11) { break 5; }
} while (false);
F174::run(($l5 + 784) & 0xFFFFFFFF, $l0);
do {
if (($addr = $l5 + 784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = $t12;
if ($t13) { break 1; }
$l2 = 4294967295;
break 9;
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 472) & 0xFFFFFFFF, ($l5 + 792) & 0xFFFFFFFF, 312);
F639::run(($l5 + 176) & 0xFFFFFFFF, $l1, $l8);
if (($addr = $l5 + 180) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 372, $t14);
if (($addr = $l5 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t15;
__storeI32($l5 + 368, $l1);
if (($addr = $l5 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t16;
__storeI64($l5 + 384, $l8);
if (($addr = $l5 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t17;
__storeI64($l5 + 376, $l10);
if (($addr = $l5 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1200, $t18);
__storeI64($l5 + 1208, $l10);
__storeI64($l5 + 1216, $l8);
do {
do {
$t19 = ($l8 > 0);
if ($t19) { break 1; }
$t20 = ($l8 !== -5764607523034234880);
if ($t20) { break 2; }
} while (false);
F73::run(($l5 + 1200) & 0xFFFFFFFF);
if (($addr = $l5 + 368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t21;
if (($addr = $l5 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t22;
if (($addr = $l5 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t23;
} while (false);
$l11 = ($l5 + 328) & 0xFFFFFFFF;
if (($addr = $l5 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1480, $t24);
if (($addr = $l5 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1472, $t25);
if (($addr = $l5 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1464, $t26);
$l2 = (int)(($l8 < -6917529027641081856));
$l10 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $l10;
$l1 = ($l2) ? (($l5 + 368) & 0xFFFFFFFF) : $l1;
$l12 = 0;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = 1097352;
$l13 = 0;
do {
$t27 = ($l10 !== $l8);
if ($t27) { break 1; }
$l14 = 0;
break 3;
} while (false);
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$t29 = ($t28 === 61);
if ($t29) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 2;
} while (false);
break;
}
$l14 = 0;
$t30 = ($l8 < 1);
if ($t30) { break 1; }
F521::run(($l5 + 152) & 0xFFFFFFFF, ($l5 + 368) & 0xFFFFFFFF, 0, $l8, 1, 1589221211);
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1264, $t31);
if (($addr = $l5 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1256, $t32);
if (($addr = $l5 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1248, $t33);
F65::run(($l5 + 128) & 0xFFFFFFFF, ($l5 + 1248) & 0xFFFFFFFF);
if (($addr = $l5 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t34;
__storeI64($l5 + 1440, $l15);
if (($addr = $l5 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t35;
__storeI64($l5 + 1456, $l16);
if (($addr = $l5 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t36;
__storeI64($l5 + 1448, $l14);
__storeI64($l5 + 1192, $l16);
__storeI64($l5 + 1176, $l15);
__storeI64($l5 + 1184, $l14);
do {
do {
$t37 = ($l16 > 0);
if ($t37) { break 1; }
$t38 = ($l16 !== -5764607523034234880);
if ($t38) { break 2; }
} while (false);
F73::run(($l5 + 1176) & 0xFFFFFFFF);
} while (false);
do {
$t39 = ($l16 < 1);
if ($t39) { break 1; }
F64::run(($l5 + 1440) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t40;
if (($addr = $l5 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t41;
if (($addr = $l5 + 1180) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t42;
if (($addr = $l5 + 1176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t43;
F521::run(($l5 + 104) & 0xFFFFFFFF, ($l5 + 368) & 0xFFFFFFFF, (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1)), $l10, 1, 1589221211);
if (($addr = $l5 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1240, $t44);
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1232, $t45);
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1224, $t46);
F65::run(($l5 + 80) & 0xFFFFFFFF, ($l5 + 1224) & 0xFFFFFFFF);
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t47;
__storeI64($l5 + 1416, $l10);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t48;
__storeI64($l5 + 1432, $l8);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t49;
__storeI64($l5 + 1424, $l16);
__storeI64($l5 + 1168, $l8);
__storeI64($l5 + 1152, $l10);
__storeI64($l5 + 1160, $l16);
do {
do {
$t50 = ($l8 > 0);
if ($t50) { break 1; }
$t51 = ($l8 !== -5764607523034234880);
if ($t51) { break 2; }
} while (false);
F73::run(($l5 + 1152) & 0xFFFFFFFF);
} while (false);
do {
$t52 = ($l8 < 1);
if ($t52) { break 1; }
F64::run(($l5 + 1416) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l5 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = ($t53 < 1);
if ($t54) { break 1; }
F64::run(($l5 + 1464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1480, $t55);
if (($addr = $l5 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1472, $t56);
if (($addr = $l5 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1464, $t57);
} while (false);
if (($addr = $l5 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t58;
if (($addr = $l5 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l15 < -6917529027641081856));
$l16 = ($l1) ? (((($l15 >> 56) & 255)) & 31) : $t59;
$l10 = -1;
$l8 = 0;
if (($addr = $l5 + 1464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = ($l1) ? (($l5 + 1464) & 0xFFFFFFFF) : $t60;
$l1 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = ($l16 === $l8);
if ($t61) { break 2; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t62;
$l10 = (($l2 === 92)) ? $l8 : ((($l2 === 47)) ? $l8 : $l10);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
$t63 = ($l10 > -1);
if ($t63) { break 5; }
if (($addr = $l5 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t64;
__storeI64($l5 + 1288, $l8);
if (($addr = $l5 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1280, $t65);
if (($addr = $l5 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1272, $t66);
$t67 = ($l8 > 0);
if ($t67) { break 6; }
$t68 = ($l8 === -5764607523034234880);
if ($t68) { break 6; }
break 7;
} while (false);
F51::run(1529967233, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1529967233, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1529967233, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F51::run(1529967233, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l5 + 1132, 0);
__storeI32($l5 + 1128, $l17);
__storeI64($l5 + 1144, (($l15 === 0)) ? 0 : -5764607523034234880);
__storeI64($l5 + 1136, $l16);
do {
$t69 = !(($l10 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t69) { break 1; }
F521::run(($l5 + 56) & 0xFFFFFFFF, ($l5 + 1128) & 0xFFFFFFFF, (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1)), $l16, 0, 1589221211);
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t70;
__storeI64($l5 + 1392, $l10);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t71;
__storeI64($l5 + 1408, $l8);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t72;
__storeI64($l5 + 1400, $l16);
__storeI64($l5 + 1288, $l8);
__storeI64($l5 + 1272, $l10);
__storeI64($l5 + 1280, $l16);
do {
do {
$t73 = ($l8 > 0);
if ($t73) { break 1; }
$t74 = ($l8 !== -5764607523034234880);
if ($t74) { break 2; }
} while (false);
F73::run(($l5 + 1272) & 0xFFFFFFFF);
} while (false);
$t75 = ($l8 < 1);
if ($t75) { break 3; }
F64::run(($l5 + 1392) & 0xFFFFFFFF);
break 3;
} while (false);
F48::run(794610605, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l5 + 1272) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t76;
__storeI64($l5 + 1384, $l15);
if (($addr = $l5 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t77;
__storeI64($l5 + 1376, $l8);
if (($addr = $l5 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t78;
__storeI64($l5 + 1368, $l18);
$l1 = (int)(($l15 < -6917529027641081856));
$l16 = ($l1) ? (((($l15 >> 56) & 255)) & 31) : $l8;
$l10 = -1;
$l8 = 0;
$l2 = ($l1) ? (($l5 + 1368) & 0xFFFFFFFF) : (($l18 & 0xFFFFFFFF));
$l1 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = ($l16 === $l8);
if ($t79) { break 2; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t80 = \ord($__bloodpdfEngineM[$addr]);
$l10 = (($t80 === 46)) ? $l8 : $l10;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
$t81 = ($l10 > 0);
if ($t81) { break 1; }
if (($addr = $l5 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t82;
__storeI64($l5 + 1336, $l8);
if (($addr = $l5 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1328, $t83);
if (($addr = $l5 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1320, $t84);
$t85 = ($l8 > 0);
if ($t85) { break 2; }
$t86 = ($l8 === -5764607523034234880);
if ($t86) { break 2; }
break 3;
} while (false);
__storeI32($l5 + 1108, 0);
__storeI32($l5 + 1104, $l2);
__storeI64($l5 + 1120, (($l15 === 0)) ? 0 : -5764607523034234880);
__storeI64($l5 + 1112, $l16);
do {
$t87 = (($l16 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t87) { break 1; }
F521::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 1104) & 0xFFFFFFFF, 0, $l10, 0, 1589221211);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t88;
__storeI64($l5 + 1344, $l10);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t89;
__storeI64($l5 + 1360, $l8);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t90;
__storeI64($l5 + 1352, $l16);
__storeI64($l5 + 1336, $l8);
__storeI64($l5 + 1320, $l10);
__storeI64($l5 + 1328, $l16);
do {
do {
$t91 = ($l8 > 0);
if ($t91) { break 1; }
$t92 = ($l8 !== -5764607523034234880);
if ($t92) { break 2; }
} while (false);
F73::run(($l5 + 1320) & 0xFFFFFFFF);
} while (false);
do {
$t93 = ($l8 < 1);
if ($t93) { break 1; }
F64::run(($l5 + 1344) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = ($t94 >= 1);
if ($t95) { break 4; }
break 5;
} while (false);
F48::run(794610605, 157);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l5 + 1320) & 0xFFFFFFFF);
} while (false);
$t96 = ($l15 < 1);
if ($t96) { break 2; }
} while (false);
F64::run(($l5 + 1368) & 0xFFFFFFFF);
} while (false);
F640::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 1320) & 0xFFFFFFFF);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t97;
__storeI64($l5 + 1312, $l8);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1304, $t98);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 1296, $t99);
do {
if (($addr = $l5 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t101 = ($t100 < 1);
if ($t101) { break 1; }
F64::run(($l5 + 1320) & 0xFFFFFFFF);
} while (false);
$l1 = 800;
do {
$t102 = F2451::run(($l5 + 1296) & 0xFFFFFFFF, 1239144);
$t103 = $t102 & 1;
if ($t103) { break 1; }
$t104 = F2451::run(($l5 + 1296) & 0xFFFFFFFF, 1239216);
$t105 = $t104 & 1;
if ($t105) { break 1; }
$l1 = 600;
$t106 = F2451::run(($l5 + 1296) & 0xFFFFFFFF, 1239384);
$t107 = $t106 & 1;
if ($t107) { break 1; }
$t108 = F2451::run(($l5 + 1296) & 0xFFFFFFFF, 1239360);
$t109 = $t108 & 1;
if ($t109) { break 1; }
do {
$t110 = F2451::run(($l5 + 1296) & 0xFFFFFFFF, 1239288);
$t111 = (($t110 & 1) === 0);
if ($t111) { break 1; }
$l1 = 700;
break 2;
} while (false);
do {
$t112 = F2451::run(($l5 + 1296) & 0xFFFFFFFF, 1239168);
$t113 = (($t112 & 1) === 0);
if ($t113) { break 1; }
$l1 = 500;
break 2;
} while (false);
$t114 = F2451::run(($l5 + 1296) & 0xFFFFFFFF, 1239120);
$l1 = ($t114 & 1) ? 300 : (((((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $l12) === 0)) ? 0 : 400);
} while (false);
do {
do {
$t115 = F2451::run(($l5 + 1296) & 0xFFFFFFFF, 1239264);
$t116 = (($t115 & 1) === 0);
if ($t116) { break 1; }
$l2 = 1;
$t117 = ($l8 < 1);
if ($t117) { break 2; }
F64::run(($l5 + 1296) & 0xFFFFFFFF);
break 2;
} while (false);
$t118 = F2451::run(($l5 + 1296) & 0xFFFFFFFF, 1239240);
$l2 = $t118;
do {
$t119 = ($l8 < 1);
if ($t119) { break 1; }
F64::run(($l5 + 1296) & 0xFFFFFFFF);
} while (false);
$l2 = ($l2 & 1) ? 2 : 0;
} while (false);
__storeI328($l5 + 466, $l2);
__storeI3216($l5 + 464, $l1);
__storeI64($l5 + 432, $l14);
__storeI64($l5 + 424, $l12);
__storeI32($l5 + 420, $l13);
__storeI32($l5 + 416, $l4);
if (($addr = $l5 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 440, $t120);
if (($addr = $l5 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 448, $t121);
if (($addr = $l5 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 456, $t122);
do {
if (($addr = $l5 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t124 = ($t123 < 1);
if ($t124) { break 1; }
F64::run(($l5 + 368) & 0xFFFFFFFF);
} while (false);
F97::run(($l5 + 392) & 0xFFFFFFFF, $l9);
F212::run(($l5 + 392) & 0xFFFFFFFF, $l3, $l9);
if (($addr = $l5 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 16, $t125);
if (($addr = $l5 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t126);
if (($addr = $l5 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t127);
if (($addr = $l5 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t128;
__storeI64($l5 + 320, $l8);
if (($addr = $l5 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 304, $t129);
if (($addr = $l5 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 312, $t130);
do {
do {
$t131 = ($l8 > 0);
if ($t131) { break 1; }
$t132 = ($l8 !== -5764607523034234880);
if ($t132) { break 2; }
} while (false);
F73::run(($l5 + 304) & 0xFFFFFFFF);
} while (false);
F2452::run(($l5 + 416) & 0xFFFFFFFF);
__storeI328($l5 + 364, $l2);
$l2 = 0;
__storeI3216($l5 + 362, 0);
__storeI3216($l5 + 360, $l1);
__storeI64($l5 + 352, 4636737291354636288);
$t133 = F68::run(($l5 + 568) & 0xFFFFFFFF, 64, 3059934467);
__copy($__bloodpdfEngineM, $t133, ($l5 + 304) & 0xFFFFFFFF, 64);
F179::run($l0, ($l5 + 472) & 0xFFFFFFFF);
} while (false);
do {
$t134 = __loadI32(0 + 1298696);
$t135 = ($t134 === 0);
if ($t135) { break 1; }
do {
do {
$t136 = __loadI32(0 + 1297096);
$t137 = $t136;
if ($t137) { break 1; }
__storeI64(0 + 1297104, $l7);
break 2;
} while (false);
F55::run($l7);
} while (false);
$t138 = $l6;
if ($t138) { break 1; }
F56::run();
} while (false);
F58::run(($l5 + 208) & 0xFFFFFFFF);
do {
$t139 = __loadI64(0 + 1298464);
if (($addr = $l5 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t140;
$t141 = ($t139 === $l8);
if ($t141) { break 1; }
__storeI64(0 + 1298464, $l8);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 1488) & 0xFFFFFFFF;
return $l2;
}
}
