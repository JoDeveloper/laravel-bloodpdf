<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2074 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l8 = ($__bloodpdfEngineG0 - 1328) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
if (($addr = $l2 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t0;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1;
$l11 = (($l10 === 0)) ? 1298688 : $l9;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t2;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t3;
$l14 = $l13;
$l15 = 0;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = !(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
$l16 = (\is_int($v64 = $l15 + $l14) ? $v64 : __add64($l15, $l14));
$t5 = (($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t5) { break 3; }
$l16 = (($l16 >> 1) & 9223372036854775807);
F20::run($l8, $l16, 0, 6, 0);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = (((int)(($t6 === 0))) === 0);
if ($t7) { break 4; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = (\is_int($v64 = $l12 + $t8) ? $v64 : __add64($l12, $t8));
$t9 = (($l17 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t9) { break 5; }
$t10 = F256::run($l11, $l10, $l17);
$l18 = (int)((($t10 & 65535) < ($l3 & 65535)));
$l15 = ($l18) ? ((\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1))) : $l15;
$l14 = ($l18) ? $l14 : $l16;
continue 1;
}
} while (false);
F20::run(($l8 + 16) & 0xFFFFFFFF, $l15, 0, 6, 0);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = (((int)(($t11 === 0))) === 0);
if ($t12) { break 4; }
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = (\is_int($v64 = $l12 + $t13) ? $v64 : __add64($l12, $t13));
$t14 = (($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t14) { break 5; }
$l18 = 0;
$t15 = ($l15 === $l13);
if ($t15) { break 7; }
$t16 = F256::run($l11, $l10, $l14);
$t17 = (($t16 & 65535) !== ($l3 & 65535));
if ($t17) { break 7; }
$l15 = (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2));
$t18 = (($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t18) { break 8; }
$t19 = F256::run($l11, $l10, $l15);
$l3 = $t19;
$l15 = (\is_int($v64 = $l14 + 4) ? $v64 : __add64($l14, 4));
$t20 = (($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t20) { break 9; }
$t21 = F256::run($l11, $l10, $l15);
$l19 = $t21;
$t22 = (((($l19 + 4294967167) & 0xFFFFFFFF) & 65535) < 65408);
if ($t22) { break 7; }
$l14 = $l19 & 65535;
$l15 = $l3 & 65535;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = __ltu64($t23, ((\is_int($v64 = $l14 + $l15) ? $v64 : __add64($l14, $l15))));
if ($t24) { break 7; }
__storeI64($l8 + 1304, 0);
__storeI64($l8 + 1312, 0);
__storeI64($l8 + 1320, 0);
$l12 = $l15 << (2 & 63);
if (($addr = $l2 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l6 = __fdiv($l6, ((float)$t25));
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t26;
$l21 = __fdiv(((float)($l20 >> (24 & 31))), (255.0));
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t27;
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t28;
$l7 = ($l8 + 1288) & 0xFFFFFFFF;
$l24 = ($l8 + 1208) & 0xFFFFFFFF;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t29;
$l17 = 32768;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l14 === 0);
if ($t30) { break 3; }
$l15 = (\is_int($v64 = $l13 + $l12) ? $v64 : __add64($l13, $l12));
$t31 = (($l15 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t31) { break 13; }
$l16 = (\is_int($v64 = $l15 + 2) ? $v64 : __add64($l15, 2));
$t32 = (($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t32) { break 14; }
$t33 = F256::run($l11, $l10, $l16);
$l18 = $t33;
__storeI328($l8 + 1088, 0);
__storeI328($l8 + 688, 0);
__storeI328($l8 + 1008, 0);
__storeI328($l8 + 1168, 0);
__storeI328($l8 + 848, 0);
__fill($__bloodpdfEngineM, $l24, 0, 48);
__storeI32($l7 + 7, 0);
__storeI64($l7, 0);
__storeI3216($l8 + 1299, 0);
__storeI64($l8 + 1256, 4607182418800017408);
__storeI328($l8 + 1301, 0);
__storeI64($l8 + 1280, 4607182418800017408);
__storeI64($l8 + 1272, 4607182418800017408);
__storeI64($l8 + 1264, 0);
do {
do {
$t34 = (($l18 & 65535) !== 65535);
if ($t34) { break 1; }
__storeI32($l8 + 1289, $l20);
__storeI328($l8 + 1288, 1);
break 2;
} while (false);
do {
$l16 = $l18 & 65535;
$t35 = (($l16 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t35) { break 1; }
F1570::run(($l8 + 688) & 0xFFFFFFFF);
if (($addr = $l8 + 1304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2326::run($t36, $t37, $t38);
$l18 = 0;
break 12;
} while (false);
$l16 = __add64($l22, ($l16 << (2 & 63)));
$t39 = (($l16 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t39) { break 16; }
$l25 = (\is_int($v64 = $l16 + 2) ? $v64 : __add64($l16, 2));
$t40 = (($l25 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t40) { break 17; }
$t41 = !(($l25 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t41) { break 18; }
$l26 = (\is_int($v64 = $l16 + 3) ? $v64 : __add64($l16, 3));
$t42 = !(($l26 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t42) { break 19; }
__storeF64($l8 + 1272, $l21);
$l18 = ($l9 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t43;
$t44 = __loadI328U((($l9 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t44;
__storeI328($l8 + 1288, 1);
$t45 = __loadI328U((($l18 + 1) & 0xFFFFFFFF));
$t46 = __loadI328U((($l9 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI32($l8 + 1289, (((($l1 << (24 & 31)) & 0xFFFFFFFF) | (($l3 << (16 & 31)) & 0xFFFFFFFF)) | (($t45 << (8 & 31)) & 0xFFFFFFFF)) | $t46);
} while (false);
do {
$t47 = F256::run($l11, $l10, $l15);
$l18 = $t47;
if (($addr = $l2 + 772) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t49 = (($l18 & 65535) >= $t48);
if ($t49) { break 1; }
if (($addr = $l2 + 770) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l3 = $t50;
$t51 = ($l3 > 1);
if ($t51) { break 1; }
$l15 = $l18 & 65535;
$t52 = __loadI6432U($l2 + 716);
$l16 = $t52;
$t53 = __ltu64($l16, (((\is_int($v64 = $l15 + 2) ? $v64 : __add64($l15, 2))) << ((($l3) ? 2 : 1) & 63)));
if ($t53) { break 1; }
$t54 = __loadI6432U($l2 + 712);
$t55 = __ltu64($l10, ((\is_int($v64 = $t54 + $l16) ? $v64 : __add64($t54, $l16))));
if ($t55) { break 1; }
if (($addr = $l2 + 724) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t56;
if (($addr = $l2 + 720) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t57;
$t58 = __ltu64($l10, ((\is_int($v64 = $l1 + $l19) ? $v64 : __add64($l1, $l19))));
if ($t58) { break 1; }
$t59 = F714::run($l2, $l15);
$l3 = $t59;
$t60 = F714::run($l2, (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1)));
$l27 = $t60;
$t61 = ($l27 > $l1);
if ($t61) { break 1; }
$l15 = $l3;
$l16 = $l27;
$t62 = __ltu64($l16, ((\is_int($v64 = $l15 + 10) ? $v64 : __add64($l15, 10))));
if ($t62) { break 1; }
$t63 = F261::run(((($l9 + $l19) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, (\is_int($v64 = $l16 - $l15) ? $v64 : __sub64($l16, $l15)), 0);
$t64 = (__s32((__s16_32($t63 & 65535))) < __s32(1));
if ($t64) { break 1; }
F1867::run(($l8 + 656) & 0xFFFFFFFF, $l2, $l18, $l4, $l5, $l6);
if (($addr = $l8 + 656) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
$t66 = ($t65 === 0);
if ($t66) { break 3; }
if (($addr = $l8 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t67;
if (($addr = $l8 + 664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t68;
do {
if (($addr = $l8 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t69;
$t70 = !(($l17 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t70) { break 1; }
do {
$t71 = ($l16 === 0);
if ($t71) { break 1; }
F85::run($l18);
} while (false);
F1570::run(($l8 + 688) & 0xFFFFFFFF);
if (($addr = $l8 + 1304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2326::run($t72, $t73, $t74);
$l18 = 0;
break 12;
} while (false);
if (($addr = $l8 + 668) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t75;
__storeI64($l8 + 1224, $l16);
__storeI32($l8 + 1212, $l3);
__storeI32($l8 + 1208, $l18);
__storeI64($l8 + 1216, $l15);
$t76 = F74::run(($l8 + 1304) & 0xFFFFFFFF, 616, 1125002533);
__copy($__bloodpdfEngineM, $t76, ($l8 + 688) & 0xFFFFFFFF, 616);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l12 = (\is_int($v64 = $l12 + 4) ? $v64 : __add64($l12, 4));
$l17 = (\is_int($v64 = $l17 - $l15) ? $v64 : __sub64($l17, $l15));
continue 2;
} while (false);
break;
}
__storeI328($l8 + 656, 0);
} while (false);
F1570::run(($l8 + 688) & 0xFFFFFFFF);
if (($addr = $l8 + 1304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2326::run($t77, $t78, $t79);
$l18 = 0;
break 8;
} while (false);
if (($addr = $l8 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t80;
if (($addr = $l8 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t81;
$l15 = $l16;
if (($addr = $l8 + 1304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t82;
$l18 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t83 = ($l15 === 0);
if ($t83) { break 7; }
__copy($__bloodpdfEngineM, ($l8 + 40) & 0xFFFFFFFF, $l18, 616);
$t84 = F74::run($l0, 616, 1125002533);
__copy($__bloodpdfEngineM, $t84, ($l8 + 40) & 0xFFFFFFFF, 616);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l18 = ($l18 + 616) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(562501266, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t85 = __loadI64(0 + 1298456);
$l15 = $t85;
$l12 = $l15 & 4294967295;
__storeI64(0 + 1298456, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1)))) | ($l15 & -4294967296));
F2326::run($l11, ($l11) ? ((($l14 === 0)) ? $l16 : 0) : $l16, $l14);
__storeI6432(0 + 1298456, $l15);
$l18 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l8 + 1328) & 0xFFFFFFFF;
$s0 = $l18;
return $s0;
} while (false);
F45::run(562501266, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(562501266, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(562501266, 176);
throw new \RuntimeException('wasm trap: unreachable');
}
}
