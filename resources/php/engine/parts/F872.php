<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F872 {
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
$l4 = ($__bloodpdfEngineG0 - 4016) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$l6 = $l5;
$t2 = !(($l6 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t3 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4;
if ($t5) { break 1; }
$l8 = 2294967296;
break 2;
} while (false);
if (($addr = $l7 + 2984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
} while (false);
$l9 = ($l0 + 1472) & 0xFFFFFFFF;
$l10 = 0;
$l11 = 0;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !(($l2 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t9 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = __loadI32((($l12 + 20) & 0xFFFFFFFF));
__storeI32($l1 + 80, $t10);
$l11 = 0;
$t11 = __loadI328U((($l12 + 26) & 0xFFFFFFFF));
$t12 = ($t11 !== 1);
if ($t12) { break 1; }
$t13 = __loadI32((($l12 + 16) & 0xFFFFFFFF));
$l11 = (int)(($t13 !== 0));
} while (false);
F873::run(($l4 + 328) & 0xFFFFFFFF, $l9, $l2);
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t14;
__storeI64($l4 + 3984, $l13);
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t15;
__storeI64($l4 + 3976, $l14);
if (($addr = $l4 + 332) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 3972, $t16);
if (($addr = $l4 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t17;
__storeI32($l4 + 3968, $l15);
do {
$t18 = __loadI328S($l7 + 3125);
$l12 = $t18;
$t19 = ($l12 === 0);
if ($t19) { break 1; }
$l10 = $l12;
$t20 = (($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) > __s32(0));
if ($t20) { break 1; }
do {
$l12 = (int)(($l13 < -6917529027641081856));
$t21 = ((($l12) ? (((($l13 >> 56) & 255)) & 31) : $l14) === 2);
if ($t21) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$t22 = __loadI328U((($l12) ? (($l4 + 3968) & 0xFFFFFFFF) : $l15));
$t23 = ($t22 !== 104);
if ($t23) { break 1; }
$t24 = __loadI328U(((((($l13 < -6917529027641081856)) ? (($l4 + 3968) & 0xFFFFFFFF) : $l15) + 1) & 0xFFFFFFFF));
$l12 = $t24;
$l10 = ((((($l12 + 4294967247) & 0xFFFFFFFF) & 255) < 6)) ? (($l12 + 4294967248) & 0xFFFFFFFF) : 0;
} while (false);
do {
$t25 = __loadI64((($l7 + 2368) & 0xFFFFFFFF));
$l16 = $t25;
$l17 = (int)(($l16 === 0));
$t26 = ($l17 === 0);
if ($t26) { break 1; }
$l18 = 0;
$l19 = 0;
break 3;
} while (false);
if (($addr = $l7 + 2360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t27;
$l19 = 0;
$l21 = 0;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l21 === $l16);
if ($t28) { break 3; }
$l12 = ($l20 + (__mul32((($l21 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t29 = __loadI64((($l12 + 32) & 0xFFFFFFFF));
$l22 = $t29;
$l23 = 0;
$l24 = ($l12 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __mul32((($l23 & 0xFFFFFFFF)), 112);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l22 === $l23);
if ($t30) { break 3; }
do {
do {
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = ($t31 + $l12) & 0xFFFFFFFF;
if (($addr = $l25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$t33 = $t32;
if ($t33) { break 1; }
$t34 = __loadI64((($l25 + 24) & 0xFFFFFFFF));
$l26 = $t34;
$t35 = __loadI64((($l25 + 16) & 0xFFFFFFFF));
$l27 = (int)(($l26 < -6917529027641081856));
$l26 = __add64((($l27) ? (((($l26 >> 56) & 255)) & 31) : $t35), -17);
$t36 = ((1 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t36) { break 1; }
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$t37 = ($l26 & 0xFFFFFFFF);
if ($t37 === 0) { break 2; } elseif ($t37 === 1) { break 4; } else { break 2; }
} while (false);
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l12 = ($l12 + 112) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l25 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t39 = F21::run(($l27) ? (($l25 + 8) & 0xFFFFFFFF) : $t38, 1060304, 17);
$l19 = ((int)(($t39 === 0))) | $l19;
continue 3;
} while (false);
if (($addr = $l25 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t41 = F21::run(($l27) ? (($l25 + 8) & 0xFFFFFFFF) : $t40, 1060342, 18);
$l18 = ((int)(($t41 === 0))) | $l18;
continue 2;
} while (false);
break;
}
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
continue 1;
}
} while (false);
F48::run(1183932733, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = !(($l6 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN));
if ($t43) { break 1; }
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t44 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t45 = __loadI64((($l12 + 1320) & 0xFFFFFFFF));
$l23 = $t45;
$t46 = __loadI64((($l12 + 1312) & 0xFFFFFFFF));
$t47 = (((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $t46) === 0);
if ($t47) { break 1; }
$t48 = F147::run($l1, ($l0 + 3080) & 0xFFFFFFFF);
} while (false);
do {
$t49 = ((int)(($l8 !== 2294967296))) | $l11;
if ($t49) { break 1; }
$t50 = $l10 & 255;
if ($t50) { break 1; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t51;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = (($l16 | ((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $t52)) !== 0);
if ($t53) { break 1; }
$t54 = ($l13 < 1);
if ($t54) { break 10; }
F64::run(($l4 + 3968) & 0xFFFFFFFF);
break 10;
} while (false);
do {
$t55 = ($l11 === 0);
if ($t55) { break 1; }
F666::run(($l4 + 3912) & 0xFFFFFFFF, $l9, $l2, 1234920);
if (($addr = $l4 + 3912) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
$t57 = ($t56 === 0);
if ($t57) { break 3; }
if (($addr = $l4 + 3936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3960, $t58);
if (($addr = $l4 + 3928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3952, $t59);
if (($addr = $l4 + 3920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3944, $t60);
F65::run(($l4 + 304) & 0xFFFFFFFF, ($l4 + 3944) & 0xFFFFFFFF);
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t61;
__storeI64($l4 + 3904, $l23);
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t62;
__storeI64($l4 + 3896, $l26);
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3888, $t63);
if (($addr = $l4 + 3960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = ($t64 < 1);
if ($t65) { break 5; }
F64::run(($l4 + 3944) & 0xFFFFFFFF);
break 5;
} while (false);
$l26 = 0;
__storeI64($l4 + 3892, 0);
__storeI32($l4 + 3888, 1097352);
__storeI64($l4 + 3900, 0);
__storeI32($l4 + 3908, 0);
$t66 = ($l13 < 1);
if ($t66) { break 3; }
F64::run(($l4 + 3968) & 0xFFFFFFFF);
break 3;
} while (false);
F48::run(1183932733, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = 0;
__storeI64($l4 + 3892, 0);
__storeI32($l4 + 3888, 1097352);
__storeI64($l4 + 3900, 0);
__storeI32($l4 + 3908, 0);
$l23 = 0;
break 2;
} while (false);
$l23 = 0;
break 2;
} while (false);
$l12 = 0;
do {
$l25 = (int)(($l13 < -6917529027641081856));
$t67 = ((($l25) ? (((($l13 >> 56) & 255)) & 31) : $l14) !== 1);
if ($t67) { break 1; }
$t68 = __loadI328U((($l25) ? (($l4 + 3968) & 0xFFFFFFFF) : $l15));
$l12 = (int)(($t68 === 97));
} while (false);
do {
$t69 = ($l13 < 1);
if ($t69) { break 1; }
F64::run(($l4 + 3968) & 0xFFFFFFFF);
} while (false);
$t70 = ($l12 === 0);
if ($t70) { break 1; }
F666::run(($l4 + 3832) & 0xFFFFFFFF, $l9, $l2, 1232176);
if (($addr = $l4 + 3832) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t71 = \ord($__bloodpdfEngineM[$addr]);
$t72 = ($t71 === 0);
if ($t72) { break 2; }
if (($addr = $l4 + 3856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3880, $t73);
if (($addr = $l4 + 3848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3872, $t74);
if (($addr = $l4 + 3840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3864, $t75);
F65::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 3864) & 0xFFFFFFFF);
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3824, $t76);
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3816, $t77);
if (($addr = $l4 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3808, $t78);
if (($addr = $l4 + 3880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t80 = ($t79 < 1);
if ($t80) { break 4; }
F64::run(($l4 + 3864) & 0xFFFFFFFF);
break 4;
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t81;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t83 = (((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t82) === 0);
if ($t83) { break 2; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t84;
__storeI64($l4 + 3824, $l22);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3816, $t85);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3808, $t86);
do {
$t87 = ($l22 > 0);
if ($t87) { break 1; }
$t88 = ($l22 !== -5764607523034234880);
if ($t88) { break 4; }
} while (false);
F73::run(($l4 + 3808) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t89;
__storeI64($l4 + 3824, $l22);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3816, $t90);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3808, $t91);
do {
$t92 = ($l22 > 0);
if ($t92) { break 1; }
$t93 = ($l22 !== -5764607523034234880);
if ($t93) { break 3; }
} while (false);
F73::run(($l4 + 3808) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 3812, 0);
__storeI32($l4 + 3808, 1097352);
__storeI64($l4 + 3820, 0);
__storeI32($l4 + 3828, 0);
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t94 = ($l8 !== 2294967296);
if ($t94) { break 1; }
$t95 = (((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $l26) !== 0);
if ($t95) { break 1; }
$t96 = $l10 & 255;
if ($t96) { break 1; }
if (($addr = $l4 + 3824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t97;
if (($addr = $l4 + 3816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t99 = (($l16 | ((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t98)) === 0);
if ($t99) { break 2; }
} while (false);
$l27 = ($l0 + 3080) & 0xFFFFFFFF;
$t100 = F147::run($l1, $l27);
$l22 = $t100;
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t101;
$t102 = !(($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t102) { break 5; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t103;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = ($t104 !== 0);
if ($t105) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l21);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
if (($addr = $l4 + 3992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t106;
if (($addr = $l4 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t107;
if (($addr = $l4 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t108);
__storeI64($l0 + 3088, $l21);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l25 = ($l22 & 0xFFFFFFFF);
__storeI32((((($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l8);
$t109 = (((int)((((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $l26) === 0))) === 0);
if ($t109) { break 2; }
$t110 = ($l23 < 1);
if ($t110) { break 3; }
F64::run(($l4 + 3888) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t111 = ($l22 < 1);
if ($t111) { break 1; }
F64::run(($l4 + 3808) & 0xFFFFFFFF);
} while (false);
$t112 = ($l23 < 1);
if ($t112) { break 6; }
F64::run(($l4 + 3888) & 0xFFFFFFFF);
break 6;
} while (false);
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t113;
$t114 = !(($l22 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t114) { break 2; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t115;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t117 = ($t116 !== 0);
if ($t117) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l23);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l23, $l23, 2367865467);
if (($addr = $l4 + 3992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t118;
if (($addr = $l4 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t119;
if (($addr = $l4 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t120);
__storeI64($l0 + 3088, $l23);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l24 = ($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = ($l24 + 288) & 0xFFFFFFFF;
do {
$t121 = __loadI64((($l24 + 304) & 0xFFFFFFFF));
$t122 = ($t121 < 1);
if ($t122) { break 1; }
F64::run($l12);
} while (false);
if (($addr = $l4 + 3904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t123);
if (($addr = $l4 + 3896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t124);
if (($addr = $l4 + 3888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t125);
} while (false);
do {
do {
do {
if (($addr = $l4 + 3824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t126;
if (($addr = $l4 + 3816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t128 = (((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $t127) === 0);
if ($t128) { break 1; }
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t129;
$t130 = !(($l22 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t130) { break 3; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t131;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t133 = ($t132 !== 0);
if ($t133) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l23);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l23, $l23, 2367865467);
if (($addr = $l4 + 3992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t134;
if (($addr = $l4 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t135;
if (($addr = $l4 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t136);
__storeI64($l0 + 3088, $l23);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l24 = ($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = ($l24 + 264) & 0xFFFFFFFF;
do {
$t137 = __loadI64((($l24 + 280) & 0xFFFFFFFF));
$t138 = ($t137 < 1);
if ($t138) { break 1; }
F64::run($l12);
} while (false);
if (($addr = $l4 + 3824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t139);
if (($addr = $l4 + 3816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t140);
if (($addr = $l4 + 3808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t141);
break 2;
} while (false);
$t142 = ($l23 < 1);
if ($t142) { break 1; }
F64::run(($l4 + 3808) & 0xFFFFFFFF);
} while (false);
do {
do {
$t143 = $l17;
if ($t143) { break 1; }
F673::run(($l4 + 256) & 0xFFFFFFFF, $l9, $l2);
__storeI32($l4 + 612, 0);
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 624, $t144);
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 616, $t145);
if (($addr = $l4 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 608, $t146);
F65::run(($l4 + 232) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF);
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t147;
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t148;
if (($addr = $l4 + 236) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t149;
if (($addr = $l4 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t150;
do {
if (($addr = $l4 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t152 = ($t151 < 1);
if ($t152) { break 1; }
F64::run(($l4 + 608) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t153;
$t154 = !(($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t154) { break 2; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t155;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t157 = ($t156 !== 0);
if ($t157) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l21);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
if (($addr = $l4 + 3992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t158;
if (($addr = $l4 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t159;
if (($addr = $l4 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t160);
__storeI64($l0 + 3088, $l21);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l12 = ($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = ($l12 + 384) & 0xFFFFFFFF;
do {
$l1 = ($l12 + 400) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t162 = ($t161 < 1);
if ($t162) { break 1; }
F64::run($l24);
} while (false);
__storeI64($l1, $l23);
__storeI64((($l12 + 392) & 0xFFFFFFFF), $l26);
__storeI32((($l12 + 388) & 0xFFFFFFFF), $l20);
__storeI32($l24, $l3);
} while (false);
do {
do {
$t163 = (($l18 & 1) === 0);
if ($t163) { break 1; }
F874::run(($l4 + 208) & 0xFFFFFFFF, $l0, $l2, 1);
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t164;
$t165 = !(($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t165) { break 2; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t166;
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t167;
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t168;
if (($addr = $l4 + 212) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t169;
if (($addr = $l4 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t170;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t172 = ($t171 !== 0);
if ($t172) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l21);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
if (($addr = $l4 + 3992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t173;
if (($addr = $l4 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t174;
if (($addr = $l4 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t175);
__storeI64($l0 + 3088, $l21);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l12 = ($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = ($l12 + 408) & 0xFFFFFFFF;
do {
$l3 = ($l12 + 424) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t177 = ($t176 < 1);
if ($t177) { break 1; }
F64::run($l24);
} while (false);
__storeI64($l3, $l23);
__storeI64((($l12 + 416) & 0xFFFFFFFF), $l26);
__storeI32((($l12 + 412) & 0xFFFFFFFF), $l20);
__storeI32($l24, $l18);
} while (false);
do {
do {
$t178 = (($l19 & 1) === 0);
if ($t178) { break 1; }
F874::run(($l4 + 184) & 0xFFFFFFFF, $l0, $l2, 0);
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t179;
$t180 = !(($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t180) { break 2; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t181;
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t182;
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t183;
if (($addr = $l4 + 188) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t184;
if (($addr = $l4 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t185;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t187 = ($t186 !== 0);
if ($t187) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l21);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
if (($addr = $l4 + 3992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t188;
if (($addr = $l4 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t189;
if (($addr = $l4 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t190);
__storeI64($l0 + 3088, $l21);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l12 = ($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = ($l12 + 432) & 0xFFFFFFFF;
do {
$l19 = ($l12 + 448) & 0xFFFFFFFF;
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t192 = ($t191 < 1);
if ($t192) { break 1; }
F64::run($l24);
} while (false);
__storeI64($l19, $l23);
__storeI64((($l12 + 440) & 0xFFFFFFFF), $l26);
__storeI32((($l12 + 436) & 0xFFFFFFFF), $l20);
__storeI32($l24, $l18);
} while (false);
$t193 = (($l10 & 255) === 0);
if ($t193) { break 8; }
do {
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t194;
$t195 = !(($l22 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t195) { break 1; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t196;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t198 = ($t197 !== 0);
if ($t198) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l23);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l23, $l23, 2367865467);
if (($addr = $l4 + 3992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t199;
if (($addr = $l4 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t200;
if (($addr = $l4 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t201);
__storeI64($l0 + 3088, $l23);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
__storeI328((((($l12 + ((($l25 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 690) & 0xFFFFFFFF), $l10);
F673::run(($l4 + 160) & 0xFFFFFFFF, $l9, $l2);
__storeI32($l4 + 588, 0);
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 600, $t202);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 592, $t203);
if (($addr = $l4 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 584, $t204);
F65::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 584) & 0xFFFFFFFF);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t205;
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t206;
if (($addr = $l4 + 140) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t207;
if (($addr = $l4 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t208;
do {
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t210 = ($t209 < 1);
if ($t210) { break 1; }
F64::run(($l4 + 584) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3800, $l23);
__storeI64($l4 + 3792, $l26);
__storeI32($l4 + 3788, $l24);
__storeI32($l4 + 3784, $l20);
$t211 = __loadI64((($l7 + 2608) & 0xFFFFFFFF));
$t212 = ($t211 === 0);
if ($t212) { break 8; }
if (($addr = $l7 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 576, $t213);
if (($addr = $l7 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 568, $t214);
if (($addr = $l7 + 2600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 560, $t215);
F875::run(($l4 + 560) & 0xFFFFFFFF);
if (($addr = $l4 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t216;
if (($addr = $l4 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t217;
if (($addr = $l4 + 560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t218;
__copy($__bloodpdfEngineM, ($l4 + 656) & 0xFFFFFFFF, $l7, 3128);
F135::run(($l4 + 656) & 0xFFFFFFFF);
__storeI64($l4 + 636, 0);
__storeI32($l4 + 632, 1097352);
__storeI64($l4 + 644, 0);
__storeI32($l4 + 652, 0);
$l23 = $l13;
$l12 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t219 = ($l23 === 0);
if ($t219) { break 1; }
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t220 = \ord($__bloodpdfEngineM[$addr]);
$t221 = $t220;
if ($t221) { break 4; }
$t222 = __loadI64((($l12 + 24) & 0xFFFFFFFF));
$l26 = $t222;
$t223 = __loadI64((($l12 + 16) & 0xFFFFFFFF));
$l24 = (int)(($l26 < -6917529027641081856));
$l26 = ($l24) ? (((($l26 >> 56) & 255)) & 31) : $t223;
$l21 = (\is_int($v64 = $l26 + -17) ? $v64 : __add64($l26, -17));
$t224 = !((1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t224) { break 2; }
$t225 = ($l26 !== 11);
if ($t225) { break 3; }
$l20 = ($l12 + 8) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t227 = F21::run(($l24) ? $l20 : $t226, 1060267, 11);
$t228 = $t227;
if ($t228) { break 4; }
if (($addr = $l4 + 3784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 3800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t230;
$l24 = (int)(($l26 < -6917529027641081856));
if (($addr = $l4 + 3792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l24) ? (($l4 + 3784) & 0xFFFFFFFF) : $t229, ($l24) ? (((($l26 >> 56) & 255)) & 31) : $t231, 2367865467);
break 5;
} while (false);
F865::run(($l4 + 656) & 0xFFFFFFFF);
F876::run($l18, $l13, $l6);
do {
if (($addr = $l4 + 3800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t233 = ($t232 < 1);
if ($t233) { break 1; }
F64::run(($l4 + 3784) & 0xFFFFFFFF);
} while (false);
F65::run($l4, ($l4 + 632) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t234;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t235;
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t236;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t237;
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t239 = ($t238 < 1);
if ($t239) { break 13; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
break 13;
} while (false);
do {
do {
$t240 = ($l21 & 0xFFFFFFFF);
if ($t240 === 0) { break 2; } elseif ($t240 === 1) { break 1; } else { break 2; }
} while (false);
$l20 = ($l12 + 8) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t242 = F21::run(($l24) ? $l20 : $t241, 1060342, 18);
$t243 = $t242;
if ($t243) { break 3; }
F874::run(($l4 + 64) & 0xFFFFFFFF, $l0, $l2, 1);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t244;
__storeI64($l4 + 552, $l26);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t245;
__storeI64($l4 + 544, $l21);
if (($addr = $l4 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t246;
__storeI32($l4 + 540, $l20);
if (($addr = $l4 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t247;
__storeI32($l4 + 536, $l24);
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t248;
if (($addr = $l4 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t250 = ((int)(($l16 !== (PHP_INT_MIN)))) & ((int)((($l16 | $t249) !== 0)));
if ($t250) { break 1; }
$t251 = __ltu64(-6917529027641081857, $l26);
if ($t251) { break 1; }
__storeI64($l4 + 648, $l26);
__storeI64($l4 + 640, $l21);
__storeI32($l4 + 636, $l20);
__storeI32($l4 + 632, $l24);
break 5;
} while (false);
$l20 = (int)(($l26 < -6917529027641081856));
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l20) ? (($l4 + 536) & 0xFFFFFFFF) : $l24, ($l20) ? (((($l26 >> 56) & 255)) & 31) : $l21, 2367865467);
$t252 = ($l26 < 1);
if ($t252) { break 4; }
if (($addr = $l4 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t254 = ($t253 < 1);
if ($t254) { break 4; }
F64::run(($l4 + 536) & 0xFFFFFFFF);
break 4;
} while (false);
$l20 = ($l12 + 8) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t256 = F21::run(($l24) ? $l20 : $t255, 1060304, 17);
$t257 = $t256;
if ($t257) { break 2; }
F874::run(($l4 + 88) & 0xFFFFFFFF, $l0, $l2, 0);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t258;
__storeI64($l4 + 528, $l26);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t259;
__storeI64($l4 + 520, $l21);
if (($addr = $l4 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t260;
__storeI32($l4 + 516, $l20);
if (($addr = $l4 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t261;
__storeI32($l4 + 512, $l24);
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t262;
if (($addr = $l4 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t264 = ((int)(($l16 !== (PHP_INT_MIN)))) & ((int)((($l16 | $t263) !== 0)));
if ($t264) { break 1; }
$t265 = __ltu64(-6917529027641081857, $l26);
if ($t265) { break 1; }
__storeI64($l4 + 648, $l26);
__storeI64($l4 + 640, $l21);
__storeI32($l4 + 636, $l20);
__storeI32($l4 + 632, $l24);
break 4;
} while (false);
$l20 = (int)(($l26 < -6917529027641081856));
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l20) ? (($l4 + 512) & 0xFFFFFFFF) : $l24, ($l20) ? (((($l26 >> 56) & 255)) & 31) : $l21, 2367865467);
$t266 = ($l26 < 1);
if ($t266) { break 3; }
if (($addr = $l4 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t268 = ($t267 < 1);
if ($t268) { break 3; }
F64::run(($l4 + 512) & 0xFFFFFFFF);
break 3;
} while (false);
$t269 = ($l26 !== 24);
if ($t269) { break 1; }
$l20 = ($l12 + 8) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t271 = F21::run(($l24) ? $l20 : $t270, 1060279, 24);
$t272 = $t271;
if ($t272) { break 1; }
F877::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 3784) & 0xFFFFFFFF);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t273;
__storeI64($l4 + 504, $l26);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t274;
__storeI64($l4 + 496, $l21);
if (($addr = $l4 + 116) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t275;
__storeI32($l4 + 492, $l20);
if (($addr = $l4 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t276;
__storeI32($l4 + 488, $l24);
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t277;
if (($addr = $l4 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t279 = ((int)(($l16 !== (PHP_INT_MIN)))) & ((int)((($l16 | $t278) !== 0)));
if ($t279) { break 1; }
$t280 = __ltu64(-6917529027641081857, $l26);
if ($t280) { break 1; }
__storeI64($l4 + 648, $l26);
__storeI64($l4 + 640, $l21);
__storeI32($l4 + 636, $l20);
__storeI32($l4 + 632, $l24);
break 3;
} while (false);
$l20 = (int)(($l26 < -6917529027641081856));
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l20) ? (($l4 + 488) & 0xFFFFFFFF) : $l24, ($l20) ? (((($l26 >> 56) & 255)) & 31) : $l21, 2367865467);
$t281 = ($l26 < 1);
if ($t281) { break 2; }
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t283 = ($t282 < 1);
if ($t283) { break 2; }
F64::run(($l4 + 488) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, $l12, 112);
F878::run(($l4 + 376) & 0xFFFFFFFF);
F75::run(($l4 + 48) & 0xFFFFFFFF, 0, 0, 0, 112, 2367865467);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t284;
if (($addr = $l4 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t285;
__copy($__bloodpdfEngineM, $l24, ($l4 + 376) & 0xFFFFFFFF, 112);
F879::run(($l4 + 24) & 0xFFFFFFFF, $l0, ($l4 + 656) & 0xFFFFFFFF, $l24, 1, $l2);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 368, $t286);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 360, $t287);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 352, $t288);
F876::run($l24, 1, $l26);
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t289;
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t290;
if (($addr = $l4 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t292 = ((int)(($l21 !== (PHP_INT_MIN)))) & ((int)((($l21 | $t291) !== 0)));
if ($t292) { break 1; }
$t293 = __ltu64(-6917529027641081857, $l26);
if ($t293) { break 1; }
__storeI64($l4 + 648, $l26);
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 640, $t294);
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 632, $t295);
break 2;
} while (false);
if (($addr = $l4 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = (int)(($l26 < -6917529027641081856));
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l24) ? (($l4 + 352) & 0xFFFFFFFF) : $t296, ($l24) ? (((($l26 >> 56) & 255)) & 31) : $t297, 2367865467);
$t298 = ($l26 < 1);
if ($t298) { break 1; }
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t300 = ($t299 < 1);
if ($t300) { break 1; }
F64::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1));
$l12 = ($l12 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1183932733, 292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1183932733, 276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1183932733, 263);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1183932733, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1183932733, 239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1183932733, 227);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1183932733, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t301;
$t302 = !(($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t302) { break 1; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t303;
do {
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t305 = ($t304 !== 0);
if ($t305) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l21);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
if (($addr = $l4 + 3992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t306;
if (($addr = $l4 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t307;
if (($addr = $l4 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t308);
__storeI64($l0 + 3088, $l22);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l0 = (($l25 * 696) & 0xFFFFFFFF);
$l12 = ($l12 + $l0) & 0xFFFFFFFF;
$l25 = ($l12 + 360) & 0xFFFFFFFF;
do {
$l18 = ($l12 + 376) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t310 = ($t309 < 1);
if ($t310) { break 1; }
F64::run($l25);
} while (false);
__storeI64($l18, $l23);
__storeI64((($l12 + 368) & 0xFFFFFFFF), $l26);
__storeI32((($l12 + 364) & 0xFFFFFFFF), $l24);
__storeI32($l25, $l20);
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 3118) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t312 = \ord($__bloodpdfEngineM[$addr]);
__storeI328((((($t311 + $l0) & 0xFFFFFFFF) + 689) & 0xFFFFFFFF), $t312);
break 2;
} while (false);
F48::run(1183932733, 398);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 4016) & 0xFFFFFFFF;
}
}
