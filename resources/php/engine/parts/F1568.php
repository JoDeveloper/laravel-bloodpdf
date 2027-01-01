<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1568 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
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
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l15 = ($__bloodpdfEngineG0 - 2224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
__storeI64($l15 + 1168, 0);
__storeI64($l15 + 1160, 0);
__storeI64($l15 + 1152, 0);
__storeI64($l15 + 1128, 0);
__storeI64($l15 + 1136, 0);
__storeI64($l15 + 1144, 0);
do {
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t0;
$t1 = ($l16 <= (1.0E-9));
if ($t1) { break 1; }
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t2;
$t3 = ($l17 <= (1.0E-9));
if ($t3) { break 1; }
do {
$t4 = ($l11 > 15);
if ($t4) { break 1; }
if (($addr = $l6 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = ((3 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
$l18 = ($l6 + 304) & 0xFFFFFFFF;
$l19 = 0;
F75::run(($l15 + 320) & 0xFFFFFFFF, 0, 0, 0, 4, 1205552715);
if (($addr = $l15 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t7;
if (($addr = $l15 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t8;
__storeI32($l21, $l1);
__storeI64($l15 + 2208, 1);
__storeI32($l15 + 2204, 0);
__storeI64($l15 + 2216, $l20);
__storeI32($l15 + 2200, $l21);
$l22 = ($l15 + 2176) & 0xFFFFFFFF;
$l23 = $l1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l19 === 8);
if ($t9) { break 2; }
F1918::run(($l15 + 2168) & 0xFFFFFFFF, $l0, $l23);
if (($addr = $l15 + 2168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
if (($addr = $l15 + 2192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t12;
$t13 = F1564::run($l0, $l6, 4, $l22);
$l20 = $t13;
do {
$t14 = ($l24 < 1);
if ($t14) { break 1; }
F64::run($l22);
} while (false);
$t15 = (($l20 & 255) !== 1);
if ($t15) { break 2; }
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
$l23 = (((($l20 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l20 = -1;
if (($addr = $l15 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t16;
if (($addr = $l15 + 2200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t17;
$l21 = $l25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$t18 = ($l24 === $l20);
if ($t18) { break 2; }
if (($addr = $l21) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t19;
$l21 = ($l21 + 4) & 0xFFFFFFFF;
$t20 = ($l26 !== $l23);
if ($t20) { continue 1; }
break 5;
}
} while (false);
$t21 = F74::run(($l15 + 2200) & 0xFFFFFFFF, 4, 1205552715);
__storeI32($t21, $l23);
continue 1;
}
} while (false);
if (($addr = $l15 + 2200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t22;
if (($addr = $l15 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t23;
} while (false);
__storeI328($l15 + 2128, 0);
$l22 = (($l24 === 0)) ? 1298688 : $l25;
$l20 = 0;
$l26 = 4294967295;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = ($l25 + (((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l24 === $l20);
if ($t24) { break 2; }
if (($addr = $l21) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t25;
do {
if (($addr = $l15 + 2128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = $t26;
if ($t27) { break 1; }
F1978::run(($l15 + 2128) & 0xFFFFFFFF, $l0, $l23);
} while (false);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l21 = ($l21 + 4) & 0xFFFFFFFF;
$t28 = ($l26 !== 4294967295);
if ($t28) { continue 1; }
break;
}
$l21 = 4294967295;
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t29;
$t30 = !(($l23 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t30) { break 1; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t32 = __loadI32((((($t31 + ((($l23 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l21 = $t32;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = 4294967295;
$t33 = ($l21 === 4294967295);
if ($t33) { continue 3; }
$t34 = !(($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t34) { break 4; }
do {
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = ($t35 + ((($l21 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t36 = __loadI328U((($l21 + 26) & 0xFFFFFFFF));
$t37 = ($t36 !== 1);
if ($t37) { break 1; }
$l26 = $l23;
continue 4;
} while (false);
$t38 = __loadI32((($l21 + 8) & 0xFFFFFFFF));
$l21 = $t38;
continue 1;
}
} while (false);
break;
}
do {
$t39 = ($l26 !== 4294967295);
if ($t39) { break 1; }
do {
if (($addr = $l15 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t40 === 0);
if ($t41) { break 1; }
F85::run($l25);
} while (false);
$l21 = 1;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 === 0);
if ($t43) { break 7; }
$t44 = __loadI6432U($l4);
F85::run($t44);
break 7;
} while (false);
if (($addr = $l6 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t45;
$l20 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
if (($addr = $l6 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t46;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$t47 = ($l20 === 0);
if ($t47) { break 2; }
if (($addr = $l21) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t48;
$l21 = ($l21 + 4) & 0xFFFFFFFF;
$t49 = ($l23 !== $l26);
if ($t49) { continue 1; }
break;
}
do {
if (($addr = $l15 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 === 0);
if ($t51) { break 1; }
F85::run($l25);
} while (false);
$l21 = 1;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 === 0);
if ($t53) { break 7; }
$t54 = __loadI6432U($l4);
F85::run($t54);
break 7;
} while (false);
F2220::run(($l15 + 296) & 0xFFFFFFFF, $l0, $l22, $l24, 1232272);
if (($addr = $l15 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1312, $t55);
if (($addr = $l15 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1304, $t56);
if (($addr = $l15 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1296, $t57);
F65::run(($l15 + 272) & 0xFFFFFFFF, ($l15 + 1296) & 0xFFFFFFFF);
if (($addr = $l15 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t58;
__storeI64($l15 + 1288, $l19);
if (($addr = $l15 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1280, $t59);
if (($addr = $l15 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1272, $t60);
do {
if (($addr = $l15 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F64::run(($l15 + 1296) & 0xFFFFFFFF);
} while (false);
F1744::run(($l15 + 248) & 0xFFFFFFFF, ($l15 + 1272) & 0xFFFFFFFF);
$l21 = 0;
__storeI32($l15 + 908, 0);
if (($addr = $l15 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t63;
__storeI64($l15 + 920, $l20);
if (($addr = $l15 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t64;
__storeI64($l15 + 912, $l28);
if (($addr = $l15 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t65;
__storeI32($l15 + 904, $l23);
do {
$t66 = ($l19 < 1);
if ($t66) { break 1; }
F64::run(($l15 + 1272) & 0xFFFFFFFF);
} while (false);
do {
$l29 = (int)(($l20 < -6917529027641081856));
$t67 = ((($l29) ? (((($l20 >> 56) & 255)) & 31) : $l28) !== 14);
if ($t67) { break 1; }
$t68 = F21::run(($l29) ? (($l15 + 904) & 0xFFFFFFFF) : $l23, 1057747, 14);
$l21 = (int)(($t68 === 0));
} while (false);
do {
$t69 = ($l20 < 1);
if ($t69) { break 1; }
F64::run(($l15 + 904) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t70;
if (($addr = $l5 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t71;
F2220::run(($l15 + 224) & 0xFFFFFFFF, $l0, $l22, $l24, 1243920);
if (($addr = $l15 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1264, $t72);
if (($addr = $l15 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1256, $t73);
if (($addr = $l15 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1248, $t74);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t76 = F2221::run(($l15 + 1248) & 0xFFFFFFFF, $l21, $l8, $t75, $l16, $l31, $l30);
$l32 = $t76;
do {
if (($addr = $l15 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t78 = ($t77 < 1);
if ($t78) { break 1; }
F64::run(($l15 + 1248) & 0xFFFFFFFF);
} while (false);
F2220::run(($l15 + 200) & 0xFFFFFFFF, $l0, $l22, $l24, 1243992);
if (($addr = $l15 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1240, $t79);
if (($addr = $l15 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1232, $t80);
if (($addr = $l15 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1224, $t81);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t83 = F2221::run(($l15 + 1224) & 0xFFFFFFFF, $l21, $l9, $t82, $l17, $l31, $l30);
$l33 = $t83;
do {
if (($addr = $l15 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = ($t84 < 1);
if ($t85) { break 1; }
F64::run(($l15 + 1224) & 0xFFFFFFFF);
} while (false);
F2220::run(($l15 + 176) & 0xFFFFFFFF, $l0, $l22, $l24, 1246992);
if (($addr = $l15 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1216, $t86);
if (($addr = $l15 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1208, $t87);
if (($addr = $l15 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1200, $t88);
$t89 = F2221::run(($l15 + 1200) & 0xFFFFFFFF, $l21, $l8, 0.0, $l16, $l31, $l30);
$l8 = $t89;
do {
if (($addr = $l15 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t91 = ($t90 < 1);
if ($t91) { break 1; }
F64::run(($l15 + 1200) & 0xFFFFFFFF);
} while (false);
F2220::run(($l15 + 152) & 0xFFFFFFFF, $l0, $l22, $l24, 1240312);
if (($addr = $l15 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1192, $t92);
if (($addr = $l15 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1184, $t93);
if (($addr = $l15 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1176, $t94);
$t95 = F2221::run(($l15 + 1176) & 0xFFFFFFFF, $l21, $l9, 0.0, $l17, $l31, $l30);
$l9 = $t95;
do {
if (($addr = $l15 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F64::run(($l15 + 1176) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t98 = ($l8 <= (1.0E-6));
if ($t98) { break 1; }
$t99 = ($l9 <= (1.0E-6));
if ($t99) { break 1; }
F2220::run(($l15 + 128) & 0xFFFFFFFF, $l0, $l22, $l24, 1232224);
if (($addr = $l15 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t100;
__storeI64($l15 + 2120, $l20);
if (($addr = $l15 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t101;
__storeI64($l15 + 2112, $l19);
if (($addr = $l15 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 2104, $t102);
$l28 = ((($l20 >> 56) & 255)) & 31;
$t103 = (((($l20 < -6917529027641081856)) ? $l28 : $l19) === 0);
if ($t103) { break 2; }
F1891::run(($l15 + 2056) & 0xFFFFFFFF, ($l15 + 2104) & 0xFFFFFFFF);
if (($addr = $l15 + 2120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t104;
$l28 = ((($l20 >> 56) & 255)) & 31;
if (($addr = $l15 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t105;
break 3;
} while (false);
do {
if (($addr = $l15 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = ($t106 === 0);
if ($t107) { break 1; }
F85::run($l25);
} while (false);
$l21 = 1;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t109 = ($t108 === 0);
if ($t109) { break 8; }
$t110 = __loadI6432U($l4);
F85::run($t110);
break 8;
} while (false);
__fill($__bloodpdfEngineM, ($l15 + 2064) & 0xFFFFFFFF, 0, 40);
__storeI64($l15 + 2080, 4607182418800017408);
__storeI64($l15 + 2056, 4607182418800017408);
} while (false);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 2048, $t111);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 2040, $t112);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 2032, $t113);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 2024, $t114);
$l19 = (($l20 < -6917529027641081856)) ? $l28 : $l19;
do {
$t115 = ($l20 < 1);
if ($t115) { break 1; }
F64::run(($l15 + 2104) & 0xFFFFFFFF);
} while (false);
$l28 = 0;
do {
do {
$t116 = ($l19 === 0);
if ($t116) { break 1; }
F910::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 2056) & 0xFFFFFFFF);
if (($addr = $l15 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t117 = \ord($__bloodpdfEngineM[$addr]);
$t118 = ($t117 !== 1);
if ($t118) { break 1; }
__copy($__bloodpdfEngineM, ($l15 + 1976) & 0xFFFFFFFF, ($l15 + 344) & 0xFFFFFFFF, 48);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1563::run(($l15 + 1152) & 0xFFFFFFFF, $t119, $t120, $t121, $t122, 0.0, 0.0);
if (($addr = $l15 + 1152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t123;
if (($addr = $l15 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t124;
F1567::run(($l15 + 1128) & 0xFFFFFFFF, (($l20 === 0)) ? 1298688 : $l21, $l20, ($l15 + 1976) & 0xFFFFFFFF);
if (($addr = $l15 + 1128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t125;
if (($addr = $l15 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t126;
F1916::run(($l15 + 2024) & 0xFFFFFFFF, (($l20 === 0)) ? 1298688 : $l2, $l20);
$l34 = $l21;
$l28 = $l2;
break 2;
} while (false);
$l34 = 0;
} while (false);
if (($addr = $l15 + 2040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t127;
if (($addr = $l15 + 2048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t128;
if (($addr = $l15 + 2032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t129;
do {
do {
if (($addr = $l15 + 2024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t130;
$l37 = \floor((__fdiv(($l31 - $l32), $l8)));
$t131 = F2222::run($l37);
$t132 = (($t131 & 1) === 0);
if ($t132) { break 1; }
$l30 = \ceil((__fdiv((($l31 + $l30) - $l32), $l8)));
$t133 = F2222::run($l30);
$t134 = (($t133 & 1) === 0);
if ($t134) { break 1; }
$l31 = \floor((__fdiv(($l36 - $l33), $l9)));
$t135 = F2222::run($l31);
$t136 = (($t135 & 1) === 0);
if ($t136) { break 1; }
$l36 = \ceil((__fdiv((($l36 + $l35) - $l33), $l9)));
$t137 = F2222::run($l36);
$t138 = $t137 & 1;
if ($t138) { break 2; }
} while (false);
do {
if (($addr = $l15 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t140 = ($t139 === 0);
if ($t140) { break 1; }
F85::run($l25);
} while (false);
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t142 = ($t141 === 0);
if ($t142) { break 1; }
$t143 = __loadI6432U($l4);
F85::run($t143);
} while (false);
do {
if (($addr = $l15 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t145 = ($t144 === 0);
if ($t145) { break 1; }
F85::run($l34);
} while (false);
$l21 = 0;
if (($addr = $l15 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t147 = ($t146 === 0);
if ($t147) { break 7; }
break 4;
} while (false);
do {
do {
do {
$l35 = $l30 - $l37;
$t148 = ($l35 <= (0.0));
if ($t148) { break 1; }
$l38 = $l36 - $l31;
$t149 = ($l38 <= (0.0));
if ($t149) { break 1; }
$t150 = (($l35 * $l38) > $l14);
if ($t150) { break 1; }
if (($addr = $l15 + 2128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t151 = \ord($__bloodpdfEngineM[$addr]);
$t152 = ($t151 !== 1);
if ($t152) { break 2; }
if (($addr = $l15 + 2160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t153;
if (($addr = $l15 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t154;
if (($addr = $l15 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t155;
if (($addr = $l15 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t156;
__storeI64($l15 + 1104, 0);
__storeI64($l15 + 1096, 0);
__storeF64($l15 + 1120, $l9);
__storeF64($l15 + 1112, $l8);
F2220::run(($l15 + 32) & 0xFFFFFFFF, $l0, $l22, $l24, 1232080);
if (($addr = $l15 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1088, $t157);
if (($addr = $l15 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1080, $t158);
if (($addr = $l15 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1072, $t159);
do {
if (($addr = $l15 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t161 = ($t160 === 0);
if ($t161) { break 1; }
F85::run($l25);
} while (false);
F2198::run(($l15 + 1912) & 0xFFFFFFFF, $l35, $l16, $l17, $l14, ($l15 + 1096) & 0xFFFFFFFF, ($l15 + 1072) & 0xFFFFFFFF);
do {
if (($addr = $l15 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t163 = ($t162 < 1);
if ($t163) { break 1; }
F64::run(($l15 + 1072) & 0xFFFFFFFF);
} while (false);
__storeF64($l15 + 1968, $l14);
__storeF64($l15 + 1960, $l17);
break 3;
} while (false);
do {
if (($addr = $l15 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t165 = ($t164 === 0);
if ($t165) { break 1; }
F85::run($l25);
} while (false);
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t167 = ($t166 === 0);
if ($t167) { break 1; }
$t168 = __loadI6432U($l4);
F85::run($t168);
} while (false);
do {
if (($addr = $l15 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t170 = ($t169 === 0);
if ($t170) { break 1; }
F85::run($l34);
} while (false);
$l21 = 0;
if (($addr = $l15 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t172 = ($t171 === 0);
if ($t172) { break 8; }
break 5;
} while (false);
F2220::run(($l15 + 104) & 0xFFFFFFFF, $l0, $l22, $l24, 1231744);
if (($addr = $l15 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1064, $t173);
if (($addr = $l15 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1056, $t174);
if (($addr = $l15 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1048, $t175);
do {
if (($addr = $l15 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t177 = ($t176 === 0);
if ($t177) { break 1; }
F85::run($l25);
} while (false);
F65::run(($l15 + 80) & 0xFFFFFFFF, ($l15 + 1048) & 0xFFFFFFFF);
if (($addr = $l15 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t178;
__storeI64($l15 + 1040, $l24);
if (($addr = $l15 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1032, $t179);
if (($addr = $l15 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 1024, $t180);
do {
if (($addr = $l15 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t182 = ($t181 < 1);
if ($t182) { break 1; }
F64::run(($l15 + 1048) & 0xFFFFFFFF);
} while (false);
F1744::run(($l15 + 56) & 0xFFFFFFFF, ($l15 + 1024) & 0xFFFFFFFF);
$l21 = 0;
__storeI32($l15 + 884, 0);
if (($addr = $l15 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t183;
__storeI64($l15 + 896, $l20);
if (($addr = $l15 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t184;
__storeI64($l15 + 888, $l19);
if (($addr = $l15 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t185;
__storeI32($l15 + 880, $l2);
do {
$t186 = ($l24 < 1);
if ($t186) { break 1; }
F64::run(($l15 + 1024) & 0xFFFFFFFF);
} while (false);
do {
$l23 = (int)(($l20 < -6917529027641081856));
$t187 = ((($l23) ? (((($l20 >> 56) & 255)) & 31) : $l19) !== 17);
if ($t187) { break 1; }
$t188 = F21::run(($l23) ? (($l15 + 880) & 0xFFFFFFFF) : $l2, 1050228, 17);
$l21 = (int)(($t188 === 0));
} while (false);
do {
$t189 = ($l20 < 1);
if ($t189) { break 1; }
F64::run(($l15 + 880) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l15 + 1920) & 0xFFFFFFFF, 0, 40);
do {
$t190 = ($l21 === 0);
if ($t190) { break 1; }
__storeI64($l15 + 1968, 4607182418800017408);
__storeI64($l15 + 1960, 4607182418800017408);
__storeF64($l15 + 1936, $l17);
__storeF64($l15 + 1912, $l16);
$l14 = 1.0;
$l17 = 1.0;
break 2;
} while (false);
__storeF64($l15 + 1968, $l9);
__storeF64($l15 + 1960, $l8);
__storeI64($l15 + 1936, 4607182418800017408);
__storeI64($l15 + 1912, 4607182418800017408);
$l14 = $l9;
$l17 = $l8;
} while (false);
F2206::run(($l15 + 8) & 0xFFFFFFFF, $l0, $l1, 1231960, 1232248);
__storeI32($l15 + 860, 0);
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t191;
__storeI64($l15 + 872, $l20);
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t192;
__storeI64($l15 + 864, $l24);
if (($addr = $l15 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t193;
__storeI32($l15 + 856, $l21);
$l23 = 1;
do {
$l2 = (int)(($l20 < -6917529027641081856));
$t194 = ((($l2) ? (((($l20 >> 56) & 255)) & 31) : $l24) !== 7);
if ($t194) { break 1; }
$t195 = F21::run(($l2) ? (($l15 + 856) & 0xFFFFFFFF) : $l21, 1058541, 7);
$l23 = (int)(($t195 !== 0));
} while (false);
do {
$t196 = ($l20 < 1);
if ($t196) { break 1; }
F64::run(($l15 + 856) & 0xFFFFFFFF);
} while (false);
do {
$t197 = (((int)(($l10 < (0.999)))) === 0);
if ($t197) { break 1; }
F1833::run($l13, $l10);
} while (false);
if (($addr = $l5 + 481) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t198 = \ord($__bloodpdfEngineM[$addr]);
F1842::run($l13, $l4, $t198);
F1429::run(($l15 + 1864) & 0xFFFFFFFF, $l5, ($l15 + 2056) & 0xFFFFFFFF);
$t199 = F74::run($l18, 4, 1205552715);
__storeI32($t199, $l26);
if (($addr = $l6 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t200;
if (($addr = $l6 + 336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t201;
$l21 = $l3;
do {
$l4 = (int)(($l27 !== 0));
$t202 = $l4;
if ($t202) { break 1; }
if (($addr = $l6 + 348) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t203;
__storeI32($l6 + 336, $l21);
if (($addr = $l6 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 344, $t204);
} while (false);
$l39 = __sat_s64($l36);
$l24 = __sat_s64($l31);
$l19 = __sat_s64($l30);
$l40 = __sat_s64($l37);
if (($addr = $l6 + 340) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t205;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l2 = ($l15 + 984) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t206 = ($l24 >= $l39);
if ($t206) { break 2; }
$t207 = ($l21 > 65535);
if ($t207) { break 2; }
$l16 = $l33 + ($l9 * ((float)$l24));
$l20 = $l40;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t208 = ($l20 >= $l19);
if ($t208) { break 2; }
$t209 = ($l21 > 65535);
if ($t209) { break 2; }
do {
$t210 = $l4;
if ($t210) { break 1; }
__storeI32($l6 + 340, 0);
} while (false);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
__storeF64($l15 + 1016, $l16);
__storeI64($l15 + 1000, 4607182418800017408);
__storeI64($l15 + 976, 4607182418800017408);
__storeF64($l15 + 1008, $l32 + ($l8 * ((float)$l20)));
F1429::run(($l15 + 1816) & 0xFFFFFFFF, ($l15 + 1864) & 0xFFFFFFFF, ($l15 + 976) & 0xFFFFFFFF);
do {
do {
$t211 = ($l23 === 0);
if ($t211) { break 1; }
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t212;
F2208::run(($l15 + 832) & 0xFFFFFFFF, 0.0, 0.0, $l8, $l9, ($l15 + 1816) & 0xFFFFFFFF);
F1842::run($l13, ($l15 + 832) & 0xFFFFFFFF, 0);
F1429::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 1816) & 0xFFFFFFFF, ($l15 + 1912) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l15 + 928) & 0xFFFFFFFF, ($l15 + 336) & 0xFFFFFFFF, 48);
if (($addr = $l5 + 474) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1566::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 928) & 0xFFFFFFFF, $t213);
__copy($__bloodpdfEngineM, ($l15 + 1320) & 0xFFFFFFFF, ($l15 + 336) & 0xFFFFFFFF, 496);
F2200::run($l0, $l26, ($l15 + 1320) & 0xFFFFFFFF, $l17, $l14, $l6, $l7, $l11, $l12, $l13);
F1569::run(($l15 + 1320) & 0xFFFFFFFF);
F2223::run($l13, $l41, ($l15 + 1816) & 0xFFFFFFFF, $l8, $l9);
break 2;
} while (false);
F1429::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 1816) & 0xFFFFFFFF, ($l15 + 1912) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l15 + 928) & 0xFFFFFFFF, ($l15 + 336) & 0xFFFFFFFF, 48);
if (($addr = $l5 + 474) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1566::run(($l15 + 336) & 0xFFFFFFFF, ($l15 + 928) & 0xFFFFFFFF, $t214);
__copy($__bloodpdfEngineM, ($l15 + 1320) & 0xFFFFFFFF, ($l15 + 336) & 0xFFFFFFFF, 496);
F2200::run($l0, $l26, ($l15 + 1320) & 0xFFFFFFFF, $l17, $l14, $l6, $l7, $l11, $l12, $l13);
F1569::run(($l15 + 1320) & 0xFFFFFFFF);
} while (false);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
if (($addr = $l6 + 336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t215;
continue 1;
}
} while (false);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
continue 1;
}
} while (false);
if (($addr = $l6 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t216;
$l24 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$t217 = (($l20 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t217) { break 2; }
do {
$t218 = !(($l24 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t218) { break 1; }
__storeI64($l6 + 312, $l24);
} while (false);
do {
$t219 = ($l27 !== 0);
if ($t219) { break 1; }
__storeI32($l6 + 348, $l21);
__storeI32($l6 + 336, $l3);
__storeI32($l6 + 340, $l25);
if (($addr = $l6 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t220;
__storeI32($l6 + 344, $l1);
__storeI32($l6 + 352, $l2);
} while (false);
F1409::run($l13);
do {
$t221 = (((int)(($l10 < (0.999)))) === 0);
if ($t221) { break 1; }
F1839::run($l13);
} while (false);
do {
if (($addr = $l15 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t223 = ($t222 === 0);
if ($t223) { break 1; }
F85::run($l34);
} while (false);
$l21 = (int)(($l21 < 65536));
if (($addr = $l15 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t225 = ($t224 === 0);
if ($t225) { break 6; }
break 3;
} while (false);
F48::run(1861320752, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(602776357, 583);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l28);
break 3;
} while (false);
$l21 = 0;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t227 = ($t226 === 0);
if ($t227) { break 2; }
$t228 = __loadI6432U($l4);
F85::run($t228);
break 2;
} while (false);
$l21 = 1;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t230 = ($t229 === 0);
if ($t230) { break 1; }
$t231 = __loadI6432U($l4);
F85::run($t231);
} while (false);
$__bloodpdfEngineG0 = ($l15 + 2224) & 0xFFFFFFFF;
return $l21;
}
}
