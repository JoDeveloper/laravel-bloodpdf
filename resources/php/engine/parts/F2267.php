<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2267 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = $l3;
F2099::run($l2, $l5);
do {
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $l1 + $t0) ? $v64 : __add64($l1, $t0));
$t1 = (($l6 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t2;
$t3 = !(($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 !== 0);
if ($t6) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l1);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l7);
F534::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l1, 2023233473);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t8;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t9);
__storeI64($l2 + 8, $l1);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l7);
} while (false);
__storeI64((($l7 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
F726::run($l0, $l5);
F98::run($l0, 1094106, 7);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1011616736, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1011616736, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
