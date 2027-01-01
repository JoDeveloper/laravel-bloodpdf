<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F696 {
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
do {
do {
do {
$l2 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
$t0 = ($l2 === 0);
if ($t0) { break 1; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l1 < -6917529027641081856));
$l4 = ($l3) ? (((($l1 >> 56) & 255)) & 31) : $t2;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l3) ? $l0 : $t3;
$l6 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l2;
$t4 = (($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) < __s32(1));
if ($t4) { break 5; }
$l0 = ($l5 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = $l7 & 255;
$l1 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t5) { break 7; }
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t6;
$t7 = ($l9 === 0);
if ($t7) { break 2; }
$l2 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
do {
$t8 = ($l3 !== 92);
if ($t8) { break 1; }
$l0 = ($l0 + 2) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + 2) ? $v64 : __add64($l1, 2));
$t9 = (($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t9) { continue 2; }
} while (false);
break;
}
$l7 = (($l3 === $l9)) ? 0 : $l7;
continue 2;
} while (false);
$l2 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
do {
$t10 = ($l3 !== 92);
if ($t10) { break 1; }
$t11 = !(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
$l2 = (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2));
continue 3;
} while (false);
$l7 = $l3;
$t12 = ($l3 === 34);
if ($t12) { continue 1; }
$l7 = $l3;
$t13 = ($l3 === 39);
if ($t13) { continue 1; }
break;
}
do {
do {
$t14 = ($l3 + 4294967173) & 0xFFFFFFFF;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { continue 3; } elseif ($t14 === 2) { break 2; } else { continue 3; }
} while (false);
$l0 = ($l6 + 1) & 0xFFFFFFFF;
$t15 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < ($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6));
if ($t15) { break 4; }
$l6 = $l0;
continue 2;
} while (false);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t16 = $l6;
if ($t16) { continue 1; }
break;
}
$s0 = $l8;
return $s0;
} while (false);
F45::run(181599971, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(181599971, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l4;
}
}
