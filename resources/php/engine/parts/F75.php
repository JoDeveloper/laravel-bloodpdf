<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F75 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = $l4 & ((\is_int($v64 = 0 - $l4) ? $v64 : __sub64(0, $l4)));
$l7 = (((16 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : 16;
F2561::run($l6, $l1, $l2, $l3, $l4, ((($l7 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN))) ? $l7 : 64, $l5);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t1);
__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
}
}
