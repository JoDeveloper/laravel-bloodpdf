<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1684 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5) ? $l0 : $t2;
$l7 = $l3 & 1;
$l8 = $l2 & 255;
$l9 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l11 = 1;
$t4 = __loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l0 = $t4;
$t5 = (((($l0 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t5) { break 2; }
$t6 = ((((($l0 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t6) { break 2; }
$l1 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l3 = ((int)(($l0 === 92))) & ((int)((($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))));
do {
$l12 = $l2 & 255;
$t7 = ($l12 === 0);
if ($t7) { break 1; }
$l11 = 2;
$t8 = $l3;
if ($t8) { break 3; }
$l2 = (($l0 === $l12)) ? 0 : $l2;
continue 6;
} while (false);
do {
$t9 = ($l3 === 0);
if ($t9) { break 1; }
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2));
$l2 = 0;
continue 4;
} while (false);
$l2 = $l0;
do {
do {
do {
do {
do {
$t10 = ($l0 + 4294967262) & 0xFFFFFFFF;
if ($t10 === 0) { continue 10; } elseif ($t10 === 1) { break 4; } elseif ($t10 === 2) { break 4; } elseif ($t10 === 3) { break 4; } elseif ($t10 === 4) { break 4; } elseif ($t10 === 5) { continue 10; } elseif ($t10 === 6) { break 1; } elseif ($t10 === 7) { break 2; } else { break 3; }
} while (false);
$l0 = ($l9 + 1) & 0xFFFFFFFF;
$t11 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < ($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9));
if ($t11) { break 8; }
$l9 = $l0;
continue 12;
} while (false);
$t12 = (($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) < __s32(1));
if ($t12) { break 3; }
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
continue 11;
} while (false);
$t13 = ($l0 === 91);
if ($t13) { break 9; }
} while (false);
$t14 = ($l0 !== 93);
if ($t14) { break 1; }
$t15 = (($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) > __s32(0));
if ($t15) { break 7; }
} while (false);
$l2 = 0;
$t16 = $l9 | $l10;
if ($t16) { continue 5; }
do {
$t17 = ($l7 === 0);
if ($t17) { break 1; }
$l9 = 0;
$l10 = 0;
$l2 = 0;
$t18 = ($l0 > 32);
if ($t18) { continue 6; }
$l10 = 0;
$l2 = 0;
$t19 = (((((__shru64(4294981120, $l0)) & 0xFFFFFFFF)) & 1) === 0);
if ($t19) { continue 6; }
break 2;
} while (false);
$l9 = 0;
$l10 = 0;
$l2 = 0;
$t20 = ($l0 !== $l8);
if ($t20) { continue 5; }
} while (false);
$s0 = $l4;
return $s0;
} while (false);
$l4 = (\is_int($v64 = $l4 + $l11) ? $v64 : __add64($l4, $l11));
continue 1;
}
} while (false);
break;
}
F45::run(1875870227, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
do {
$l0 = ($l10 + 1) & 0xFFFFFFFF;
$t21 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < ($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10));
if ($t21) { break 1; }
$l10 = $l0;
continue 2;
} while (false);
break;
}
F45::run(1875870227, 151);
throw new \RuntimeException('wasm trap: unreachable');
}
}
