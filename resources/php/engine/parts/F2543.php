<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2543 {
public static function run($l0, $l1, $l2, $l3) {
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
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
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
$l5 = (\is_int($v64 = $l3 - $l2) ? $v64 : __sub64($l3, $l2));
$t0 = (($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
do {
do {
$l9 = (\is_int($v64 = $l5 + -2) ? $v64 : __add64($l5, -2));
$t4 = ((3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
do {
do {
$t5 = ($l9 & 0xFFFFFFFF);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 3; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 2; } else { break 1; }
} while (false);
$l9 = ((($l6 >> 56) & 255)) & 31;
$l10 = (int)(($l6 < -6917529027641081856));
$l11 = ($l10) ? $l9 : $l7;
$t6 = !(($l2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t6) { break 5; }
$l10 = ($l10) ? $l1 : $l8;
$t7 = __loadI328U((($l10 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t8 = ($t7 !== 116);
if ($t8) { break 3; }
$l12 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t9 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t9) { break 6; }
do {
do {
do {
$t10 = __loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = $t10;
$t11 = ($l10 + 4294967196) & 0xFFFFFFFF;
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 6; } elseif ($t11 === 2) { break 6; } elseif ($t11 === 3) { break 6; } elseif ($t11 === 4) { break 3; } else { break 2; }
} while (false);
if (($addr = $l0 + 572) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t12;
break 17;
} while (false);
$t13 = ($l10 !== 114);
if ($t13) { break 4; }
if (($addr = $l0 + 576) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t14;
break 16;
} while (false);
if (($addr = $l0 + 574) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t15;
break 15;
} while (false);
$l9 = ((($l6 >> 56) & 255)) & 31;
$l10 = (int)(($l6 < -6917529027641081856));
$l11 = ($l10) ? $l9 : $l7;
$t16 = !(($l2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t16) { break 6; }
$l10 = ($l10) ? $l1 : $l8;
$t17 = __loadI328U((($l10 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t18 = ($t17 !== 99);
if ($t18) { break 2; }
$l12 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t19 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t19) { break 7; }
$t20 = __loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t21 = ($t20 !== 108);
if ($t21) { break 2; }
$l12 = (\is_int($v64 = $l2 + 2) ? $v64 : __add64($l2, 2));
$t22 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t22) { break 8; }
$t23 = __loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t24 = ($t23 !== 97);
if ($t24) { break 2; }
$l12 = (\is_int($v64 = $l2 + 3) ? $v64 : __add64($l2, 3));
$t25 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t25) { break 9; }
$t26 = __loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t27 = ($t26 !== 115);
if ($t27) { break 2; }
$l12 = (\is_int($v64 = $l2 + 4) ? $v64 : __add64($l2, 4));
$t28 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t28) { break 10; }
$t29 = __loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t30 = ($t29 !== 115);
if ($t30) { break 2; }
if (($addr = $l0 + 578) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t31;
break 14;
} while (false);
$l9 = ((($l6 >> 56) & 255)) & 31;
} while (false);
$t32 = (($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t32) { break 9; }
$l10 = (int)(($l6 < -6917529027641081856));
$l6 = ($l10) ? $l9 : $l7;
$t33 = (($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t33) { break 9; }
$l1 = ($l10) ? $l1 : $l8;
do {
$t34 = ($l2 === $l6);
if ($t34) { break 1; }
$t35 = __loadI328S((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t36 = (($t35 >= 0x80000000 ? $t35 - 0x100000000 : $t35) <= __s32(4294967231));
if ($t36) { break 11; }
} while (false);
do {
$t37 = ($l3 === $l6);
if ($t37) { break 1; }
$t38 = __loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t39 = (($t38 >= 0x80000000 ? $t38 - 0x100000000 : $t38) <= __s32(4294967231));
if ($t39) { break 12; }
} while (false);
__storeI64($l4 + 48, -5764607523034234880);
__storeI64($l4 + 40, $l5);
__storeI32($l4 + 36, 0);
$l1 = ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI32($l4 + 32, $l1);
do {
$l8 = ($l0 + 144) & 0xFFFFFFFF;
$t40 = F378::run($l8, ($l4 + 32) & 0xFFFFFFFF);
$l2 = $t40;
$t41 = (($l2 & 255) !== 1);
if ($t41) { break 1; }
$l1 = (((($l2 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 13;
} while (false);
F642::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l5, 2504745795);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t42;
__storeI64($l4 + 72, $l2);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 64, $t43);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 56, $t44);
$t45 = F1645::run(($l0 + 392) & 0xFFFFFFFF, ($l0 + 416) & 0xFFFFFFFF, $l8, ($l4 + 56) & 0xFFFFFFFF);
$l1 = $t45;
$t46 = ($l2 < 1);
if ($t46) { break 12; }
F64::run(($l4 + 56) & 0xFFFFFFFF);
break 12;
} while (false);
F45::run(1252372897, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1252372897, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1252372897, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1252372897, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1252372897, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1252372897, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1252372897, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1252372897, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1252372897, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1252372897, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1252372897, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l1;
}
}
