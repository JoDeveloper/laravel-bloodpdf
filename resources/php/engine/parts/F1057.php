<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1057 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
$t0 = F63::run(1221536, $l0);
$l2 = $t0;
$t1 = ($l2 < 4);
if ($t1) { break 1; }
F65::run(($l1 + 8) & 0xFFFFFFFF, $l0);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
__storeI64($l1 + 72, $l3);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 64, $t3);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 56, $t4);
F704::run(($l1 + 32) & 0xFFFFFFFF, ($l1 + 56) & 0xFFFFFFFF);
do {
$t5 = ($l3 < 1);
if ($t5) { break 1; }
F64::run(($l1 + 56) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t6;
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t7;
do {
do {
do {
do {
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t8;
$l5 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t9 = ((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$t10 = ($l5 & 0xFFFFFFFF);
if ($t10 === 0) { break 3; } elseif ($t10 === 1) { break 2; } else { break 3; }
} while (false);
F344::run($l0, $l4, $l3);
$l3 = 0;
break 3;
} while (false);
do {
$t11 = F1055::run($l0);
$l2 = $t11 & 255;
$t12 = ($l2 === 4);
if ($t12) { break 1; }
$t13 = F1055::run(($l0 + 24) & 0xFFFFFFFF);
$l6 = $t13;
F344::run($l0, 2, $l3);
$l3 = 0;
$l0 = $l6 & 255;
$t14 = ($l0 === 4);
if ($t14) { break 5; }
$t15 = F1056::run($l2, $l0);
$l3 = ($t15 << (8 & 63)) | 1;
break 3;
} while (false);
F344::run($l0, 2, $l3);
$l3 = 0;
break 4;
} while (false);
$t16 = F63::run(1221656, $l0);
$l2 = $t16;
F344::run($l0, 1, $l3);
$l0 = (int)(($l2 < 6));
$l3 = (($l0) ? ($l2 << (8 & 63)) : 0) | $l0;
} while (false);
$l3 = $l3 & 4294967295;
break 2;
} while (false);
$l3 = ((($l2 << (8 & 31)) & 0xFFFFFFFF) | 1);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l3;
}
}
