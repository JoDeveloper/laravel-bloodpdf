<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F65 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
do {
do {
$t3 = F1741::run($l1);
$l6 = $t3;
$t4 = F1742::run($l1, $l6);
$l7 = $t4;
$t5 = (($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$t6 = !__ltu64(((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4), $l7);
if ($t6) { break 2; }
} while (false);
F48::run(1430623518, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F642::run(($l2 + 8) & 0xFFFFFFFF, (((($l3 < -6917529027641081856)) ? $l1 : $l5) + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l7 - $l6) ? $v64 : __sub64($l7, $l6)), 2861247037);
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t7;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t8;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t9;
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0, $t10);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
