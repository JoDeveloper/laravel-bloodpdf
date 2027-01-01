<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F22 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
$l2 = \unpack('q', \pack('e', $l1))[1];
$l3 = $l2 << (1 & 63);
$t0 = __ltu64(((\is_int($v64 = $l3 + 9007199254740990) ? $v64 : __add64($l3, 9007199254740990))), 9007199254740992);
if ($t0) { break 1; }
$l4 = \unpack('q', \pack('e', $l0))[1];
$l5 = ((((($l4 >> 52) & 4095)) & 0xFFFFFFFF)) & 2047;
$t1 = ($l5 !== 2047);
if ($t1) { break 2; }
} while (false);
$l0 = $l0 * $l1;
$s0 = __fdiv($l0, $l0);
return $s0;
} while (false);
do {
do {
do {
$l6 = $l4 << (1 & 63);
$t2 = (($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = ($l6 !== $l3);
if ($t3) { break 2; }
break 3;
} while (false);
$l7 = ((((($l2 >> 52) & 4095)) & 0xFFFFFFFF)) & 2047;
$l3 = $l4 & 4503599627370495;
do {
do {
$t4 = $l5;
if ($t4) { break 1; }
$l6 = __clz64($l3);
$l5 = (12 - (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = $l3 << ((((\is_int($v64 = $l6 + 4294967285) ? $v64 : __add64($l6, 4294967285))) & 4294967295) & 63);
break 2;
} while (false);
$l3 = $l3 | 4503599627370496;
} while (false);
$l2 = $l2 & 4503599627370495;
do {
do {
$t5 = $l7;
if ($t5) { break 1; }
$l6 = __clz64($l2);
$l7 = (12 - (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = $l2 << ((((\is_int($v64 = $l6 + 4294967285) ? $v64 : __add64($l6, 4294967285))) & 4294967295) & 63);
break 2;
} while (false);
$l2 = $l2 | 4503599627370496;
} while (false);
$l6 = $l4 & (PHP_INT_MIN);
$l8 = ((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) < ($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7))) ? $l5 : $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = (($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) <= ($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7));
if ($t6) { break 2; }
$t7 = ($l3 === $l2);
if ($t7) { break 4; }
$l4 = (\is_int($v64 = $l3 - $l2) ? $v64 : __sub64($l3, $l2));
$l3 = ((($l4 < 0)) ? $l3 : $l4) << (1 & 63);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t8 = ($l3 === $l2);
if ($t8) { break 2; }
$l2 = (\is_int($v64 = $l3 - $l2) ? $v64 : __sub64($l3, $l2));
$l3 = (($l2 < 0)) ? $l3 : $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ((4503599627370495 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t9) { break 2; }
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l3 = $l3 << (1 & 63);
continue 1;
}
} while (false);
do {
do {
$t10 = (($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < __s32(1));
if ($t10) { break 1; }
$l3 = ($l8 << (52 & 63)) | ((\is_int($v64 = $l3 + -4503599627370496) ? $v64 : __add64($l3, -4503599627370496)));
break 2;
} while (false);
$l3 = __shru64($l3, (((1 - $l8) & 0xFFFFFFFF)));
} while (false);
$l0 = \unpack('e', \pack('q', ($l3 | $l6)))[1];
} while (false);
$s0 = $l0;
return $s0;
} while (false);
return $l0 * (0.0);
}
}
