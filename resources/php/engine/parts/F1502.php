<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1502 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l18 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l18;
$l19 = 0.0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l15 === $l20);
if ($t0) { break 1; }
$l21 = (\is_int($v64 = $l14 + $l20) ? $v64 : __add64($l14, $l20));
$t1 = (($l21 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t1) { break 4; }
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$t2 = !(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t2) { continue 8; }
$t3 = !(($l21 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t3) { break 3; }
$l22 = ($l21 & 0xFFFFFFFF);
$t4 = __loadI328U((($l10 + $l22) & 0xFFFFFFFF));
$t5 = $t4;
if ($t5) { continue 8; }
$t6 = !(($l21 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
do {
$t7 = __loadI328U((($l2 + $l22) & 0xFFFFFFFF));
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadF64((($l4 + (($l22 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t9;
break 8;
} while (false);
$t10 = (($l21 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t10) { break 6; }
F48::run(686580903, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = $l17 - ($l16 + $l19);
$t11 = (((int)(($l19 > (0.001)))) === 0);
if ($t11) { break 4; }
$l20 = 0;
$l10 = $l12;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t12 = ($l13 !== $l20);
if ($t12) { break 1; }
$l20 = $l13;
break 3;
} while (false);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t13;
$t14 = !(($l21 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t14) { break 3; }
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$t15 = __loadI328U((($l2 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t16 = ($t15 !== 1);
if ($t16) { continue 1; }
break;
}
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
} while (false);
__storeI64($l18 + 24, 0);
__storeI64($l18 + 16, 0);
__storeI64($l18 + 8, 0);
$l22 = (int)(!(($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)));
$l24 = (int)((($l20 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)));
$l20 = $l13;
$l10 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t17 = ($l20 !== 0);
if ($t17) { break 1; }
if (($addr = $l18 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t18;
if (($addr = $l18 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t19;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = (((int)(($l19 > (0.001)))) === 0);
if ($t20) { break 2; }
$l21 = 0;
$l20 = $l14;
$l10 = $l25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l20 === 0);
if ($t21) { break 2; }
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$t22 = __loadI648U($l10);
$l21 = (\is_int($v64 = $l21 + $t22) ? $v64 : __add64($l21, $t22));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t23 = ($l21 !== 0);
if ($t23) { break 1; }
$l21 = $l14;
$l15 = $l13;
$l10 = $l12;
$l22 = $l25;
do {
$t24 = $l24 & 1;
if ($t24) { break 1; }
if (($addr = $l18 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = (((int)(($t25 === 0))) === 0);
if ($t26) { break 5; }
break 25;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t27 = (((int)(($l21 === 0))) === 0);
if ($t27) { break 1; }
$l24 = 0;
continue 4;
} while (false);
$t28 = ($l15 === 0);
if ($t28) { break 6; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t29;
$t30 = !(($l20 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t30) { break 7; }
$l26 = 1;
do {
$l27 = ($l20 & 0xFFFFFFFF);
$t31 = __loadI328U((($l6 + $l27) & 0xFFFFFFFF));
$t32 = ($t31 !== 1);
if ($t32) { break 1; }
$t33 = !(($l20 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t33) { break 9; }
do {
do {
do {
do {
$t34 = __loadI328U((($l2 + $l27) & 0xFFFFFFFF));
$t35 = $t34;
if ($t35) { break 1; }
$t36 = !(($l20 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t36) { break 2; }
$t37 = !(($l20 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t37) { break 14; }
$l24 = ($l27 << (3 & 31)) & 0xFFFFFFFF;
$t38 = __loadF64((($l4 + $l24) & 0xFFFFFFFF));
$l17 = $t38;
$t39 = __loadF64((($l0 + $l24) & 0xFFFFFFFF));
$l16 = $t39;
$t40 = ($l17 > $l16);
if ($t40) { break 4; }
$t41 = ($l16 != $l16);
if ($t41) { break 4; }
$t42 = ($l17 == $l16);
if ($t42) { break 3; }
$l17 = $l16;
break 4;
} while (false);
$t43 = !(($l20 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t43) { break 14; }
$t44 = __loadF64((($l4 + (($l27 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t44;
break 3;
} while (false);
F48::run(686580903, 139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
} while (false);
$t45 = !(($l20 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t45) { break 12; }
$t46 = __loadF64((($l8 + (($l27 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t47 = ($t46 > ($l17 + (0.001)));
if ($t47) { break 1; }
$l26 = 0;
} while (false);
__storeI328($l22, $l26);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l23 = __fdiv($l19, (__u64tof($l21)));
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = ((($l14 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l14;
$l10 = ((($l20 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = ($l13 === $l20);
if ($t48) { continue 3; }
$t49 = ($l21 === $l20);
if ($t49) { break 12; }
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l22 = ($l25 + $l10) & 0xFFFFFFFF;
$l27 = ($l10 + 1) & 0xFFFFFFFF;
$l10 = $l27;
$t50 = __loadI328U((($l22 + 1) & 0xFFFFFFFF));
$t51 = ($t50 !== 1);
if ($t51) { continue 1; }
break;
}
$t52 = __loadI64((($l12 + (($l27 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t52;
$t53 = !(($l21 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t53) { break 12; }
do {
do {
do {
do {
$l10 = ($l21 & 0xFFFFFFFF);
$l22 = ($l2 + $l10) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$t55 = $t54;
if ($t55) { break 1; }
$t56 = !(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t56) { break 2; }
$t57 = !(($l21 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t57) { break 17; }
$l26 = ($l10 << (3 & 31)) & 0xFFFFFFFF;
$t58 = __loadF64((($l4 + $l26) & 0xFFFFFFFF));
$l16 = $t58;
$t59 = __loadF64((($l0 + $l26) & 0xFFFFFFFF));
$l17 = $t59;
$t60 = ($l16 > $l17);
if ($t60) { break 4; }
$t61 = ($l17 != $l17);
if ($t61) { break 4; }
$t62 = ($l16 == $l17);
if ($t62) { break 3; }
$l16 = $l17;
break 4;
} while (false);
$t63 = !(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t63) { break 17; }
$t64 = __loadF64((($l4 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t64;
break 3;
} while (false);
F48::run(686580903, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
$t65 = !(($l21 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t65) { break 15; }
$l17 = $l23;
do {
$t66 = __loadI328U((($l6 + $l10) & 0xFFFFFFFF));
$t67 = ($t66 !== 1);
if ($t67) { break 1; }
$t68 = !(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t68) { break 17; }
$t69 = __loadF64((($l8 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t70 = F372::run($t69 - $l16, 0.0, $l23);
$l17 = $t70;
$t71 = (((int)(($l17 < $l23))) === 0);
if ($t71) { break 1; }
__storeI328((($l25 + $l27) & 0xFFFFFFFF), 0);
} while (false);
$t72 = !(($l21 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t72) { break 17; }
__storeF64((($l0 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16 + $l17);
__storeI328($l22, 0);
$l19 = $l19 - $l17;
continue 1;
}
break;
}
} while (false);
if (($addr = $l18 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t74 = ($t73 === 0);
if ($t74) { break 21; }
} while (false);
F85::run($l25);
break 20;
} while (false);
F48::run(686580903, 114);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 182);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 175);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t75;
$t76 = !(($l21 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t76) { break 1; }
$t77 = __loadI328U((($l2 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
F962::run(($l18 + 8) & 0xFFFFFFFF, $l22 | $t77);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(686580903, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686580903, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(686580903, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l18 + 32) & 0xFFFFFFFF;
return;
} while (false);
$l22 = ($l22 << (3 & 31)) & 0xFFFFFFFF;
$t78 = __loadF64((($l4 + $l22) & 0xFFFFFFFF));
$l23 = $t78;
$t79 = __loadF64((($l0 + $l22) & 0xFFFFFFFF));
$l28 = $t79;
$t80 = ($l23 > $l28);
if ($t80) { break 1; }
$t81 = ($l28 != $l28);
if ($t81) { break 1; }
do {
$t82 = ($l23 == $l28);
if ($t82) { break 1; }
$l23 = $l28;
break 2;
} while (false);
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
} while (false);
$l19 = $l19 + $l23;
continue 1;
}
}
}
