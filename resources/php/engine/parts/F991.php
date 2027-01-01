<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F991 {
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
$l7 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
do {
do {
$t0 = ($l6 >= 65);
if ($t0) { break 1; }
F65::run(($l7 + 80) & 0xFFFFFFFF, $l0);
if (($addr = $l7 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1;
__storeI64($l7 + 264, $l9);
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t2;
__storeI64($l7 + 256, $l10);
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 248, $t3);
do {
$t4 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l10) !== 0);
if ($t4) { break 1; }
do {
$t5 = ($l9 < 1);
if ($t5) { break 1; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
} while (false);
$l8 = $l4 ^ 1;
break 2;
} while (false);
F704::run(($l7 + 224) & 0xFFFFFFFF, ($l7 + 248) & 0xFFFFFFFF);
if (($addr = $l7 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t6;
do {
if (($addr = $l7 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
$t8 = ($l10 !== 0);
if ($t8) { break 1; }
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l11, 0, $t9);
do {
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 < 1);
if ($t11) { break 1; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
} while (false);
$l8 = $l4 ^ 1;
break 2;
} while (false);
do {
$t12 = F1779::run($l11, $l10, 1227696, 1, $l1, $l2, $l3, $l4, $l5, $l6);
$l8 = $t12 & 255;
$t13 = ($l8 === 2);
if ($t13) { break 1; }
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l11, $l10, $t14);
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 < 1);
if ($t16) { break 2; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t17 = F1779::run($l11, $l10, 1227576, 0, $l1, $l2, $l3, $l4, $l5, $l6);
$l8 = $t17 & 255;
$t18 = ($l8 === 2);
if ($t18) { break 1; }
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l11, $l10, $t19);
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 < 1);
if ($t21) { break 2; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
break 2;
} while (false);
$t22 = F299::run($l11, 1227480);
$l8 = $t22;
do {
$t23 = ($l10 === 1);
if ($t23) { break 1; }
$t24 = (($l8 & 1) === 0);
if ($t24) { break 1; }
do {
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 216, 0);
__storeI64($l7 + 208, 0);
__storeI64($l7 + 200, 0);
$l8 = ($l11 + 24) & 0xFFFFFFFF;
$l9 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l10 === $l9);
if ($t27) { break 2; }
do {
$t28 = !((1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t28) { break 1; }
F99::run(($l7 + 200) & 0xFFFFFFFF, 32);
} while (false);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t30 = __loadI64((($l8 + 16) & 0xFFFFFFFF));
$l12 = $t30;
$l0 = (int)(($l12 < -6917529027641081856));
$t31 = __loadI64((($l8 + 8) & 0xFFFFFFFF));
F98::run(($l7 + 200) & 0xFFFFFFFF, ($l0) ? $l8 : $t29, ($l0) ? (((($l12 >> 56) & 255)) & 31) : $t31);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l8 = ($l8 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l11, $l10, $t32);
if (($addr = $l7 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t33;
if (($addr = $l7 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t34;
F639::run(($l7 + 8) & 0xFFFFFFFF, (($l9 === 0)) ? 1298688 : $l8, $l9);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t35;
__storeI64($l7 + 144, $l9);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 136, $t36);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 128, $t37);
do {
if (($addr = $l7 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 === 0);
if ($t39) { break 1; }
F85::run($l8);
} while (false);
$t40 = F991::run(($l7 + 128) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, ($l6 + 1) & 0xFFFFFFFF);
$l8 = $t40;
do {
$t41 = ($l9 < 1);
if ($t41) { break 1; }
F64::run(($l7 + 128) & 0xFFFFFFFF);
} while (false);
$l8 = $l8 ^ 1;
break 2;
} while (false);
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l11, $l10, $t42);
do {
$t43 = F66::run(($l7 + 248) & 0xFFFFFFFF, 1235688);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 1; }
$t45 = F887::run(($l7 + 248) & 0xFFFFFFFF, 1244328);
$t46 = (($t45 & 1) === 0);
if ($t46) { break 1; }
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t47;
if (($addr = $l7 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t48;
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$t49 = (($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t49) { break 3; }
F67::run(($l7 + 56) & 0xFFFFFFFF, ($l7 + 248) & 0xFFFFFFFF, 1, $l10);
if (($addr = $l7 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t50;
__storeI64($l7 + 120, $l9);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 112, $t51);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 104, $t52);
F65::run(($l7 + 32) & 0xFFFFFFFF, ($l7 + 104) & 0xFFFFFFFF);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 192, $t53);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 184, $t54);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 176, $t55);
do {
$t56 = ($l9 < 1);
if ($t56) { break 1; }
F64::run(($l7 + 104) & 0xFFFFFFFF);
} while (false);
F704::run(($l7 + 152) & 0xFFFFFFFF, ($l7 + 176) & 0xFFFFFFFF);
do {
do {
do {
$t57 = F66::run(($l7 + 176) & 0xFFFFFFFF, 1235688);
$t58 = (($t57 & 1) === 0);
if ($t58) { break 1; }
if (($addr = $l7 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t59;
if (($addr = $l7 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t60;
break 2;
} while (false);
if (($addr = $l7 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t61;
if (($addr = $l7 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t62;
$t63 = ($l10 === 0);
if ($t63) { break 2; }
$t64 = F299::run($l0, 1227480);
$t65 = (($t64 & 1) === 0);
if ($t65) { break 2; }
} while (false);
if (($addr = $l7 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l0, $l10, $t66);
do {
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t68 = ($t67 < 1);
if ($t68) { break 1; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
} while (false);
$t69 = F991::run(($l7 + 176) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, ($l6 + 1) & 0xFFFFFFFF);
$l8 = $t69;
if (($addr = $l7 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = ($t70 < 1);
if ($t71) { break 3; }
F64::run(($l7 + 176) & 0xFFFFFFFF);
break 3;
} while (false);
$l9 = -1;
if (($addr = $l7 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t72;
$l8 = $l0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$t73 = ($l10 === $l9);
if ($t73) { break 2; }
do {
$t74 = F299::run($l8, 1227576);
$t75 = $t74 & 1;
if ($t75) { break 1; }
$l8 = ($l8 + 24) & 0xFFFFFFFF;
$t76 = F299::run(($l8 + 4294967272) & 0xFFFFFFFF, 1227696);
$t77 = (($t76 & 1) === 0);
if ($t77) { continue 2; }
} while (false);
break;
}
F344::run($l0, $l10, $l12);
do {
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
} while (false);
$t80 = F991::run(($l7 + 176) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, ($l6 + 1) & 0xFFFFFFFF);
$l8 = $t80;
if (($addr = $l7 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t82 = ($t81 < 1);
if ($t82) { break 3; }
F64::run(($l7 + 176) & 0xFFFFFFFF);
break 3;
} while (false);
F344::run($l0, $l10, $l12);
do {
if (($addr = $l7 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t84 = ($t83 < 1);
if ($t84) { break 1; }
F64::run(($l7 + 176) & 0xFFFFFFFF);
} while (false);
$t85 = F1780::run(($l7 + 248) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
$l8 = $t85;
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t87 = ($t86 < 1);
if ($t87) { break 2; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
break 2;
} while (false);
$t88 = F1780::run(($l7 + 248) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
$l8 = $t88;
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t90 = ($t89 < 1);
if ($t90) { break 1; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 272) & 0xFFFFFFFF;
$s0 = $l8;
return $s0;
} while (false);
F45::run(1100380806, 125);
throw new \RuntimeException('wasm trap: unreachable');
}
}
