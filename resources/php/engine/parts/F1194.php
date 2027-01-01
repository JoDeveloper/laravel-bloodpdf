<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1194 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 7264) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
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
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
do {
if (($addr = $l0 + 3632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t1 !== $l2);
if ($t2) { break 1; }
if (($addr = $l0 + 3644) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
$t4 = ($l3 === 4294967295);
if ($t4) { break 1; }
__storeI32($l0 + 3632, 4294967295);
if (($addr = $l0 + 3648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t5;
__storeI32($l0 + 3648, 4294967295);
if (($addr = $l0 + 3640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t6;
__storeI64($l0 + 3640, -1);
$l20 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !(($l2 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = __loadI32((($t9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t10;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $l3;
$t12 = !(($l21 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN));
if ($t12) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l17 + 4136) & 0xFFFFFFFF, ($t13 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l17 + 4136) & 0xFFFFFFFF);
do {
do {
if (($addr = $l17 + 7222) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
if (($addr = $l17 + 7171) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = (($t16 & 255) !== 20);
if ($t17) { break 2; }
} while (false);
F865::run(($l17 + 4136) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l17 + 6280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l17 + 6288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t19;
F1195::run(($l17 + 176) & 0xFFFFFFFF, $l0, ($l17 + 4136) & 0xFFFFFFFF, (($l22 === 0)) ? 1298688 : $t18, $l22, $l19);
if (($addr = $l17 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t20;
__storeI64($l17 + 4128, $l22);
if (($addr = $l17 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t21;
__storeI64($l17 + 4120, $l23);
if (($addr = $l17 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 4112, $t22);
do {
$t23 = (((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $l23) !== 0);
if ($t23) { break 1; }
do {
$t24 = ($l22 < 1);
if ($t24) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
F865::run(($l17 + 4136) & 0xFFFFFFFF);
break 2;
} while (false);
$l24 = ($l17 + 472) & 0xFFFFFFFF;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t25;
$t26 = F134::run(($l17 + 4136) & 0xFFFFFFFF, $l6);
$l25 = $t26;
F865::run(($l17 + 4136) & 0xFFFFFFFF);
$l26 = 0;
do {
$t27 = (($l25 & 1) === 0);
if ($t27) { break 1; }
F1196::run($l24, $l0, $l1, $l9, $l3, $l20, $l6, $l4);
$l26 = 1;
} while (false);
__storeI328($l17 + 464, $l26);
F1197::run(($l17 + 3696) & 0xFFFFFFFF, $l0, $l1, $l20);
__storeI328($l17 + 463, 1);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = !(($l21 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN));
if ($t29) { break 5; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = !(($l19 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN));
if ($t31) { break 6; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t34 = __loadI32((((($t33 + ((($l19 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1186::run($l9, $l1, ($l17 + 4112) & 0xFFFFFFFF, ($t32 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3, $t34, $l4, 0, 0, ($l17 + 3696) & 0xFFFFFFFF, ($l17 + 463) & 0xFFFFFFFF);
do {
$t35 = ($l22 < 1);
if ($t35) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t36;
do {
do {
do {
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = ($t37 === 0);
if ($t38) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t39;
break 2;
} while (false);
$t40 = !(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t40) { break 2; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t41;
__storeI64($l17 + 232, 0);
__storeI64($l17 + 224, $l22);
__storeI32($l17 + 220, 0);
__storeI32($l17 + 216, $l3);
F1182::run(($l17 + 216) & 0xFFFFFFFF, $l22, $l22, 262227343);
if (($addr = $l17 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t42;
if (($addr = $l17 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t43;
if (($addr = $l17 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t44);
__storeI64($l9 + 8, $l21);
__storeI32($l9 + 4, 0);
__storeI32($l9, $l3);
} while (false);
$l21 = (\is_int($v64 = $l22 - $l23) ? $v64 : __sub64($l22, $l23));
$l22 = ((($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 0 : $l21;
$l3 = ((((__mul32((($l23 & 0xFFFFFFFF)), 352)) + $l3) & 0xFFFFFFFF) + 336) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = ($l22 === 0);
if ($t45) { break 2; }
__storeI32($l3, $l18);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : __add64($l22, -1));
$l3 = ($l3 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t46 = (($l25 & 1) === 0);
if ($t46) { break 1; }
__copy($__bloodpdfEngineM, ($l17 + 216) & 0xFFFFFFFF, $l24, 240);
F1198::run($l9, $l24);
F64::run(($l17 + 288) & 0xFFFFFFFF);
} while (false);
F880::run(($l17 + 160) & 0xFFFFFFFF, $l0, $l2);
if (($addr = $l17 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t47;
$t48 = (($l22 & 255) === 1);
if ($t48) { break 2; }
break 9;
} while (false);
F881::run(($l17 + 200) & 0xFFFFFFFF, $l0, $l2);
if (($addr = $l17 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t49;
$t50 = (($l22 & 255) !== 1);
if ($t50) { break 8; }
F1199::run($l0, $l2);
} while (false);
$l23 = (($l22 >> 32) & 4294967295);
$l19 = ($l23 & 0xFFFFFFFF);
$l20 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $l2;
$t52 = !(($l27 ^ \PHP_INT_MIN) < ($t51 ^ \PHP_INT_MIN));
if ($t52) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t54 = __loadI32((($t53 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t54;
} while (false);
__fill($__bloodpdfEngineM, ($l17 + 3960) & 0xFFFFFFFF, 0, 152);
__storeI64($l17 + 3720, 0);
__storeI64($l17 + 3712, 0);
__storeI64($l17 + 3704, 0);
__storeI64($l17 + 3696, 0);
$t55 = F1200::run($l0, $l19, $l2, $l4);
$t56 = $t55 & 1;
if ($t56) { break 7; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = !(($l23 ^ \PHP_INT_MIN) < ($t57 ^ \PHP_INT_MIN));
if ($t58) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l17 + 464) & 0xFFFFFFFF, ($t59 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l17 + 464) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l17 + 4136) & 0xFFFFFFFF, ($l17 + 464) & 0xFFFFFFFF, 3128);
do {
do {
if (($addr = $l17 + 7222) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$t61 = ($t60 !== 1);
if ($t61) { break 1; }
if (($addr = $l17 + 7171) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$l25 = $t62;
$t63 = ($l25 !== 20);
if ($t63) { break 2; }
} while (false);
F865::run(($l17 + 4136) & 0xFFFFFFFF);
break 8;
} while (false);
$l28 = ($l17 + 264) & 0xFFFFFFFF;
$l29 = ($l17 + 232) & 0xFFFFFFFF;
$l22 = -1;
$t64 = F1201::run(($l17 + 4136) & 0xFFFFFFFF);
$l24 = $t64;
$t65 = F676::run(($l17 + 4136) & 0xFFFFFFFF);
$l30 = $t65;
if (($addr = $l17 + 6288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t66;
if (($addr = $l17 + 6280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t67;
$l3 = $l26;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
$t68 = ($l21 === $l22);
if ($t68) { break 2; }
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t69 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t69;
$l3 = ($l3 + 112) & 0xFFFFFFFF;
$t70 = ($l18 !== 15);
if ($t70) { continue 1; }
break;
}
$t71 = F1202::run($l25);
$t72 = (($t71 & 1) === 0);
if ($t72) { break 1; }
__storeI328($l17 + 464, 1);
F1203::run($l0, $l1, $l9, ($l17 + 4136) & 0xFFFFFFFF, $l19, $l20, $l2, $l6, $l4, ($l17 + 464) & 0xFFFFFFFF);
F865::run(($l17 + 4136) & 0xFFFFFFFF);
break 8;
} while (false);
F1195::run(($l17 + 136) & 0xFFFFFFFF, $l0, ($l17 + 4136) & 0xFFFFFFFF, (($l21 === 0)) ? 1298688 : $l26, $l21, $l2);
if (($addr = $l17 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t73;
__storeI64($l17 + 4128, $l22);
if (($addr = $l17 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t74;
__storeI64($l17 + 4120, $l21);
if (($addr = $l17 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 4112, $t75);
do {
if (($addr = $l17 + 7223) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t76 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t76;
$t77 = $l3;
if ($t77) { break 1; }
$l31 = ((($l22 >> 56) & 255)) & 31;
break 7;
} while (false);
$l31 = ((($l22 >> 56) & 255)) & 31;
$t78 = ($l24 ^ 4294967295) & ((int)((((($l22 < -6917529027641081856)) ? $l31 : $l21) === 0)));
if ($t78) { break 6; }
do {
do {
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t80;
$t81 = F1171::run((($l22 === 0)) ? 1298688 : $t79, $l22);
$t82 = $t81 & 1;
if ($t82) { break 1; }
F1204::run(($l17 + 3960) & 0xFFFFFFFF, $l0, $l1, $l19, $l2, ($l17 + 4112) & 0xFFFFFFFF, $l4, $l6, $l7);
do {
if (($addr = $l17 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t84 = ($t83 < 1);
if ($t84) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l17 + 464) & 0xFFFFFFFF, ($l17 + 3960) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l17 + 3960) & 0xFFFFFFFF, 0, 104);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t86 = (($l20 ^ \PHP_INT_MIN) < ($t85 ^ \PHP_INT_MIN));
if ($t86) { break 2; }
F48::run(197957450, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t88 = !(($l20 ^ \PHP_INT_MIN) < ($t87 ^ \PHP_INT_MIN));
if ($t88) { break 6; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t89 + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t91 = __loadI64((($l0 + 1960) & 0xFFFFFFFF));
if (($addr = $l0 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t93 = \ord($__bloodpdfEngineM[$addr]);
$t94 = F1173::run($l1, $t90, $t91, $t92, $t93, 100.0);
$l18 = $t94;
if (($addr = $l17 + 7224) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t95;
F865::run(($l17 + 4136) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l29 + 16, $t96);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l29 + 8, $t97);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l29, $t98);
do {
do {
if (($addr = $l17 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t99;
$t100 = ($l22 > 0);
if ($t100) { break 1; }
$t101 = ($l22 !== -5764607523034234880);
if ($t101) { break 2; }
} while (false);
F73::run($l29);
} while (false);
if (($addr = $l17 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 16, $t102);
if (($addr = $l17 + 4120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 8, $t103);
if (($addr = $l17 + 4112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28, $t104);
__storeI32($l17 + 256, $l19);
__storeI328($l17 + 229, $l1);
__storeI328($l17 + 228, $l3);
__storeI32($l17 + 224, $l2);
__storeI328($l17 + 216, 9);
F1205::run(($l17 + 464) & 0xFFFFFFFF, $l0);
F1191::run($l9, ($l17 + 216) & 0xFFFFFFFF, ($l17 + 464) & 0xFFFFFFFF, $l18, 0.0, 0.0, 0.0, 0.0, $l4);
break 8;
} while (false);
if (($addr = $l17 + 7224) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t105 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t107 = __loadI328U((((($t106 + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F963::run($l0, ($l17 + 464) & 0xFFFFFFFF, ((($l17 + 3960) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF, $l3, $t105, $l5, $l6, -1.0, $t107, $t108, $l11, $l10);
F865::run(($l17 + 4136) & 0xFFFFFFFF);
break 7;
} while (false);
F48::run(131113671, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(131113671, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(131113671, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = (($l22 < -6917529027641081856)) ? $l31 : $l21;
do {
do {
$t109 = F1202::run($l25);
$t110 = (($t109 & 1) === 0);
if ($t110) { break 1; }
$t111 = ($l22 === 0);
if ($t111) { break 2; }
$t112 = ($l25 > 7);
if ($t112) { break 2; }
$t113 = ((((1 << ($l25 & 31)) & 0xFFFFFFFF) & 168) === 0);
if ($t113) { break 2; }
F865::run(($l17 + 4136) & 0xFFFFFFFF);
F1206::run(($l17 + 464) & 0xFFFFFFFF, $l0, $l1, $l19, $l2, ($l17 + 4112) & 0xFFFFFFFF, $l4, $l6, $l7, 1, 0);
do {
if (($addr = $l17 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t115 = ($t114 < 1);
if ($t115) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
F1207::run($l0, $l1, $l9, ($l17 + 464) & 0xFFFFFFFF, $l19, $l20, $l4);
break 3;
} while (false);
do {
$t116 = ($l22 === 0);
if ($t116) { break 1; }
$t117 = F1208::run($l25);
$t118 = (($t117 & 1) === 0);
if ($t118) { break 1; }
do {
$t119 = F1201::run(($l17 + 4136) & 0xFFFFFFFF);
$t120 = $t119 & 1;
if ($t120) { break 1; }
$t121 = F134::run(($l17 + 4136) & 0xFFFFFFFF, 1000.0);
$t122 = $t121 & 1;
if ($t122) { break 1; }
if (($addr = $l17 + 5600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t123 = \ord($__bloodpdfEngineM[$addr]);
$t124 = $t123 & 255;
if ($t124) { break 1; }
if (($addr = $l17 + 5624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t125 = \ord($__bloodpdfEngineM[$addr]);
$t126 = $t125 & 255;
if ($t126) { break 1; }
do {
if (($addr = $l17 + 5744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t127 = \ord($__bloodpdfEngineM[$addr]);
$t128 = ($t127 === 0);
if ($t128) { break 1; }
$t129 = F252::run(($l17 + 5728) & 0xFFFFFFFF, 1000.0);
$t130 = ($t129 != (0.0));
if ($t130) { break 2; }
} while (false);
if (($addr = $l17 + 5792) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t131 = \ord($__bloodpdfEngineM[$addr]);
$t132 = ($t131 === 0);
if ($t132) { break 2; }
$t133 = F252::run(($l17 + 5776) & 0xFFFFFFFF, 1000.0);
$t134 = ($t133 == (0.0));
if ($t134) { break 2; }
} while (false);
F865::run(($l17 + 4136) & 0xFFFFFFFF);
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t136;
F1209::run($l0, $l1, $l9, $l5, $l8, $l6, $l20, (($l22 === 0)) ? 1298688 : $t135, $l22, $l10, $l14, $l13, $l15);
F1206::run(($l17 + 3752) & 0xFFFFFFFF, $l0, $l1, $l19, $l2, ($l17 + 4112) & 0xFFFFFFFF, $l4, $l6, $l7, 0, 1);
do {
if (($addr = $l17 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t138 = ($t137 < 1);
if ($t138) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
if (($addr = $l17 + 3840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l17 + 464) & 0xFFFFFFFF, $t139, ($l0 + 2000) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t141 = !(($l20 ^ \PHP_INT_MIN) < ($t140 ^ \PHP_INT_MIN));
if ($t141) { break 1; }
do {
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t143 = __loadI328U((((($t142 + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t144 = ($t143 === 0);
if ($t144) { break 1; }
if (($addr = $l17 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l17 + 3768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l5 + $l6) - $t145) - $t146;
break 2;
} while (false);
if (($addr = $l17 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $l5 + $t147;
} while (false);
if (($addr = $l17 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1210::run(($l17 + 120) & 0xFFFFFFFF, $t148);
if (($addr = $l17 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t149;
if (($addr = $l17 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t150;
if (($addr = $l17 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1210::run(($l17 + 104) & 0xFFFFFFFF, $t151);
if (($addr = $l17 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t152;
if (($addr = $l17 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t153;
do {
do {
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t154 = \ord($__bloodpdfEngineM[$addr]);
$t155 = ($t154 !== 1);
if ($t155) { break 1; }
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l17 + 72) & 0xFFFFFFFF, $t156, $t157, $l7, $l5);
if (($addr = $l17 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l17 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t158 + $t159;
break 2;
} while (false);
do {
do {
$t160 = $l16 & 1;
if ($t160) { break 1; }
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t161 = \ord($__bloodpdfEngineM[$addr]);
$t162 = (($t161 & 1) === 0);
if ($t162) { break 2; }
} while (false);
$l5 = $l7 + $l5;
break 2;
} while (false);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l17 + 88) & 0xFFFFFFFF, $t163, $t164, $l7, $l5);
if (($addr = $l17 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t165;
if (($addr = $l17 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 8, $t166);
__storeF64($l12, $l5);
$l5 = 0.0;
} while (false);
if (($addr = $l17 + 3752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t169 = $l6 - $t167;
$l6 = $l5 + $t168;
if (($addr = $l17 + 3760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l17 + 3752) & 0xFFFFFFFF, $t169, $l6 - $t170);
__storeF64($l13 + 8, $l32);
__storeF64($l13, $l33);
__storeI328($l14, 1);
__storeI328($l15, 1);
if (($addr = $l17 + 3776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8, $l6 + $t171);
F113::run($l10, ($l17 + 3752) & 0xFFFFFFFF);
break 4;
} while (false);
F48::run(197957450, 388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F865::run(($l17 + 4136) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
if (($addr = $l17 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t172;
if (($addr = $l17 + 4120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t174 = (((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t173) === 0);
if ($t174) { break 1; }
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t176;
$l3 = (($l22 === 0)) ? 1298688 : $t175;
F1209::run($l0, $l1, $l9, $l5, $l8, $l6, $l20, $l3, $l22, $l10, $l14, $l13, $l15);
do {
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t177 = \ord($__bloodpdfEngineM[$addr]);
$t178 = ($t177 === 0);
if ($t178) { break 1; }
__storeI328($l14, 0);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t179;
__storeI64($l13, 0);
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t180;
__storeI64($l13 + 8, 0);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8, ($l7 + $l32) + $t181);
} while (false);
__storeI64($l17 + 3744, 0);
__storeI64($l17 + 3736, 0);
__storeI64($l17 + 3728, 0);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t183 = !(($l23 ^ \PHP_INT_MIN) < ($t182 ^ \PHP_INT_MIN));
if ($t183) { break 2; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t185 = !(($l27 ^ \PHP_INT_MIN) < ($t184 ^ \PHP_INT_MIN));
if ($t185) { break 3; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t188 = __loadI32((((($t187 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1212::run(($l17 + 3728) & 0xFFFFFFFF, $l1, ($l17 + 4112) & 0xFFFFFFFF, ($t186 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l19, $t188, $l4);
do {
if (($addr = $l17 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t190 = ($t189 < 1);
if ($t190) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t191;
F1213::run(($l17 + 3696) & 0xFFFFFFFF, $l0, $l1, ($l17 + 3728) & 0xFFFFFFFF, $l5, $l7, $l6, $l19, $l3, $l22);
if (($addr = $l17 + 3720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t192;
if (($addr = $l17 + 3712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t193;
if (($addr = $l17 + 3704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t194;
$l22 = $l23;
if (($addr = $l17 + 3696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t195;
$l0 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t196 = ($l22 === 0);
if ($t196) { break 6; }
__copy($__bloodpdfEngineM, ($l17 + 464) & 0xFFFFFFFF, $l0, 104);
F113::run($l10, ($l17 + 464) & 0xFFFFFFFF);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : __add64($l22, -1));
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t197 = ($l22 < 1);
if ($t197) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
$t198 = (($l24 & 1) === 0);
if ($t198) { break 6; }
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t200;
F1209::run($l0, $l1, $l9, $l5, $l8, $l6, $l20, (($l22 === 0)) ? 1298688 : $t199, $l22, $l10, $l14, $l13, $l15);
F1214::run(($l17 + 3592) & 0xFFFFFFFF, $l0, $l1, $l19, $l6, $l7, 1);
if (($addr = $l17 + 3680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l17 + 464) & 0xFFFFFFFF, $t201, ($l0 + 2000) & 0xFFFFFFFF);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t203 = !(($l20 ^ \PHP_INT_MIN) < ($t202 ^ \PHP_INT_MIN));
if ($t203) { break 3; }
do {
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t205 = __loadI328U((((($t204 + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t206 = ($t205 === 0);
if ($t206) { break 1; }
if (($addr = $l17 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l17 + 3608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l5 + $l6) - $t207) - $t208;
break 2;
} while (false);
if (($addr = $l17 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $l5 + $t209;
} while (false);
if (($addr = $l17 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1210::run(($l17 + 56) & 0xFFFFFFFF, $t210);
if (($addr = $l17 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t211;
if (($addr = $l17 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t212;
if (($addr = $l17 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1210::run(($l17 + 40) & 0xFFFFFFFF, $t213);
if (($addr = $l17 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t214;
if (($addr = $l17 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t215;
do {
do {
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t216 = \ord($__bloodpdfEngineM[$addr]);
$t217 = ($t216 !== 1);
if ($t217) { break 1; }
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l17 + 8) & 0xFFFFFFFF, $t218, $t219, $l7, $l5);
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t220 + $t221;
break 2;
} while (false);
do {
do {
$t222 = $l16 & 1;
if ($t222) { break 1; }
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t223 = \ord($__bloodpdfEngineM[$addr]);
$t224 = (($t223 & 1) === 0);
if ($t224) { break 2; }
} while (false);
$l5 = $l7 + $l5;
break 2;
} while (false);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l17 + 24) & 0xFFFFFFFF, $t225, $t226, $l7, $l5);
if (($addr = $l17 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t227;
if (($addr = $l17 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 8, $t228);
__storeF64($l12, $l5);
$l5 = 0.0;
} while (false);
if (($addr = $l17 + 3592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t231 = $l6 - $t229;
$l6 = $l5 + $t230;
if (($addr = $l17 + 3600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, ($l17 + 3592) & 0xFFFFFFFF, $t231, $l6 - $t232);
__storeF64($l13 + 8, $l32);
__storeF64($l13, $l33);
__storeI328($l14, 1);
__storeI328($l15, 1);
if (($addr = $l17 + 3616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8, $l6 + $t233);
F113::run($l10, ($l17 + 3592) & 0xFFFFFFFF);
break 6;
} while (false);
F48::run(197957450, 523);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 531);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 597);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t234 = __loadI64(0 + 1298456);
$l22 = $t234;
$l27 = $l22 & 4294967295;
__storeI64(0 + 1298456, ((($l27 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1)))) | ($l22 & -4294967296));
F153::run($l3, ($l3) ? ((($l21 === 0)) ? $l23 : 0) : $l23, $l21);
__storeF64($l8, $l7 + $l6);
__storeI6432(0 + 1298456, $l22);
__storeI328($l15, 1);
break 2;
} while (false);
F865::run(($l17 + 4136) & 0xFFFFFFFF);
do {
do {
if (($addr = $l17 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t235;
if (($addr = $l17 + 4120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = (($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t236;
$t237 = $l30 & ((int)(($l21 !== 0)));
if ($t237) { break 1; }
$t238 = (((int)(($l21 === 0))) === 0);
if ($t238) { break 2; }
do {
$t239 = ($l22 < 1);
if ($t239) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
$t240 = (($l24 & 1) === 0);
if ($t240) { break 3; }
F1214::run(($l17 + 3856) & 0xFFFFFFFF, $l0, $l1, $l19, $l6, $l7, 0);
if (($addr = $l17 + 3944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l17 + 464) & 0xFFFFFFFF, $t241, ($l0 + 2000) & 0xFFFFFFFF);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t243 = !(($l23 ^ \PHP_INT_MIN) < ($t242 ^ \PHP_INT_MIN));
if ($t243) { break 8; }
if (($addr = $l17 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t244;
if (($addr = $l17 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t245;
if (($addr = $l17 + 3880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t246;
if (($addr = $l17 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t247;
if (($addr = $l17 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t248;
if (($addr = $l17 + 3872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t249;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t250 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t252 = __loadI64((($l0 + 1960) & 0xFFFFFFFF));
if (($addr = $l0 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t254 = \ord($__bloodpdfEngineM[$addr]);
$t255 = F1173::run($l1, $t251, $t252, $t253, $t254, 100.0);
$l3 = $t255;
$t256 = F1215::run(($l17 + 3856) & 0xFFFFFFFF);
$l2 = $t256;
$l6 = $l6 + ($l7 + $l5);
__storeF64($l17 + 232, $l6);
__storeI328($l17 + 216, 8);
__storeI32($l17 + 224, $l2);
F1205::run(($l17 + 464) & 0xFFFFFFFF, $l0);
F1191::run($l9, ($l17 + 216) & 0xFFFFFFFF, ($l17 + 464) & 0xFFFFFFFF, $l3, $l32 + ($l34 + $l33), $l6, 0.0, $l6, $l4);
break 3;
} while (false);
F1196::run(($l17 + 464) & 0xFFFFFFFF, $l0, $l1, $l9, $l19, $l20, $l6, $l4);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t258 = !(($l23 ^ \PHP_INT_MIN) < ($t257 ^ \PHP_INT_MIN));
if ($t258) { break 3; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t260 = !(($l27 ^ \PHP_INT_MIN) < ($t259 ^ \PHP_INT_MIN));
if ($t260) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t263 = __loadI32((((($t262 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1216::run($l9, $l1, ($l17 + 4112) & 0xFFFFFFFF, ($t261 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l19, $t263, $l4, 0);
do {
if (($addr = $l17 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t265 = ($t264 < 1);
if ($t265) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
F1198::run($l9, ($l17 + 464) & 0xFFFFFFFF);
F64::run(($l17 + 536) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t267 = !(($l23 ^ \PHP_INT_MIN) < ($t266 ^ \PHP_INT_MIN));
if ($t267) { break 4; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t269 = !(($l27 ^ \PHP_INT_MIN) < ($t268 ^ \PHP_INT_MIN));
if ($t269) { break 5; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t272 = __loadI32((((($t271 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1216::run($l9, $l1, ($l17 + 4112) & 0xFFFFFFFF, ($t270 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l19, $t272, $l4, $l30);
if (($addr = $l17 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t274 = ($t273 < 1);
if ($t274) { break 1; }
F64::run(($l17 + 4112) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l17 + 7264) & 0xFFFFFFFF;
return;
} while (false);
F48::run(197957450, 231);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 259);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 267);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(197957450, 312);
throw new \RuntimeException('wasm trap: unreachable');
}
}
