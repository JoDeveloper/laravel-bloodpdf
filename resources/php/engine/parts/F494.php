<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F494 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 5744) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $l3;
$t1 = !(($l8 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
do {
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t2 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = __loadI64((($l9 + 2520) & 0xFFFFFFFF));
$l10 = $t3;
$t4 = __loadI64((($l9 + 2512) & 0xFFFFFFFF));
$t5 = (((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t4) === 0);
if ($t5) { break 1; }
if (($addr = $l9 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t6;
break 2;
} while (false);
if (($addr = $l9 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
$l12 = 424;
$l10 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$t8 = ($l11 === $l10);
if ($t8) { break 3; }
if (($addr = $l9 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t9 + $l12) & 0xFFFFFFFF;
$l12 = ($l12 + 440) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t10;
$t11 = __loadI64((($l13 + 4294967288) & 0xFFFFFFFF));
$t12 = (((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $t11) === 0);
if ($t12) { continue 1; }
break;
}
} while (false);
$l15 = ($l0 + 24) & 0xFFFFFFFF;
$l16 = ($l7 + 1504) & 0xFFFFFFFF;
$l17 = ($l7 + 432) & 0xFFFFFFFF;
$l18 = ($l7 + 376) & 0xFFFFFFFF;
$l19 = ($l7 + 480) & 0xFFFFFFFF;
__storeI64($l7 + 1984, 0);
__storeI64($l7 + 1976, 0);
__storeI64($l7 + 1968, 0);
__storeI64($l7 + 1944, 0);
__storeI64($l7 + 1952, 0);
__storeI64($l7 + 1960, 0);
__storeI328($l7 + 1496, 0);
$l20 = (($l4 > (0.0))) ? $l4 : (0.0);
$l21 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l22 = ($l1 + 3128) & 0xFFFFFFFF;
$l23 = ($l1 + 2176) & 0xFFFFFFFF;
$l24 = ($l7 + 3535) & 0xFFFFFFFF;
$l25 = (($l7 + 512) & 0xFFFFFFFF) | 1;
$l26 = ($l7 + 5648) & 0xFFFFFFFF;
$l27 = ((($l7 + 5632) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l28 = ((($l7 + 512) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l29 = ((($l7 + 616) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF;
$l30 = ((($l7 + 1056) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF;
$l31 = ((($l7 + 1056) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF;
$l32 = ((($l7 + 616) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF;
$l33 = ((($l7 + 616) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
$l34 = ((($l7 + 1056) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
$l35 = 4294967292;
$l9 = 4294966856;
$l36 = ($l7 + 506) & 0xFFFFFFFF;
$l37 = ($l7 + 565) & 0xFFFFFFFF;
$l13 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t13 = ($l21 === $l10);
if ($t13) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = (($l8 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN));
if ($t15) { break 2; }
F48::run(1285864188, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t16 = (($l13 & 255) !== 1);
if ($t16) { break 1; }
F2133::run(($l7 + 1496) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t17);
if (($addr = $l7 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t18);
if (($addr = $l7 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t19);
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t20);
if (($addr = $l7 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t21);
if (($addr = $l7 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t22);
break 5;
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t23 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$l38 = (int)(($l10 === 0));
$t24 = $l38;
if ($t24) { break 1; }
if (($addr = $l12 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = __ltu64(((\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1))), $t25);
if ($t26) { break 2; }
F48::run(1285864188, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l7 + 52, 0);
if (($addr = $l12 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t27;
$l39 = (int)(($l11 === 0));
$l14 = ($l39) ? 0 : -5764607523034234880;
__storeI64($l7 + 64, $l14);
if (($addr = $l12 + 2504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = (int)(($l11 < -6917529027641081856));
__storeI32($l7 + 48, ($l40) ? (($l12 + 2504) & 0xFFFFFFFF) : $t28);
if (($addr = $l12 + 2512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = ($l40) ? (((($l11 >> 56) & 255)) & 31) : $t29;
__storeI64($l7 + 56, $l11);
$t30 = $l39;
if ($t30) { break 2; }
break 3;
} while (false);
__storeI32($l7 + 52, 0);
if (($addr = $l12 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l39 = ($t31 + $l9) & 0xFFFFFFFF;
$t32 = __loadI64((($l39 + 424) & 0xFFFFFFFF));
$l11 = $t32;
$l40 = (int)(($l11 === 0));
$l14 = ($l40) ? 0 : -5764607523034234880;
__storeI64($l7 + 64, $l14);
$l41 = ($l39 + 408) & 0xFFFFFFFF;
if (($addr = $l41) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t34 = $l41;
$l41 = (int)(($l11 < -6917529027641081856));
__storeI32($l7 + 48, ($l41) ? $t34 : $t33);
$t35 = __loadI64((($l39 + 416) & 0xFFFFFFFF));
$l11 = ($l41) ? (((($l11 >> 56) & 255)) & 31) : $t35;
__storeI64($l7 + 56, $l11);
$t36 = ($l40 === 0);
if ($t36) { break 2; }
} while (false);
$l39 = 1;
break 2;
} while (false);
F73::run(($l7 + 48) & 0xFFFFFFFF);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t37;
$l39 = (int)(($l14 < 1));
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t38;
} while (false);
$l14 = (($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $l11;
do {
$t39 = $l39;
if ($t39) { break 1; }
F64::run(($l7 + 48) & 0xFFFFFFFF);
} while (false);
do {
do {
$t40 = ($l14 !== 0);
if ($t40) { break 1; }
F133::run(($l7 + 1944) & 0xFFFFFFFF, 4294967295);
$l12 = $l13 & 255;
$l13 = 0;
$t41 = ($l12 !== 1);
if ($t41) { break 2; }
F2133::run(($l7 + 1496) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t42 = $l38;
if ($t42) { break 1; }
if (($addr = $l12 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t44 = !__ltu64(((\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1))), $t43);
if ($t44) { break 2; }
if (($addr = $l12 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l7 + 72) & 0xFFFFFFFF, ($t45 + $l9) & 0xFFFFFFFF, 440);
F2134::run(($l7 + 72) & 0xFFFFFFFF);
break 5;
} while (false);
if (($addr = $l12 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 16, $t46);
if (($addr = $l12 + 2504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19, $t47);
if (($addr = $l12 + 2512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 8, $t48);
__storeI328($l7 + 312, 0);
__storeI328($l7 + 72, 0);
__storeI328($l7 + 232, 0);
if (($addr = $l7 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t49;
$t50 = ($l14 > 0);
if ($t50) { break 2; }
$t51 = ($l14 === -5764607523034234880);
if ($t51) { break 2; }
break 3;
} while (false);
F48::run(1285864188, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run($l19);
} while (false);
__copy($__bloodpdfEngineM, $l18, ($l12 + 1080) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l17, ($l12 + 1232) & 0xFFFFFFFF, 48);
$t52 = __loadI328U((($l12 + 3034) & 0xFFFFFFFF));
__storeI328($l36, $t52);
if (($addr = $l12 + 3032) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l7 + 504, $t53);
if (($addr = $l12 + 3109) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l7 + 508, $t54);
if (($addr = $l12 + 3110) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l7 + 507, $t55);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 1056) & 0xFFFFFFFF, ($l7 + 72) & 0xFFFFFFFF, 440);
do {
do {
$t56 = (($l13 & 255) === 0);
if ($t56) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 616) & 0xFFFFFFFF, $l16, 440);
do {
if (($addr = $l7 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t57;
if (($addr = $l7 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = (int)(($l14 < -6917529027641081856));
$l11 = ($l12) ? (((($l14 >> 56) & 255)) & 31) : $t58;
if (($addr = $l7 + 1040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t59;
if (($addr = $l7 + 1032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = (int)(($l14 < -6917529027641081856));
$t61 = ($l11 !== (($l13) ? (((($l14 >> 56) & 255)) & 31) : $t60));
if ($t61) { break 1; }
do {
$t62 = ($l11 === 0);
if ($t62) { break 1; }
if (($addr = $l7 + 1464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t65 = F21::run(($l12) ? $l34 : $t63, ($l13) ? $l33 : $t64, ($l11 & 0xFFFFFFFF));
$t66 = $t65;
if ($t66) { break 2; }
} while (false);
if (($addr = $l7 + 1491) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t67 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l7 + 1051) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
$t69 = ($t67 !== $t68);
if ($t69) { break 1; }
if (($addr = $l7 + 1408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t70 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l7 + 968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t71 = \ord($__bloodpdfEngineM[$addr]);
$t72 = ($t70 !== $t71);
if ($t72) { break 1; }
$t73 = F164::run($l31, $l32);
$t74 = (($t73 & 1) === 0);
if ($t74) { break 1; }
$t75 = F164::run($l30, $l29);
$l12 = $t75;
F1065::run($l16);
$t76 = (($l12 & 1) === 0);
if ($t76) { break 2; }
do {
do {
$l14 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$t77 = (($l10 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t77) { break 1; }
if (($addr = $l7 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = !(($l14 ^ \PHP_INT_MIN) < ($t78 ^ \PHP_INT_MIN));
if ($t79) { break 2; }
if (($addr = $l7 + 1944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t80;
$t81 = __loadI32((($l12 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t82 = ($t81 === 4294967295);
if ($t82) { break 4; }
$t83 = __loadI32((($l12 + $l35) & 0xFFFFFFFF));
F133::run(($l7 + 1944) & 0xFFFFFFFF, $t83);
break 5;
} while (false);
F45::run(1285864188, 164);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1285864188, 162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1065::run($l16);
} while (false);
$l42 = $l5;
$l43 = $l20;
do {
do {
do {
if (($addr = $l7 + 1491) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$t85 = $t84;
if ($t85 === 0) { break 3; } elseif ($t85 === 1) { break 1; } elseif ($t85 === 2) { break 2; } else { break 3; }
} while (false);
do {
do {
if (($addr = $l6 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l43 = ($l4 - $t86) - $t87;
$t88 = (((int)(($l43 >= (0.0)))) === 0);
if ($t88) { break 1; }
$t89 = ($l43 != (0.0));
if ($t89) { break 2; }
} while (false);
$l43 = 0.0;
} while (false);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = ($l5 - $t90) - $t91;
break 2;
} while (false);
do {
do {
if (($addr = $l6 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l43 = ((($l4 - $t92) - $t93) - $t94) - $t95;
$t96 = (((int)(($l43 >= (0.0)))) === 0);
if ($t96) { break 1; }
$t97 = ($l43 != (0.0));
if ($t97) { break 2; }
} while (false);
$l43 = 0.0;
} while (false);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = ((($l5 - $t98) - $t99) - $t100) - $t101;
} while (false);
do {
do {
$t102 = (((int)(($l42 >= (0.0)))) === 0);
if ($t102) { break 1; }
$t103 = ($l42 != (0.0));
if ($t103) { break 2; }
} while (false);
$l42 = 0.0;
} while (false);
__fill($__bloodpdfEngineM, ($l7 + 5320) & 0xFFFFFFFF, 0, 288);
do {
do {
do {
do {
do {
do {
do {
do {
$t104 = F378::run($l23, $l34);
$l11 = $t104;
$l14 = $l11 & 255;
$t105 = ($l14 !== 0);
if ($t105) { break 1; }
F1382::run(($l7 + 5632) & 0xFFFFFFFF, $l1, $l34, 1);
if (($addr = $l7 + 5632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t106 = \ord($__bloodpdfEngineM[$addr]);
$t107 = ($t106 === 0);
if ($t107) { break 3; }
do {
do {
do {
if (($addr = $l7 + 5640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
$t109 = $t108;
if ($t109 === 0) { break 2; } elseif ($t109 === 1) { break 1; } else { break 3; }
} while (false);
if (($addr = $l26 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5624, $t110);
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5616, $t111);
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5608, $t112);
F1384::run(($l7 + 5320) & 0xFFFFFFFF, ($l7 + 5608) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t114 = ($t113 < 1);
if ($t114) { break 1; }
F64::run(($l7 + 5608) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 5040) & 0xFFFFFFFF, ($l7 + 5320) & 0xFFFFFFFF, 280);
do {
if (($addr = $l7 + 5600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t115;
$t116 = (($l14 & 255) !== 1);
if ($t116) { break 1; }
$l12 = (((($l14 >> 32) & 4294967295)) & 0xFFFFFFFF);
F1385::run(($l7 + 3528) & 0xFFFFFFFF, ($l7 + 5040) & 0xFFFFFFFF, $l12, 1);
if (($addr = $l7 + 5024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $t117;
$t118 = F2135::run(($l7 + 5040) & 0xFFFFFFFF, $l12, 1246992);
$l13 = $t118;
$t119 = F2135::run(($l7 + 5040) & 0xFFFFFFFF, $l12, 1240312);
$l39 = $t119;
if (($addr = $l7 + 1408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t120 = \ord($__bloodpdfEngineM[$addr]);
$l38 = $t120;
$t121 = ((($l13 | $l39) & 1) === 0);
if ($t121) { break 5; }
$t122 = $l38 & 255;
if ($t122) { break 5; }
F1386::run(($l7 + 3528) & 0xFFFFFFFF);
F337::run(($l7 + 5040) & 0xFFFFFFFF);
break 6;
} while (false);
F337::run(($l7 + 5040) & 0xFFFFFFFF);
break 5;
} while (false);
if (($addr = $l34) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3472, $t123);
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3480, $t124);
if (($addr = $l34 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t125;
__storeI64($l7 + 3488, $l14);
if (($addr = $l7 + 5720) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t126;
$t127 = ($l14 > 0);
if ($t127) { break 5; }
$t128 = ($l14 === -5764607523034234880);
if ($t128) { break 5; }
break 6;
} while (false);
F286::run($l27);
break 3;
} while (false);
$t129 = ($l14 !== 1);
if ($t129) { break 2; }
$l12 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 5;
} while (false);
if (($addr = $l7 + 5016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t130;
if (($addr = $l7 + 5033) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t131 = \ord($__bloodpdfEngineM[$addr]);
$t132 = ($t131) ? $l45 : (($l39 & 1) ? (0.0) : $l42);
$l39 = (int)(($l44 > (0.001)));
$l45 = ($l39) ? $l45 : $t132;
if (($addr = $l7 + 5008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $t133;
if (($addr = $l7 + 5032) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t134 = \ord($__bloodpdfEngineM[$addr]);
$l44 = ($l39) ? $l44 : (($t134) ? $l44 : (($l13 & 1) ? (0.0) : $l43));
do {
do {
do {
$t135 = $l39;
if ($t135) { break 1; }
$l13 = $l38 & 255;
$t136 = $l13;
if ($t136) { break 2; }
} while (false);
F1037::run($l7, $l31, $l43, $l42, $l44, $l45);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = $t137;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l43 = $t138;
break 2;
} while (false);
$t139 = ($l13 !== 3);
if ($t139) { break 1; }
F508::run(($l7 + 32) & 0xFFFFFFFF, $l31, $l43);
F508::run(($l7 + 16) & 0xFFFFFFFF, $l30, $l42);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = (($t141 === 0)) ? $l44 : $t140;
do {
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t143 = (((int)(($t142 === 0))) === 0);
if ($t143) { break 1; }
$l42 = $l45;
break 2;
} while (false);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = \unpack('e', \pack('q', $t144))[1];
} while (false);
do {
$t145 = ($l43 <= (0.0));
if ($t145) { break 1; }
$t146 = ($l42 <= (0.0));
if ($t146) { break 1; }
__storeI64($l7 + 3504, 0);
__storeI64($l7 + 3496, 0);
__storeF64($l7 + 3520, $l42);
__storeF64($l7 + 3512, $l43);
__copy($__bloodpdfEngineM, ($l7 + 1992) & 0xFFFFFFFF, ($l7 + 3528) & 0xFFFFFFFF, 1480);
__storeI328($l7 + 3528, 0);
F1386::run(($l7 + 3528) & 0xFFFFFFFF);
F1387::run($l28, $l1, $l2, ($l7 + 5040) & 0xFFFFFFFF, $l12, ($l7 + 3496) & 0xFFFFFFFF, 4278190080, ($l7 + 1992) & 0xFFFFFFFF);
F337::run(($l7 + 5040) & 0xFFFFFFFF);
__storeI648((((($l7 + 512) & 0xFFFFFFFF) + 55) & 0xFFFFFFFF), 0);
__storeI6416($l37, 0);
__storeI6432($l7 + 561, 0);
__storeI328($l7 + 560, 0);
__storeF64($l7 + 552, $l42);
__storeF64($l7 + 544, $l43);
__storeI328($l7 + 512, 1);
__copy($__bloodpdfEngineM, ($l7 + 3528) & 0xFFFFFFFF, $l25, 55);
break 6;
} while (false);
F1386::run(($l7 + 3528) & 0xFFFFFFFF);
F337::run(($l7 + 5040) & 0xFFFFFFFF);
} while (false);
__storeI328($l7 + 512, 0);
break 5;
} while (false);
F73::run(($l7 + 3472) & 0xFFFFFFFF);
if (($addr = $l7 + 3488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t147;
} while (false);
if (($addr = $l7 + 3472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 3476) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 3480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F381::run($l23, $t148, $t149, $t150, $l14, $l12);
F621::run($l22, $l26);
} while (false);
if (($addr = $l1 + 3128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t152;
F1106::run(($l7 + 512) & 0xFFFFFFFF, $l12, $l31, $l43, $l42, (($l14 === 0)) ? 1298688 : $t151, $l14);
if (($addr = $l7 + 512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t153 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t153;
__copy($__bloodpdfEngineM, ($l7 + 3528) & 0xFFFFFFFF, $l25, 55);
$t154 = ($l12 === 0);
if ($t154) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 568) & 0xFFFFFFFF, $l24, 48);
if (($addr = $l7 + 1976) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F133::run(($l7 + 1944) & 0xFFFFFFFF, $t155);
$t156 = F74::run(($l7 + 1968) & 0xFFFFFFFF, 48, 2571728377);
__copy($__bloodpdfEngineM, $t156, ($l7 + 568) & 0xFFFFFFFF, 48);
break 2;
} while (false);
F133::run(($l7 + 1944) & 0xFFFFFFFF, 4294967295);
} while (false);
__copy($__bloodpdfEngineM, $l16, ($l7 + 1056) & 0xFFFFFFFF, 440);
$l13 = 1;
} while (false);
__storeI328($l7 + 1496, $l13);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l9 = ($l9 + 440) & 0xFFFFFFFF;
$l35 = ($l35 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 48);
break 2;
} while (false);
F48::run(1285864188, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 5744) & 0xFFFFFFFF;
}
}
