<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2469 {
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l5 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? $l3 : $t0;
$l9 = 17;
$l10 = 1084443;
do {
do {
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t2;
$t3 = ($l11 !== 9);
if ($t3) { break 1; }
$t4 = F21::run($l8, 1058937, 9);
$t5 = $t4;
if ($t5) { break 1; }
$l9 = 30;
$l12 = 1;
$l10 = 1084412;
break 2;
} while (false);
$l12 = 0;
} while (false);
$l13 = 0;
__storeI64($l5 + 280, 0);
__storeI64($l5 + 272, $l9);
__storeI32($l5 + 268, 0);
__storeI32($l5 + 264, $l10);
$l14 = ($l11 & 0xFFFFFFFF);
$l15 = (($l5 + 240) & 0xFFFFFFFF) | 4;
$l16 = 1097352;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t6 = ($l2 !== 4294967295);
if ($t6) { break 1; }
$l17 = 0;
break 3;
} while (false);
__storeI64($l15, 0);
__storeI64($l15 + 8, 0);
__storeI32($l15 + 16, 0);
__storeI32($l5 + 240, 1097352);
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !(($l2 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
do {
do {
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($t9 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = __loadI328U((($l18 + 27) & 0xFFFFFFFF));
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
F2463::run(($l5 + 216) & 0xFFFFFFFF, $l1, $l2, $l4);
break 2;
} while (false);
F2468::run(($l5 + 216) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$l19 = 0;
$l20 = 1097352;
$l17 = 0;
if (($addr = $l5 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t12;
if (($addr = $l5 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t13;
if (($addr = $l5 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t14;
$l24 = 0;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
do {
do {
do {
$t15 = ($l25 === $l22);
if ($t15) { break 1; }
$l2 = ($l23 + (__mul32((($l25 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t17;
$l3 = (int)(($l9 < -6917529027641081856));
$l10 = ($l3) ? $l2 : $t16;
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : __add64($l25, 1));
$l7 = ($l2 + 24) & 0xFFFFFFFF;
$l6 = ((($l9 >> 56) & 255)) & 31;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t18;
$l27 = ($l3) ? $l6 : $l26;
$t19 = ($l27 !== $l11);
if ($t19) { break 2; }
do {
$t20 = ($l11 === 0);
if ($t20) { break 1; }
$t21 = F21::run($l10, $l8, $l14);
$t22 = $t21;
if ($t22) { break 3; }
} while (false);
F1744::run(($l5 + 48) & 0xFFFFFFFF, $l7);
__storeI32($l5 + 196, 0);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 208, $t23);
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 200, $t24);
if (($addr = $l5 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 192, $t25);
F1236::run(($l5 + 120) & 0xFFFFFFFF, ($l5 + 192) & 0xFFFFFFFF, 44);
do {
if (($addr = $l5 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 < 1);
if ($t27) { break 1; }
F64::run(($l5 + 192) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t28;
if (($addr = $l5 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t29;
do {
if (($addr = $l5 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t30;
$t31 = (($l12 | ((int)(($l26 === 1)))) !== 1);
if ($t31) { break 1; }
$l9 = (\is_int($v64 = $l26 + 1) ? $v64 : __add64($l26, 1));
$l2 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$t32 = ($l9 === 0);
if ($t32) { break 5; }
F65::run(($l5 + 24) & 0xFFFFFFFF, $l2);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t33;
__storeI64($l5 + 184, $l6);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 176, $t34);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 168, $t35);
$t36 = F383::run(($l5 + 264) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
$l3 = $t36;
do {
$t37 = ($l6 < 1);
if ($t37) { break 1; }
F64::run(($l5 + 168) & 0xFFFFFFFF);
} while (false);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$t38 = $l3 & 1;
if ($t38) { continue 1; }
break;
}
} while (false);
$t39 = F2464::run($l7);
$t40 = $t39 & 1;
if ($t40) { break 3; }
F344::run($l10, $l26, $l27);
continue 15;
} while (false);
F323::run($l23, $l22, $l21);
$l2 = (int)(($l19 < -6917529027641081856));
$l9 = __add64((($l2) ? (((($l19 >> 56) & 255)) & 31) : $l24), -5);
$t41 = ((4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t41) { break 8; }
$t42 = ($l9 & 0xFFFFFFFF);
if ($t42 === 0) { break 4; } elseif ($t42 === 1) { break 8; } elseif ($t42 === 2) { break 7; } elseif ($t42 === 3) { break 8; } elseif ($t42 === 4) { break 5; } else { break 4; }
} while (false);
$l27 = (\is_int($v64 = $l27 + -3) ? $v64 : __add64($l27, -3));
$t43 = ((2 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t43) { break 11; }
$t44 = ($l27 & 0xFFFFFFFF);
if ($t44 === 0) { break 2; } elseif ($t44 === 1) { break 11; } elseif ($t44 === 2) { break 10; } else { break 2; }
} while (false);
$t45 = ($l26 === 0);
if ($t45) { break 7; }
F65::run($l5, $l10);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t46;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t47;
if (($addr = $l5 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t48;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t49;
F344::run($l10, $l26, $l27);
do {
$t50 = ($l19 < 1);
if ($t50) { break 1; }
F64::run(($l5 + 240) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 256, $l9);
__storeI64($l5 + 248, $l24);
__storeI32($l5 + 244, $l17);
__storeI32($l5 + 240, $l20);
$l19 = $l9;
continue 12;
} while (false);
$t51 = F21::run($l10, 1055687, 3);
$t52 = $t51;
if ($t52) { break 9; }
$t53 = F2464::run($l7);
$t54 = $t53 & 1;
if ($t54) { break 10; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t55;
$l6 = ((($l9 >> 56) & 255)) & 31;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t56;
break 9;
} while (false);
$t57 = F21::run((($l19 < -6917529027641081856)) ? (($l5 + 240) & 0xFFFFFFFF) : $l20, 1060163, 5);
$t58 = ($t57 === 0);
if ($t58) { break 2; }
break 4;
} while (false);
$t59 = F21::run((($l19 < -6917529027641081856)) ? (($l5 + 240) & 0xFFFFFFFF) : $l20, 1059108, 9);
$t60 = $t59;
if ($t60) { break 3; }
} while (false);
$l16 = $l20;
$l13 = $l24;
break 12;
} while (false);
$t61 = F21::run(($l2) ? (($l5 + 240) & 0xFFFFFFFF) : $l20, 1051369, 7);
$t62 = ($t61 === 0);
if ($t62) { break 3; }
} while (false);
$l13 = 0;
$l17 = 0;
$l16 = 1097352;
$t63 = ($l19 < 1);
if ($t63) { break 9; }
F64::run(($l5 + 240) & 0xFFFFFFFF);
break 9;
} while (false);
F48::run(361966874, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t64 = ($l19 < 1);
if ($t64) { break 1; }
F64::run(($l5 + 240) & 0xFFFFFFFF);
} while (false);
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t65;
continue 6;
} while (false);
$t66 = F21::run($l10, 1089577, 5);
$t67 = $t66;
if ($t67) { break 1; }
if (($addr = $l2 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t69;
$l3 = (int)(($l27 < -6917529027641081856));
$l10 = ($l3) ? $l7 : $t68;
do {
do {
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = ($l3) ? (((($l27 >> 56) & 255)) & 31) : $t70;
$t71 = ($l27 !== $l11);
if ($t71) { break 1; }
$t72 = ($l11 === 0);
if ($t72) { break 2; }
$t73 = F21::run($l10, $l8, $l14);
$t74 = ($t73 === 0);
if ($t74) { break 2; }
} while (false);
$t75 = ($l27 !== 3);
if ($t75) { break 2; }
$t76 = F21::run($l10, 1055687, 3);
$t77 = $t76;
if ($t77) { break 2; }
} while (false);
do {
$t78 = ($l19 < 1);
if ($t78) { break 1; }
F64::run(($l5 + 240) & 0xFFFFFFFF);
} while (false);
$l19 = 0;
__storeI64($l15, 0);
__storeI64($l15 + 8, 0);
$l17 = 0;
__storeI32($l15 + 16, 0);
$l20 = 1097352;
__storeI32($l5 + 240, 1097352);
$l24 = 0;
continue 3;
} while (false);
$l3 = (int)(($l9 < -6917529027641081856));
$t79 = ((($l3) ? $l6 : $l26) !== 4);
if ($t79) { continue 2; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t81 = __loadI32((($l3) ? $l2 : $t80));
$t82 = ($l12 ^ 1) | ((int)(($t81 !== 1802723693)));
if ($t82) { continue 2; }
} while (false);
F65::run(($l5 + 96) & 0xFFFFFFFF, $l7);
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t83;
__storeI64($l5 + 160, $l6);
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 152, $t84);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 144, $t85);
F1744::run(($l5 + 72) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t86;
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t87;
if (($addr = $l5 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t88;
do {
$t89 = ($l6 < 1);
if ($t89) { break 1; }
F64::run(($l5 + 144) & 0xFFFFFFFF);
} while (false);
do {
$t90 = ($l19 < 1);
if ($t90) { break 1; }
F64::run(($l5 + 240) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 256, $l9);
__storeI64($l5 + 248, $l24);
$l17 = 0;
__storeI32($l5 + 244, 0);
__storeI32($l5 + 240, $l20);
$l19 = $l9;
continue 1;
}
} while (false);
break;
}
F48::run(361966874, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = 0;
} while (false);
__storeI32($l0, $l16);
__storeI32($l0 + 4, $l17);
__storeI64($l0 + 8, $l13);
__storeI64($l0 + 16, $l19);
$__bloodpdfEngineG0 = ($l5 + 288) & 0xFFFFFFFF;
}
}
