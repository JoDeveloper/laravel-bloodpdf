<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F646 {
public static function run() {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l0 = 0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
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
$l0 = ($__bloodpdfEngineG0 - 1056) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l0;
$t0 = __loadI32(0 + 1298696);
$l1 = $t0;
$t1 = __loadI64(0 + 1297104);
$l2 = $t1;
F57::run(($l0 + 24) & 0xFFFFFFFF, (int)(($l1 === 0)), $l2);
$t2 = __loadI64(0 + 1298464);
$l3 = $t2;
__storeI64($l0 + 16, $l3);
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
__storeI64(0 + 1298464, 0);
} while (false);
__storeI64($l0 + 120, 0);
F647::run(($l0 + 440) & 0xFFFFFFFF);
__storeI32($l0 + 744, 0);
__storeI64($l0 + 736, 0);
__storeI64($l0 + 728, 0);
__storeI64($l0 + 720, 0);
F648::run($l0);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
do {
do {
do {
do {
$t6 = F649::run(344, 32);
$l6 = $t6;
$t7 = ($l6 === 0);
if ($t7) { break 1; }
break 2;
} while (false);
if (($addr = $l0 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
__copy($__bloodpdfEngineM, ($l0 + 752) & 0xFFFFFFFF, ($l0 + 448) & 0xFFFFFFFF, 304);
break 2;
} while (false);
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t9 = __loadI32(0 + 1297408);
$t10 = $t9;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { continue 2; } elseif ($t10 === 2) { break 3; } else { continue 2; }
} while (false);
$t11 = __loadI32(0 + 1297408);
$l8 = $t11;
__storeI32(0 + 1297408, ($l8) ? $l8 : 1);
$t12 = $l8;
if ($t12) { continue 1; }
break;
}
$t13 = F649::run(65536, 64);
$l9 = $t13;
$t14 = ($l9 === 0);
if ($t14) { break 3; }
$l10 = ($l9 & 0xFFFFFFFF);
$l8 = $l10;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ((65535 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t15) { break 2; }
__fill($__bloodpdfEngineM, $l8, 0, 65536);
__deadline();
$l8 += 65536;
$l3 = 65536;
continue 1;
}
} while (false);
$l3 = $l9 ^ (__mul64(1297152, -7046029254386353131));
$t16 = F650::run(__add64($l3, 4354685564936845354));
$l7 = $t16;
__storeI64($l10, 1024);
__storeI64((($l10 + 56) & 0xFFFFFFFF), 5210476010630239282);
$t17 = F650::run(__add64($l3, -2691343689449507777));
__storeI64((($l10 + 24) & 0xFFFFFFFF), $t17);
__storeI64((($l10 + 16) & 0xFFFFFFFF), $l7);
$t18 = F651::run($l9);
__storeI64((($l10 + 8) & 0xFFFFFFFF), ($t18 << (20 & 63)) | 1);
__storeI64(0 + 1297416, $l9);
__storeI64(0 + 1297424, 1);
__storeI64(0 + 1297432, 0);
__storeI32(0 + 1297408, 2);
break 2;
} while (false);
$t19 = __loadI64(0 + 1297416);
$l9 = $t19;
$t20 = ($l9 === 0);
if ($t20) { break 3; }
$l10 = ($l9 & 0xFFFFFFFF);
} while (false);
$l3 = 0;
$l11 = 0;
$t21 = __loadI64((($l10 + 56) & 0xFFFFFFFF));
$t22 = ($t21 !== 5210476010630239282);
if ($t22) { break 3; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t23;
$t24 = ($l12 === 0);
if ($t24) { break 2; }
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t25 = __loadI64(0 + 1297432);
$l11 = $t25;
$l3 = $l11 & 4294967295;
$t26 = ($l3 !== 0);
if ($t26) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = __loadI64(0 + 1297424);
$l3 = $t27;
$t28 = !(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t28) { break 9; }
$t29 = __loadI64(0 + 1297424);
$l7 = $t29;
__storeI64(0 + 1297424, (($l7 === $l3)) ? ((\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1))) : $l7);
$t30 = ($l7 !== $l3);
if ($t30) { continue 1; }
break;
}
$t31 = ($l3 === 0);
if ($t31) { break 8; }
$l7 = __add64($l9, ($l3 << (6 & 63)));
break 3;
} while (false);
$l7 = __add64($l9, ($l3 << (6 & 63)));
$t32 = (($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t32) { break 3; }
$l13 = (\is_int($v64 = $l7 + 48) ? $v64 : __add64($l7, 48));
$t33 = (($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t33) { break 4; }
$t34 = __loadI6432U((($l13 & 0xFFFFFFFF)));
$t35 = __loadI64(0 + 1297432);
$l13 = $t35;
$l8 = (int)(($l13 === $l11));
__storeI64(0 + 1297432, ($l8) ? (__add64((($l11 & -4294967296) | $t34), 4294967296)) : $l13);
$t36 = ($l8 === 0);
if ($t36) { continue 1; }
break;
}
} while (false);
$t37 = ((int)((($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) & 1;
if ($t37) { break 3; }
do {
do {
$t38 = __loadI64((($l7 & 0xFFFFFFFF)));
$l7 = $t38;
$t39 = ((65535 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t39) { break 1; }
$t40 = __loadI64((($l10 + 8) & 0xFFFFFFFF));
$l11 = $t40;
$t41 = ($l11 !== 0);
if ($t41) { break 2; }
$t42 = F651::run($l9);
$l11 = ($t42 << (20 & 63)) | 1;
break 2;
} while (false);
$l11 = (($l7 >> 16) & 281474976710655);
} while (false);
$t43 = (($l11 & 1048575) === 0);
if ($t43) { break 5; }
break 6;
} while (false);
F45::run(137618537, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(137618537, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(210963326, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32(0 + 1297408, 0);
} while (false);
$l3 = 0;
$l11 = 0;
} while (false);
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
$t44 = ($l3 !== 0);
if ($t44) { break 1; }
$l3 = (\is_int($v64 = $l6 + -8) ? $v64 : __add64($l6, -8));
$t45 = (($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t45) { break 2; }
$t46 = __loadI32((($l3 & 0xFFFFFFFF)));
F16::run($t46);
if (($addr = $l0 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t47;
__copy($__bloodpdfEngineM, ($l0 + 752) & 0xFFFFFFFF, ($l0 + 448) & 0xFFFFFFFF, 304);
break 12;
} while (false);
$l8 = ($l6 & 0xFFFFFFFF);
__storeI64($l8 + 24, 8);
__storeI64($l8 + 16, 312);
__storeI64($l8 + 8, $l11);
__storeI64($l8, 4777280506599853908);
$l8 = 1;
$t48 = (1 === 0);
if ($t48) { break 2; }
__copy($__bloodpdfEngineM, (((\is_int($v64 = $l6 + 32) ? $v64 : __add64($l6, 32))) & 0xFFFFFFFF), ($l0 + 440) & 0xFFFFFFFF, 312);
$l10 = 0;
$l7 = 0;
$t49 = __loadI64(0 + 1297416);
$l9 = $t49;
$t50 = ($l9 === 0);
if ($t50) { break 12; }
$l14 = ($l9 & 0xFFFFFFFF);
$t51 = __loadI64((($l14 + 56) & 0xFFFFFFFF));
$t52 = ($t51 !== 5210476010630239282);
if ($t52) { break 12; }
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = !(($l3 ^ \PHP_INT_MIN) < ($t53 ^ \PHP_INT_MIN));
if ($t54) { break 12; }
$l7 = __add64($l9, ($l3 << (6 & 63)));
$t55 = (($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t55) { break 3; }
$t56 = F652::run();
$l13 = $t56;
$l9 = (\is_int($v64 = $l7 + 8) ? $v64 : __add64($l7, 8));
$t57 = (($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t57) { break 4; }
__storeI64((($l9 & 0xFFFFFFFF)), $l6);
$l9 = (\is_int($v64 = $l7 + 16) ? $v64 : __add64($l7, 16));
$t58 = (($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t58) { break 5; }
__storeI64((($l9 & 0xFFFFFFFF)), 312);
$l9 = (\is_int($v64 = $l7 + 24) ? $v64 : __add64($l7, 24));
$t59 = (($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t59) { break 6; }
__storeI64((($l9 & 0xFFFFFFFF)), $l5);
$l9 = (\is_int($v64 = $l7 + 32) ? $v64 : __add64($l7, 32));
$t60 = (($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t60) { break 7; }
__storeI64((($l9 & 0xFFFFFFFF)), $l4);
$l9 = (\is_int($v64 = $l7 + 40) ? $v64 : __add64($l7, 40));
$t61 = (($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t61) { break 8; }
__storeI64((($l9 & 0xFFFFFFFF)), $l13);
$l9 = (\is_int($v64 = $l7 + 48) ? $v64 : __add64($l7, 48));
$t62 = (($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t62) { break 9; }
__storeI64((($l9 & 0xFFFFFFFF)), 8);
$l9 = (\is_int($v64 = $l7 + 56) ? $v64 : __add64($l7, 56));
$t63 = (($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t63) { break 10; }
__storeI64((($l9 & 0xFFFFFFFF)), 4777280506599853908);
$t64 = ($l7 & 0xFFFFFFFF);
$l7 = $l11 << (16 & 63);
__storeI64($t64, $l7 | 1);
$t65 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$t66 = $l7 | $l3;
$l3 = $t65;
$t67 = __loadI64((($l14 + 24) & 0xFFFFFFFF));
$l11 = $t67;
$t68 = F653::run($t66, $l3, $l11);
$l7 = $t68;
$t69 = ($l7 !== 0);
if ($t69) { break 12; }
$t70 = F653::run(0, $l3, $l11);
$l7 = $t70;
break 12;
} while (false);
F45::run(552677431, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(496015838, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1949917047, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 1;
$l8 = 0;
} while (false);
__storeI64($l0 + 128, $l7);
__storeI328($l0 + 120, $l10);
__copy($__bloodpdfEngineM, ($l0 + 136) & 0xFFFFFFFF, ($l0 + 752) & 0xFFFFFFFF, 304);
do {
$t71 = $l8;
if ($t71) { break 1; }
F654::run(($l0 + 120) & 0xFFFFFFFF);
$l7 = 0;
} while (false);
do {
$t72 = __loadI32(0 + 1298696);
$t73 = ($t72 === 0);
if ($t73) { break 1; }
do {
do {
$t74 = __loadI32(0 + 1297096);
$t75 = $t74;
if ($t75) { break 1; }
__storeI64(0 + 1297104, $l2);
break 2;
} while (false);
F55::run($l2);
} while (false);
$t76 = $l1;
if ($t76) { break 1; }
F56::run();
} while (false);
F58::run(($l0 + 24) & 0xFFFFFFFF);
do {
$t77 = __loadI64(0 + 1298464);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t78;
$t79 = ($t77 === $l3);
if ($t79) { break 1; }
__storeI64(0 + 1298464, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l0 + 1056) & 0xFFFFFFFF;
return $l7;
}
}
