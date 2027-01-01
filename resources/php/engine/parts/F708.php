<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F708 {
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
$l3 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F670::run(($l3 + 120) & 0xFFFFFFFF, $l1);
__storeI64($l3 + 292, 0);
__storeI32($l3 + 288, 1097352);
__storeI64($l3 + 300, 0);
__storeI32($l3 + 308, 0);
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
__storeI64($l3 + 328, $l4);
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
__storeI64($l3 + 320, $l5);
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 312, $t2);
$l6 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l5 < -6917529027641081856));
$l8 = ($l7) ? (((($l5 >> 56) & 255)) & 31) : $t4;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l7) ? $l1 : $t5;
$l5 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t6 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
F1934::run(($l3 + 104) & 0xFFFFFFFF, ($l3 + 312) & 0xFFFFFFFF, 1239856, $l5);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = (((int)(($t7 === 0))) === 0);
if ($t8) { break 2; }
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
$l10 = (\is_int($v64 = $l5 + 4) ? $v64 : __add64($l5, 4));
$t10 = (($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t10) { break 3; }
$l11 = 0;
$l12 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l9 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = $l11 & 255;
$l5 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t11 = (($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
$l12 = $l5;
break 10;
} while (false);
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t12;
$t13 = ($l13 === 0);
if ($t13) { break 2; }
$l15 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
do {
$t14 = ($l14 !== 92);
if ($t14) { break 1; }
$t15 = !(($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t15) { break 1; }
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2));
continue 2;
} while (false);
break;
}
$l11 = (($l14 === $l13)) ? 0 : $l11;
$l12 = $l15;
continue 2;
} while (false);
do {
do {
do {
$t16 = ($l14 + 4294967257) & 0xFFFFFFFF;
if ($t16 === 0) { break 3; } elseif ($t16 === 1) { break 2; } elseif ($t16 === 2) { break 10; } else { break 1; }
} while (false);
$t17 = ($l14 === 34);
if ($t17) { break 2; }
} while (false);
$l14 = 0;
} while (false);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l11 = $l14;
continue 1;
}
} while (false);
$t18 = ($l4 < 1);
if ($t18) { break 4; }
break 3;
} while (false);
$t19 = ($l4 >= 1);
if ($t19) { break 2; }
break 3;
} while (false);
F45::run(1530372235, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l3 + 312) & 0xFFFFFFFF);
} while (false);
$l14 = ($l3 + 288) & 0xFFFFFFFF;
if (($addr = $l3 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t20;
if (($addr = $l3 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t21;
if (($addr = $l3 + 292) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t22;
break 4;
} while (false);
F67::run(($l3 + 80) & 0xFFFFFFFF, $l1, $l10, $l12);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 232, $t23);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 224, $t24);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 216, $t25);
F65::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t26;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t27;
if (($addr = $l3 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t28;
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t29;
do {
if (($addr = $l3 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = ($t30 < 1);
if ($t31) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 208, $l5);
__storeI64($l3 + 200, $l15);
__storeI32($l3 + 196, $l7);
__storeI32($l3 + 192, $l14);
F703::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 192) & 0xFFFFFFFF);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t32;
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t33;
if (($addr = $l3 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t34;
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t35;
do {
if (($addr = $l3 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 < 1);
if ($t37) { break 1; }
F64::run(($l3 + 192) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 280, $l5);
__storeI64($l3 + 272, $l15);
__storeI32($l3 + 268, $l7);
__storeI32($l3 + 264, $l14);
F670::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 264) & 0xFFFFFFFF);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t38;
__storeI64($l3 + 256, $l10);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 248, $t39);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 240, $t40);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t41 = F66::run(($l3 + 240) & 0xFFFFFFFF, 1225784);
$t42 = (($t41 & 1) === 0);
if ($t42) { break 1; }
$t43 = (($l2 & 1) === 0);
if ($t43) { break 2; }
$t44 = F66::run(($l3 + 240) & 0xFFFFFFFF, 1225832);
$t45 = (($t44 & 1) === 0);
if ($t45) { break 3; }
$t46 = ($l10 >= 1);
if ($t46) { break 4; }
break 6;
} while (false);
do {
$t47 = ($l10 < 1);
if ($t47) { break 1; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
} while (false);
$t48 = $l2 & 1;
if ($t48) { break 8; }
if (($addr = $l3 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t49;
if (($addr = $l3 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = (((int)((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t50) === 0))) === 0);
if ($t51) { break 9; }
if (($addr = $l3 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t52;
__storeI64($l3 + 160, $l10);
if (($addr = $l3 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 152, $t53);
if (($addr = $l3 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 144, $t54);
do {
do {
$t55 = ($l10 > 0);
if ($t55) { break 1; }
$t56 = ($l10 !== -5764607523034234880);
if ($t56) { break 2; }
} while (false);
F73::run(($l3 + 144) & 0xFFFFFFFF);
} while (false);
do {
$t57 = ($l5 < 1);
if ($t57) { break 1; }
F64::run(($l3 + 264) & 0xFFFFFFFF);
} while (false);
do {
$t58 = ($l15 < 1);
if ($t58) { break 1; }
F64::run(($l3 + 288) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 304, $t59);
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 296, $t60);
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 288, $t61);
break 10;
} while (false);
do {
$t62 = ($l10 < 1);
if ($t62) { break 1; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l3 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F64::run(($l3 + 288) & 0xFFFFFFFF);
} while (false);
$t65 = ($l4 >= 1);
if ($t65) { break 11; }
$l14 = ($l3 + 264) & 0xFFFFFFFF;
break 12;
} while (false);
$t66 = F66::run(($l3 + 240) & 0xFFFFFFFF, 1225808);
$t67 = (($t66 & 1) === 0);
if ($t67) { break 2; }
$t68 = ($l10 < 1);
if ($t68) { break 3; }
} while (false);
F64::run(($l3 + 240) & 0xFFFFFFFF);
break 2;
} while (false);
$t69 = F66::run(($l3 + 240) & 0xFFFFFFFF, 1225856);
$l14 = $t69;
do {
$t70 = ($l10 < 1);
if ($t70) { break 1; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
} while (false);
$t71 = (($l14 & 1) === 0);
if ($t71) { break 2; }
} while (false);
if (($addr = $l3 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t72;
if (($addr = $l3 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t74 = (((int)((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t73) === 0))) === 0);
if ($t74) { break 2; }
if (($addr = $l3 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t75;
__storeI64($l3 + 184, $l10);
if (($addr = $l3 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 176, $t76);
if (($addr = $l3 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 168, $t77);
do {
do {
$t78 = ($l10 > 0);
if ($t78) { break 1; }
$t79 = ($l10 !== -5764607523034234880);
if ($t79) { break 2; }
} while (false);
F73::run(($l3 + 168) & 0xFFFFFFFF);
} while (false);
do {
$t80 = ($l5 < 1);
if ($t80) { break 1; }
F64::run(($l3 + 264) & 0xFFFFFFFF);
} while (false);
do {
$t81 = ($l15 < 1);
if ($t81) { break 1; }
F64::run(($l3 + 288) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 304, $t82);
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 296, $t83);
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 288, $t84);
break 5;
} while (false);
do {
if (($addr = $l3 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t86 = ($t85 < 1);
if ($t86) { break 1; }
F64::run(($l3 + 288) & 0xFFFFFFFF);
} while (false);
$t87 = ($l4 >= 1);
if ($t87) { break 6; }
$l14 = ($l3 + 264) & 0xFFFFFFFF;
break 7;
} while (false);
$t88 = ($l5 < 1);
if ($t88) { break 3; }
F64::run(($l3 + 264) & 0xFFFFFFFF);
break 3;
} while (false);
$t89 = ($l5 < 1);
if ($t89) { break 2; }
F64::run(($l3 + 264) & 0xFFFFFFFF);
break 2;
} while (false);
$t90 = ($l5 < 1);
if ($t90) { break 1; }
F64::run(($l3 + 264) & 0xFFFFFFFF);
} while (false);
$l5 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$t91 = ($l5 !== 0);
if ($t91) { continue 1; }
break;
}
F45::run(1530372235, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l3 + 312) & 0xFFFFFFFF);
$l14 = ($l3 + 264) & 0xFFFFFFFF;
} while (false);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l15);
__storeI32($l0 + 4, $l7);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, $t92);
$__bloodpdfEngineG0 = ($l3 + 336) & 0xFFFFFFFF;
}
}
