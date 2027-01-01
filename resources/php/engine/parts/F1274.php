<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1274 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
$t3 = ($l5 === 4294967295);
if ($t3) { break 1; }
$t4 = !(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
$t5 = __loadI32((((($l1 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF));
$l6 = $t5;
$t6 = ($l6 === 0);
if ($t6) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
$l8 = 0;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l7 === $l8);
if ($t9) { break 2; }
do {
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 !== $l6);
if ($t11) { break 1; }
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = !(($l8 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN));
if ($t13) { break 6; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t14 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l5, $t15 + $t16);
break 4;
} while (false);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
F133::run($l3, $l6);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F948::run($l4, $t17);
} while (false);
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t18;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l8 === 0);
if ($t19) { break 2; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1274::run(($t20 + $l5) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return;
} while (false);
F48::run(285029302, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(285029302, 40);
throw new \RuntimeException('wasm trap: unreachable');
}
}
