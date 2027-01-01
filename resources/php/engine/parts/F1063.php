<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1063 {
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
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F704::run(($l4 + 120) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l4 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
do {
do {
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$t3 = ((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
do {
do {
$t4 = ($l7 & 0xFFFFFFFF);
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } else { break 1; }
} while (false);
F344::run($l6, 0, $l5);
__storeI328($l0 + 40, 2);
__storeF64($l0 + 32, $l3);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 16, 2);
__storeF64($l0 + 8, $l3);
__storeI64($l0, 0);
break 3;
} while (false);
F670::run(($l4 + 96) & 0xFFFFFFFF, $l6);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
__storeI64($l4 + 424, $l8);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
__storeI64($l4 + 416, $l9);
if (($addr = $l4 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 412, $t7);
if (($addr = $l4 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
__storeI32($l4 + 408, $l10);
$l1 = 0;
do {
$l9 = __add64(((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9), -3);
$t9 = ((3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
do {
do {
$t10 = ($l9 & 0xFFFFFFFF);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 3; } elseif ($t10 === 2) { break 3; } elseif ($t10 === 3) { break 2; } else { break 1; }
} while (false);
$t11 = F21::run((($l8 < -6917529027641081856)) ? (($l4 + 408) & 0xFFFFFFFF) : $l10, 1054172, 3);
$t12 = $t11;
if ($t12) { break 2; }
$l1 = ($l0 + 24) & 0xFFFFFFFF;
do {
$t13 = ($l8 < 1);
if ($t13) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
F344::run($l6, 1, $l5);
__storeI328($l0 + 40, 2);
__storeI64($l0 + 8, 4632233691727265792);
__storeI64($l0, 0);
__storeI328($l0 + 16, 2);
__storeI64($l1, 0);
__storeI64($l1 + 8, 0);
break 4;
} while (false);
$t14 = F21::run((($l8 < -6917529027641081856)) ? (($l4 + 408) & 0xFFFFFFFF) : $l10, 1055137, 6);
$l1 = (int)(($t14 === 0));
} while (false);
do {
$t15 = ($l8 < 1);
if ($t15) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
do {
$t16 = ($l1 === 0);
if ($t16) { break 1; }
F344::run($l6, 1, $l5);
__storeI328($l0 + 40, 2);
__storeI64($l0 + 8, 4632233691727265792);
__storeI64($l0, 0);
__storeI328($l0 + 16, 2);
__storeI64($l0 + 32, 4636737291354636288);
__storeI64($l0 + 24, 0);
break 3;
} while (false);
F2355::run(($l4 + 352) & 0xFFFFFFFF, $l6, 1, $l2);
F344::run($l6, 1, $l5);
do {
if (($addr = $l4 + 352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = ($t17 !== 1);
if ($t18) { break 1; }
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t19;
__storeI64($l4 + 400, $l8);
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t20;
__storeI64($l4 + 392, $l9);
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t21;
__storeI64($l4 + 384, $l11);
__storeI64($l0 + 32, 4632233691727265792);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 40, 2);
__storeI64($l0, $l11);
__storeI64($l0 + 8, $l9);
__storeI64($l0 + 16, $l8);
break 3;
} while (false);
__storeI328($l0 + 40, 2);
__storeF64($l0 + 32, $l3);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 16, 2);
__storeF64($l0 + 8, $l3);
__storeI64($l0, 0);
break 2;
} while (false);
do {
$t22 = (($l7 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
$l12 = ($l4 + 377) & 0xFFFFFFFF;
$l13 = (($l4 + 328) & 0xFFFFFFFF) | 1;
$l14 = (($l4 + 328) & 0xFFFFFFFF) | 2;
$l15 = 0;
$l8 = 0;
$l16 = 0.0;
$l17 = $l3;
$l18 = 2;
$l19 = 0.0;
$l20 = $l3;
$l21 = 2;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t23 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t23) { break 1; }
F670::run(($l4 + 24) & 0xFFFFFFFF, ($l6 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t24;
__storeI64($l4 + 344, $l9);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t25;
__storeI64($l4 + 336, $l23);
if (($addr = $l4 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 332, $t26);
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t27;
__storeI32($l4 + 328, $l1);
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t28 = (($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t28) { break 2; }
$l24 = 0;
$l10 = 0;
$l25 = 1097352;
$l26 = 0;
break 3;
} while (false);
F344::run($l6, $l7, $l5);
__storeI328($l0 + 16, $l21);
__storeF64($l0 + 8, $l20);
__storeF64($l0, $l19);
__storeI328($l0 + 40, $l18);
__storeF64($l0 + 32, $l17);
__storeF64($l0 + 24, $l16);
if (($addr = $l4 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 17, $t29);
if (($addr = $l4 + 443) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 20, $t30);
if (($addr = $l4 + 432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 41, $t31);
if (($addr = $l4 + 435) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 44, $t32);
break 5;
} while (false);
F670::run($l4, ($l6 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t33;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t34;
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t35;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t36;
} while (false);
__storeI64($l4 + 320, $l26);
__storeI64($l4 + 312, $l24);
__storeI32($l4 + 308, $l10);
__storeI32($l4 + 304, $l25);
$l10 = (int)(($l9 < -6917529027641081856));
$l23 = __add64((($l10) ? (((($l9 >> 56) & 255)) & 31) : $l23), -3);
$l27 = ($l23 & 0xFFFFFFFF);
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
do {
do {
$l28 = (int)(((3 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)));
$t37 = $l28;
if ($t37) { break 1; }
do {
do {
do {
do {
do {
do {
$t38 = $l27;
if ($t38 === 0) { break 1; } elseif ($t38 === 1) { break 6; } elseif ($t38 === 2) { break 2; } elseif ($t38 === 3) { break 3; } else { break 1; }
} while (false);
$t39 = F21::run(($l10) ? (($l4 + 328) & 0xFFFFFFFF) : $l1, 1054172, 3);
$t40 = ($t39 === 0);
if ($t40) { break 3; }
break 6;
} while (false);
$t41 = F21::run(($l10) ? (($l4 + 328) & 0xFFFFFFFF) : $l1, 1051657, 5);
$t42 = $t41;
if ($t42) { break 5; }
break 11;
} while (false);
$l29 = ($l10) ? (($l4 + 328) & 0xFFFFFFFF) : $l1;
$t43 = F21::run($l29, 1055137, 6);
$t44 = $t43;
if ($t44) { break 2; }
} while (false);
$l30 = 0;
$t45 = ($l26 < 1);
if ($t45) { break 10; }
F64::run(($l4 + 304) & 0xFFFFFFFF);
break 10;
} while (false);
$t46 = F21::run($l29, 1053570, 6);
$t47 = $t46;
if ($t47) { break 2; }
$t48 = $l22 & 1;
if ($t48) { break 3; }
$l30 = $l15;
$l31 = (int)(($l26 < -6917529027641081856));
$l24 = __add64((($l31) ? (((($l26 >> 56) & 255)) & 31) : $l24), -3);
$t49 = ((3 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t49) { break 6; }
$l30 = $l15;
$t50 = ($l24 & 0xFFFFFFFF);
if ($t50 === 0) { break 4; } elseif ($t50 === 1) { break 6; } elseif ($t50 === 2) { break 6; } elseif ($t50 === 3) { break 5; } else { break 4; }
} while (false);
$t51 = __loadI32((($l10) ? (($l4 + 328) & 0xFFFFFFFF) : $l1));
$t52 = ($t51 === 1952867692);
if ($t52) { break 7; }
} while (false);
do {
$t53 = ($l26 < 1);
if ($t53) { break 1; }
F64::run(($l4 + 304) & 0xFFFFFFFF);
} while (false);
$l30 = $l22 ^ 1;
break 7;
} while (false);
$l30 = 0;
$t54 = ($l26 >= 1);
if ($t54) { break 4; }
break 7;
} while (false);
$l30 = $l15;
$t55 = F21::run(($l31) ? (($l4 + 304) & 0xFFFFFFFF) : $l25, 1054172, 3);
$t56 = $t55;
if ($t56) { break 2; }
$l30 = 1;
$t57 = ($l26 < 1);
if ($t57) { break 6; }
break 3;
} while (false);
$t58 = F21::run(($l31) ? (($l4 + 304) & 0xFFFFFFFF) : $l25, 1055137, 6);
$l30 = ((int)(($t58 === 0))) | $l15;
} while (false);
$t59 = ($l26 < 1);
if ($t59) { break 4; }
} while (false);
F64::run(($l4 + 304) & 0xFFFFFFFF);
break 3;
} while (false);
$l30 = 1;
$t60 = ($l26 < 1);
if ($t60) { break 1; }
F64::run(($l4 + 304) & 0xFFFFFFFF);
} while (false);
$l29 = ($l10) ? (($l4 + 328) & 0xFFFFFFFF) : $l1;
do {
$t61 = ($l28 === 0);
if ($t61) { break 1; }
$l32 = 0;
$l33 = 0.0;
$l31 = 1;
break 4;
} while (false);
do {
do {
do {
$t62 = $l27;
if ($t62 === 0) { break 3; } elseif ($t62 === 1) { break 2; } elseif ($t62 === 2) { break 1; } elseif ($t62 === 3) { break 4; } else { break 3; }
} while (false);
$l31 = 1;
$t63 = F21::run($l29, 1051657, 5);
$l32 = (int)(($t63 === 0));
$l33 = 0.0;
$t64 = __loadI6432U((($l10) ? $l13 : (($l1 + 1) & 0xFFFFFFFF)));
$t65 = __loadI6432U($l29);
$l26 = $t65;
$t66 = ((($t64 << (32 & 63)) | $l26) === 8388068008398383474);
if ($t66) { break 4; }
$l34 = 0.0;
break 10;
} while (false);
$l32 = 0;
if (($addr = $l29) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t68 = ($t67 === 1952867692);
if ($t68) { break 3; }
$l33 = 0.0;
$l31 = 1;
$l34 = 0.0;
break 15;
} while (false);
$l31 = 1;
$l33 = 0.0;
$l32 = 0;
$t69 = __loadI648U((($l10) ? $l13 : (($l1 + 1) & 0xFFFFFFFF)));
$t70 = __loadI648U((($l10) ? $l14 : (($l1 + 2) & 0xFFFFFFFF)));
$t71 = __loadI648U($l29);
$l26 = $t71;
$t72 = (((($t69 << (8 & 63)) | ($t70 << (16 & 63))) | $l26) === 7368564);
if ($t72) { break 2; }
$l34 = 0.0;
break 10;
} while (false);
$t73 = F21::run($l29, 1055137, 6);
$l32 = (int)(($t73 === 0));
$t74 = __loadI6432U((($l10) ? $l14 : (($l1 + 2) & 0xFFFFFFFF)));
$t75 = __loadI6432U($l29);
$l26 = $t75;
$t76 = ((($t74 << (32 & 63)) | $l26) === 7885649516067843938);
if ($t76) { break 1; }
$l33 = 0.0;
$l31 = 1;
$l34 = 0.0;
break 4;
} while (false);
$l33 = 0.0;
$l31 = 1;
$t77 = !(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t77) { break 1; }
F891::run(($l4 + 352) & 0xFFFFFFFF, ($l6 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l2);
if (($addr = $l4 + 352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
$t79 = ($t78 !== 1);
if ($t79) { break 1; }
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 296, $t80);
if (($addr = $l12 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 299, $t81);
$l11 = (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2));
if (($addr = $l4 + 376) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t82 = \ord($__bloodpdfEngineM[$addr]);
$l31 = $t82;
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t83;
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t84;
break 2;
} while (false);
$l34 = 0.0;
} while (false);
$l25 = 0;
$t85 = $l28;
if ($t85) { break 11; }
do {
$t86 = $l27;
if ($t86 === 0) { break 6; } elseif ($t86 === 1) { break 3; } elseif ($t86 === 2) { break 4; } elseif ($t86 === 3) { break 1; } else { break 6; }
} while (false);
$t87 = __loadI6432U($l29);
$l26 = $t87;
} while (false);
$t88 = __loadI6432U((($l10) ? $l14 : (($l1 + 2) & 0xFFFFFFFF)));
$t89 = ((($t88 << (32 & 63)) | $l26) !== 8243122710720177507);
if ($t89) { break 7; }
do {
$t90 = ($l9 < 1);
if ($t90) { break 1; }
F64::run(($l4 + 328) & 0xFFFFFFFF);
} while (false);
$t91 = $l30 & 1;
if ($t91) { break 8; }
$l18 = 2;
$l17 = 50.0;
break 15;
} while (false);
if (($addr = $l29) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t93 = ($t92 !== 1952867692);
if ($t93) { break 9; }
$t94 = ($l9 < 1);
if ($t94) { break 10; }
F64::run(($l4 + 328) & 0xFFFFFFFF);
break 10;
} while (false);
$t95 = __loadI6432U($l29);
$l26 = $t95;
} while (false);
$t96 = __loadI6432U((($l10) ? $l13 : (($l1 + 1) & 0xFFFFFFFF)));
$t97 = ((($t96 << (32 & 63)) | $l26) === 8388068008398383474);
if ($t97) { break 3; }
break 6;
} while (false);
$t98 = __loadI648U($l29);
$l26 = $t98;
} while (false);
$t99 = __loadI648U((($l10) ? $l13 : (($l1 + 1) & 0xFFFFFFFF)));
$t100 = __loadI648U((($l10) ? $l14 : (($l1 + 2) & 0xFFFFFFFF)));
$t101 = (((($t99 << (8 & 63)) | $l26) | ($t100 << (16 & 63))) !== 7368564);
if ($t101) { break 4; }
$t102 = ($l9 < 1);
if ($t102) { break 6; }
F64::run(($l4 + 328) & 0xFFFFFFFF);
break 6;
} while (false);
$t103 = ($l9 < 1);
if ($t103) { break 5; }
F64::run(($l4 + 328) & 0xFFFFFFFF);
break 5;
} while (false);
$t104 = F21::run($l29, 1055137, 6);
$l25 = (int)(($t104 === 0));
break 3;
} while (false);
$l1 = ($l4 + 440) & 0xFFFFFFFF;
$l8 = $l11;
$l19 = 0.0;
$l20 = 50.0;
break 5;
} while (false);
$l25 = 0;
} while (false);
do {
$t105 = ($l9 < 1);
if ($t105) { break 1; }
F64::run(($l4 + 328) & 0xFFFFFFFF);
} while (false);
$t106 = ($l25 === 0);
if ($t106) { break 2; }
} while (false);
do {
$t107 = ($l32 === 0);
if ($t107) { break 1; }
$l33 = (100.0) - $l33;
$l34 = -$l34;
do {
$t108 = $l30 & 1;
if ($t108) { break 1; }
$l18 = 3;
$l17 = $l33;
$l16 = $l34;
break 7;
} while (false);
$l1 = ($l4 + 440) & 0xFFFFFFFF;
$l8 = $l11;
$l19 = $l34;
$l20 = $l33;
$l21 = 3;
$l22 = 1;
break 7;
} while (false);
if (($addr = $l4 + 299) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 291, $t109);
if (($addr = $l4 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 288, $t110);
do {
$t111 = $l30 & 1;
if ($t111) { break 1; }
$l18 = $l31;
$l17 = $l33;
$l16 = $l34;
break 6;
} while (false);
$l1 = ($l4 + 440) & 0xFFFFFFFF;
$l8 = $l11;
$l19 = $l34;
$l20 = $l33;
$l21 = $l31;
$l22 = 1;
break 6;
} while (false);
F891::run(($l4 + 352) & 0xFFFFFFFF, ((($l6 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF, $l2);
if (($addr = $l4 + 352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t112 = \ord($__bloodpdfEngineM[$addr]);
$t113 = $t112;
if ($t113) { break 2; }
do {
$t114 = $l30 & 1;
if ($t114) { break 1; }
$l18 = 2;
$l17 = $l3;
break 4;
} while (false);
$l1 = ($l4 + 440) & 0xFFFFFFFF;
$l8 = $l11;
$l19 = 0.0;
$l20 = $l3;
} while (false);
$l21 = 2;
$l22 = 1;
break 4;
} while (false);
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 288, $t115);
if (($addr = $l12 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 291, $t116);
if (($addr = $l4 + 376) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t117 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t117;
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t118;
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t119;
do {
$t120 = $l30 & 1;
if ($t120) { break 1; }
$l18 = $l10;
$l17 = $l33;
$l16 = $l34;
break 3;
} while (false);
$l1 = ($l4 + 440) & 0xFFFFFFFF;
$l8 = $l11;
$l19 = $l34;
$l20 = $l33;
$l21 = $l10;
$l22 = 1;
break 3;
} while (false);
$l16 = 0.0;
} while (false);
$l8 = $l11;
$l15 = 1;
$l1 = ($l4 + 432) & 0xFFFFFFFF;
} while (false);
if (($addr = $l4 + 291) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 3, $t121);
if (($addr = $l4 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1, $t122);
continue 1;
}
} while (false);
F670::run(($l4 + 72) & 0xFFFFFFFF, $l6);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t123;
__storeI64($l4 + 232, $l8);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 224, $t124);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 216, $t125);
$t126 = F383::run(1233384, ($l4 + 216) & 0xFFFFFFFF);
$l1 = $t126;
do {
$t127 = ($l8 < 1);
if ($t127) { break 1; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t128 = (($l1 & 1) === 0);
if ($t128) { break 1; }
$l1 = ($l6 + 24) & 0xFFFFFFFF;
F670::run(($l4 + 48) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t129;
__storeI64($l4 + 208, $l8);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 200, $t130);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 192, $t131);
$t132 = F383::run(1233360, ($l4 + 192) & 0xFFFFFFFF);
$l10 = $t132;
do {
do {
$t133 = ($l8 < 1);
if ($t133) { break 1; }
F64::run(($l4 + 192) & 0xFFFFFFFF);
$t134 = $l10 & 1;
if ($t134) { break 2; }
break 3;
} while (false);
$t135 = (($l10 & 1) === 0);
if ($t135) { break 2; }
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t136;
__storeI64($l4 + 280, $l8);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 272, $t137);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 264, $t138);
$l1 = 1;
$t139 = ($l8 > 0);
if ($t139) { break 2; }
$t140 = ($l8 !== -5764607523034234880);
if ($t140) { break 3; }
break 2;
} while (false);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t141;
__storeI64($l4 + 280, $l8);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 272, $t142);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 264, $t143);
$l1 = 0;
$t144 = ($l8 > 0);
if ($t144) { break 1; }
$t145 = ($l8 !== -5764607523034234880);
if ($t145) { break 2; }
} while (false);
F73::run(($l4 + 264) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 184, $t146);
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 176, $t147);
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 168, $t148);
F2355::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF, 1, $l2);
do {
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t150 = ($t149 < 1);
if ($t150) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
do {
do {
if (($addr = $l4 + 352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t151 = \ord($__bloodpdfEngineM[$addr]);
$t152 = ($t151 === 1);
if ($t152) { break 1; }
$l10 = 2;
$l33 = 0.0;
$l34 = $l3;
break 2;
} while (false);
if (($addr = $l4 + 377) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 440, $t153);
if (($addr = $l4 + 380) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 443, $t154);
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t155;
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t156;
if (($addr = $l4 + 376) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t157 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t157;
} while (false);
do {
do {
do {
$t158 = $l1;
if ($t158) { break 1; }
$t159 = __loadI64((($l6 + 40) & 0xFFFFFFFF));
$l8 = $t159;
__storeI64($l4 + 256, $l8);
$t160 = __loadI64((($l6 + 32) & 0xFFFFFFFF));
__storeI64($l4 + 248, $t160);
$t161 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
__storeI64($l4 + 240, $t161);
$t162 = ($l8 > 0);
if ($t162) { break 2; }
$t163 = ($l8 === -5764607523034234880);
if ($t163) { break 2; }
break 3;
} while (false);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t164;
__storeI64($l4 + 256, $l8);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 248, $t165);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 240, $t166);
$t167 = ($l8 > 0);
if ($t167) { break 1; }
$t168 = ($l8 !== -5764607523034234880);
if ($t168) { break 2; }
} while (false);
F73::run(($l4 + 240) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 160, $t169);
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 152, $t170);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 144, $t171);
F2355::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF, 0, $l2);
do {
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = ($t172 < 1);
if ($t173) { break 1; }
F64::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
F344::run($l6, $l7, $l5);
do {
do {
if (($addr = $l4 + 352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t174 = \ord($__bloodpdfEngineM[$addr]);
$t175 = ($t174 === 1);
if ($t175) { break 1; }
$l1 = 2;
$l17 = 0.0;
break 2;
} while (false);
if (($addr = $l4 + 377) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 432, $t176);
if (($addr = $l4 + 380) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 435, $t177);
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t178;
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t179;
if (($addr = $l4 + 376) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t180 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t180;
} while (false);
__storeI328($l0 + 16, $l10);
__storeF64($l0 + 8, $l34);
__storeF64($l0, $l33);
if (($addr = $l4 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 17, $t181);
if (($addr = $l4 + 443) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 20, $t182);
__storeI328($l0 + 40, $l1);
__storeF64($l0 + 32, $l3);
__storeF64($l0 + 24, $l17);
if (($addr = $l4 + 432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 41, $t183);
if (($addr = $l4 + 435) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 44, $t184);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 448) & 0xFFFFFFFF;
}
}
