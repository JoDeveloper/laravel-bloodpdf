<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2549 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
do {
if (($addr = $l0 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t0;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
__storeI64($l0 + 472, $l1);
if (($addr = $l0 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t2 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
do {
do {
do {
if (($addr = $l2 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
if (($addr = $l0 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t6;
$t7 = $l2;
if ($t7) { break 2; }
} while (false);
do {
if (($addr = $l0 + 580) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t9 = ($l3 !== $t8);
if ($t9) { break 1; }
if (($addr = $l0 + 552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t10;
$t11 = $l2;
if ($t11) { break 3; }
} while (false);
if (($addr = $l0 + 582) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t13 = ($l3 !== $t12);
if ($t13) { break 3; }
if (($addr = $l0 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t14;
$t15 = ($l3 === 0);
if ($t15) { break 3; }
__storeI32($l0 + 556, ($l3 + 4294967295) & 0xFFFFFFFF);
return;
} while (false);
__storeI32($l0 + 544, ($l2 + 4294967295) & 0xFFFFFFFF);
if (($addr = $l0 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = !(($l3 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN));
if ($t17) { break 3; }
if (($addr = $l0 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t19 = F299::run(($t18 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, 1248432);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 2; }
if (($addr = $l0 + 548) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t21;
$t22 = ($l3 === 0);
if ($t22) { break 2; }
__storeI32($l0 + 548, ($l3 + 4294967295) & 0xFFFFFFFF);
return;
} while (false);
__storeI32($l0 + 552, ($l2 + 4294967295) & 0xFFFFFFFF);
} while (false);
return;
} while (false);
F48::run(1889444035, 43);
throw new \RuntimeException('wasm trap: unreachable');
}
}
