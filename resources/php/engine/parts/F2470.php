<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2470 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l12 = ($__bloodpdfEngineG0 - 784) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
if (($addr = $l5 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1915::run(($l12 + 752) & 0xFFFFFFFF, $l1, $l2, $l3, $l6, $l7, $t0, $l8, 0);
do {
do {
$t1 = F2471::run($l1, $l2, $l8, 0);
$t2 = $t1 & 1;
if ($t2) { break 1; }
if (($addr = $l12 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t3);
if (($addr = $l12 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t4);
if (($addr = $l12 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t5);
if (($addr = $l12 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t6);
break 2;
} while (false);
F910::run(($l12 + 696) & 0xFFFFFFFF, $l5);
do {
if (($addr = $l12 + 696) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 === 1);
if ($t8) { break 1; }
if (($addr = $l12 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t9);
if (($addr = $l12 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t10);
if (($addr = $l12 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t11);
if (($addr = $l12 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t12);
break 2;
} while (false);
if (($addr = $l12 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t13;
if (($addr = $l12 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t14;
if (($addr = $l12 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t15;
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t16;
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t17;
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t18;
if (($addr = $l8 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t19;
if (($addr = $l8 + 356) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 336, $t20);
F2205::run(($l12 + 200) & 0xFFFFFFFF, $l4);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t21;
F2461::run(($l12 + 200) & 0xFFFFFFFF, 1240048, 1240216, 0.0, $l20);
F2461::run(($l12 + 200) & 0xFFFFFFFF, 1240192, 1240216, 0.0, $l20);
__storeI328($l12 + 691, 1);
__storeI328($l12 + 685, 1);
$l21 = 0;
__storeI64($l12 + 176, 0);
__storeI64($l12 + 184, 0);
__storeI64($l12 + 192, 0);
F2204::run($l1, $l2, ($l12 + 200) & 0xFFFFFFFF, $l6, $l7, $l8, $l9, $l10, $l11, ($l12 + 176) & 0xFFFFFFFF);
F1569::run(($l12 + 200) & 0xFFFFFFFF);
if (($addr = $l8 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 356, $t22);
__storeI64($l8 + 336, $l19);
if (($addr = $l12 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t23;
if (($addr = $l12 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t24;
F75::run(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 48, 686633437);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t25;
if (($addr = $l12 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t26;
__storeF64($l8 + 40, $l18);
__storeF64($l8 + 32, $l17);
__storeF64($l8 + 24, $l16);
__storeF64($l8 + 16, $l15);
__storeF64($l8 + 8, $l14);
__storeF64($l8, $l13);
__storeI64($l12 + 160, 1);
$l5 = 0;
__storeI32($l12 + 156, 0);
__storeI64($l12 + 168, $l19);
__storeI32($l12 + 152, $l8);
$l3 = ((int)(($l6 > (0.0)))) | ((int)(($l7 > (0.0))));
if (($addr = $l12 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t27;
if (($addr = $l12 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t28;
if (($addr = $l12 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t29;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ($l2 + (__mul32((($l19 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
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
$t30 = ($l23 === $l19);
if ($t30) { break 1; }
do {
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t31;
$t32 = ($l1 + 4294967294) & 0xFFFFFFFF;
if ($t32 === 0) { break 4; } elseif ($t32 === 1) { break 5; } else { break 1; }
} while (false);
$t33 = ($l1 === 11);
if ($t33) { break 5; }
$t34 = ($l1 !== 25);
if ($t34) { break 8; }
if (($addr = $l8 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t37 = F116::run($l11, $t35, $t36);
$l7 = $t37;
if (($addr = $l8 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t43 = F117::run($l11, $t41, $t42);
F1563::run(($l12 + 128) & 0xFFFFFFFF, $t38, $t39 - $l7, $t40, $l7 - $t43, 0.0, 0.0);
if (($addr = $l12 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t44;
$l25 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$t45 = !(($l24 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t45) { break 2; }
F45::run(343316718, 190);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F349::run($l2, $l23, $l22);
do {
if (($addr = $l12 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 === 0);
if ($t47) { break 1; }
$t48 = __loadI6432U($l12 + 152);
F85::run($t48);
} while (false);
if (($addr = $l12 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t49);
if (($addr = $l12 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t50);
if (($addr = $l12 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t51);
if (($addr = $l12 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t52);
$t53 = ($l21 === 0);
if ($t53) { break 10; }
F85::run($l5);
break 10;
} while (false);
if (($addr = $l12 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t54;
if (($addr = $l12 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t55;
if (($addr = $l12 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1567::run(($l12 + 24) & 0xFFFFFFFF, (($l24 === 0)) ? 1298688 : $l8, $l24, ($t56 + (__mul32((($l25 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF);
do {
if (($addr = $l12 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 === 0);
if ($t58) { break 1; }
F85::run($l8);
} while (false);
do {
$t59 = ($l21 === 0);
if ($t59) { break 1; }
F85::run($l5);
} while (false);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t60;
if (($addr = $l12 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t61;
if (($addr = $l12 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t62;
F1916::run(($l12 + 96) & 0xFFFFFFFF, (($l24 === 0)) ? 1298688 : $l5, $l24);
F1559::run(($l12 + 696) & 0xFFFFFFFF, ($l12 + 752) & 0xFFFFFFFF, ($l12 + 96) & 0xFFFFFFFF, $l3);
if (($addr = $l12 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 776, $t63);
if (($addr = $l12 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 768, $t64);
if (($addr = $l12 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 760, $t65);
if (($addr = $l12 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 752, $t66);
$l3 = 1;
continue 8;
} while (false);
if (($addr = $l12 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t67;
$l25 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$t68 = !(($l24 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t68) { break 4; }
F45::run(343316718, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l12 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t69;
$t70 = ((1 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t70) { break 2; }
break 4;
} while (false);
do {
if (($addr = $l12 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t71;
$l25 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$t72 = !(($l24 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t72) { break 1; }
F45::run(343316718, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l12 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t73 + (__mul32((($l25 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
F1429::run(($l12 + 48) & 0xFFFFFFFF, $l1, ($l8 + 8) & 0xFFFFFFFF);
do {
$t74 = !(($l25 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t74) { break 1; }
__copy($__bloodpdfEngineM, $l1, ($l12 + 48) & 0xFFFFFFFF, 48);
break 4;
} while (false);
F48::run(343316718, 146);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l12 + 160, (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1)));
break 2;
} while (false);
if (($addr = $l12 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t75 + (__mul32((($l25 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t76;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t77;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t78;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t79;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t80;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t81;
$t82 = F74::run(($l12 + 152) & 0xFFFFFFFF, 48, 686633437);
$l1 = $t82;
__storeF64($l1 + 40, $l16);
__storeF64($l1 + 32, $l15);
__storeF64($l1 + 24, $l14);
__storeF64($l1 + 16, $l13);
__storeF64($l1 + 8, $l6);
__storeF64($l1, $l7);
} while (false);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
$l8 = ($l8 + 624) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l12 + 784) & 0xFFFFFFFF;
}
}
