<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2442 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0;
$l13 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$t0 = F2020::run($l0, $l1, 1239056);
$l14 = $t0;
do {
do {
$t1 = __loadI328U((($l2 + 1464) & 0xFFFFFFFF));
$l15 = $t1;
$t2 = ($l15 === 0);
if ($t2) { break 1; }
if (($addr = $l2 + 1465) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l13 + 16, $t3);
if (($addr = $l2 + 1468) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l13 + 19, $t4);
if (($addr = $l2 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t5;
if (($addr = $l2 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t6;
break 2;
} while (false);
F1621::run($l13, $l0, $l1, 1246992);
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (int)(($t8 === 1));
$l17 = ($l15) ? $t7 : 0;
$l16 = 0.0;
} while (false);
__storeI328($l13 + 40, $l15);
__storeF64($l13 + 32, $l16);
__storeI64($l13 + 24, $l17);
if (($addr = $l13 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l13 + 41, $t9);
if (($addr = $l13 + 19) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l13 + 44, $t10);
do {
do {
do {
$t11 = (($l5 & 1) === 0);
if ($t11) { break 1; }
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t12;
$t13 = F74::run($l7, 24, 446345665);
$l1 = $t13;
__storeI32($l1 + 16, $l3);
__storeI64($l1 + 8, $l14);
__storeI64($l1, $l17);
$t14 = F949::run($l2);
$t15 = $t14 & 1;
if ($t15) { break 2; }
$t16 = F943::run($l2);
$l1 = $t16;
$t17 = $l4 & 1;
if ($t17) { break 2; }
$t18 = (($l1 & 1) === 0);
if ($t18) { break 3; }
break 2;
} while (false);
$t19 = (($l4 & 1) === 0);
if ($t19) { break 2; }
} while (false);
__storeI328($l12, 1);
} while (false);
$l2 = ($l2 + 1496) & 0xFFFFFFFF;
$l17 = $l14;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l17 === 0);
if ($t20) { break 2; }
F2445::run($l8, ($l13 + 24) & 0xFFFFFFFF);
F2445::run($l9, $l2);
F962::run($l10, $l4);
F2446::run($l11, 0);
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
continue 1;
}
} while (false);
do {
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t21;
$l14 = (\is_int($v64 = $l17 + $l14) ? $v64 : __add64($l17, $l14));
$t22 = (($l14 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
__storeI64($l6, $l14);
$__bloodpdfEngineG0 = ($l13 + 48) & 0xFFFFFFFF;
return;
} while (false);
F45::run(223172832, 69);
throw new \RuntimeException('wasm trap: unreachable');
}
}
