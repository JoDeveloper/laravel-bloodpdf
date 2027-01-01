<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F998 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
do {
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$t2 = ($l5 !== 0);
if ($t2) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l7 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l1 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
$l6 = 0;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l4) ? $l2 : $t4;
$l9 = ($l5 & 0xFFFFFFFF);
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t5 = __loadI328U((($l8 + $l10) & 0xFFFFFFFF));
$l11 = $t5 & 255;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l3 === 0);
if ($t6) { break 2; }
do {
do {
if (($addr = $l1 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t7 + $l2) & 0xFFFFFFFF;
$t8 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l12 = $t8;
$t9 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
$t10 = ((($l13) ? (((($l12 >> 56) & 255)) & 31) : $t9) !== $l5);
if ($t10) { break 1; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($l13) ? $l4 : $t11;
$t12 = __loadI328U((($l13 + $l10) & 0xFFFFFFFF));
$t13 = ($t12 !== $l11);
if ($t13) { break 1; }
$t14 = F21::run($l13, $l8, $l9);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 80) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__copy($__bloodpdfEngineM, $l7, $l4, 80);
F684::run($l7);
$l6 = 1;
} while (false);
__storeI328($l0, $l6);
}
}
