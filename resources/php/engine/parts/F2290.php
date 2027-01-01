<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2290 {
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
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l1 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t0, $t1, $t2);
__storeI64($l1 + 256, 0);
__storeI64($l1 + 248, 0);
__storeI64($l1 + 240, 0);
if (($addr = $l0 + 512) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t3, $t4, $t5);
__storeI64($l0 + 528, 0);
__storeI64($l0 + 520, 0);
__storeI64($l0 + 512, 0);
if (($addr = $l1 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
__storeI64($l1 + 144, 0);
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
__storeI64($l1 + 152, 0);
if (($addr = $l1 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
__storeI64($l1 + 160, 0);
__storeI64($l3 + 24, $l6);
__storeI64($l3 + 16, $l5);
__storeI64($l3 + 8, $l4);
$l7 = ($l0 + 272) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI6432U($l7);
F85::run($t11);
} while (false);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t12);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t13);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t14);
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t15;
__storeI64($l1 + 168, 0);
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t16;
__storeI64($l1 + 176, 0);
if (($addr = $l1 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t17;
__storeI64($l1 + 184, 0);
__storeI64($l3 + 24, $l6);
__storeI64($l3 + 16, $l5);
__storeI64($l3 + 8, $l4);
$l8 = ($l0 + 344) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$t20 = __loadI6432U($l8);
F85::run($t20);
} while (false);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t21);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t22);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t23);
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t24;
__storeI64($l1 + 216, 0);
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t25;
__storeI64($l1 + 224, 0);
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t26;
__storeI64($l1 + 232, 0);
__storeI64($l3 + 24, $l6);
__storeI64($l3 + 16, $l5);
__storeI64($l3 + 8, $l4);
if (($addr = $l0 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t27, $t28, $t29);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 408, $t30);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 400, $t31);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 392, $t32);
__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, $l1, 144);
__fill($__bloodpdfEngineM, $l1, 0, 144);
F2279::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l3 + 8) & 0xFFFFFFFF, 144);
do {
if (($addr = $l0 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = ($t33 === 0);
if ($t34) { break 1; }
__storeI64($l0 + 496, 0);
} while (false);
if (($addr = $l2 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t35;
$l6 = $l9;
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 798) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = ($t36 !== 1);
if ($t37) { break 1; }
if (($addr = $l0 + 780) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t39 = ($l9 === $t38);
if ($t39) { break 2; }
} while (false);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t40;
__storeI64($l0 + 536, $l5);
if (($addr = $l0 + 768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t41;
if (($addr = $l0 + 764) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l7 + $t42) & 0xFFFFFFFF;
$t43 = ($l8 < $l7);
if ($t43) { break 3; }
__storeI32($l0 + 764, 0);
__storeI32($l0 + 768, $l8);
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t44;
break 2;
} while (false);
$l8 = 0;
do {
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t45;
$t46 = !(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t46) { break 1; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t47;
$l7 = ((($l10 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t48;
$t49 = ($l7 === 4294967295);
if ($t49) { break 2; }
$t50 = !(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t50) { break 2; }
do {
$l7 = ($l10 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t51 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$t52 = ($t51 !== 1);
if ($t52) { break 1; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t53 = ($l8 === 0);
if ($t53) { break 6; }
} while (false);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l0 + 788) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t54;
$l8 = ($l7 + $l8) & 0xFFFFFFFF;
$t55 = ($l8 < $l7);
if ($t55) { break 4; }
__storeI32($l0 + 784, 0);
__storeI32($l0 + 788, $l8);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t56;
} while (false);
do {
$t57 = (($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t57) { break 1; }
do {
$t58 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t58) { break 1; }
__storeI64($l0 + 280, $l5);
$l4 = $l5;
} while (false);
do {
if (($addr = $l0 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = !(($l5 ^ \PHP_INT_MIN) < ($t59 ^ \PHP_INT_MIN));
if ($t60) { break 1; }
__storeI64($l0 + 304, $l5);
} while (false);
if (($addr = $l0 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = !(($l5 ^ \PHP_INT_MIN) < ($t61 ^ \PHP_INT_MIN));
if ($t62) { break 1; }
__storeI64($l0 + 328, $l5);
} while (false);
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t63;
if (($addr = $l0 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = !(($l5 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN));
if ($t65) { break 1; }
__storeI64($l0 + 352, $l5);
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t66;
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t67;
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l12 < -6917529027641081856));
$l13 = ($l7) ? (((($l12 >> 56) & 255)) & 31) : $t68;
$l5 = ((($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l11 : $l13;
F97::run(($l3 + 152) & 0xFFFFFFFF, (((4096 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : 4096);
$l1 = ($l1 + 192) & 0xFFFFFFFF;
do {
do {
do {
$t69 = ($l5 === 0);
if ($t69) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l7) ? $l1 : $t70;
do {
$t71 = !(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t71) { break 1; }
$t72 = __loadI328S((($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t73 = (($t72 >= 0x80000000 ? $t72 - 0x100000000 : $t72) <= __s32(4294967231));
if ($t73) { break 8; }
} while (false);
F98::run(($l3 + 152) & 0xFFFFFFFF, $l7, $l5);
$t74 = ($l12 >= 1);
if ($t74) { break 2; }
break 3;
} while (false);
$t75 = ($l12 < 1);
if ($t75) { break 2; }
} while (false);
F64::run($l1);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l1 = ($l0 + 368) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 === 0);
if ($t77) { break 1; }
$t78 = __loadI6432U($l1);
F85::run($t78);
} while (false);
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t79);
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t80);
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t81);
do {
$t82 = !(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t82) { break 1; }
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t83;
do {
if (($addr = $l0 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = ($t84 !== 0);
if ($t85) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l4);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l1);
F665::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 1784594881);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t86;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t87;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 288, $t88);
__storeI64($l0 + 280, $l4);
__storeI32($l0 + 276, 0);
__storeI32($l0 + 272, $l1);
} while (false);
__storeI32((((($l1 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), 4294967295);
if (($addr = $l0 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t89;
$t90 = !(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t90) { break 6; }
if (($addr = $l0 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t91;
do {
if (($addr = $l0 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t93 = ($t92 !== 0);
if ($t93) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l4);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l1);
F527::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 1784594881);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t94;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t95;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 312, $t96);
__storeI64($l0 + 304, $l4);
__storeI32($l0 + 300, 0);
__storeI32($l0 + 296, $l1);
} while (false);
__storeI32((($l1 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 4294967295);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
return;
} while (false);
F45::run(892297440, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(892297440, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(892297440, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(892297440, 213);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(892297440, 244);
throw new \RuntimeException('wasm trap: unreachable');
}
}
