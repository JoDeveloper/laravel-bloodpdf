<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1235 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l23 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
F65::run(($l13 + 168) & 0xFFFFFFFF, $l1);
if (($addr = $l13 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t0;
__storeI64($l13 + 280, $l14);
if (($addr = $l13 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1;
__storeI64($l13 + 272, $l15);
if (($addr = $l13 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 264, $t2);
do {
do {
$t3 = (((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $l15) !== 0);
if ($t3) { break 1; }
do {
$t4 = ($l14 < 1);
if ($t4) { break 1; }
F64::run(($l13 + 264) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
$l16 = ($l0 + 8) & 0xFFFFFFFF;
F670::run(($l13 + 144) & 0xFFFFFFFF, ($l13 + 264) & 0xFFFFFFFF);
if (($addr = $l13 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t5;
__storeI64($l13 + 256, $l17);
if (($addr = $l13 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t6;
__storeI64($l13 + 248, $l15);
if (($addr = $l13 + 148) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l13 + 244, $t7);
if (($addr = $l13 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t8;
__storeI32($l13 + 240, $l18);
$l19 = (int)(($l17 < -6917529027641081856));
$l1 = ($l19) ? (($l13 + 240) & 0xFFFFFFFF) : $l18;
do {
$l20 = ($l19) ? (((($l17 >> 56) & 255)) & 31) : $l15;
$t9 = ($l20 !== 4);
if ($t9) { break 1; }
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 !== 1869903201);
if ($t11) { break 1; }
do {
$t12 = ($l17 < 1);
if ($t12) { break 1; }
F64::run(($l13 + 240) & 0xFFFFFFFF);
} while (false);
do {
$t13 = ($l14 < 1);
if ($t13) { break 1; }
F64::run(($l13 + 264) & 0xFFFFFFFF);
} while (false);
__storeI328($l16 + 16, 0);
__storeI64($l16 + 8, 0);
__storeI64($l16, 0);
__storeI328($l0, 1);
break 3;
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 !== 1701736302);
if ($t15) { break 1; }
do {
$t16 = ($l17 < 1);
if ($t16) { break 1; }
F64::run(($l13 + 240) & 0xFFFFFFFF);
} while (false);
do {
$t17 = ($l14 < 1);
if ($t17) { break 1; }
F64::run(($l13 + 264) & 0xFFFFFFFF);
} while (false);
__storeI64($l16, 0);
__storeI328($l0 + 24, 4);
__storeI64($l16 + 8, 0);
__storeI328($l0, 1);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t18 = F66::run(($l13 + 240) & 0xFFFFFFFF, 1244304);
$t19 = $t18 & 1;
if ($t19) { break 1; }
$t20 = F66::run(($l13 + 240) & 0xFFFFFFFF, 1235472);
$t21 = $t20 & 1;
if ($t21) { break 1; }
$t22 = F66::run(($l13 + 240) & 0xFFFFFFFF, 1235328);
$t23 = $t22 & 1;
if ($t23) { break 1; }
$t24 = F66::run(($l13 + 240) & 0xFFFFFFFF, 1235232);
$t25 = $t24 & 1;
if ($t25) { break 1; }
$t26 = F66::run(($l13 + 240) & 0xFFFFFFFF, 1235808);
$t27 = $t26 & 1;
if ($t27) { break 1; }
$t28 = F66::run(($l13 + 240) & 0xFFFFFFFF, 1235160);
$t29 = $t28 & 1;
if ($t29) { break 1; }
$t30 = F66::run(($l13 + 240) & 0xFFFFFFFF, 1235520);
$t31 = $t30 & 1;
if ($t31) { break 1; }
$t32 = F66::run(($l13 + 240) & 0xFFFFFFFF, 1235712);
$t33 = $t32 & 1;
if ($t33) { break 1; }
$t34 = F66::run(($l13 + 240) & 0xFFFFFFFF, 1235424);
$t35 = $t34 & 1;
if ($t35) { break 1; }
$t36 = F66::run(($l13 + 240) & 0xFFFFFFFF, 1235760);
$t37 = $t36 & 1;
if ($t37) { break 1; }
$t38 = F66::run(($l13 + 240) & 0xFFFFFFFF, 1235136);
$t39 = $t38 & 1;
if ($t39) { break 1; }
$t40 = F66::run(($l13 + 240) & 0xFFFFFFFF, 1235256);
$t41 = (($t40 & 1) === 0);
if ($t41) { break 2; }
} while (false);
do {
$t42 = F887::run(($l13 + 240) & 0xFFFFFFFF, 1244328);
$t43 = (($t42 & 1) === 0);
if ($t43) { break 1; }
do {
$t44 = ($l17 < 1);
if ($t44) { break 1; }
F64::run(($l13 + 240) & 0xFFFFFFFF);
} while (false);
F65::run(($l13 + 56) & 0xFFFFFFFF, ($l13 + 264) & 0xFFFFFFFF);
if (($addr = $l13 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t45;
__storeI64($l13 + 632, $l14);
if (($addr = $l13 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t46;
__storeI64($l13 + 624, $l15);
if (($addr = $l13 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t47;
__storeI32($l13 + 620, $l1);
if (($addr = $l13 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t48;
__storeI32($l13 + 616, $l18);
F670::run(($l13 + 32) & 0xFFFFFFFF, ($l13 + 616) & 0xFFFFFFFF);
if (($addr = $l13 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t49;
__storeI64($l13 + 608, $l17);
if (($addr = $l13 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 600, $t50);
if (($addr = $l13 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 592, $t51);
$t52 = F66::run(($l13 + 592) & 0xFFFFFFFF, 1244304);
$l19 = $t52;
do {
$t53 = ($l17 < 1);
if ($t53) { break 1; }
F64::run(($l13 + 592) & 0xFFFFFFFF);
} while (false);
do {
$t54 = (($l19 & 1) === 0);
if ($t54) { break 1; }
$t55 = F887::run(($l13 + 616) & 0xFFFFFFFF, 1244328);
$t56 = (($t55 & 1) === 0);
if ($t56) { break 1; }
$l15 = (($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $l15;
$l17 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$t57 = (($l15 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t57) { break 4; }
F67::run(($l13 + 8) & 0xFFFFFFFF, ($l13 + 616) & 0xFFFFFFFF, 5, $l17);
$l19 = (int)(($l14 < 1));
if (($addr = $l13 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t58;
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t59;
if (($addr = $l13 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t60;
if (($addr = $l13 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t61;
$t62 = $l19;
if ($t62) { break 1; }
F64::run(($l13 + 616) & 0xFFFFFFFF);
} while (false);
__storeI64($l13 + 448, $l14);
__storeI64($l13 + 440, $l15);
__storeI32($l13 + 436, $l1);
__storeI32($l13 + 432, $l18);
__storeI328($l13 + 408, 0);
__storeI328($l13 + 320, 0);
__fill($__bloodpdfEngineM, ($l13 + 456) & 0xFFFFFFFF, 0, 40);
__storeI328($l13 + 588, 0);
__storeI32($l13 + 584, 0);
__storeF64($l13 + 576, $l10);
__storeF64($l13 + 568, $l9);
__storeF64($l13 + 560, $l8);
__storeF64($l13 + 552, $l7);
__storeF64($l13 + 544, $l12);
__storeF64($l13 + 536, $l11);
__storeF64($l13 + 528, $l6);
__storeF64($l13 + 520, $l5);
__storeF64($l13 + 512, $l4);
__storeF64($l13 + 504, $l3);
__storeF64($l13 + 496, $l2);
F1002::run(($l13 + 288) & 0xFFFFFFFF, ($l13 + 320) & 0xFFFFFFFF);
do {
if (($addr = $l13 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t63 = \ord($__bloodpdfEngineM[$addr]);
$t64 = ($t63 !== 1);
if ($t64) { break 1; }
if (($addr = $l13 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t65;
if (($addr = $l13 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t66;
if (($addr = $l13 + 312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t67 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t67;
F1746::run(($l13 + 320) & 0xFFFFFFFF);
if (($addr = $l13 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t68;
if (($addr = $l13 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t69;
if (($addr = $l13 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t70;
F1003::run(($l13 + 320) & 0xFFFFFFFF);
$t71 = ($l17 !== ((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $l15));
if ($t71) { break 8; }
$t72 = $l1 & 1;
if ($t72) { break 8; }
$t73 = ($l12 != (0.0));
if ($t73) { break 7; }
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l11);
__storeI328($l0, 1);
break 9;
} while (false);
F1003::run(($l13 + 320) & 0xFFFFFFFF);
__storeI328($l0, 0);
break 8;
} while (false);
$t74 = ($l14 < 1);
if ($t74) { break 4; }
break 3;
} while (false);
$t75 = ($l14 >= 1);
if ($t75) { break 2; }
break 3;
} while (false);
F45::run(1449091158, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l13 + 264) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t76 = ((3 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t76) { break 1; }
$l14 = $l20;
do {
do {
do {
do {
$t77 = ($l20 & 0xFFFFFFFF);
if ($t77 === 0) { break 7; } elseif ($t77 === 1) { break 1; } elseif ($t77 === 2) { break 2; } elseif ($t77 === 3) { break 3; } else { break 7; }
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t78;
$t79 = ($l18 === 48);
if ($t79) { break 3; }
break 5;
} while (false);
$t80 = __loadI328U(((((($l17 < -6917529027641081856)) ? (($l13 + 240) & 0xFFFFFFFF) : $l18) + 1) & 0xFFFFFFFF));
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t81;
$t82 = ((((((($t80 << (8 & 31)) & 0xFFFFFFFF) | $l18) + 4294954965) & 0xFFFFFFFF) & 65533) === 0);
if ($t82) { break 2; }
break 4;
} while (false);
$l19 = (($l17 < -6917529027641081856)) ? (($l13 + 240) & 0xFFFFFFFF) : $l18;
$t83 = __loadI648U((($l19 + 1) & 0xFFFFFFFF));
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t84;
$t85 = __loadI648U((($l19 + 2) & 0xFFFFFFFF));
$t86 = (((($t83 << (8 & 63)) | ($l18 & 255)) | ($t85 << (16 & 63))) !== 3157552);
if ($t86) { break 3; }
} while (false);
do {
$t87 = ($l17 < 1);
if ($t87) { break 1; }
F64::run(($l13 + 240) & 0xFFFFFFFF);
} while (false);
__storeI64($l16, 0);
__storeI328($l0 + 24, 1);
__storeI64($l16 + 8, 0);
__storeI328($l0, 1);
break 7;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t88 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t88;
} while (false);
$l14 = ((int)((((($l18 + 4294967253) & 0xFFFFFFFF) & 253) === 0)));
} while (false);
$l15 = ((($l14 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l14;
$l1 = ($l1 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t89 = ($l15 === $l14);
if ($t89) { break 1; }
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t90 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t90;
$t91 = (((($l18 + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t91) { break 1; }
$l21 = 1;
break 3;
} while (false);
$l18 = ((int)((($l18 & 255) !== 46))) | $l19;
$l19 = 1;
$t92 = (($l18 & 1) === 0);
if ($t92) { break 2; }
$l15 = $l14;
} while (false);
do {
$t93 = $l21 & 1;
if ($t93) { break 1; }
do {
$t94 = ($l17 < 1);
if ($t94) { break 1; }
F64::run(($l13 + 240) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 7;
} while (false);
F67::run(($l13 + 120) & 0xFFFFFFFF, ($l13 + 240) & 0xFFFFFFFF, 0, $l15);
if (($addr = $l13 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t95;
__storeI64($l13 + 232, $l17);
if (($addr = $l13 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 224, $t96);
if (($addr = $l13 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 216, $t97);
F67::run(($l13 + 96) & 0xFFFFFFFF, ($l13 + 240) & 0xFFFFFFFF, $l15, $l20);
if (($addr = $l13 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t98;
if (($addr = $l13 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t99;
if (($addr = $l13 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t100;
if (($addr = $l13 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t101;
do {
if (($addr = $l13 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t103 = ($t102 < 1);
if ($t103) { break 1; }
F64::run(($l13 + 240) & 0xFFFFFFFF);
} while (false);
__storeI64($l13 + 208, $l14);
__storeI64($l13 + 200, $l15);
__storeI32($l13 + 196, $l18);
__storeI32($l13 + 192, $l1);
F889::run(($l13 + 80) & 0xFFFFFFFF, ($l13 + 216) & 0xFFFFFFFF);
if (($addr = $l13 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t104;
if (($addr = $l13 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t105;
do {
$t106 = ($l17 < 1);
if ($t106) { break 1; }
F64::run(($l13 + 216) & 0xFFFFFFFF);
} while (false);
do {
$t107 = ($l20 !== 1);
if ($t107) { break 1; }
$l23 = \unpack('e', \pack('q', $l22))[1];
do {
$l15 = (($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $l15;
$t108 = ((1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t108) { break 1; }
do {
do {
$t109 = ($l15 & 0xFFFFFFFF);
if ($t109 === 0) { break 1; } elseif ($t109 === 1) { break 2; } else { break 1; }
} while (false);
do {
$t110 = ($l14 < 1);
if ($t110) { break 1; }
F64::run(($l13 + 192) & 0xFFFFFFFF);
} while (false);
do {
$t111 = ($l23 != (0.0));
if ($t111) { break 1; }
__storeI64($l16, 0);
__storeI328($l0 + 24, 1);
__storeI64($l16 + 8, 0);
__storeI328($l0, 1);
break 10;
} while (false);
__storeI328($l0, 0);
break 9;
} while (false);
$t112 = __loadI328U(((($l14 < -6917529027641081856)) ? (($l13 + 192) & 0xFFFFFFFF) : $l1));
$t113 = ($t112 !== 37);
if ($t113) { break 1; }
do {
$t114 = ($l14 < 1);
if ($t114) { break 1; }
F64::run(($l13 + 192) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, $l22);
__storeI64($l0 + 8, 0);
__storeI328($l0 + 24, 2);
__storeI328($l0, 1);
break 8;
} while (false);
F1753::run(($l13 + 320) & 0xFFFFFFFF, $l23, ($l13 + 192) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12);
do {
$t115 = ($l14 < 1);
if ($t115) { break 1; }
F64::run(($l13 + 192) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l13 + 320) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
$t117 = ($t116 !== 1);
if ($t117) { break 1; }
if (($addr = $l13 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t118;
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l12);
__storeI328($l0 + 24, 1);
__storeI328($l0, 1);
break 8;
} while (false);
__storeI328($l0, 0);
break 7;
} while (false);
do {
$t119 = ($l14 < 1);
if ($t119) { break 1; }
F64::run(($l13 + 192) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 6;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 1;
}
} while (false);
do {
$t120 = ($l11 != (0.0));
if ($t120) { break 1; }
__storeF64($l0 + 16, $l12);
__storeI64($l0 + 8, 0);
__storeI328($l0 + 24, 2);
__storeI328($l0, 1);
break 3;
} while (false);
__storeF64($l0 + 16, $l12);
__storeF64($l0 + 8, $l11);
__storeI328($l0 + 24, 3);
__storeI328($l0, 1);
break 2;
} while (false);
__storeI328($l0, 0);
} while (false);
if (($addr = $l13 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t122 = ($t121 < 1);
if ($t122) { break 1; }
F64::run(($l13 + 264) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l13 + 640) & 0xFFFFFFFF;
}
}
