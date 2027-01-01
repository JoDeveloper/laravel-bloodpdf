<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F919 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 6256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $l1;
$t1 = !(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t3;
} while (false);
F497::run(($l3 + 3128) & 0xFFFFFFFF, $l0, $l4);
if (($addr = $l3 + 4616) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 3464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t5;
__storeI32($l0 + 3576, (($t4 | $l6) & 255) ? 4294967295 : $l1);
$l4 = ($l3 + 4600) & 0xFFFFFFFF;
do {
$t6 = ($l6 !== 1);
if ($t6) { break 1; }
F920::run(($l3 + 3464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t7);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t8);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t9);
__storeI328($l3 + 3464, 0);
__copy($__bloodpdfEngineM, $l3, ($l3 + 3128) & 0xFFFFFFFF, 3128);
$t10 = F139::run($l0, $l3);
$l4 = $t10;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11;
$t12 = !(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t13;
do {
if (($addr = $l0 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, $l7);
__storeI32($l3 + 4, 0);
__storeI32($l3, $l2);
F527::run($l3, $l7, $l7, 2131424785);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t16;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t17;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t18);
__storeI64($l0 + 1424, $l5);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l2);
} while (false);
__storeI32((($l2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
$__bloodpdfEngineG0 = ($l3 + 6256) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1065712392, 31);
throw new \RuntimeException('wasm trap: unreachable');
}
}
