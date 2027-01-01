<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F733 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l5 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l2 < -6917529027641081856));
$l7 = ($l6) ? (((($l2 >> 56) & 255)) & 31) : $t3;
$l8 = ($l7 & 0xFFFFFFFF);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l6) ? $l1 : $t4;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l3) ? $l0 : $t5;
$l10 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l10;
$l12 = ($l11 & 0xFFFFFFFF);
$l0 = ($l6 + $l12) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l10;
$t6 = (($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
do {
$l3 = (int)(($l4 === $l2));
$t7 = ($l3 === 0);
if ($t7) { break 1; }
$l10 = $l5;
$l13 = $l4;
break 3;
} while (false);
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t8;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l1 = ($l1 + 4294967287) & 0xFFFFFFFF;
$t9 = ($l1 > 23);
if ($t9) { continue 1; }
$t10 = ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 8388627) === 0);
if ($t10) { continue 1; }
break;
}
$l13 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
} while (false);
$t11 = !(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t11) { continue 2; }
$l0 = ($l6 + $l12) & 0xFFFFFFFF;
$t12 = __loadI328S($l0);
$t13 = (($t12 >= 0x80000000 ? $t12 - 0x100000000 : $t12) <= __s32(4294967231));
if ($t13) { break 3; }
do {
$t14 = $l3;
if ($t14) { break 1; }
$t15 = __loadI328S((($l6 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t16 = (($t15 >= 0x80000000 ? $t15 - 0x100000000 : $t15) <= __s32(4294967231));
if ($t16) { break 5; }
} while (false);
$t17 = (((\is_int($v64 = $l13 - $l11) ? $v64 : __sub64($l13, $l11))) !== $l7);
if ($t17) { continue 2; }
$t18 = F21::run($l0, $l9, $l8);
$t19 = $t18;
if ($t19) { continue 2; }
} while (false);
break;
}
$s0 = (int)(!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
return $s0;
} while (false);
F52::run(807388853, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(807388853, 45);
throw new \RuntimeException('wasm trap: unreachable');
}
}
