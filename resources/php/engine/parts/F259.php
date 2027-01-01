<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F259 {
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
$l4 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ((5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 21);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1055335);
__storeI328($l0, 1);
break 2;
} while (false);
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t1;
$t2 = (($l5 & 15) === 8);
if ($t2) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 35);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1059268);
__storeI328($l0, 1);
break 2;
} while (false);
do {
$t3 = __loadI328U((($l1 + 1) & 0xFFFFFFFF));
$t4 = ($l5 << (8 & 31)) & 0xFFFFFFFF;
$l5 = $t3;
$t5 = ((__remu(($t4 | $l5), 31)) === 0);
if ($t5) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 28);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1055012);
__storeI328($l0, 1);
break 2;
} while (false);
do {
$t6 = (($l5 & 32) === 0);
if ($t6) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 42);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1089339);
__storeI328($l0, 1);
break 2;
} while (false);
__storeI64($l4 + 224, 0);
__storeI64($l4 + 240, 0);
__storeI64($l4 + 248, 0);
$l6 = (\is_int($v64 = $l2 + -6) ? $v64 : __add64($l2, -6));
__storeI64($l4 + 232, $l6);
$l7 = __add64(($l6 << (1 & 63)), 64);
$l8 = ((($l3 ^ \PHP_INT_MIN) < (134217728 ^ \PHP_INT_MIN))) ? $l3 : 134217728;
F97::run(($l4 + 200) & 0xFFFFFFFF, ((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l7 : $l8);
$l9 = ($l1 + 6) & 0xFFFFFFFF;
$l10 = ($l1 + 2) & 0xFFFFFFFF;
$l11 = 0;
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
do {
do {
do {
$t7 = $l11;
if ($t7) { break 1; }
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 1);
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
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = $t8;
if ($t9) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 2);
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = $t11;
if ($t12) { break 2; }
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t14 = $t13;
if ($t14 === 0) { break 3; } elseif ($t14 === 1) { break 5; } elseif ($t14 === 2) { break 14; } else { break 4; }
} while (false);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t15;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t17;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t18;
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 === 0);
if ($t20) { break 22; }
$t21 = __loadI6432U($l4 + 200);
F85::run($t21);
break 22;
} while (false);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t22;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t23;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t24;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t25;
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 === 0);
if ($t27) { break 21; }
$t28 = __loadI6432U($l4 + 200);
F85::run($t28);
break 21;
} while (false);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t29;
$l5 = ($l9 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 244) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = (0 - ($t30 & 4294967288)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l13 === 0);
if ($t31) { break 2; }
$l7 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$t32 = (($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t32) { break 11; }
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$l3 = $l7;
continue 1;
}
} while (false);
__storeI64($l4 + 240, 0);
$l14 = (\is_int($v64 = $l3 + 4) ? $v64 : __add64($l3, 4));
$t33 = (($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t33) { break 8; }
do {
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t34;
$t35 = !(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t35) { break 1; }
do {
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = (((int)(($t36 === 0))) === 0);
if ($t37) { break 1; }
$l7 = 0;
$l13 = 1055969;
$l10 = 0;
$l3 = 30;
break 21;
} while (false);
$t38 = __loadI6432U($l4 + 200);
F85::run($t38);
$l3 = 30;
$l10 = 0;
$l13 = 1055969;
break 16;
} while (false);
$t39 = !(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t39) { break 7; }
$l7 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$t40 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t40) { break 6; }
$l16 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
$t41 = !(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t41) { break 5; }
$l17 = (\is_int($v64 = $l3 + 3) ? $v64 : __add64($l3, 3));
$t42 = !(($l17 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t42) { break 4; }
do {
$t43 = __loadI648U((($l10 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t44 = __loadI648U((($l10 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t45 = __loadI648U((($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l16 = $t45 << (8 & 63);
$t46 = __loadI648U((($l10 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l17 = $t46;
$l7 = $l16 | $l17;
$t47 = (((($t43 << (8 & 63)) | $t44) ^ $l7) === 65535);
if ($t47) { break 1; }
do {
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = (((int)(($t48 === 0))) === 0);
if ($t49) { break 1; }
$l7 = 0;
$l13 = 1056245;
break 20;
} while (false);
$t50 = __loadI6432U($l4 + 200);
F85::run($t50);
$l3 = 35;
$l10 = 0;
$l13 = 1056245;
break 16;
} while (false);
do {
$l18 = (\is_int($v64 = $l7 + $l14) ? $v64 : __add64($l7, $l14));
$t51 = !(($l15 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t51) { break 1; }
do {
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = (((int)(($t52 === 0))) === 0);
if ($t53) { break 1; }
$l7 = 0;
$l13 = 1050558;
break 19;
} while (false);
$t54 = __loadI6432U($l4 + 200);
F85::run($t54);
$l3 = 34;
$l10 = 0;
$l13 = 1050558;
break 16;
} while (false);
do {
do {
$t55 = (($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t55) { break 1; }
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t57 = __ltu64(((\is_int($v64 = $l8 - $l7) ? $v64 : __sub64($l8, $l7))), $t56);
if ($t57) { break 1; }
$l14 = (\is_int($v64 = $l16 + $l17) ? $v64 : __add64($l16, $l17));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = ($l14 === $l7);
if ($t58) { break 3; }
$t59 = !__ltu64((__add64(((\is_int($v64 = $l3 + $l7) ? $v64 : __add64($l3, $l7))), 4)), $l6);
if ($t59) { break 6; }
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t60;
$t61 = F74::run(($l4 + 200) & 0xFFFFFFFF, 1, 467938595);
__storeI328($t61, $l13);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 1;
}
} while (false);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = ($t62 === 0);
if ($t63) { break 17; }
$t64 = __loadI6432U($l4 + 200);
F85::run($t64);
break 15;
} while (false);
__storeI64($l4 + 224, $l18);
$l11 = $l12;
continue 13;
} while (false);
$l7 = 0;
$l13 = 1088086;
$l10 = 0;
$l3 = 28;
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t66 = ($t65 === 0);
if ($t66) { break 19; }
$t67 = __loadI6432U($l4 + 200);
F85::run($t67);
break 19;
} while (false);
$t68 = F292::run(288, 1, 467938595);
$l7 = $t68;
$l13 = ($l7 & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, $l13, 8, 288);
$l5 = ($l13 + 144) & 0xFFFFFFFF;
$l3 = 112;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t69 = ($l3 !== 0);
if ($t69) { break 1; }
$l5 = ($l13 + 256) & 0xFFFFFFFF;
$l3 = 24;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t70 = ($l3 === 0);
if ($t70) { break 2; }
__storeI328($l5, 7);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F893::run(($l4 + 72) & 0xFFFFFFFF, $l13, 288, 288);
F85::run($l7 & 4294967295);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 192, $t71);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 184, $t72);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 176, $t73);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 168, $t74);
$t75 = F292::run(32, 1, 467938595);
$l3 = $t75;
$l5 = ($l3 & 0xFFFFFFFF);
__storeI64($l5 + 24, 361700864190383365);
__storeI64($l5 + 16, 361700864190383365);
__storeI64($l5 + 8, 361700864190383365);
__storeI64($l5, 361700864190383365);
F893::run(($l4 + 40) & 0xFFFFFFFF, $l5, 32, 32);
F85::run($l3 & 4294967295);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 160, $t76);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 152, $t77);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 144, $t78);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 136, $t79);
break 12;
} while (false);
__storeI328($l5, 9);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(233969297, 215);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(233969297, 156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(233969297, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(233969297, 138);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(233969297, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 95);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t80;
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t81;
if (($addr = $l4 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t82;
if (($addr = $l4 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t83;
break 11;
} while (false);
__storeI32($l4 + 96, 1);
__storeI32($l4 + 64, 1);
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 168, 0);
__storeI64($l4 + 176, 0);
__storeI64($l4 + 184, 0);
__storeI64($l4 + 40, 0);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 56, 0);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 144, 0);
__storeI64($l4 + 152, 0);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 192, $t84);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 160, $t85);
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 5);
do {
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
$t87 = ($t86 === 0);
if ($t87) { break 1; }
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t88;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t89;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t90;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t91;
F1941::run(($l4 + 40) & 0xFFFFFFFF);
F1941::run(($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t93 = ($t92 === 0);
if ($t93) { break 10; }
$t94 = __loadI6432U($l4 + 200);
F85::run($t94);
break 10;
} while (false);
do {
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t95;
$l19 = ($l5 + 257) & 0xFFFFFFFF;
$t96 = ($l19 < $l5);
if ($t96) { break 1; }
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 5);
do {
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
$t98 = ($t97 === 0);
if ($t98) { break 1; }
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t99;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t100;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t101;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t102;
F1941::run(($l4 + 40) & 0xFFFFFFFF);
F1941::run(($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t104 = ($t103 === 0);
if ($t104) { break 11; }
$t105 = __loadI6432U($l4 + 200);
F85::run($t105);
break 11;
} while (false);
do {
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t106 + 1) & 0xFFFFFFFF;
$t107 = ($l5 === 0);
if ($t107) { break 1; }
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 4);
do {
do {
do {
do {
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
$t109 = $t108;
if ($t109) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t110;
$l13 = ($l20 + 4) & 0xFFFFFFFF;
$t111 = ($l13 < $l20);
if ($t111) { break 4; }
$l18 = $l19;
$l17 = $l5;
$t112 = F267::run(19, 1, 467938595);
$l14 = $t112;
$l20 = ($l14 & 0xFFFFFFFF);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t113 = ($l13 === $l5);
if ($t113) { break 4; }
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 3);
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t114 = \ord($__bloodpdfEngineM[$addr]);
$t115 = $t114;
if ($t115) { break 3; }
$t116 = __loadI328U(((((($l5 < 18)) ? $l5 : 18) + 1243768) & 0xFFFFFFFF));
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328((($l20 + $t116) & 0xFFFFFFFF), $t117);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t118;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t119;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t120;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t121;
F1941::run(($l4 + 40) & 0xFFFFFFFF);
F1941::run(($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t123 = ($t122 === 0);
if ($t123) { break 14; }
$t124 = __loadI6432U($l4 + 200);
F85::run($t124);
break 14;
} while (false);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t125;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t126;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t127;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t128;
F85::run($l14 & 4294967295);
F1941::run(($l4 + 40) & 0xFFFFFFFF);
F1941::run(($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t130 = ($t129 === 0);
if ($t130) { break 12; }
$t131 = __loadI6432U($l4 + 200);
F85::run($t131);
break 12;
} while (false);
F893::run(($l4 + 104) & 0xFFFFFFFF, $l20, 19, 19);
F85::run($l14 & 4294967295);
do {
do {
$l15 = (\is_int($v64 = $l17 + $l18) ? $v64 : __add64($l17, $l18));
$l21 = (int)(($l15 === 0));
$t132 = ($l21 === 0);
if ($t132) { break 1; }
$l20 = 0;
$l22 = 1298688;
break 2;
} while (false);
$t133 = F267::run($l15, 1, 467938595);
$l22 = ($t133 & 0xFFFFFFFF);
$l20 = $l22;
} while (false);
$l23 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t134 = !(($l14 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t134) { break 1; }
F1942::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, ($l4 + 104) & 0xFFFFFFFF);
do {
do {
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t135 = \ord($__bloodpdfEngineM[$addr]);
$t136 = $t135;
if ($t136) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t137;
$t138 = ($l5 >= 16);
if ($t138) { break 2; }
__storeI328((($l20 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 7;
} while (false);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t139;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t140;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t141;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t142;
F85::run($l20);
F1941::run(($l4 + 104) & 0xFFFFFFFF);
F1941::run(($l4 + 40) & 0xFFFFFFFF);
F1941::run(($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t144 = ($t143 === 0);
if ($t144) { break 17; }
$t145 = __loadI6432U($l4 + 200);
F85::run($t145);
break 17;
} while (false);
do {
do {
do {
do {
do {
$t146 = ($l5 + 4294967280) & 0xFFFFFFFF;
if ($t146 === 0) { break 1; } elseif ($t146 === 1) { break 2; } elseif ($t146 === 2) { break 5; } else { break 3; }
} while (false);
do {
$t147 = ($l14 !== 0);
if ($t147) { break 1; }
F85::run($l20);
F1941::run(($l4 + 104) & 0xFFFFFFFF);
F1941::run(($l4 + 40) & 0xFFFFFFFF);
F1941::run(($l4 + 72) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t149 = (((int)(($t148 === 0))) === 0);
if ($t149) { break 1; }
$l7 = 0;
$l13 = 1052190;
break 20;
} while (false);
$t150 = __loadI6432U($l4 + 200);
F85::run($t150);
$l3 = 34;
$l10 = 0;
$l13 = 1052190;
break 17;
} while (false);
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 2);
do {
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t151 = \ord($__bloodpdfEngineM[$addr]);
$t152 = $t151;
if ($t152) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t153;
$l24 = ($l5 + 3) & 0xFFFFFFFF;
$t154 = ($l24 < $l5);
if ($t154) { break 7; }
$l13 = ($l14 & 0xFFFFFFFF);
$l5 = ($l20 + $l13) & 0xFFFFFFFF;
$t155 = __loadI328U((($l23 + $l13) & 0xFFFFFFFF));
$l13 = $t155;
$l16 = $l24;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = (\is_int($v64 = $l14 + $l3) ? $v64 : __add64($l14, $l3));
$t156 = !(($l3 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t156) { break 5; }
$t157 = !(($l7 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t157) { break 5; }
__storeI328($l5, $l13);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t158;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t159;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t160;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t161;
F85::run($l20);
F1941::run(($l4 + 104) & 0xFFFFFFFF);
F1941::run(($l4 + 40) & 0xFFFFFFFF);
F1941::run(($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t163 = ($t162 === 0);
if ($t163) { break 20; }
$t164 = __loadI6432U($l4 + 200);
F85::run($t164);
break 20;
} while (false);
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 3);
do {
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t165 = \ord($__bloodpdfEngineM[$addr]);
$t166 = $t165;
if ($t166) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t167;
$l13 = ($l5 + 3) & 0xFFFFFFFF;
$t168 = ($l13 < $l5);
if ($t168) { break 7; }
$l3 = (\is_int($v64 = $l14 + $l13) ? $v64 : __add64($l14, $l13));
$l14 = ((($l3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l3 : $l15;
continue 9;
} while (false);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t169;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t170;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t171;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t172;
F85::run($l20);
F1941::run(($l4 + 104) & 0xFFFFFFFF);
F1941::run(($l4 + 40) & 0xFFFFFFFF);
F1941::run(($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t174 = ($t173 === 0);
if ($t174) { break 19; }
$t175 = __loadI6432U($l4 + 200);
F85::run($t175);
break 19;
} while (false);
F85::run($l20);
F1941::run(($l4 + 104) & 0xFFFFFFFF);
F1941::run(($l4 + 40) & 0xFFFFFFFF);
F1941::run(($l4 + 72) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t177 = (((int)(($t176 === 0))) === 0);
if ($t177) { break 1; }
$l7 = 0;
$l13 = 1055474;
break 17;
} while (false);
$t178 = __loadI6432U($l4 + 200);
F85::run($t178);
$l3 = 34;
$l10 = 0;
$l13 = 1055474;
break 14;
} while (false);
$l14 = $l7;
continue 6;
} while (false);
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 7);
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t179 = \ord($__bloodpdfEngineM[$addr]);
$t180 = ($t179 === 0);
if ($t180) { break 4; }
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t181;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t182;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t183;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t184;
F85::run($l20);
F1941::run(($l4 + 104) & 0xFFFFFFFF);
F1941::run(($l4 + 40) & 0xFFFFFFFF);
F1941::run(($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t186 = ($t185 === 0);
if ($t186) { break 16; }
$t187 = __loadI6432U($l4 + 200);
F85::run($t187);
break 16;
} while (false);
F1941::run(($l4 + 104) & 0xFFFFFFFF);
F893::run(($l4 + 168) & 0xFFFFFFFF, $l22, $l15, $l18);
F1941::run(($l4 + 72) & 0xFFFFFFFF);
F893::run(($l4 + 8) & 0xFFFFFFFF, ($l22 + $l19) & 0xFFFFFFFF, $l17, $l17);
do {
$t188 = $l21;
if ($t188) { break 1; }
F85::run($l20);
} while (false);
F1941::run(($l4 + 40) & 0xFFFFFFFF);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 160, $t189);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 152, $t190);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 144, $t191);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 136, $t192);
break 8;
} while (false);
F45::run(233969297, 394);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 443);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t193;
$l13 = ($l5 + 11) & 0xFFFFFFFF;
$t194 = ($l13 < $l5);
if ($t194) { break 1; }
$l3 = (\is_int($v64 = $l14 + $l13) ? $v64 : __add64($l14, $l13));
$l14 = ((($l3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l3 : $l15;
continue 2;
} while (false);
break;
}
F45::run(233969297, 468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F1942::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, ($l4 + 168) & 0xFFFFFFFF);
do {
do {
do {
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t195 = \ord($__bloodpdfEngineM[$addr]);
$t196 = $t195;
if ($t196) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t197;
$t198 = ($l5 >= 256);
if ($t198) { break 3; }
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t200 = (($t199 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t200) { break 2; }
F1941::run(($l4 + 136) & 0xFFFFFFFF);
F1941::run(($l4 + 168) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t202 = ($t201 === 0);
if ($t202) { break 11; }
$t203 = __loadI6432U($l4 + 200);
F85::run($t203);
break 9;
} while (false);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t204;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t205;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t206;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t207;
F1941::run(($l4 + 136) & 0xFFFFFFFF);
F1941::run(($l4 + 168) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t209 = ($t208 === 0);
if ($t209) { break 13; }
$t210 = __loadI6432U($l4 + 200);
F85::run($t210);
break 13;
} while (false);
$t211 = F74::run(($l4 + 200) & 0xFFFFFFFF, 1, 467938595);
__storeI328($t211, $l5);
continue 2;
} while (false);
$t212 = ($l5 === 256);
if ($t212) { break 4; }
do {
$l13 = ($l5 + 4294967039) & 0xFFFFFFFF;
$t213 = ($l13 < 29);
if ($t213) { break 1; }
F1941::run(($l4 + 136) & 0xFFFFFFFF);
F1941::run(($l4 + 168) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t215 = (((int)(($t214 === 0))) === 0);
if ($t215) { break 1; }
$l7 = 0;
$l13 = 1055509;
$l10 = 0;
$l3 = 29;
break 13;
} while (false);
$t216 = __loadI6432U($l4 + 200);
F85::run($t216);
$l3 = 29;
$l10 = 0;
$l13 = 1055509;
break 8;
} while (false);
do {
do {
$t217 = ($l13 > 28);
if ($t217) { break 1; }
$l20 = 0;
$t218 = ((1 << ($l13 & 31)) & 0xFFFFFFFF) & 268435711;
if ($t218) { break 2; }
} while (false);
$l20 = (($l5 + 4294967035) & 0xFFFFFFFF) >> (2 & 31);
} while (false);
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, $l20);
do {
do {
do {
do {
do {
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t219 = \ord($__bloodpdfEngineM[$addr]);
$t220 = $t219;
if ($t220) { break 1; }
$t221 = __loadI3216U(((((((($l13 < 28)) ? $l13 : 28) << (1 & 31)) & 0xFFFFFFFF) + 1225664) & 0xFFFFFFFF));
$l5 = $t221;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($l5 + $t222) & 0xFFFFFFFF;
$t223 = ($l13 < $l5);
if ($t223) { break 5; }
F1942::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, ($l4 + 136) & 0xFFFFFFFF);
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t224 = \ord($__bloodpdfEngineM[$addr]);
$t225 = $t224;
if ($t225) { break 2; }
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t226;
$t227 = ($l5 <= 29);
if ($t227) { break 4; }
F1941::run(($l4 + 136) & 0xFFFFFFFF);
F1941::run(($l4 + 168) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t229 = (((int)(($t228 === 0))) === 0);
if ($t229) { break 3; }
$l7 = 0;
$l13 = 1055539;
$l10 = 0;
$l3 = 31;
break 16;
} while (false);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t230;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t231;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t232;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t233;
F1941::run(($l4 + 136) & 0xFFFFFFFF);
F1941::run(($l4 + 168) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t235 = ($t234 === 0);
if ($t235) { break 15; }
$t236 = __loadI6432U($l4 + 200);
F85::run($t236);
break 15;
} while (false);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t237;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t238;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t239;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t240;
F1941::run(($l4 + 136) & 0xFFFFFFFF);
F1941::run(($l4 + 168) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t242 = ($t241 === 0);
if ($t242) { break 14; }
$t243 = __loadI6432U($l4 + 200);
F85::run($t243);
break 14;
} while (false);
$t244 = __loadI6432U($l4 + 200);
F85::run($t244);
$l3 = 31;
$l10 = 0;
$l13 = 1055539;
break 9;
} while (false);
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, (($l5 < 4)) ? 0 : ((($l5 + 4294967294) & 0xFFFFFFFF) >> (1 & 31)));
do {
do {
do {
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t245 = \ord($__bloodpdfEngineM[$addr]);
$t246 = $t245;
if ($t246) { break 1; }
$t247 = __loadI3216U((((($l5 << (1 & 31)) & 0xFFFFFFFF) + 1243788) & 0xFFFFFFFF));
$l20 = $t247;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l20 + $t248) & 0xFFFFFFFF;
$t249 = ($l5 < $l20);
if ($t249) { break 6; }
$t250 = ($l5 === 0);
if ($t250) { break 2; }
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t251;
$l7 = $l5;
$t252 = (($l14 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t252) { break 2; }
do {
$l3 = $l13;
$t253 = (($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t253) { break 1; }
$t254 = !__ltu64(((\is_int($v64 = $l8 - $l3) ? $v64 : __sub64($l8, $l3))), $l14);
if ($t254) { break 4; }
} while (false);
F1941::run(($l4 + 136) & 0xFFFFFFFF);
F1941::run(($l4 + 168) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t256 = ($t255 === 0);
if ($t256) { break 12; }
$t257 = __loadI6432U($l4 + 200);
F85::run($t257);
break 10;
} while (false);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t258;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t259;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t260;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t261;
F1941::run(($l4 + 136) & 0xFFFFFFFF);
F1941::run(($l4 + 168) & 0xFFFFFFFF);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t263 = ($t262 === 0);
if ($t263) { break 14; }
$t264 = __loadI6432U($l4 + 200);
F85::run($t264);
break 14;
} while (false);
F1941::run(($l4 + 136) & 0xFFFFFFFF);
F1941::run(($l4 + 168) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t266 = (((int)(($t265 === 0))) === 0);
if ($t266) { break 1; }
$l7 = 0;
$l13 = 1053158;
$l10 = 0;
$l3 = 36;
break 14;
} while (false);
$t267 = __loadI6432U($l4 + 200);
F85::run($t267);
$l3 = 36;
$l10 = 0;
$l13 = 1053158;
break 9;
} while (false);
$l7 = (\is_int($v64 = $l14 - $l7) ? $v64 : __sub64($l14, $l7));
$l5 = ((($l14 & 0xFFFFFFFF)) - $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t268 = ($l3 === 0);
if ($t268) { continue 3; }
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t270 = !(($l7 ^ \PHP_INT_MIN) < ($t269 ^ \PHP_INT_MIN));
if ($t270) { break 5; }
if (($addr = $l4 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t272 = __loadI328U((($t271 + $l5) & 0xFFFFFFFF));
$l13 = $t272;
$t273 = F74::run(($l4 + 200) & 0xFFFFFFFF, 1, 467938595);
__storeI328($t273, $l13);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 1;
}
} while (false);
break;
}
F45::run(233969297, 565);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 593);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(233969297, 635);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1941::run(($l4 + 136) & 0xFFFFFFFF);
F1941::run(($l4 + 168) & 0xFFFFFFFF);
$l11 = $l12;
continue 1;
}
} while (false);
$l3 = 35;
$l10 = 0;
$l13 = 1057175;
} while (false);
$l7 = 0;
break 4;
} while (false);
$l7 = 0;
$l13 = 1057175;
break 2;
} while (false);
$l10 = 0;
$l3 = 34;
break 2;
} while (false);
$l10 = 0;
$l3 = 35;
} while (false);
$t274 = $l11;
if ($t274) { break 2; }
} while (false);
__storeI64($l0 + 24, $l7);
__storeI64($l0 + 16, $l3);
__storeI32($l0 + 12, $l10);
__storeI32($l0 + 8, $l13);
__storeI328($l0, 1);
break 2;
} while (false);
$t275 = __loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l5 = $t275;
do {
$t276 = F1683::run((($l3 === 0)) ? 1298688 : $l13, $l3);
$t277 = ($t276 === (((($l5 ^ (__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l5, 32 - (8 & 31)))));
if ($t277) { break 1; }
do {
$t278 = ($l7 === 0);
if ($t278) { break 1; }
F85::run($l13);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 31);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1056589);
__storeI328($l0, 1);
break 2;
} while (false);
__storeI64($l0 + 24, $l7);
__storeI64($l0 + 16, $l3);
__storeI32($l0 + 12, $l10);
__storeI32($l0 + 8, $l13);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 256) & 0xFFFFFFFF;
}
}
