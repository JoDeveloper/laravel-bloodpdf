<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F54 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
$t0 = __loadI328U(0 + 1297080);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI32(0 + 1296548);
$l2 = $t2;
$t3 = __loadI64(0 + 1296560);
$l3 = $t3;
$l4 = (int)(($l3 === 0));
$l5 = ($l4) ? 1296568 : $l2;
do {
do {
$t4 = __loadI64(0 + 1296552);
$l6 = $t4;
$t5 = !__ltu64($l6, (($l4) ? 64 : $l3));
if ($t5) { break 1; }
$l7 = $l5;
break 2;
} while (false);
$l8 = ($l4) ? 128 : ($l3 << (1 & 63));
$t6 = !(($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
$t7 = ((268435455 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t7) { break 3; }
$t8 = F15::run(((($l8 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF);
$l7 = $t8;
$t9 = ($l7 === 0);
if ($t9) { break 3; }
do {
$t10 = ($l6 === 0);
if ($t10) { break 1; }
$l9 = ((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t11 = ($l9 === 0);
if ($t11) { break 1; }
__copy($__bloodpdfEngineM, $l7, $l5, $l9);
} while (false);
do {
$t12 = $l4;
if ($t12) { break 1; }
F10::run($l2);
} while (false);
__storeI64(0 + 1296560, $l8);
__storeI32(0 + 1296548, $l7);
} while (false);
$l4 = ($l7 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l4 + 4, $l1);
__storeI32($l4, $l0);
__storeI64(0 + 1296552, (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1)));
return;
} while (false);
__storeI328(0 + 1297080, 1);
global $__bloodpdfEngineT;
($__bloodpdfEngineT[$l1])($l0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = __loadI64(0 + 1296552);
$l6 = $t13;
$t14 = ($l6 === 0);
if ($t14) { break 2; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
__storeI64(0 + 1296552, $l6);
$t15 = __loadI32(0 + 1296548);
$t16 = __loadI64(0 + 1296560);
$l1 = (((($t16 === 0)) ? 1296568 : $t15) + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
global $__bloodpdfEngineT;
($__bloodpdfEngineT[$t18])($t17);
continue 1;
}
} while (false);
do {
$t19 = __loadI32(0 + 1296548);
$l1 = $t19;
$t20 = ($l1 === 0);
if ($t20) { break 1; }
F10::run($l1);
__storeI64(0 + 1296560, 0);
__storeI32(0 + 1296548, 0);
} while (false);
__storeI328(0 + 1297080, 0);
return;
} while (false);
F31::run(1097356);
throw new \RuntimeException('wasm trap: unreachable');
}
}
