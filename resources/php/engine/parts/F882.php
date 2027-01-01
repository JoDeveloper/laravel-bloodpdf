<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F882 {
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
$l8 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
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
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 1; } elseif ($t1 === 4) { break 20; } elseif ($t1 === 5) { break 5; } elseif ($t1 === 6) { break 6; } elseif ($t1 === 7) { break 7; } elseif ($t1 === 8) { break 2; } elseif ($t1 === 9) { break 8; } elseif ($t1 === 10) { break 9; } else { break 20; }
} while (false);
F666::run(($l8 + 336) & 0xFFFFFFFF, ($l0 + 1472) & 0xFFFFFFFF, $l3, ($l2 + 8) & 0xFFFFFFFF);
if (($addr = $l8 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 === 0);
if ($t3) { break 19; }
if (($addr = $l8 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
__storeI64($l8 + 384, $l9);
if (($addr = $l8 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t5;
__storeI64($l8 + 376, $l10);
if (($addr = $l8 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t6;
__storeI64($l8 + 368, $l11);
$l6 = (int)(($l9 < -6917529027641081856));
F469::run($l7, ($l6) ? (($l8 + 368) & 0xFFFFFFFF) : (($l11 & 0xFFFFFFFF)), ($l6) ? (((($l9 >> 56) & 255)) & 31) : $l10, 792669349);
if (($addr = $l8 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 < 1);
if ($t8) { break 19; }
F64::run(($l8 + 368) & 0xFFFFFFFF);
break 19;
} while (false);
$l2 = 0;
do {
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
$t10 = ($l5 === 0);
if ($t10) { break 1; }
$l2 = ($l5 + 4294967295) & 0xFFFFFFFF;
__storeI32($l6, $l2);
} while (false);
F2030::run(($l8 + 96) & 0xFFFFFFFF, $l1, $l2, 0);
if (($addr = $l8 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
__storeI64($l8 + 208, $l9);
if (($addr = $l8 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t12;
__storeI64($l8 + 200, $l10);
if (($addr = $l8 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t13;
__storeI32($l8 + 196, $l2);
if (($addr = $l8 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
__storeI32($l8 + 192, $l6);
do {
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t15;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t16) !== 0)));
if ($t17) { break 1; }
$t18 = __ltu64(-6917529027641081857, $l9);
if ($t18) { break 1; }
__storeI64($l7 + 16, $l9);
__storeI64($l7 + 8, $l10);
__storeI32($l7 + 4, $l2);
__storeI32($l7, $l6);
break 19;
} while (false);
$l2 = (int)(($l9 < -6917529027641081856));
F469::run($l7, ($l2) ? (($l8 + 192) & 0xFFFFFFFF) : $l6, ($l2) ? (((($l9 >> 56) & 255)) & 31) : $l10, 792669349);
$t19 = ($l9 < 1);
if ($t19) { break 18; }
if (($addr = $l8 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 < 1);
if ($t21) { break 18; }
F64::run(($l8 + 192) & 0xFFFFFFFF);
break 18;
} while (false);
$t22 = (($l5 & 1) === 0);
if ($t22) { break 17; }
F2024::run(($l8 + 144) & 0xFFFFFFFF, $l2);
if (($addr = $l8 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t23;
__storeI64($l8 + 304, $l10);
if (($addr = $l8 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 296, $t24);
if (($addr = $l8 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 288, $t25);
$t26 = __loadI64((($l0 + 3556) & 0xFFFFFFFF));
$t27 = __loadI32((($l0 + 3564) & 0xFFFFFFFF));
$t28 = F1933::run($t26, $t27, ($l8 + 288) & 0xFFFFFFFF);
$l9 = $t28;
do {
$t29 = ($l10 < 1);
if ($t29) { break 1; }
F64::run(($l8 + 288) & 0xFFFFFFFF);
} while (false);
$t30 = (($l9 & 255) !== 1);
if ($t30) { break 17; }
F2031::run(($l8 + 120) & 0xFFFFFFFF, (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF));
if (($addr = $l8 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t31;
__storeI64($l8 + 184, $l9);
if (($addr = $l8 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t32;
__storeI64($l8 + 176, $l10);
if (($addr = $l8 + 124) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t33;
__storeI32($l8 + 172, $l2);
if (($addr = $l8 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t34;
__storeI32($l8 + 168, $l6);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t35;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t36) !== 0)));
if ($t37) { break 7; }
$t38 = !__ltu64($l9, -6917529027641081856);
if ($t38) { break 7; }
__storeI64($l7 + 16, $l9);
__storeI64($l7 + 8, $l10);
__storeI32($l7 + 4, $l2);
__storeI32($l7, $l6);
break 17;
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t40;
$l6 = (int)(($l9 < -6917529027641081856));
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F469::run($l7, ($l6) ? (($l2 + 8) & 0xFFFFFFFF) : $t39, ($l6) ? (((($l9 >> 56) & 255)) & 31) : $t41, 792669349);
break 16;
} while (false);
$l6 = ($l2 + 8) & 0xFFFFFFFF;
if (($addr = $l2 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t42;
$t43 = (($l4 & 1) === 0);
if ($t43) { break 13; }
F2027::run(($l8 + 312) & 0xFFFFFFFF, ($l0 + 1472) & 0xFFFFFFFF, $l0, $l3, $l6);
if (($addr = $l8 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t44;
$t45 = ($l9 === 0);
if ($t45) { break 12; }
if (($addr = $l8 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t46;
$t47 = __loadI32((((($l5 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l6 = $t47;
if (($addr = $l8 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 === 0);
if ($t49) { break 14; }
F85::run($l5);
break 14;
} while (false);
$l6 = ($l2 + 8) & 0xFFFFFFFF;
if (($addr = $l2 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t50;
$t51 = (($l4 & 1) === 0);
if ($t51) { break 9; }
F2027::run(($l8 + 392) & 0xFFFFFFFF, ($l0 + 1472) & 0xFFFFFFFF, $l0, $l3, $l6);
break 10;
} while (false);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t52;
F2030::run(($l8 + 72) & 0xFFFFFFFF, $l1, $l2, 1);
if (($addr = $l8 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t53;
__storeI64($l8 + 232, $l9);
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t54;
__storeI64($l8 + 224, $l10);
if (($addr = $l8 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t55;
__storeI32($l8 + 220, $l0);
if (($addr = $l8 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t56;
__storeI32($l8 + 216, $l5);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t57;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = ((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t58) !== 0)));
if ($t59) { break 6; }
$t60 = !__ltu64($l9, -6917529027641081856);
if ($t60) { break 6; }
__storeI64($l7 + 16, $l9);
__storeI64($l7 + 8, $l10);
__storeI32($l7 + 4, $l0);
__storeI32($l7, $l5);
break 7;
} while (false);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t61 + 1) & 0xFFFFFFFF;
$t62 = $l7;
if ($t62) { break 4; }
F45::run(396334674, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t63;
$t64 = $l7;
if ($t64) { break 2; }
break 11;
} while (false);
$l2 = (int)(($l9 < -6917529027641081856));
F469::run($l7, ($l2) ? (($l8 + 168) & 0xFFFFFFFF) : $l6, ($l2) ? (((($l9 >> 56) & 255)) & 31) : $l10, 792669349);
$t65 = ($l9 < 1);
if ($t65) { break 10; }
if (($addr = $l8 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t67 = ($t66 < 1);
if ($t67) { break 10; }
F64::run(($l8 + 168) & 0xFFFFFFFF);
break 10;
} while (false);
__storeI32($l6, ($l7 + 4294967295) & 0xFFFFFFFF);
break 9;
} while (false);
__storeI32($l6, $l7);
break 8;
} while (false);
$l0 = (int)(($l9 < -6917529027641081856));
F469::run($l7, ($l0) ? (($l8 + 216) & 0xFFFFFFFF) : $l5, ($l0) ? (((($l9 >> 56) & 255)) & 31) : $l10, 792669349);
$t68 = ($l9 < 1);
if ($t68) { break 1; }
if (($addr = $l8 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t70 = ($t69 < 1);
if ($t70) { break 1; }
F64::run(($l8 + 216) & 0xFFFFFFFF);
} while (false);
do {
$l7 = ($l2 + 1) & 0xFFFFFFFF;
$t71 = ($l7 === 0);
if ($t71) { break 1; }
__storeI32($l6, $l7);
break 7;
} while (false);
F45::run(396334674, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t72 = __loadI64((($l0 + 3556) & 0xFFFFFFFF));
$t73 = __loadI32((($l0 + 3564) & 0xFFFFFFFF));
$t74 = F1933::run($t72, $t73, $l6);
$l9 = $t74;
$t75 = (($l9 & 255) !== 1);
if ($t75) { break 1; }
F75::run(($l8 + 56) & 0xFFFFFFFF, 0, 0, 0, 4, 212958163);
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t76;
if (($addr = $l8 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t77;
__storeI6432($l6, (($l9 >> 32) & 4294967295));
__storeI64($l8 + 400, 1);
__storeI64($l8 + 408, $l10);
__storeI32($l8 + 392, $l6);
break 2;
} while (false);
__storeI64($l8 + 408, 0);
__storeI64($l8 + 400, 0);
__storeI64($l8 + 392, 0);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t78;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l9 < -6917529027641081856));
$l11 = ($l5) ? (((($l9 >> 56) & 255)) & 31) : $t79;
$l3 = ($l11 & 0xFFFFFFFF);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($l5) ? $l6 : $t80;
if (($addr = $l0 + 3280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t81;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t82 = ($l9 === 0);
if ($t82) { break 2; }
do {
if (($addr = $l0 + 3272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t83 + $l6) & 0xFFFFFFFF;
$t84 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l10 = $t84;
$t85 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l4 = (int)(($l10 < -6917529027641081856));
$t86 = ((($l4) ? (((($l10 >> 56) & 255)) & 31) : $t85) !== $l11);
if ($t86) { break 1; }
do {
$t87 = ($l11 === 0);
if ($t87) { break 1; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t89 = F21::run(($l4) ? $l5 : $t88, $l12, $l3);
$t90 = $t89;
if ($t90) { break 2; }
} while (false);
$t91 = __loadI32((($l5 + 24) & 0xFFFFFFFF));
$l5 = $t91;
$t92 = F74::run(($l8 + 392) & 0xFFFFFFFF, 4, 212958163);
__storeI32($t92, $l5);
} while (false);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l6 = ($l6 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l8 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t94 = ($t93 !== 0);
if ($t94) { break 1; }
$t95 = F74::run(($l8 + 392) & 0xFFFFFFFF, 4, 212958163);
__storeI32($t95, 0);
} while (false);
$l4 = ($l2 + 32) & 0xFFFFFFFF;
if (($addr = $l8 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t96;
if (($addr = $l8 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t97;
$l6 = $l3;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t98 = ($l13 === $l9);
if ($t98) { break 1; }
do {
$t99 = ($l9 === 0);
if ($t99) { break 1; }
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t101;
$l5 = (int)(($l10 < -6917529027641081856));
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F469::run($l7, ($l5) ? $l4 : $t100, ($l5) ? (((($l10 >> 56) & 255)) & 31) : $t102, 792669349);
} while (false);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F807::run(($l8 + 32) & 0xFFFFFFFF, $l1, $t103);
if (($addr = $l8 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t104;
__storeI64($l8 + 256, $l10);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t105;
__storeI64($l8 + 248, $l11);
if (($addr = $l8 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t106;
__storeI32($l8 + 244, $l0);
if (($addr = $l8 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t107;
__storeI32($l8 + 240, $l5);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t108;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t110 = ((int)(($l14 !== (PHP_INT_MIN)))) & ((int)((($l14 | $t109) !== 0)));
if ($t110) { break 2; }
$t111 = __ltu64(-6917529027641081857, $l10);
if ($t111) { break 2; }
__storeI64($l7 + 16, $l10);
__storeI64($l7 + 8, $l11);
__storeI32($l7 + 4, $l0);
__storeI32($l7, $l5);
break 3;
} while (false);
if (($addr = $l8 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t113 = ($t112 === 0);
if ($t113) { break 7; }
F85::run($l3);
break 7;
} while (false);
$l0 = (int)(($l10 < -6917529027641081856));
F469::run($l7, ($l0) ? (($l8 + 240) & 0xFFFFFFFF) : $l5, ($l0) ? (((($l10 >> 56) & 255)) & 31) : $l11, 792669349);
$t114 = ($l10 < 1);
if ($t114) { break 1; }
if (($addr = $l8 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t116 = ($t115 < 1);
if ($t116) { break 1; }
F64::run(($l8 + 240) & 0xFFFFFFFF);
} while (false);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l6 = 0;
if (($addr = $l8 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t118 = ($t117 === 0);
if ($t118) { break 2; }
$t119 = __loadI6432U($l8 + 312);
F85::run($t119);
break 2;
} while (false);
$t120 = F1932::run($l0, $l6);
$l6 = $t120;
} while (false);
F807::run(($l8 + 8) & 0xFFFFFFFF, $l2, $l6);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t121;
__storeI64($l8 + 280, $l9);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t122;
__storeI64($l8 + 272, $l10);
if (($addr = $l8 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t123;
__storeI32($l8 + 268, $l2);
if (($addr = $l8 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t124;
__storeI32($l8 + 264, $l6);
do {
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t125;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t127 = ((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t126) !== 0)));
if ($t127) { break 1; }
$t128 = __ltu64(-6917529027641081857, $l9);
if ($t128) { break 1; }
__storeI64($l7 + 16, $l9);
__storeI64($l7 + 8, $l10);
__storeI32($l7 + 4, $l2);
__storeI32($l7, $l6);
break 2;
} while (false);
$l2 = (int)(($l9 < -6917529027641081856));
F469::run($l7, ($l2) ? (($l8 + 264) & 0xFFFFFFFF) : $l6, ($l2) ? (((($l9 >> 56) & 255)) & 31) : $l10, 792669349);
$t129 = ($l9 < 1);
if ($t129) { break 1; }
if (($addr = $l8 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t131 = ($t130 < 1);
if ($t131) { break 1; }
F64::run(($l8 + 264) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 416) & 0xFFFFFFFF;
}
}
