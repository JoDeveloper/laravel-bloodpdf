<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1624 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = F1371::run($l0, $l1, $l3);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
if (($addr = $l2 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = F1184::run($l0, $l1, $l3, $t2, $t3, $t4, $t5);
$l5 = $t6;
break 2;
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t8;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l7) ? $l3 : $t9;
$l5 = 0.0;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = !(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t10) { break 3; }
F119::run(($l4 + 48) & 0xFFFFFFFF, $l3, $l6);
do {
do {
if (($addr = $l4 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11;
$t12 = ((($l7 + 4294839301) & 0xFFFFFFFF) < 5);
if ($t12) { break 1; }
$t13 = ($l7 !== 8419);
if ($t13) { break 2; }
} while (false);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
continue 2;
} while (false);
F1373::run(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l6);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t15;
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
do {
do {
do {
if (($addr = $l4 + 40) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l11 = $t17;
$t18 = ($l11 === 0);
if ($t18) { break 1; }
if (($addr = $l2 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t21 = F123::run($l0, $l7, $l11, $t19, $t20);
$l12 = $t21;
break 2;
} while (false);
do {
do {
$t22 = (($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
$t23 = !(($l8 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t23) { break 2; }
} while (false);
F48::run(646608537, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l9 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t24 = __loadI328S($l11);
$t25 = (($t24 >= 0x80000000 ? $t24 - 0x100000000 : $t24) <= __s32(4294967231));
if ($t25) { break 2; }
do {
$t26 = ($l10 === $l8);
if ($t26) { break 1; }
$t27 = __loadI328S((($l9 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t28 = (($t27 >= 0x80000000 ? $t27 - 0x100000000 : $t27) <= __s32(4294967231));
if ($t28) { break 5; }
} while (false);
__storeI64($l4 + 16, -5764607523034234880);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l11);
__storeI64($l4 + 8, (\is_int($v64 = $l10 - $l6) ? $v64 : __sub64($l10, $l6)));
if (($addr = $l2 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$t33 = F1184::run($l0, $l7, $l4, $t29, $t30, $t31, $t32);
$l12 = $t33;
} while (false);
$l5 = $l5 + $l12;
$l6 = $l10;
continue 2;
} while (false);
break;
}
F52::run(646608537, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(646608537, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l5;
}
}
