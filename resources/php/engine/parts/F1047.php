<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1047 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l9 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
__storeI64($l9 + 208, 0);
__storeI64($l9 + 200, 463);
$l10 = 0;
__storeI32($l9 + 196, 0);
__storeI32($l9 + 192, 1073229);
do {
$t0 = F63::run(($l9 + 192) & 0xFFFFFFFF, $l4);
$l4 = $t0;
$t1 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) <= __s32(4294967295));
if ($t1) { break 1; }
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
$t2 = $l4;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 1; } elseif ($t2 === 3) { break 1; } elseif ($t2 === 4) { break 1; } elseif ($t2 === 5) { break 1; } elseif ($t2 === 6) { break 1; } elseif ($t2 === 7) { break 4; } elseif ($t2 === 8) { break 5; } elseif ($t2 === 9) { break 6; } elseif ($t2 === 10) { break 2; } elseif ($t2 === 11) { break 2; } elseif ($t2 === 12) { break 2; } elseif ($t2 === 13) { break 2; } elseif ($t2 === 14) { break 2; } elseif ($t2 === 15) { break 2; } elseif ($t2 === 16) { break 2; } elseif ($t2 === 17) { break 2; } elseif ($t2 === 18) { break 2; } elseif ($t2 === 19) { break 2; } elseif ($t2 === 20) { break 2; } elseif ($t2 === 21) { break 2; } elseif ($t2 === 22) { break 3; } elseif ($t2 === 23) { break 3; } elseif ($t2 === 24) { break 3; } elseif ($t2 === 25) { break 3; } elseif ($t2 === 26) { break 3; } elseif ($t2 === 27) { break 3; } else { break 21; }
} while (false);
F1099::run(($l9 + 384) & 0xFFFFFFFF, $l5, $l6, $l7);
do {
do {
do {
do {
do {
do {
do {
$t3 = $l4;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 4; } elseif ($t3 === 4) { break 5; } elseif ($t3 === 5) { break 6; } else { break 7; }
} while (false);
if (($addr = $l9 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t4;
__storeI64($l0 + 8, $l11);
if (($addr = $l9 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t5;
__storeI64($l0, $l12);
__storeI64($l1, $l12);
__storeI64($l1 + 8, $l11);
__storeI64($l2, $l12);
__storeI64($l2 + 8, $l11);
__storeI64($l3, $l12);
__storeI64($l3 + 8, $l11);
break 25;
} while (false);
if (($addr = $l9 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t6;
__storeI64($l3 + 8, $l11);
if (($addr = $l9 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t7;
__storeI64($l3, $l12);
__storeI64($l1, $l12);
__storeI64($l1 + 8, $l11);
break 24;
} while (false);
if (($addr = $l9 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
__storeI64($l0 + 8, $l11);
if (($addr = $l9 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t9;
__storeI64($l0, $l12);
__storeI64($l2, $l12);
__storeI64($l2 + 8, $l11);
break 23;
} while (false);
if (($addr = $l9 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t10);
if (($addr = $l9 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t11);
break 22;
} while (false);
if (($addr = $l9 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t12);
if (($addr = $l9 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t13);
break 21;
} while (false);
if (($addr = $l9 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t14);
if (($addr = $l9 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t15);
break 20;
} while (false);
if (($addr = $l9 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t16);
if (($addr = $l9 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t17);
break 19;
} while (false);
$l10 = ($l4 + 4294967286) & 0xFFFFFFFF;
$l4 = $l10 >> (2 & 31);
do {
do {
do {
do {
$t18 = $l10 & 3;
if ($t18 === 0) { break 1; } elseif ($t18 === 1) { break 2; } elseif ($t18 === 2) { break 3; } elseif ($t18 === 3) { break 4; } else { break 1; }
} while (false);
F2486::run($l0, $l4, $l5, $l6, $l7);
break 21;
} while (false);
F2486::run($l1, $l4, $l5, $l6, $l7);
break 20;
} while (false);
F2486::run($l2, $l4, $l5, $l6, $l7);
break 19;
} while (false);
F2486::run($l3, $l4, $l5, $l6, $l7);
break 18;
} while (false);
F704::run(($l9 + 72) & 0xFFFFFFFF, $l5);
if (($addr = $l9 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t19;
if (($addr = $l9 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t20;
do {
if (($addr = $l9 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t21;
$t22 = __ltu64(-3, ((\is_int($v64 = $l11 + -3) ? $v64 : __add64($l11, -3))));
if ($t22) { break 1; }
F344::run($l5, $l11, $l12);
break 19;
} while (false);
do {
do {
do {
$t23 = ((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t23) { break 1; }
do {
do {
$t24 = ($l11 & 0xFFFFFFFF);
if ($t24 === 0) { break 1; } elseif ($t24 === 1) { break 3; } elseif ($t24 === 2) { break 2; } else { break 1; }
} while (false);
F48::run(327239350, 392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t25 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
$l13 = $t25;
__storeI64($l9 + 232, $l13);
$t26 = __loadI64((($l5 + 32) & 0xFFFFFFFF));
__storeI64($l9 + 224, $t26);
$t27 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
__storeI64($l9 + 216, $t27);
$t28 = ($l13 > 0);
if ($t28) { break 2; }
$t29 = ($l13 === -5764607523034234880);
if ($t29) { break 2; }
break 3;
} while (false);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t30;
__storeI64($l9 + 232, $l13);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 224, $t31);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 216, $t32);
$t33 = ($l13 > 0);
if ($t33) { break 1; }
$t34 = ($l13 !== -5764607523034234880);
if ($t34) { break 2; }
} while (false);
F73::run(($l9 + 216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 256, $t35);
if (($addr = $l9 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 248, $t36);
if (($addr = $l9 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 240, $t37);
do {
do {
$t38 = ($l4 >= 25);
if ($t38) { break 1; }
$l10 = ($l4 + 4294967274) & 0xFFFFFFFF;
$t39 = (($l8 & 1) === 0);
if ($t39) { break 2; }
F2486::run($l1, $l10, $l5, $l6, $l7);
F2486::run($l3, $l10, ($l9 + 240) & 0xFFFFFFFF, $l6, $l7);
if (($addr = $l9 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t40 < 1);
if ($t41) { break 18; }
F64::run(($l9 + 240) & 0xFFFFFFFF);
break 18;
} while (false);
$l10 = ($l4 + 4294967271) & 0xFFFFFFFF;
F2486::run($l0, $l10, $l5, $l6, $l7);
F2486::run($l2, $l10, ($l9 + 240) & 0xFFFFFFFF, $l6, $l7);
if (($addr = $l9 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 < 1);
if ($t43) { break 17; }
F64::run(($l9 + 240) & 0xFFFFFFFF);
break 17;
} while (false);
F2486::run($l3, $l10, $l5, $l6, $l7);
F2486::run($l1, $l10, ($l9 + 240) & 0xFFFFFFFF, $l6, $l7);
if (($addr = $l9 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 < 1);
if ($t45) { break 16; }
F64::run(($l9 + 240) & 0xFFFFFFFF);
break 16;
} while (false);
$l11 = 0;
__storeI64($l9 + 376, 0);
__storeI64($l9 + 368, 0);
__storeI64($l9 + 360, 0);
__storeI64($l9 + 352, 0);
F704::run(($l9 + 144) & 0xFFFFFFFF, $l5);
if (($addr = $l9 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t46;
if (($addr = $l9 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t47;
if (($addr = $l9 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t48;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l4 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l12 === $l11);
if ($t49) { break 2; }
F1098::run(($l9 + 8) & 0xFFFFFFFF, $l10, $l7);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 !== 1);
if ($t51) { continue 1; }
$t52 = !(($l13 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t52) { continue 1; }
break;
}
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((((($l9 + 352) & 0xFFFFFFFF) + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t53);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 2;
} while (false);
break;
}
F344::run($l4, $l12, $l14);
$t54 = ($l13 === 0);
if ($t54) { break 16; }
F934::run(($l9 + 320) & 0xFFFFFFFF, $l13);
if (($addr = $l9 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t55;
$t56 = !(($l14 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t56) { break 3; }
if (($addr = $l9 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t57;
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t58;
if (($addr = $l9 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t59;
__storeI328($l0 + 13, 1);
$t60 = __loadF64((((($l9 + 352) & 0xFFFFFFFF) + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeF64($l0, $t60);
$t61 = !(($l11 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t61) { break 4; }
__storeI328($l1 + 13, 1);
$t62 = __loadF64((((($l9 + 352) & 0xFFFFFFFF) + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeF64($l1, $t62);
$t63 = !(($l12 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t63) { break 5; }
$l10 = 1;
__storeI328($l2 + 13, 1);
$t64 = __loadF64((((($l9 + 352) & 0xFFFFFFFF) + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeF64($l2, $t64);
$t65 = !(($l13 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t65) { break 6; }
__storeI328($l3 + 13, 1);
$t66 = __loadF64((((($l9 + 352) & 0xFFFFFFFF) + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeF64($l3, $t66);
break 17;
} while (false);
__storeI32($l9 + 316, 0);
F704::run(($l9 + 120) & 0xFFFFFFFF, $l5);
$l11 = 0;
if (($addr = $l9 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t67;
if (($addr = $l9 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t68;
if (($addr = $l9 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t69;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l4 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t70 = ($l13 === $l11);
if ($t70) { break 2; }
F670::run(($l9 + 24) & 0xFFFFFFFF, $l10);
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t71;
__storeI64($l9 + 184, $l12);
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 176, $t72);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 168, $t73);
$t74 = F1097::run(($l9 + 168) & 0xFFFFFFFF);
$l7 = $t74 & 255;
do {
$t75 = ($l12 < 1);
if ($t75) { break 1; }
F64::run(($l9 + 168) & 0xFFFFFFFF);
} while (false);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l10 = ($l10 + 24) & 0xFFFFFFFF;
$t76 = ($l7 === 10);
if ($t76) { continue 1; }
$t77 = ((3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t77) { continue 1; }
break;
}
__storeI328((((($l9 + 316) & 0xFFFFFFFF) + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l7);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 2;
} while (false);
break;
}
F344::run($l4, $l13, $l15);
$l10 = 1;
$t78 = ($l14 === 0);
if ($t78) { break 16; }
F934::run(($l9 + 320) & 0xFFFFFFFF, $l14);
if (($addr = $l9 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t79;
$t80 = !(($l14 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t80) { break 6; }
if (($addr = $l9 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t81;
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t82;
if (($addr = $l9 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t83;
$t84 = __loadI328U((((($l9 + 316) & 0xFFFFFFFF) + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328($l0 + 12, $t84);
$t85 = !(($l11 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t85) { break 7; }
$t86 = __loadI328U((((($l9 + 316) & 0xFFFFFFFF) + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328($l1 + 12, $t86);
$t87 = !(($l12 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t87) { break 8; }
$t88 = __loadI328U((((($l9 + 316) & 0xFFFFFFFF) + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328($l2 + 12, $t88);
$t89 = !(($l13 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t89) { break 9; }
$t90 = __loadI328U((((($l9 + 316) & 0xFFFFFFFF) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328($l3 + 12, $t90);
break 16;
} while (false);
$l11 = 0;
__storeI64($l9 + 304, 0);
__storeI64($l9 + 296, 0);
__storeI32($l9 + 292, 0);
F704::run(($l9 + 96) & 0xFFFFFFFF, $l5);
if (($addr = $l9 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t91;
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t92;
if (($addr = $l9 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t93;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l8 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t94 = ($l14 === $l11);
if ($t94) { break 3; }
F670::run(($l9 + 48) & 0xFFFFFFFF, $l10);
if (($addr = $l9 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t95;
__storeI64($l9 + 280, $l12);
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t96;
__storeI64($l9 + 272, $l13);
if (($addr = $l9 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 268, $t97);
if (($addr = $l9 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t98;
__storeI32($l9 + 264, $l4);
$l7 = 0;
do {
$l5 = (int)(($l12 < -6917529027641081856));
$t99 = ((($l5) ? (((($l12 >> 56) & 255)) & 31) : $l13) !== 12);
if ($t99) { break 1; }
$t100 = F21::run(($l5) ? (($l9 + 264) & 0xFFFFFFFF) : $l4, 1053324, 12);
$l7 = (int)(($t100 === 0));
} while (false);
do {
$t101 = ($l12 < 1);
if ($t101) { break 1; }
F64::run(($l9 + 264) & 0xFFFFFFFF);
} while (false);
$l12 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
do {
do {
do {
$t102 = ($l7 === 0);
if ($t102) { break 1; }
$t103 = !(($l15 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t103) { break 2; }
$l10 = 0;
$l11 = $l12;
$l7 = $l6;
break 5;
} while (false);
$t104 = F1092::run($l10, $l6);
$l13 = $t104;
$t105 = (($l13 & 255) !== 1);
if ($t105) { break 1; }
$t106 = (($l15 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t106) { break 2; }
} while (false);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l7 = (((($l13 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
$l10 = 1;
$l11 = $l12;
} while (false);
$l4 = ($l15 & 0xFFFFFFFF);
__storeI328((((($l9 + 292) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF), $l10);
__storeI32((((($l9 + 296) & 0xFFFFFFFF) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
continue 2;
} while (false);
break;
}
F344::run($l8, $l14, $l16);
$l10 = 1;
$t107 = ($l15 === 0);
if ($t107) { break 15; }
F934::run(($l9 + 320) & 0xFFFFFFFF, $l15);
if (($addr = $l9 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t108;
$t109 = !(($l14 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t109) { break 9; }
if (($addr = $l9 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t110;
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t111;
if (($addr = $l9 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t112;
$l7 = ($l14 & 0xFFFFFFFF);
$t113 = __loadI328U((((($l9 + 292) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF));
__storeI328($l0 + 14, $t113);
$t114 = __loadI32((((($l9 + 296) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32($l0 + 8, $t114);
$t115 = !(($l11 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t115) { break 10; }
$l7 = ($l11 & 0xFFFFFFFF);
$t116 = __loadI328U((((($l9 + 292) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF));
__storeI328($l1 + 14, $t116);
$t117 = __loadI32((((($l9 + 296) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32($l1 + 8, $t117);
$t118 = !(($l12 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t118) { break 11; }
$l7 = ($l12 & 0xFFFFFFFF);
$t119 = __loadI328U((((($l9 + 292) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF));
__storeI328($l2 + 14, $t119);
$t120 = __loadI32((((($l9 + 296) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32($l2 + 8, $t120);
$t121 = !(($l13 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t121) { break 12; }
$l7 = ($l13 & 0xFFFFFFFF);
$t122 = __loadI328U((((($l9 + 292) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF));
__storeI328($l3 + 14, $t122);
$t123 = __loadI32((((($l9 + 296) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32($l3 + 8, $t123);
break 15;
} while (false);
F48::run(327239350, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 182);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 282);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 294);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 306);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F344::run($l5, $l11, $l12);
} while (false);
$l10 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l9 + 400) & 0xFFFFFFFF;
return $l10;
}
}
