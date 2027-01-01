<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1503 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l10 = 0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l10 === 32);
if ($t0) { break 2; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l11 = 0;
$l12 = 0;
$l13 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l11 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l14;
$l16 = $l11;
$t1 = ($l1 === $l16);
if ($t1) { break 2; }
$t2 = ($l7 === $l16);
if ($t2) { break 6; }
$l14 = ($l15 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$t3 = __loadI328U((($l6 + $l15) & 0xFFFFFFFF));
$t4 = $t3;
if ($t4) { continue 1; }
break;
}
$t5 = !(($l16 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t5) { break 6; }
$l14 = ($l15 << (3 & 31)) & 0xFFFFFFFF;
$t6 = __loadF64((($l0 + $l14) & 0xFFFFFFFF));
$l17 = $t6;
$l13 = $l13 + $l17;
$t7 = __loadI328U((($l4 + $l15) & 0xFFFFFFFF));
$t8 = $t7;
if ($t8) { continue 2; }
$t9 = !(($l16 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t9) { break 7; }
$t10 = __loadF64((($l2 + $l14) & 0xFFFFFFFF));
$t11 = (((int)(($t10 > ($l17 + (0.001))))) === 0);
if ($t11) { continue 2; }
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
continue 2;
} while (false);
break;
}
$l13 = $l8 - $l13;
$t12 = ($l13 <= (0.001));
if ($t12) { break 2; }
$t13 = ($l12 === 0);
if ($t13) { break 2; }
$l18 = __fdiv($l13, (__u64tof($l12)));
$l11 = \unpack('q', \pack('e', $l18))[1];
$l16 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = ($l16 & 0xFFFFFFFF);
$l15 = ($l6 + $l20) & 0xFFFFFFFF;
$l14 = ($l4 + $l20) & 0xFFFFFFFF;
$l21 = ($l20 << (3 & 31)) & 0xFFFFFFFF;
$l20 = ($l0 + $l21) & 0xFFFFFFFF;
$l21 = ($l2 + $l21) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l1 === $l16);
if ($t14) { break 2; }
$t15 = ($l7 === $l16);
if ($t15) { break 9; }
do {
do {
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = $t16;
if ($t17) { break 1; }
$t18 = !(($l16 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t18) { break 12; }
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = !(($l16 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t21) { break 13; }
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t22;
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t23;
$t24 = ($l17 > ($l13 + (0.001)));
if ($t24) { break 2; }
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l20 = ($l20 + 8) & 0xFFFFFFFF;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l22 = $l18;
do {
$l17 = $l17 - $l13;
$t25 = ($l18 < $l17);
if ($t25) { break 1; }
$l22 = $l18;
$t26 = ($l17 != $l17);
if ($t26) { break 1; }
do {
$t27 = ($l18 == $l17);
if ($t27) { break 1; }
$l22 = $l17;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) | $l11)))[1];
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
__storeF64($l20, $l22 + $l13);
$l19 = 1;
continue 2;
} while (false);
break;
}
$t28 = $l19 & 1;
if ($t28) { continue 1; }
break;
}
} while (false);
return;
} while (false);
F48::run(514771232, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(514771232, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(514771232, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(514771232, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(514771232, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(514771232, 87);
throw new \RuntimeException('wasm trap: unreachable');
}
}
