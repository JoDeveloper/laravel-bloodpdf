<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2488 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 0);
__storeI64($l2 + 56, 0);
$t0 = __loadI6432S($l1 + 52);
F2015::run(($l2 + 56) & 0xFFFFFFFF, $t0);
F98::run(($l2 + 56) & 0xFFFFFFFF, 1093889, 3);
$t1 = __loadI6432S($l1 + 56);
$t2 = __loadI6432S($l1 + 60);
$t3 = __loadI6432S($l1 + 64);
$t4 = __loadI6432S($l1 + 68);
F2014::run(($l2 + 56) & 0xFFFFFFFF, $t1, $t2, $t3, $t4);
F98::run(($l2 + 56) & 0xFFFFFFFF, 1097048, 4);
do {
$t5 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l3 = $t5;
$t6 = ($l3 === 0);
if ($t6) { break 1; }
__storeI64($l2 + 128, 0);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 144, 0);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
__storeI64($l2 + 152, 0);
__storeI64($l2 + 160, 0);
__storeI64($l2 + 168, 0);
$l5 = 0.0;
$l6 = 0;
$l7 = $l3;
$l1 = $l4;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
$t8 = ($l7 === 0);
if ($t8) { break 1; }
do {
do {
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t9;
if ($t10 === 0) { break 2; } elseif ($t10 === 1) { break 3; } elseif ($t10 === 2) { break 4; } elseif ($t10 === 3) { break 1; } else { break 2; }
} while (false);
do {
$t11 = (($l6 & 1) === 0);
if ($t11) { break 1; }
F2495::run(($l2 + 128) & 0xFFFFFFFF, $l8, $l5, $l10, $l9);
} while (false);
$l6 = 0;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 === 0);
if ($t13) { break 11; }
$t14 = F74::run(($l2 + 152) & 0xFFFFFFFF, 24, 1028080867);
$l11 = $t14;
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 16, $t15);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t16);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t17);
__storeI64($l2 + 128, 0);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 144, 0);
break 11;
} while (false);
$t18 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l5 = $t18;
$t19 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l8 = $t19;
$l6 = 1;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = (((int)(($t20 === 0))) === 0);
if ($t21) { break 8; }
break 9;
} while (false);
$t22 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l12 = $t22;
$t23 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l13 = $t23;
$t24 = $l6 & 1;
if ($t24) { break 5; }
$l6 = 0;
break 6;
} while (false);
$t25 = __loadF64((($l1 + 48) & 0xFFFFFFFF));
$l12 = $t25;
$t26 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
$l13 = $t26;
$t27 = $l6 & 1;
if ($t27) { break 2; }
$l6 = 0;
break 3;
} while (false);
do {
do {
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 === 0);
if ($t29) { break 1; }
$t30 = F74::run(($l2 + 152) & 0xFFFFFFFF, 24, 1028080867);
$l1 = $t30;
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t31);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t32);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t33);
break 2;
} while (false);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 === 0);
if ($t35) { break 1; }
$t36 = __loadI6432U($l2 + 128);
F85::run($t36);
} while (false);
$l14 = 0;
$l15 = 0;
$l1 = 0;
$l7 = 0;
do {
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t37;
$t38 = ($l16 === 0);
if ($t38) { break 1; }
F78::run(($l2 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l16, 0, 1028080867);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t39;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t40;
$l15 = $l16;
} while (false);
__storeI64($l2 + 120, $l7);
__storeI64($l2 + 112, 0);
__storeI32($l2 + 108, 0);
__storeI32($l2 + 104, $l1);
$l8 = 0.0;
if (($addr = $l2 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t41;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l14 === $l15);
if ($t42) { break 2; }
$l11 = ($l17 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t43 = __loadI64((($l11 + 8) & 0xFFFFFFFF));
$l7 = $t43;
$l5 = 0.0;
$l6 = 56;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t44 = ($l7 === 0);
if ($t44) { break 2; }
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t45 + $l6) & 0xFFFFFFFF;
$t46 = __loadF64((($l1 + 4294967240) & 0xFFFFFFFF));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t48 = __loadF64((($l1 + 4294967248) & 0xFFFFFFFF));
$t49 = __loadF64((($l1 + 4294967288) & 0xFFFFFFFF));
$l5 = $l5 + (($t46 * $t47) - ($t48 * $t49));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l6 = ($l6 + 72) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t50 = F74::run(($l2 + 104) & 0xFFFFFFFF, 8, 1028080867);
__storeF64($t50, $l5);
$l8 = $l8 + $l5;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 1;
}
} while (false);
$l18 = (int)(($l8 <= (0.0)));
$l19 = ($l18) ? (1.0) : (-1.0);
if (($addr = $l2 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t51;
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t52;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t53 = ($l14 === $l16);
if ($t53) { break 1; }
$t54 = ($l14 !== $l21);
if ($t54) { break 2; }
F48::run(514040433, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t56 = ($t55 === 0);
if ($t56) { break 1; }
F85::run($l20);
} while (false);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2496::run($l17, $l16, $t57);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = ($l3 === 0);
if ($t58) { break 3; }
do {
do {
do {
do {
do {
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
$t60 = $t59;
if ($t60 === 0) { break 1; } elseif ($t60 === 1) { break 2; } elseif ($t60 === 2) { break 3; } elseif ($t60 === 3) { break 4; } else { break 1; }
} while (false);
$t61 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$t62 = __loadF64((($l4 + 16) & 0xFFFFFFFF));
F1444::run(($l2 + 56) & 0xFFFFFFFF, $t61, $t62, 1244352);
break 4;
} while (false);
$t63 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$t64 = __loadF64((($l4 + 16) & 0xFFFFFFFF));
F1444::run(($l2 + 56) & 0xFFFFFFFF, $t63, $t64, 1244184);
break 3;
} while (false);
$t65 = __loadF64((($l4 + 48) & 0xFFFFFFFF));
$l5 = $t65;
$t66 = __loadF64((($l4 + 40) & 0xFFFFFFFF));
$l8 = $t66;
$t67 = __loadF64((($l4 + 32) & 0xFFFFFFFF));
$l13 = $t67;
$t68 = __loadF64((($l4 + 24) & 0xFFFFFFFF));
$l12 = $t68;
$t69 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$t70 = __loadF64((($l4 + 16) & 0xFFFFFFFF));
F1444::run(($l2 + 56) & 0xFFFFFFFF, $t69, $t70, 1244232);
F1444::run(($l2 + 56) & 0xFFFFFFFF, $l12, $l13, 1244232);
F1444::run(($l2 + 56) & 0xFFFFFFFF, $l8, $l5, 1244280);
break 2;
} while (false);
F98::run(($l2 + 56) & 0xFFFFFFFF, 1094152, 2);
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l4 = ($l4 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l1 = ($l14 & 0xFFFFFFFF);
$t71 = __loadF64((($l20 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t71;
do {
do {
$t72 = ($l18 === 0);
if ($t72) { break 1; }
$l22 = (int)(($l5 <= (0.0)));
break 2;
} while (false);
$l22 = 0;
$t73 = (((int)(($l5 >= (0.0)))) === 0);
if ($t73) { break 1; }
$l22 = 1;
} while (false);
do {
do {
$l23 = ($l17 + ((($l1 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = ($l23 + 8) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t74;
$t75 = (((int)(($l15 === 0))) === 0);
if ($t75) { break 1; }
$l7 = 0;
$l1 = 0;
break 2;
} while (false);
F78::run(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 72, $l15, 0, 1028080867);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t76;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t77;
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
__storeI64($l2 + 96, $l7);
__storeI64($l2 + 88, 0);
__storeI32($l2 + 84, 0);
__storeI32($l2 + 80, $l1);
$l7 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l6 = ((__mul32((($l15 & 0xFFFFFFFF)), 72)) + 4294967224) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t78 = ($l7 === -1);
if ($t78) { break 2; }
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t80 = !(($l7 ^ \PHP_INT_MIN) < ($t79 ^ \PHP_INT_MIN));
if ($t80) { break 4; }
do {
do {
if (($addr = $l23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t81 + $l6) & 0xFFFFFFFF;
$t82 = __loadI328U((($l1 + 64) & 0xFFFFFFFF));
$t83 = ($t82 === 1);
if ($t83) { break 1; }
$l5 = 0.0;
$l11 = 0;
$l8 = 0.0;
$l13 = 0.0;
$l12 = 0.0;
break 2;
} while (false);
$t84 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l12 = $t84;
$t85 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l13 = $t85;
$t86 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
$l8 = $t86;
$t87 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l5 = $t87;
$l11 = 1;
} while (false);
$t88 = __loadF64((($l1 + 48) & 0xFFFFFFFF));
$l9 = $t88;
$t89 = __loadF64((($l1 + 56) & 0xFFFFFFFF));
$l10 = $t89;
$t90 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l25 = $t90;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t91;
$t92 = F74::run(($l2 + 80) & 0xFFFFFFFF, 72, 1028080867);
$l1 = $t92;
__storeI328($l1 + 64, $l11);
__storeF64($l1 + 56, $l25);
__storeF64($l1 + 48, $l26);
__storeF64($l1 + 40, $l12);
__storeF64($l1 + 32, $l13);
__storeF64($l1 + 24, $l8);
__storeF64($l1 + 16, $l5);
__storeF64($l1 + 8, $l10);
__storeF64($l1, $l9);
$l6 = ($l6 + 4294967224) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
continue 1;
}
} while (false);
$t93 = $l22;
if ($t93) { break 3; }
if (($addr = $l2 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t94;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t95;
F2497::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1298688 : $l1, $l7, $l19);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t97 = (((int)(($t96 === 0))) === 0);
if ($t97) { break 4; }
break 5;
} while (false);
F98::run(($l2 + 56) & 0xFFFFFFFF, 1094205, 2);
break 14;
} while (false);
F48::run(514040433, 226);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t99;
F2497::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1298688 : $t98, $l7, $l19);
if (($addr = $l2 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t100;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t101;
F2497::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1298688 : $l1, $l7, $l19);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t103 = ($t102 === 0);
if ($t103) { continue 3; }
F85::run($l1);
continue 3;
} while (false);
F85::run($l1);
} while (false);
if (($addr = $l23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t105;
F2497::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1298688 : $t104, $l7, $l19);
continue 1;
}
} while (false);
$t106 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l25 = $t106;
$t107 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l26 = $t107;
$t108 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l19 = $t108;
$t109 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l27 = $t109;
$t110 = F280::run(($l2 + 128) & 0xFFFFFFFF, 72, 1028080867);
$l11 = $t110;
__storeF64($l11 + 56, $l12);
__storeF64($l11 + 48, $l13);
__storeF64($l11 + 40, $l27);
__storeF64($l11 + 32, $l19);
__storeF64($l11 + 24, $l26);
__storeF64($l11 + 16, $l25);
__storeF64($l11 + 8, $l5);
__storeF64($l11, $l8);
$l6 = 1;
__storeI328($l11 + 64, 1);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 136, (\is_int($v64 = $t111 + 1) ? $v64 : __add64($t111, 1)));
} while (false);
$l5 = $l12;
$l8 = $l13;
break 5;
} while (false);
F2495::run(($l2 + 128) & 0xFFFFFFFF, $l8, $l5, $l13, $l12);
$l6 = 1;
} while (false);
$l5 = $l12;
$l8 = $l13;
break 3;
} while (false);
$t112 = F74::run(($l2 + 152) & 0xFFFFFFFF, 24, 1028080867);
$l11 = $t112;
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 16, $t113);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t114);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t115);
__storeI64($l2 + 128, 0);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 144, 0);
} while (false);
$l9 = $l5;
$l10 = $l8;
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l2 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t116;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t117;
$t118 = F1124::run($l0, 1097352, 0, (($l7 === 0)) ? 1298688 : $l6, $l7, 1);
$l1 = $t118;
do {
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t120 = ($t119 === 0);
if ($t120) { break 1; }
F85::run($l6);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
return $l1;
}
}
