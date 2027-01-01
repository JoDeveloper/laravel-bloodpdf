<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F388 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (\is_int($v64 = $t0 + 1) ? $v64 : __add64($t0, 1));
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t1 + 648) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$t2 = ($l7 === 0);
if ($t2) { break 2; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
$l8 = ($l8 + 920) & 0xFFFFFFFF;
$t4 = ($l9 === 0);
if ($t4) { continue 1; }
break;
}
do {
do {
$t5 = F389::run($l1, 1248024);
$l7 = $t5;
$t6 = (($l7 & 255) !== 1);
if ($t6) { break 1; }
$l8 = (((($l7 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
} while (false);
$t8 = !(($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$t9 = __loadI32((($l4 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t9;
$t10 = !(($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, ($l2 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 24) & 0xFFFFFFFF);
F75::run(($l6 + 8) & 0xFFFFFFFF, 0, 0, 0, 3128, 953767719);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11;
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t12;
__copy($__bloodpdfEngineM, $l8, ($l6 + 24) & 0xFFFFFFFF, 3128);
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F390::run($t13, $t14, $t15);
__storeI64($l0 + 160, $l7);
__storeI64($l0 + 152, 1);
__storeI32($l0 + 148, 0);
__storeI32($l0 + 144, $l8);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 3152) & 0xFFFFFFFF;
}
}
