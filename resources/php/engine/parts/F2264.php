<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2264 {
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
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
$l14 = 0;
do {
$t0 = ($l6 === 0);
if ($t0) { break 1; }
F78::run(($l12 + 40) & 0xFFFFFFFF, 0, 0, 0, 4, $l6, 0, 2397271191);
if (($addr = $l12 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t1;
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t2;
} while (false);
__storeI64($l12 + 152, $l14);
__storeI64($l12 + 144, 0);
__storeI32($l12 + 140, 0);
__storeI32($l12 + 136, $l13);
$l15 = ($l1 + 80) & 0xFFFFFFFF;
$l16 = (($l12 + 160) & 0xFFFFFFFF) | 1;
$l17 = (($l12 + 160) & 0xFFFFFFFF) | 2;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t3 = ($l14 === $l6);
if ($t3) { break 1; }
$l18 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l19 = ($l5 + (__mul32((($l14 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF;
if (($addr = $l19 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t4;
$t5 = $l20;
if ($t5) { break 2; }
$l14 = 0;
__storeI64($l12 + 184, 0);
__storeI64($l12 + 192, 0);
__storeI64($l12 + 200, 0);
if (($addr = $l19 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t7;
$l13 = (int)(($l21 < -6917529027641081856));
$l22 = ($l13) ? (($l19 + 40) & 0xFFFFFFFF) : $t6;
if (($addr = $l19 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = ($l13) ? (((($l21 >> 56) & 255)) & 31) : $t8;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l24 = $l23;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = ($l22 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l21 === $l14);
if ($t9) { break 2; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
if (($addr = $l25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t10;
$t11 = ((($l24 | ((int)(($l13 > 32)))) & 1) === 0);
if ($t11) { break 4; }
$t12 = ($l13 > 13);
if ($t12) { break 3; }
$t13 = ((((1 << ($l13 & 31)) & 0xFFFFFFFF) & 9728) === 0);
if ($t13) { break 3; }
$l25 = ($l25 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l12 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t14;
$t15 = $l24 & 1;
if ($t15) { break 6; }
$t16 = ($l14 === 0);
if ($t16) { break 14; }
$t17 = __loadI6432U($l12 + 184);
F85::run($t17);
break 14;
} while (false);
do {
do {
$t18 = $l24 & 1;
if ($t18) { break 1; }
do {
$t19 = ($l13 === 35);
if ($t19) { break 1; }
$t20 = ($l13 === 47);
if ($t20) { break 12; }
$t21 = ($l13 === 58);
if ($t21) { break 7; }
$t22 = ($l13 === 63);
if ($t22) { break 1; }
$t23 = ($l13 === 92);
if ($t23) { break 12; }
break 3;
} while (false);
if (($addr = $l12 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 === 0);
if ($t25) { break 14; }
$t26 = __loadI6432U($l12 + 184);
F85::run($t26);
break 14;
} while (false);
$t27 = $l23 & 1;
if ($t27) { break 9; }
$t28 = ($l13 === 35);
if ($t28) { break 3; }
$t29 = ($l13 === 47);
if ($t29) { break 3; }
$t30 = ($l13 === 58);
if ($t30) { break 7; }
$t31 = ($l13 === 63);
if ($t31) { break 3; }
} while (false);
F99::run(($l12 + 184) & 0xFFFFFFFF, ((((($l13 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l13 | 32) : $l13);
$l24 = 1;
continue 3;
} while (false);
$l24 = 0;
continue 2;
} while (false);
break;
}
if (($addr = $l12 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 === 0);
if ($t33) { break 9; }
$t34 = __loadI6432U($l12 + 184);
F85::run($t34);
break 9;
} while (false);
if (($addr = $l12 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t35;
$t36 = (($l23 & 1) === 0);
if ($t36) { break 3; }
} while (false);
$t37 = ($l14 === 0);
if ($t37) { break 7; }
$t38 = __loadI6432U($l12 + 184);
F85::run($t38);
break 7;
} while (false);
if (($addr = $l12 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t39;
} while (false);
if (($addr = $l12 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t40;
if (($addr = $l12 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t41;
F639::run(($l12 + 16) & 0xFFFFFFFF, (($l21 === 0)) ? 1298688 : $l24, $l21);
if (($addr = $l12 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t42;
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t43;
if (($addr = $l12 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t44;
if (($addr = $l12 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t45;
do {
$t46 = ($l14 === 0);
if ($t46) { break 1; }
F85::run($l24);
} while (false);
__storeI32($l12 + 164, $l25);
__storeI64($l12 + 176, $l21);
__storeI64($l12 + 168, $l26);
__storeI32($l12 + 160, $l13);
$l24 = 0;
do {
do {
$l25 = (int)(($l21 < -6917529027641081856));
$l14 = __add64((($l25) ? (((($l21 >> 56) & 255)) & 31) : $l26), -3);
$t47 = ((3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t47) { break 1; }
$l22 = ($l25) ? (($l12 + 160) & 0xFFFFFFFF) : $l13;
do {
do {
do {
do {
$t48 = ($l14 & 0xFFFFFFFF);
if ($t48 === 0) { break 4; } elseif ($t48 === 1) { break 1; } elseif ($t48 === 2) { break 2; } elseif ($t48 === 3) { break 3; } else { break 4; }
} while (false);
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 !== 1886680168);
if ($t50) { break 4; }
$t51 = ($l21 < 1);
if ($t51) { break 10; }
F64::run(($l12 + 160) & 0xFFFFFFFF);
break 10;
} while (false);
$t52 = __loadI6432U((($l25) ? $l16 : (($l13 + 1) & 0xFFFFFFFF)));
$t53 = __loadI6432U($l22);
$t54 = ((($t52 << (32 & 63)) | $t53) !== 8318276555205014632);
if ($t54) { break 3; }
$t55 = ($l21 < 1);
if ($t55) { break 9; }
F64::run(($l12 + 160) & 0xFFFFFFFF);
break 9;
} while (false);
$t56 = __loadI6432U((($l25) ? $l17 : (($l13 + 2) & 0xFFFFFFFF)));
$t57 = __loadI6432U($l22);
$t58 = ((($t56 << (32 & 63)) | $t57) !== 8031163235554648429);
if ($t58) { break 2; }
$t59 = ($l21 < 1);
if ($t59) { break 8; }
F64::run(($l12 + 160) & 0xFFFFFFFF);
break 8;
} while (false);
$t60 = __loadI648U((($l25) ? $l16 : (($l13 + 1) & 0xFFFFFFFF)));
$t61 = __loadI648U($l22);
$t62 = __loadI648U((($l25) ? $l17 : (($l13 + 2) & 0xFFFFFFFF)));
$t63 = (((($t60 << (8 & 63)) | $t61) | ($t62 << (16 & 63))) === 7103860);
if ($t63) { break 2; }
$t64 = F21::run($l22, 1054132, 3);
$l24 = (int)(($t64 === 0));
} while (false);
do {
$t65 = ($l21 < 1);
if ($t65) { break 1; }
F64::run(($l12 + 160) & 0xFFFFFFFF);
} while (false);
$l14 = $l18;
$t66 = ($l24 === 0);
if ($t66) { continue 8; }
break 6;
} while (false);
$t67 = ($l21 < 1);
if ($t67) { break 5; }
F64::run(($l12 + 160) & 0xFFFFFFFF);
break 5;
} while (false);
do {
if (($addr = $l12 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = ($t68 === 0);
if ($t69) { break 1; }
$t70 = __loadI6432U($l12 + 184);
F85::run($t70);
} while (false);
$l14 = $l18;
$t71 = ($l13 === 47);
if ($t71) { continue 6; }
$l14 = $l18;
$t72 = ($l13 === 92);
if ($t72) { continue 6; }
break 4;
} while (false);
$l23 = 1;
continue 1;
}
} while (false);
if (($addr = $l12 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t73);
if (($addr = $l12 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t74);
if (($addr = $l12 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t75);
$__bloodpdfEngineG0 = ($l12 + 208) & 0xFFFFFFFF;
return;
} while (false);
__storeI64($l12 + 112, 0);
__storeI64($l12 + 120, 0);
__storeI64($l12 + 128, 0);
if (($addr = $l19 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t76;
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t77;
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t78;
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t79;
F98::run(($l12 + 112) & 0xFFFFFFFF, 1060568, 38);
$l28 = $l7 - $l28;
F1448::run(($l12 + 112) & 0xFFFFFFFF, $l30, $l28 - $l27, $l30 + $l29, $l28, 1247352);
$l13 = ($l19 + 64) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t80;
$t81 = ($l25 === 0);
if ($t81) { break 2; }
$t82 = !(($l25 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t82) { break 2; }
do {
do {
$l13 = ($l2 + ((($l25 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t83;
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = (int)(($l14 < -6917529027641081856));
$t85 = ((($l24) ? (((($l14 >> 56) & 255)) & 31) : $t84) !== 4);
if ($t85) { break 1; }
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t87 = __loadI32((($l24) ? $l13 : $t86));
$t88 = ($t87 === 1802398028);
if ($t88) { break 2; }
} while (false);
$l13 = ($l13 + 96) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l1 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1422::run(($l12 + 112) & 0xFFFFFFFF, 1244808, $t89);
F75::run($l12, 0, 0, 0, 4, 2397271191);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t90;
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t91;
__storeI32($l24, $l25);
if (($addr = $l1 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t92;
$t93 = F74::run($l15, 40, 2397271191);
$l13 = $t93;
__storeI328($l13 + 32, 1);
__storeI32($l13 + 28, $l25);
__storeI32($l13 + 24, $l4);
__storeI64($l13 + 16, $l14);
__storeI64($l13 + 8, 1);
__storeI32($l13 + 4, 0);
__storeI32($l13, $l24);
} while (false);
$l13 = ($l19 + 40) & 0xFFFFFFFF;
do {
do {
$t94 = $l20;
if ($t94) { break 1; }
F98::run(($l12 + 112) & 0xFFFFFFFF, 1091695, 11);
do {
do {
$t95 = __loadI64((($l19 + 56) & 0xFFFFFFFF));
$l14 = $t95;
$t96 = __loadI64((($l19 + 48) & 0xFFFFFFFF));
$l25 = (int)(($l14 < -6917529027641081856));
$l21 = ($l25) ? (((($l14 >> 56) & 255)) & 31) : $t96;
$t97 = ($l21 === 0);
if ($t97) { break 1; }
__storeI64($l12 + 96, $l21);
__storeI32($l12 + 92, 0);
$l24 = (int)(($l14 === 0));
__storeI64($l12 + 104, ($l24) ? 0 : -5764607523034234880);
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 88, ($l25) ? $l13 : $t98);
$t99 = $l24;
if ($t99) { break 2; }
F73::run(($l12 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l12 + 104, 0);
__storeI64($l12 + 96, 13);
__storeI32($l12 + 92, 0);
__storeI32($l12 + 88, 1055909);
} while (false);
if (($addr = $l12 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 80, $t100);
if (($addr = $l12 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 72, $t101);
if (($addr = $l12 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 64, $t102);
F1774::run(($l12 + 112) & 0xFFFFFFFF, ($l12 + 64) & 0xFFFFFFFF);
do {
if (($addr = $l12 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t104 = ($t103 < 1);
if ($t104) { break 1; }
F64::run(($l12 + 64) & 0xFFFFFFFF);
} while (false);
F98::run(($l12 + 112) & 0xFFFFFFFF, 1093174, 34);
F1776::run(($l12 + 112) & 0xFFFFFFFF, $l13);
F98::run(($l12 + 112) & 0xFFFFFFFF, 1068101, 3);
break 2;
} while (false);
do {
$t105 = __loadI6432U($l13);
$l14 = $t105;
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l14 : 0;
$t106 = (($l14 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t106) { break 1; }
F48::run(1198635595, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = ($l14 & 0xFFFFFFFF);
$t107 = __loadF64((($l10 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l30 = $t107;
if (($addr = $l19 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t108;
F1422::run(($l12 + 112) & 0xFFFFFFFF, 1247064, (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1)));
do {
$t109 = !(($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t109) { break 1; }
$t110 = __loadI32((($l8 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F904::run(($l12 + 112) & 0xFFFFFFFF, 1247112, $t110);
F98::run(($l12 + 112) & 0xFFFFFFFF, 1092212, 11);
F729::run(($l12 + 112) & 0xFFFFFFFF, $l30 - $l27);
F98::run(($l12 + 112) & 0xFFFFFFFF, 1060361, 6);
break 2;
} while (false);
F48::run(1198635595, 143);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F98::run(($l12 + 112) & 0xFFFFFFFF, 1068101, 3);
$t111 = F903::run($l1, ($l12 + 112) & 0xFFFFFFFF);
$l13 = $t111;
$t112 = F74::run(($l12 + 136) & 0xFFFFFFFF, 4, 2397271191);
__storeI32($t112, $l13);
} while (false);
$l14 = $l18;
continue 1;
}
}
}
