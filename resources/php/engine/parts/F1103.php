<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1103 {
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
$l4 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F688::run(($l4 + 120) & 0xFFFFFFFF, $l2, 44);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l4 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
do {
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$t3 = ($l7 === 0);
if ($t3) { break 1; }
$l8 = ($l0 + 1080) & 0xFFFFFFFF;
$l9 = ($l0 + 1232) & 0xFFFFFFFF;
if (($addr = $l0 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t4;
$l11 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l12 = ((($l4 + 264) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l13 = ((($l4 + 312) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
if (($addr = $l0 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t5;
$l2 = 4294967160;
$l15 = ($l1 + 4294967260) & 0xFFFFFFFF;
$l16 = (int)(($l1 === 4294967294));
$l17 = (int)(($l1 === 158));
$l18 = ($l0 + 3034) & 0xFFFFFFFF;
$l19 = 0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l11 === $l20);
if ($t6) { break 2; }
$l1 = ($l6 + (__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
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
$t7 = $l15;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 3; } elseif ($t7 === 2) { break 4; } else { break 1; }
} while (false);
$t8 = $l16;
if ($t8) { break 5; }
$t9 = ($l17 === 0);
if ($t9) { break 12; }
F65::run(($l4 + 48) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t10;
__storeI64($l4 + 232, $l21);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 224, $t11);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 216, $t12);
F670::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t13;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t14;
if (($addr = $l4 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t15;
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t16;
do {
$t17 = ($l21 < 1);
if ($t17) { break 1; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 200, $l23);
__storeI32($l4 + 196, $l1);
__storeI32($l4 + 192, $l24);
__storeI64($l4 + 208, $l22);
$t18 = F1061::run(($l4 + 192) & 0xFFFFFFFF);
$l1 = $t18 & 255;
do {
$t19 = ($l22 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 192) & 0xFFFFFFFF);
} while (false);
$t20 = ($l1 === 3);
if ($t20) { break 12; }
$t21 = (((int)(($l20 === 0))) === 0);
if ($t21) { break 4; }
__storeI328($l0 + 3110, $l1);
break 12;
} while (false);
F1064::run(($l4 + 360) & 0xFFFFFFFF, $l1, $l3);
$t22 = ($l20 === 0);
if ($t22) { break 9; }
$t23 = __ltu64(((\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1))), $l10);
if ($t23) { break 10; }
F48::run(936793786, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1063::run(($l4 + 312) & 0xFFFFFFFF, $l1, $l3, 0.0);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t24);
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t25);
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t26);
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 280, $t27);
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 272, $t28);
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 264, $t29);
$t30 = ($l20 === 0);
if ($t30) { break 6; }
$t31 = __ltu64(((\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1))), $l10);
if ($t31) { break 7; }
F48::run(936793786, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F670::run($l4, $l1);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 256, $t32);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 248, $t33);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 240, $t34);
$t35 = F1057::run(($l4 + 240) & 0xFFFFFFFF);
$l22 = $t35;
do {
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 < 1);
if ($t37) { break 1; }
F64::run(($l4 + 240) & 0xFFFFFFFF);
} while (false);
$t38 = (($l22 & 255) !== 1);
if ($t38) { break 9; }
$l1 = (($l22 & 0xFFFFFFFF)) >> (8 & 31);
do {
$t39 = (((int)(($l20 === 0))) === 0);
if ($t39) { break 1; }
__storeI3216($l0 + 3032, $l1);
__storeI328($l18, $l1 >> (16 & 31));
break 10;
} while (false);
$t40 = __ltu64(((\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1))), $l10);
if ($t40) { break 4; }
F48::run(936793786, 97);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t41 = __ltu64(((\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1))), $l10);
if ($t41) { break 2; }
F48::run(936793786, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F65::run(($l4 + 96) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t42;
__storeI64($l4 + 184, $l21);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 176, $t43);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 168, $t44);
F670::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t45;
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t46;
if (($addr = $l4 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t47;
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t48;
do {
$t49 = ($l21 < 1);
if ($t49) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 152, $l23);
__storeI32($l4 + 148, $l1);
__storeI32($l4 + 144, $l24);
__storeI64($l4 + 160, $l22);
$t50 = F1904::run(($l4 + 144) & 0xFFFFFFFF);
$l1 = $t50 & 255;
do {
$t51 = ($l22 < 1);
if ($t51) { break 1; }
F64::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
$t52 = ($l1 === 4);
if ($t52) { break 7; }
do {
$t53 = (((int)(($l20 === 0))) === 0);
if ($t53) { break 1; }
__storeI328($l0 + 3109, $l1);
break 8;
} while (false);
do {
$t54 = __ltu64(((\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1))), $l10);
if ($t54) { break 1; }
F48::run(936793786, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l0 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t56 = ($t55 !== 0);
if ($t56) { break 1; }
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l10);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l14);
F2354::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
if (($addr = $l4 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t57;
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t58;
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2544, $t59);
__storeI64($l0 + 2536, $l10);
__storeI32($l0 + 2532, 0);
__storeI32($l0 + 2528, $l14);
} while (false);
__storeI328((((($l14 + $l2) & 0xFFFFFFFF) + 132) & 0xFFFFFFFF), $l1);
break 7;
} while (false);
do {
if (($addr = $l0 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t61 = ($t60 !== 0);
if ($t61) { break 1; }
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l10);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l14);
F2354::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
if (($addr = $l4 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t62;
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t63;
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2544, $t64);
__storeI64($l0 + 2536, $l10);
__storeI32($l0 + 2532, 0);
__storeI32($l0 + 2528, $l14);
} while (false);
__storeI328((((($l14 + $l2) & 0xFFFFFFFF) + 131) & 0xFFFFFFFF), $l1);
break 6;
} while (false);
do {
if (($addr = $l0 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t66 = ($t65 !== 0);
if ($t66) { break 1; }
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l10);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l14);
F2354::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
if (($addr = $l4 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t67;
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t68;
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2544, $t69);
__storeI64($l0 + 2536, $l10);
__storeI32($l0 + 2532, 0);
__storeI32($l0 + 2528, $l14);
} while (false);
$l24 = ($l14 + $l2) & 0xFFFFFFFF;
__storeI328((($l24 + 130) & 0xFFFFFFFF), $l1 >> (16 & 31));
__storeI3216((($l24 + 128) & 0xFFFFFFFF), $l1);
break 5;
} while (false);
__copy($__bloodpdfEngineM, $l9, ($l4 + 264) & 0xFFFFFFFF, 48);
break 4;
} while (false);
do {
if (($addr = $l0 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = ($t70 !== 0);
if ($t71) { break 1; }
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l10);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l14);
F2354::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
if (($addr = $l4 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t72;
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t73;
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2544, $t74);
__storeI64($l0 + 2536, $l10);
__storeI32($l0 + 2532, 0);
__storeI32($l0 + 2528, $l14);
} while (false);
__copy($__bloodpdfEngineM, ((($l14 + $l2) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF, ($l4 + 264) & 0xFFFFFFFF, 48);
break 3;
} while (false);
__copy($__bloodpdfEngineM, $l8, ($l4 + 360) & 0xFFFFFFFF, 56);
break 2;
} while (false);
do {
if (($addr = $l0 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t76 = ($t75 !== 0);
if ($t76) { break 1; }
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l10);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l14);
F2354::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
if (($addr = $l4 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t77;
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t78;
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2544, $t79);
__storeI64($l0 + 2536, $l10);
__storeI32($l0 + 2532, 0);
__storeI32($l0 + 2528, $l14);
} while (false);
__copy($__bloodpdfEngineM, ($l14 + $l2) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF, 56);
} while (false);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
$l19 = (($l19 === $l7)) ? 0 : $l19;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l2 = ($l2 + 440) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l6, $l7, $l5);
$__bloodpdfEngineG0 = ($l4 + 416) & 0xFFFFFFFF;
}
}
