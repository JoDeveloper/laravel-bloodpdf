<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1764 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 32, $l5);
__storeI64($l7 + 24, $l4);
__storeI32($l7 + 20, $l3);
__storeI32($l7 + 16, $l2);
do {
do {
$t0 = F378::run($l0, ($l7 + 16) & 0xFFFFFFFF);
$l8 = $t0;
$t1 = (($l8 & 255) !== 1);
if ($t1) { break 1; }
$l4 = (($l8 >> 32) & 4294967295);
do {
$t2 = ($l5 < 1);
if ($t2) { break 1; }
F64::run(($l7 + 16) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$t4 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l2 = ($l4 & 0xFFFFFFFF);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t5;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
__storeI64($l7 + 56, 0);
__storeI64($l7 + 48, $l5);
__storeI32($l7 + 44, 0);
__storeI32($l7 + 40, $l3);
F1766::run(($l7 + 40) & 0xFFFFFFFF, $l5, $l5);
if (($addr = $l7 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t8;
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t10);
__storeI64($l1 + 8, $l5);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l3);
} while (false);
F689::run(($l3 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l6);
break 3;
} while (false);
F48::run(1080536743, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
F75::run($l7, 0, 0, 0, 4, 2161073487);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t12;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t13;
__storeI32($l10, $l6);
$t14 = F74::run($l1, 24, 2161073487);
$l1 = $t14;
__storeI64($l1 + 16, $l8);
__storeI64($l1 + 8, 1);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l10);
F381::run($l0, $l2, $l3, $l4, $l5, $l9);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
