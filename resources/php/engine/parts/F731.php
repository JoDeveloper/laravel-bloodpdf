<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F731 {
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
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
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
$l4 = ($l2 + 16) & 0xFFFFFFFF;
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = (((int)(($l3 === 0))) === 0);
if ($t4) { break 1; }
$l1 = 4294967295;
break 3;
} while (false);
F666::run(($l2 + 8) & 0xFFFFFFFF, $l0, $l1, 1234920);
do {
if (($addr = $l2 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
__storeI64($l2 + 56, $l8);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t8;
__storeI64($l2 + 48, $l9);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 40, $t9);
$l10 = (int)(($l8 < -6917529027641081856));
$l9 = ($l10) ? (((($l8 >> 56) & 255)) & 31) : $l9;
$l11 = (int)(($l9 === $l5));
do {
$t10 = ($l9 !== $l5);
if ($t10) { break 1; }
$t11 = ($l5 === 0);
if ($t11) { break 1; }
if (($addr = $l2 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t13 = F21::run(($l10) ? (($l2 + 40) & 0xFFFFFFFF) : $t12, $l7, $l6);
$l11 = (int)(($t13 === 0));
} while (false);
do {
$t14 = ($l8 < 1);
if ($t14) { break 1; }
F64::run($l4);
} while (false);
$t15 = $l11;
if ($t15) { break 3; }
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l1;
}
}
