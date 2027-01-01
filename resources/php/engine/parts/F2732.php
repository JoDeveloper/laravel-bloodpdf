<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2732 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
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
$l4 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__fill($__bloodpdfEngineM, ($l4 + 360) & 0xFFFFFFFF, 0, 344);
__fill($__bloodpdfEngineM, $l4, 0, 352);
$l5 = 1;
__storeI64($l4 + 352, 1);
do {
do {
$t0 = ($l2 < 1);
if ($t0) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = F2734::run($t1, $t2, $l1, $l2);
$l1 = $t3;
break 2;
} while (false);
$t4 = ($l2 > -1);
if ($t4) { break 1; }
$t5 = F2734::run(($l4 + 352) & 0xFFFFFFFF, 44, 1, (\is_int($v64 = 0 - $l2) ? $v64 : __sub64(0, $l2)));
$l5 = $t5;
} while (false);
$l6 = (($l3 == (INF))) ? 9218868437227405311 : (\unpack('q', \pack('e', $l3))[1]);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l6 & 4503599627370495;
$l0 = (int)((($l6 ^ \PHP_INT_MIN) < (4503599627370496 ^ \PHP_INT_MIN)));
$l10 = ($l0) ? $l9 : ($l9 | 4503599627370496);
$l11 = $l10 << (1 & 63);
$t8 = F2735::run($l4, ($l4 + 352) & 0xFFFFFFFF, $l5, $l11 | 1);
$l9 = ($l0) ? -1074 : (__add64(((($l6 >> 52) & 4095)), -1075));
$l12 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$t9 = F2736::run($l8, $l7, $l1, $l2, $l4, $t8, $l12);
$l0 = __s8_32($t9 & 255);
do {
do {
do {
do {
do {
do {
$t10 = ($l6 === 0);
if ($t10) { break 1; }
$t11 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) > __s32(4294967295));
if ($t11) { break 1; }
do {
$t12 = ($l10 !== 4503599627370496);
if ($t12) { break 1; }
$t13 = ($l9 > -1074);
if ($t13) { break 3; }
} while (false);
$t14 = F2735::run($l4, ($l4 + 352) & 0xFFFFFFFF, $l5, (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1)));
$t15 = F2736::run($l8, $l7, $l1, $l2, $l4, $t14, $l12);
$l0 = $t15;
break 3;
} while (false);
do {
$t16 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < __s32(1));
if ($t16) { break 1; }
$t17 = ($l6 === 9218868437227405311);
if ($t17) { break 4; }
$l9 = 1;
break 6;
} while (false);
$t18 = $l0;
if ($t18) { break 4; }
$l6 = __add64(($l6 & 1), $l6);
break 4;
} while (false);
$t19 = F2735::run($l4, ($l4 + 352) & 0xFFFFFFFF, $l5, 18014398509481983);
$t20 = F2736::run($l8, $l7, $l1, $l2, $l4, $t19, (\is_int($v64 = $l9 + -2) ? $v64 : __add64($l9, -2)));
$l0 = $t20;
} while (false);
do {
$t21 = (__s32((__s8_32($l0 & 255))) >= __s32(0));
if ($t21) { break 1; }
$l9 = -1;
break 4;
} while (false);
$l6 = ($l0 & 255) ? $l6 : ($l6 & -2);
break 2;
} while (false);
$l6 = 9218868437227405312;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 704) & 0xFFFFFFFF;
$s0 = \unpack('e', \pack('q', $l6))[1];
return $s0;
} while (false);
$l6 = (\is_int($v64 = $l6 + $l9) ? $v64 : __add64($l6, $l9));
continue 1;
}
return $s0;
}
}
