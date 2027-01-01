<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2676 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
$t0 = F2605::run($l0, $l1, $l2);
$l7 = $t0;
$t1 = !(($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
$t2 = __loadI328U((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = $t2;
$t3 = ($l8 === 34);
if ($t3) { break 1; }
do {
$t4 = ($l8 === 91);
if ($t4) { break 1; }
$t5 = ($l8 !== 123);
if ($t5) { break 3; }
$t6 = F2677::run($l0, $l1, $l7, $l3, 0, $l4, $l5);
$l1 = $t6;
break 5;
} while (false);
$t7 = F2678::run($l0, $l1, $l7, $l3, $l4, $l5);
$l1 = $t7;
break 4;
} while (false);
$l9 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t8 = F2623::run($l0, $l1, $l9);
$l10 = $t8;
$t9 = !(($l10 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$t10 = __loadI328U((($l0 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t11 = ($t10 !== 34);
if ($t11) { break 1; }
$t12 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
F642::run($l6, ($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l10 - $l9) ? $v64 : __sub64($l10, $l9)), 2471786245);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t13;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t14;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t15;
$t16 = F74::run($l4, 56, 2471786245);
$l0 = $t16;
__storeI64($l0 + 24, $l2);
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l1);
__storeI328($l0, 3);
$l1 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
break 3;
} while (false);
__storeI64($l6 + 232, $l7);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F175::run(($l6 + 24) & 0xFFFFFFFF, $l0, $l1, ($l6 + 232) & 0xFFFFFFFF, $l3, $t17);
$l0 = ((($l6 + 24) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
do {
if (($addr = $l6 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = $t18;
if ($t19) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 104) & 0xFFFFFFFF, $l0, 56);
$t20 = F74::run($l4, 56, 2471786245);
__copy($__bloodpdfEngineM, $t20, ($l6 + 104) & 0xFFFFFFFF, 56);
if (($addr = $l6 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t21;
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 160) & 0xFFFFFFFF, $l0, 72);
F181::run(($l6 + 160) & 0xFFFFFFFF);
__storeI328($l5 + 24, 8);
$l1 = 0;
__storeI64($l5 + 8, 0);
__storeI64($l5, $l2);
break 2;
} while (false);
F48::run(1235893122, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 240) & 0xFFFFFFFF;
return $l1;
}
}
