<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1611 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l8 = (((129 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : 129;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l6 === $l8);
if ($t0) { break 5; }
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t2) { break 5; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
$t4 = ($l10 === 0);
if ($t4) { break 5; }
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
__storeI32($l7, $l10);
$l11 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
do {
do {
do {
do {
do {
$t5 = $l3 & 255;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 1; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } else { break 2; }
} while (false);
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t6;
$t7 = (($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t7) { break 7; }
F48::run(1406183195, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = F1615::run($l0, $l1, $l2, $l4, $l5, $l6, $l7);
$s0 = $t8;
return $s0;
} while (false);
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t9;
$t10 = (($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t10) { break 2; }
F48::run(1406183195, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t11;
$t12 = (($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
F48::run(1406183195, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t13;
$t14 = __loadI32((((($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l2 = $t14;
$l14 = ($l5 & 0xFFFFFFFF);
$l15 = ($l14 << (7 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l2 === 4294967295);
if ($t15) { break 8; }
$t16 = ($l10 === 0);
if ($t16) { break 8; }
do {
$t17 = !(($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
$l3 = ($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t18;
do {
if (($addr = $l3 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
__storeI32($l7, ($l10 + 4294967295) & 0xFFFFFFFF);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t22 = F1604::run($l0, $l1, $l2, ($t21 + $l15) & 0xFFFFFFFF, $l6, $l7);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 1; }
$t24 = ($l11 === $l9);
if ($t24) { break 9; }
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = !(($l5 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN));
if ($t26) { break 4; }
$l10 = 1;
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t28 = __loadI328U((($t27 + $l14) & 0xFFFFFFFF));
$t29 = F1611::run($l0, $l1, $l2, $t28, $l4, $l11, $l6, $l7);
$t30 = $t29 & 1;
if ($t30) { break 11; }
} while (false);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t31;
$l2 = $l16;
continue 2;
} while (false);
break;
}
F48::run(1406183195, 214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1406183195, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = __loadI32((((($l10 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l2 = $t33;
$t34 = ($l2 === 4294967295);
if ($t34) { break 7; }
$t35 = !(($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t35) { break 2; }
$t36 = __loadI328U((((($l10 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t37 = ($t36 !== 1);
if ($t37) { continue 1; }
break;
}
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l5 & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t39 = F1604::run($l0, $l1, $l2, ($t38 + (($l3 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l6, $l7);
$l10 = $t39;
$t40 = (($l10 & 1) === 0);
if ($t40) { break 7; }
$t41 = ($l11 === $l9);
if ($t41) { break 7; }
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = !(($l5 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN));
if ($t43) { break 3; }
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t45 = __loadI328U((($t44 + $l3) & 0xFFFFFFFF));
$l3 = $t45;
$l5 = $l11;
continue 2;
} while (false);
break;
}
F48::run(1406183195, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1406183195, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t46;
$t47 = __loadI32((((($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l2 = $t47;
$l14 = ($l5 & 0xFFFFFFFF);
$l15 = ($l14 << (7 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = ($l2 === 4294967295);
if ($t48) { break 4; }
$t49 = ($l10 === 0);
if ($t49) { break 4; }
do {
$t50 = !(($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t50) { break 1; }
$l3 = ($l13 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t51;
do {
if (($addr = $l3 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
$t53 = ($t52 !== 1);
if ($t53) { break 1; }
__storeI32($l7, ($l10 + 4294967295) & 0xFFFFFFFF);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t55 = F1604::run($l0, $l1, $l2, ($t54 + $l15) & 0xFFFFFFFF, $l6, $l7);
$t56 = (($t55 & 1) === 0);
if ($t56) { break 1; }
$t57 = ($l11 === $l9);
if ($t57) { break 5; }
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = !(($l5 ^ \PHP_INT_MIN) < ($t58 ^ \PHP_INT_MIN));
if ($t59) { break 4; }
$l10 = 1;
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t61 = __loadI328U((($t60 + $l14) & 0xFFFFFFFF));
$t62 = F1611::run($l0, $l1, $l2, $t61, $l4, $l11, $l6, $l7);
$t63 = $t62 & 1;
if ($t63) { break 7; }
} while (false);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t64;
$l2 = $l16;
continue 2;
} while (false);
break;
}
F48::run(1406183195, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1406183195, 91);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = 1;
return $s0;
} while (false);
$l10 = 0;
} while (false);
return $l10;
}
}
