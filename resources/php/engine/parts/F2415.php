<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2415 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
do {
do {
do {
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = $l3;
if ($t1) { break 1; }
do {
do {
if (($addr = $l2 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
$t5 = (($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
} while (false);
__storeI328($l2 + 16, 1);
break 6;
} while (false);
$l5 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
__storeI64($l2, $l5);
do {
$t6 = __loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t6;
$t7 = ($l6 !== 255);
if ($t7) { break 1; }
do {
$t8 = (($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
__storeI328($l2 + 16, 1);
break 7;
} while (false);
$t9 = __loadI328U((($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t10 = $t9;
if ($t10) { break 4; }
__storeI64($l2, (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2)));
} while (false);
$l3 = 7;
__storeI32($l2 + 12, 7);
__storeI32($l2 + 8, $l6);
break 2;
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
__storeI32($l2 + 12, $l3);
$t11 = ($l3 > 31);
if ($t11) { break 3; }
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t12;
} while (false);
$s0 = ($l6 >> ($l3 & 31)) & 1;
return $s0;
} while (false);
__storeI328($l2 + 16, 1);
__storeI64($l2, $l4);
break 2;
} while (false);
F47::run(1198523759, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return 0;
}
}
