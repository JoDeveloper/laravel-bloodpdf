<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2070 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$l4 = (\is_int($v64 = $l2 * 3) ? $v64 : __mul64($l2, 3));
$l5 = (\is_int($v64 = $l4 + 3) ? $v64 : __add64($l4, 3));
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = !__ltu64(((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t1), $l5);
if ($t2) { break 1; }
F48::run(1174235274, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F521::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, $l5, 0, 2348470549);
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t4;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, $t6);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
