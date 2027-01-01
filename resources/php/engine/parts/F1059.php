<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1059 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 80) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 352, $t0);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 344, $t1);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 336, $t2);
F670::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI64($l4 + 328, $l5);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 320, $t4);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 312, $t5);
$t6 = F341::run(($l4 + 312) & 0xFFFFFFFF, 1228056);
$l1 = $t6;
do {
$t7 = ($l5 < 1);
if ($t7) { break 1; }
F64::run(($l4 + 312) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$l6 = $l1 & 1;
$t8 = ($l6 === 0);
if ($t8) { break 1; }
F1048::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF, 1228056);
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 >= 1);
if ($t10) { break 2; }
break 3;
} while (false);
F1048::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF, 1227792);
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 < 1);
if ($t12) { break 2; }
} while (false);
F64::run(($l4 + 336) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
if (($addr = $l4 + 280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 272, $t15);
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 264, $t16);
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 256, $t17);
F688::run(($l4 + 232) & 0xFFFFFFFF, ($l4 + 256) & 0xFFFFFFFF, 44);
do {
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 256) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t20;
do {
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t21;
$t22 = ((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l7, $l8, $t23);
break 2;
} while (false);
$l9 = 0;
__fill($__bloodpdfEngineM, ($l4 + 360) & 0xFFFFFFFF, 0, 40);
F1985::run(($l4 + 360) & 0xFFFFFFFF, $l7);
if (($addr = $l4 + 384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t24;
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t25;
if (($addr = $l4 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t26;
do {
do {
do {
do {
do {
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t27;
$t28 = ($l13 === 0);
if ($t28) { break 1; }
$t29 = F1092::run($l12, $l2);
$t30 = (($t29 & 255) !== 1);
if ($t30) { break 2; }
F344::run($l12, $l13, $l11);
$l14 = 0.5;
$l15 = 1;
$l9 = 0;
break 3;
} while (false);
F344::run($l12, 0, $l11);
$l14 = 0.5;
$l15 = 1;
break 2;
} while (false);
$l16 = 0;
__storeI64($l4 + 224, 0);
__storeI64($l4 + 216, 0);
__storeI64($l4 + 208, 0);
$l15 = ($l4 + 385) & 0xFFFFFFFF;
$l10 = 0;
$l17 = 3;
$l1 = $l12;
$l18 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l18;
$l19 = $l10;
do {
do {
do {
$l20 = (int)(($l13 === $l16));
$t31 = ($l20 === 0);
if ($t31) { break 1; }
$l21 = 1;
break 2;
} while (false);
F670::run(($l4 + 32) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t32;
__storeI64($l4 + 200, $l5);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t33;
__storeI64($l4 + 192, $l21);
if (($addr = $l4 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 188, $t34);
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t35;
__storeI32($l4 + 184, $l10);
$l18 = (int)(($l5 < -6917529027641081856));
$t36 = ((($l18) ? (((($l5 >> 56) & 255)) & 31) : $l21) !== 2);
if ($t36) { break 2; }
$t37 = __loadI3216U((($l18) ? (($l4 + 184) & 0xFFFFFFFF) : $l10));
$t38 = ($t37 !== 29793);
if ($t38) { break 2; }
$l21 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$t39 = ($l5 < 1);
if ($t39) { break 1; }
F64::run(($l4 + 184) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t40;
$t41 = ((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t41) { break 4; }
$t42 = ($l5 & 0xFFFFFFFF);
if ($t42 === 0) { break 5; } elseif ($t42 === 1) { break 3; } else { break 5; }
} while (false);
$t43 = F63::run(1227840, ($l4 + 184) & 0xFFFFFFFF);
$l20 = $t43;
do {
$t44 = ($l5 < 1);
if ($t44) { break 1; }
F64::run(($l4 + 184) & 0xFFFFFFFF);
} while (false);
$l10 = 1;
$l18 = 1;
do {
do {
do {
do {
do {
do {
do {
do {
$t45 = $l20;
if ($t45 === 0) { break 8; } elseif ($t45 === 1) { break 2; } elseif ($t45 === 2) { break 3; } elseif ($t45 === 3) { break 4; } elseif ($t45 === 4) { break 5; } elseif ($t45 === 5) { break 6; } else { break 1; }
} while (false);
F891::run(($l4 + 360) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l4 + 360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$t47 = ($t46 !== 1);
if ($t47) { break 6; }
if (($addr = $l4 + 384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t48;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 176, $t49);
if (($addr = $l15 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 179, $t50);
$t51 = (((($l10 + 4294967295) & 0xFFFFFFFF) & 255) >= 2);
if ($t51) { break 6; }
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t52;
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t53;
$t54 = F74::run(($l4 + 208) & 0xFFFFFFFF, 24, 1984780607);
$l18 = $t54;
__storeF64($l18 + 8, $l22);
__storeF64($l18, $l23);
__storeI328($l18 + 16, $l10);
if (($addr = $l4 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l18 + 17, $t55);
if (($addr = $l4 + 179) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l18 + 20, $t56);
break 6;
} while (false);
$l18 = 0;
$l10 = 1;
break 6;
} while (false);
$l17 = 0;
break 4;
} while (false);
$l17 = 1;
break 3;
} while (false);
$l17 = 2;
break 2;
} while (false);
$l17 = 3;
} while (false);
$l10 = $l19;
$l18 = $l9;
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t57;
if (($addr = $l1 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t58;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t59;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t60;
do {
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 === 0);
if ($t62) { break 1; }
F85::run($l1);
} while (false);
$l15 = 1;
$l9 = ($l19 & 1) ? $l9 : 1;
$l24 = 0;
$l17 = 4;
do {
$t63 = (($l10 & 255) !== 1);
if ($t63) { break 1; }
$l15 = 0;
$l25 = $l14;
break 6;
} while (false);
$l24 = 1;
$l14 = __fdiv($l22, (100.0));
$l25 = $l14;
break 5;
} while (false);
if (($addr = $l4 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t64;
$t65 = __loadI328U((($l1 + 40) & 0xFFFFFFFF));
$l10 = $t65;
$t66 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l26 = $t66;
$t67 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l14 = $t67;
if (($addr = $l1 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t68;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t69;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t70;
do {
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t72 = ($t71 === 0);
if ($t72) { break 1; }
F85::run($l1);
} while (false);
$l15 = 1;
$l24 = (int)((($l18 & 255) !== 1));
$l25 = ($l24) ? (__fdiv($l22, (100.0))) : $l23;
$l9 = ($l19 & 1) ? $l9 : 0;
$l17 = 4;
$t73 = (($l10 & 255) !== 1);
if ($t73) { break 2; }
$l15 = 0;
break 4;
} while (false);
$l14 = 0.5;
$l15 = 1;
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t75 = ($t74 === 0);
if ($t75) { break 2; }
$t76 = __loadI6432U($l4 + 208);
F85::run($t76);
break 2;
} while (false);
$l14 = __fdiv($l26, (100.0));
break 2;
} while (false);
$l24 = 1;
$l25 = 0.5;
} while (false);
do {
do {
do {
do {
$t77 = $l20;
if ($t77) { break 1; }
__storeI64($l4 + 156, 0);
__storeI32($l4 + 152, 1097352);
__storeI64($l4 + 164, 0);
__storeI32($l4 + 172, 0);
$l5 = (\is_int($v64 = $l13 - $l21) ? $v64 : __sub64($l13, $l21));
$l16 = ((($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l1 = ($l12 + (__mul32((($l21 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t78 = ($l16 !== 0);
if ($t78) { break 1; }
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t79;
break 4;
} while (false);
F670::run(($l4 + 8) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t80;
__storeI64($l4 + 120, $l5);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t81;
__storeI64($l4 + 112, $l21);
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 108, $t82);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t83;
__storeI32($l4 + 104, $l18);
$l10 = 0;
do {
$l20 = (int)(($l5 < -6917529027641081856));
$t84 = ((($l20) ? (((($l5 >> 56) & 255)) & 31) : $l21) !== 2);
if ($t84) { break 1; }
$t85 = __loadI3216U((($l20) ? (($l4 + 104) & 0xFFFFFFFF) : $l18));
$l10 = (int)(($t85 === 28265));
} while (false);
do {
$t86 = ($l5 < 1);
if ($t86) { break 1; }
F64::run(($l4 + 104) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t87;
$t88 = $l10;
if ($t88) { break 3; }
do {
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t89;
$t90 = (((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l5) === 0);
if ($t90) { break 1; }
F186::run(($l4 + 152) & 0xFFFFFFFF, 1093912, 1, 1984780607);
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t92 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l5 = $t92;
$l10 = (int)(($l5 < -6917529027641081856));
$t93 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
F92::run(($l4 + 152) & 0xFFFFFFFF, ($l10) ? $l1 : $t91, ($l10) ? (((($l5 >> 56) & 255)) & 31) : $t93, 1984780607);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l12, $l13, $l11);
$l22 = 0.5;
break 2;
} while (false);
F344::run($l12, $l13, $l11);
do {
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t94;
$t95 = (((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $l5) === 0);
if ($t95) { break 1; }
F1989::run(($l4 + 360) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF, $l3);
do {
$t96 = ($l16 < 1);
if ($t96) { break 1; }
F64::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t97;
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t98;
if (($addr = $l4 + 368) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t99;
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t100;
$l10 = 1;
break 6;
} while (false);
$l22 = 0.5;
$l10 = 1;
$t101 = ($l16 < 1);
if ($t101) { break 2; }
F64::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
$l10 = 1;
} while (false);
$l18 = 1;
$l20 = 1;
break 2;
} while (false);
$l17 = 3;
$l24 = 1;
$l25 = 0.5;
$l18 = 1;
$l20 = 1;
$l22 = 0.5;
} while (false);
$l23 = 0.5;
} while (false);
$l1 = 0;
F1986::run(($l4 + 128) & 0xFFFFFFFF, $l7, $l8, $l10 & 255, $l2, $l3, 0, 1);
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l7, $l8, $t102);
do {
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t104 = ((1 ^ \PHP_INT_MIN) < ($t103 ^ \PHP_INT_MIN));
if ($t104) { break 1; }
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t106 = ($t105 === 0);
if ($t106) { break 2; }
$t107 = __loadI6432U($l4 + 128);
F85::run($t107);
break 2;
} while (false);
__storeI328($l0 + 152, 1);
__storeI328($l0 + 151, $l6);
__storeI328($l0 + 150, $l17);
__storeI328($l0 + 149, $l9);
__storeI328($l0 + 148, $l15);
__storeI328($l0 + 147, $l24);
__storeI64($l0 + 136, 0);
__storeF64($l0 + 128, $l22);
__storeF64($l0 + 120, $l23);
__storeF64($l0 + 112, $l14);
__storeF64($l0 + 104, $l25);
__storeF64($l0 + 96, $l22);
__storeF64($l0 + 88, $l23);
__storeI328($l0 + 8, 0);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t108);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 72, $t109);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 80, $t110);
__storeI328($l0 + 146, $l18 & 1);
__storeI328($l0 + 145, $l20 & 1);
__storeI328($l0 + 144, $l15 & $l24);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 400) & 0xFFFFFFFF;
}
}
