<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F970 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l4) ? $l1 : $t2;
$l8 = ($l0 + 232) & 0xFFFFFFFF;
$l9 = 0;
if (($addr = $l0 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
$l3 = $l10;
if (($addr = $l0 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t4;
$l4 = $l11;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l3 === 0);
if ($t5) { break 2; }
do {
do {
$t6 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l12 = $t6;
$t7 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
$t8 = ((($l13) ? (((($l12 >> 56) & 255)) & 31) : $t7) !== $l5);
if ($t8) { break 1; }
$t9 = ($l5 === 0);
if ($t9) { break 2; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = F21::run(($l13) ? $l4 : $t10, $l7, $l6);
$t12 = ($t11 === 0);
if ($t12) { break 2; }
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l4 = ($l4 + 80) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
if (($addr = $l0 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 !== 0);
if ($t14) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l10);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l11);
F971::run(($l2 + 8) & 0xFFFFFFFF, $l10, $l10);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t15;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 248, $t17);
__storeI64($l0 + 240, $l3);
__storeI32($l0 + 236, 0);
__storeI32($l0 + 232, $l11);
} while (false);
$l4 = ($l11 + ((($l9 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F972::run($l4);
break 2;
} while (false);
$t18 = F74::run($l8, 80, 3487039337);
$l4 = $t18;
} while (false);
__copy($__bloodpdfEngineM, $l4, $l1, 80);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
