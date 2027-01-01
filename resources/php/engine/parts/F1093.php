<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1093 {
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
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 264, 0);
__storeI64($l5 + 256, 0);
__storeI64($l5 + 248, 0);
F65::run(($l5 + 48) & 0xFFFFFFFF, $l1);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
__storeI64($l5 + 240, $l6);
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 232, $t1);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 224, $t2);
F670::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
__storeI64($l5 + 88, $l7);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t4;
__storeI64($l5 + 80, $l8);
if (($addr = $l5 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 76, $t5);
if (($addr = $l5 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
__storeI32($l5 + 72, $l9);
$l1 = 0;
do {
$l10 = (int)(($l7 < -6917529027641081856));
$t7 = ((($l10) ? (((($l7 >> 56) & 255)) & 31) : $l8) !== 4);
if ($t7) { break 1; }
$t8 = __loadI32((($l10) ? (($l5 + 72) & 0xFFFFFFFF) : $l9));
$l1 = (int)(($t8 === 1701736302));
} while (false);
do {
$t9 = ($l7 < 1);
if ($t9) { break 1; }
F64::run(($l5 + 72) & 0xFFFFFFFF);
if (($addr = $l5 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t10;
} while (false);
do {
do {
do {
$t11 = $l1;
if ($t11) { break 1; }
if (($addr = $l5 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = (((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t12) !== 0);
if ($t13) { break 2; }
} while (false);
do {
$t14 = ($l6 < 1);
if ($t14) { break 1; }
F64::run(($l5 + 224) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F688::run(($l5 + 200) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF, 44);
do {
if (($addr = $l5 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F64::run(($l5 + 224) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
if (($addr = $l5 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t17;
if (($addr = $l5 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t18;
if (($addr = $l5 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t19;
$l15 = $l4 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t20 = ($l11 === $l13);
if ($t20) { break 1; }
F704::run(($l5 + 176) & 0xFFFFFFFF, ($l14 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l6 = 0;
__storeI64($l5 + 168, 0);
__storeI64($l5 + 160, 0);
__storeI64($l5 + 152, 0);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l16 = 0;
if (($addr = $l5 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t21;
if (($addr = $l5 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t22;
if (($addr = $l5 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t23;
$l20 = 0;
$l21 = $l2;
break 2;
} while (false);
F344::run($l14, $l13, $l12);
if (($addr = $l5 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t24);
if (($addr = $l5 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t25);
if (($addr = $l5 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t26);
break 3;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l19 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t27 = ($l18 === $l6);
if ($t27) { break 1; }
F670::run($l5, $l1);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t28;
__storeI64($l5 + 144, $l7);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t29;
__storeI64($l5 + 136, $l8);
if (($addr = $l5 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 132, $t30);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t31;
__storeI32($l5 + 128, $l10);
$l9 = 0;
do {
$l22 = (int)(($l7 < -6917529027641081856));
$t32 = ((($l22) ? (((($l7 >> 56) & 255)) & 31) : $l8) !== 5);
if ($t32) { break 1; }
$t33 = F21::run(($l22) ? (($l5 + 128) & 0xFFFFFFFF) : $l10, 1051855, 5);
$l9 = (int)(($t33 === 0));
} while (false);
do {
$t34 = ($l7 < 1);
if ($t34) { break 1; }
F64::run(($l5 + 128) & 0xFFFFFFFF);
} while (false);
$t35 = ($l9 === 0);
if ($t35) { break 2; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l20 = 1;
continue 6;
} while (false);
F344::run($l19, $l18, $l17);
if (($addr = $l5 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t36;
$t37 = ($l15 === 0);
if ($t37) { break 3; }
$t38 = ((($l20 | ((int)(((3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))))) & 1) === 0);
if ($t38) { break 3; }
do {
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 === 0);
if ($t40) { break 1; }
$t41 = __loadI6432U($l5 + 152);
F85::run($t41);
} while (false);
F344::run($l14, $l13, $l12);
do {
if (($addr = $l5 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 === 0);
if ($t43) { break 1; }
$t44 = __loadI6432U($l5 + 248);
F85::run($t44);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 7;
} while (false);
F891::run(($l5 + 96) & 0xFFFFFFFF, $l1, $l3);
do {
do {
do {
if (($addr = $l5 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$t46 = ($t45 !== 1);
if ($t46) { break 1; }
do {
if (($addr = $l5 + 120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$t48 = ($t47 !== 1);
if ($t48) { break 1; }
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t49;
$t50 = F74::run(($l5 + 152) & 0xFFFFFFFF, 8, 2422920717);
__storeF64($t50, $l23);
break 3;
} while (false);
$t51 = ($l15 === 0);
if ($t51) { break 2; }
F344::run($l19, $l18, $l17);
do {
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 === 0);
if ($t53) { break 1; }
$t54 = __loadI6432U($l5 + 152);
F85::run($t54);
} while (false);
F344::run($l14, $l13, $l12);
do {
if (($addr = $l5 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t56 = ($t55 === 0);
if ($t56) { break 1; }
$t57 = __loadI6432U($l5 + 248);
F85::run($t57);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 9;
} while (false);
$t58 = F1092::run($l1, $l2);
$l7 = $t58;
$t59 = (($l7 & 255) === 1);
if ($t59) { break 5; }
$t60 = $l15;
if ($t60) { break 2; }
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F344::run($l19, $l18, $l17);
do {
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 === 0);
if ($t62) { break 1; }
$t63 = __loadI6432U($l5 + 152);
F85::run($t63);
} while (false);
F344::run($l14, $l13, $l12);
do {
if (($addr = $l5 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = ($t64 === 0);
if ($t65) { break 1; }
$t66 = __loadI6432U($l5 + 248);
F85::run($t66);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 5;
} while (false);
do {
do {
do {
$t67 = (($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t67) { break 1; }
$l23 = 0.0;
if (($addr = $l5 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t68;
$t69 = ($l7 !== 2);
if ($t69) { break 2; }
$l24 = 0.0;
break 3;
} while (false);
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = ($t70 === 0);
if ($t71) { continue 5; }
$t72 = __loadI6432U($l5 + 152);
F85::run($t72);
continue 5;
} while (false);
$t73 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l24 = $t73;
$t74 = (($l7 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t74) { break 1; }
$t75 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l23 = $t75;
} while (false);
$t76 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l25 = $t76;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t77;
do {
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 === 0);
if ($t79) { break 1; }
F85::run($l1);
} while (false);
$t80 = F74::run(($l5 + 248) & 0xFFFFFFFF, 40, 2422920717);
$l1 = $t80;
__storeI328($l1 + 36, $l20 & 1);
__storeI32($l1 + 32, $l21);
__storeF64($l1 + 24, $l23);
__storeF64($l1 + 16, $l24);
__storeF64($l1 + 8, $l25);
__storeF64($l1, $l26);
continue 3;
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l1 = $l16 & 1;
$l21 = (((($l7 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
$l16 = $l4;
$t81 = ($l1 === 0);
if ($t81) { continue 1; }
break;
}
break;
}
F344::run($l19, $l18, $l17);
do {
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t83 = ($t82 === 0);
if ($t83) { break 1; }
$t84 = __loadI6432U($l5 + 152);
F85::run($t84);
} while (false);
F344::run($l14, $l13, $l12);
do {
if (($addr = $l5 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t86 = ($t85 === 0);
if ($t86) { break 1; }
$t87 = __loadI6432U($l5 + 248);
F85::run($t87);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 272) & 0xFFFFFFFF;
}
}
