<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1355 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 7248) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
do {
do {
do {
do {
do {
$t0 = (($l5 & 1) === 0);
if ($t0) { break 1; }
F880::run(($l12 + 32) & 0xFFFFFFFF, $l0, $l3);
if (($addr = $l12 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t1;
$t2 = (($l13 & 255) === 1);
if ($t2) { break 2; }
break 3;
} while (false);
F881::run(($l12 + 48) & 0xFFFFFFFF, $l0, $l3);
if (($addr = $l12 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t3;
$t4 = (($l13 & 255) !== 1);
if ($t4) { break 2; }
F1199::run($l0, $l3);
} while (false);
$l14 = (($l13 >> 32) & 4294967295);
$l15 = ($l14 & 0xFFFFFFFF);
$t5 = F1200::run($l0, $l15, $l3, $l10);
$t6 = $t5 & 1;
if ($t6) { break 1; }
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !(($l14 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l12 + 64) & 0xFFFFFFFF, ($t9 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l12 + 64) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l12 + 4120) & 0xFFFFFFFF, ($l12 + 64) & 0xFFFFFFFF, 3128);
if (($addr = $l12 + 7206) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 !== 1);
if ($t11) { break 2; }
if (($addr = $l12 + 7155) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t12;
$t13 = ($l16 === 20);
if ($t13) { break 3; }
$l17 = ($l12 + 3480) & 0xFFFFFFFF;
$l18 = ($l12 + 112) & 0xFFFFFFFF;
$l19 = ($l12 + 80) & 0xFFFFFFFF;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t14;
$l13 = -1;
if (($addr = $l12 + 6272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t15;
if (($addr = $l12 + 6264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t16;
$l5 = $l22;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t17 = ($l21 === $l13);
if ($t17) { break 2; }
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t18;
$l5 = ($l5 + 112) & 0xFFFFFFFF;
$t19 = ($l23 !== 15);
if ($t19) { continue 1; }
break;
}
F1203::run($l0, $l1, $l2, ($l12 + 4120) & 0xFFFFFFFF, $l15, $l4, $l3, $l6, $l10, $l11);
F865::run(($l12 + 4120) & 0xFFFFFFFF);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = !(($l14 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN));
if ($t21) { break 5; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1364::run($l2, $l20, ($t22 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l6, $l8, $l9);
break 8;
} while (false);
F1195::run(($l12 + 8) & 0xFFFFFFFF, $l0, ($l12 + 4120) & 0xFFFFFFFF, (($l21 === 0)) ? 1298688 : $l22, $l21, $l3);
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t23;
__storeI64($l12 + 4112, $l13);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t24;
__storeI64($l12 + 4104, $l21);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 4096, $t25);
do {
if (($addr = $l12 + 7207) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t26;
$t27 = $l5;
if ($t27) { break 1; }
$l24 = ((($l13 >> 56) & 255)) & 31;
break 7;
} while (false);
do {
$l24 = ((($l13 >> 56) & 255)) & 31;
$t28 = (((($l13 < -6917529027641081856)) ? $l24 : $l21) !== 0);
if ($t28) { break 1; }
$t29 = F1201::run(($l12 + 4120) & 0xFFFFFFFF);
$t30 = (($t29 & 1) === 0);
if ($t30) { break 7; }
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = !(($l4 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN));
if ($t32) { break 5; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t33 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t35 = __loadI64((($l0 + 1960) & 0xFFFFFFFF));
if (($addr = $l0 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = F1173::run($l1, $t34, $t35, $t36, $t37, 100.0);
$l23 = $t38;
if (($addr = $l12 + 7208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t39;
F865::run(($l12 + 4120) & 0xFFFFFFFF);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 16, $t40);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 8, $t41);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19, $t42);
do {
do {
if (($addr = $l12 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t43;
$t44 = ($l13 > 0);
if ($t44) { break 1; }
$t45 = ($l13 !== -5764607523034234880);
if ($t45) { break 2; }
} while (false);
F73::run($l19);
} while (false);
if (($addr = $l12 + 4112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 16, $t46);
if (($addr = $l12 + 4104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 8, $t47);
if (($addr = $l12 + 4096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18, $t48);
__storeI32($l12 + 104, $l15);
__storeI328($l12 + 77, $l1);
__storeI328($l12 + 76, $l5);
__storeI32($l12 + 72, $l3);
__storeI328($l12 + 64, 9);
F1205::run(($l12 + 3264) & 0xFFFFFFFF, $l0);
F1191::run($l2, ($l12 + 64) & 0xFFFFFFFF, ($l12 + 3264) & 0xFFFFFFFF, $l23, 0.0, 0.0, 0.0, 0.0, $l10);
break 7;
} while (false);
F48::run(647560609, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F865::run(($l12 + 4120) & 0xFFFFFFFF);
break 5;
} while (false);
F865::run(($l12 + 4120) & 0xFFFFFFFF);
break 4;
} while (false);
F48::run(647560609, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(647560609, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t49 = (((($l13 < -6917529027641081856)) ? $l24 : $l21) === 0);
if ($t49) { break 1; }
$t50 = ($l16 > 7);
if ($t50) { break 2; }
$t51 = ((((1 << ($l16 & 31)) & 0xFFFFFFFF) & 168) === 0);
if ($t51) { break 2; }
F865::run(($l12 + 4120) & 0xFFFFFFFF);
F1206::run(($l12 + 3992) & 0xFFFFFFFF, $l0, $l1, $l15, $l3, ($l12 + 4096) & 0xFFFFFFFF, $l10, $l6, $l7, 1, 0);
do {
if (($addr = $l12 + 4112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 < 1);
if ($t53) { break 1; }
F64::run(($l12 + 4096) & 0xFFFFFFFF);
} while (false);
F1207::run($l0, $l1, $l2, ($l12 + 3992) & 0xFFFFFFFF, $l15, $l4, $l10);
__storeI328($l11, 0);
break 3;
} while (false);
do {
$t54 = ($l13 < 1);
if ($t54) { break 1; }
F64::run(($l12 + 4096) & 0xFFFFFFFF);
} while (false);
$t55 = F1201::run(($l12 + 4120) & 0xFFFFFFFF);
$l5 = $t55;
F865::run(($l12 + 4120) & 0xFFFFFFFF);
$t56 = (($l5 & 1) === 0);
if ($t56) { break 2; }
F1214::run(($l12 + 3368) & 0xFFFFFFFF, $l0, $l1, $l15, $l6, $l7, 0);
if (($addr = $l12 + 3456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l12 + 64) & 0xFFFFFFFF, $t57, ($l0 + 2000) & 0xFFFFFFFF);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = !(($l14 ^ \PHP_INT_MIN) < ($t58 ^ \PHP_INT_MIN));
if ($t59) { break 6; }
if (($addr = $l12 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t60;
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t61;
if (($addr = $l12 + 3392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t62;
if (($addr = $l12 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t63;
if (($addr = $l12 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t64;
if (($addr = $l12 + 3384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t65;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t66 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t68 = __loadI64((($l5 + 1960) & 0xFFFFFFFF));
if (($addr = $l5 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t70 = \ord($__bloodpdfEngineM[$addr]);
$t71 = F1173::run($l1, $t67, $t68, $t69, $t70, 100.0);
$l3 = $t71;
F1197::run(($l12 + 3336) & 0xFFFFFFFF, $l0, $l1, $l4);
F1205::run(($l12 + 3192) & 0xFFFFFFFF, $l5);
$l7 = $l7 + ($l26 + $l25);
$t72 = F1174::run($l1, $l3, $l5);
F1368::run($l2, ($l12 + 3368) & 0xFFFFFFFF, $l7, ($l12 + 3192) & 0xFFFFFFFF, $l3, $l27 + ($l29 + $l28), $l7, $t72, ($l12 + 3336) & 0xFFFFFFFF, $l10);
__storeI328($l11, 0);
break 2;
} while (false);
$t73 = F134::run(($l12 + 4120) & 0xFFFFFFFF, $l6);
$l5 = $t73;
F865::run(($l12 + 4120) & 0xFFFFFFFF);
$l23 = 0;
do {
$t74 = (($l5 & 1) === 0);
if ($t74) { break 1; }
F1196::run($l17, $l0, $l1, $l2, $l15, $l4, $l6, $l10);
$l23 = 1;
} while (false);
__storeI328($l12 + 3472, $l23);
F1197::run(($l12 + 3960) & 0xFFFFFFFF, $l0, $l1, $l4);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t76 = !(($l14 ^ \PHP_INT_MIN) < ($t75 ^ \PHP_INT_MIN));
if ($t76) { break 3; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t78 = !(($l3 ^ \PHP_INT_MIN) < ($t77 ^ \PHP_INT_MIN));
if ($t78) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t81 = __loadI32((((($t80 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1186::run($l2, $l1, ($l12 + 4096) & 0xFFFFFFFF, ($t79 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l15, $t81, $l10, 0, 0, ($l12 + 3960) & 0xFFFFFFFF, $l11);
do {
if (($addr = $l12 + 4112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t83 = ($t82 < 1);
if ($t83) { break 1; }
F64::run(($l12 + 4096) & 0xFFFFFFFF);
} while (false);
$t84 = (($l5 & 1) === 0);
if ($t84) { break 1; }
__copy($__bloodpdfEngineM, ($l12 + 3720) & 0xFFFFFFFF, $l17, 240);
F1198::run($l2, $l17);
F64::run(($l12 + 3792) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t86 = !(($l14 ^ \PHP_INT_MIN) < ($t85 ^ \PHP_INT_MIN));
if ($t86) { break 5; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1364::run($l2, $l20, ($t87 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l6, $l8, $l9);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 7248) & 0xFFFFFFFF;
return;
} while (false);
F48::run(647560609, 222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(647560609, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(647560609, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(647560609, 330);
throw new \RuntimeException('wasm trap: unreachable');
}
}
