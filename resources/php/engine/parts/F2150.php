<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2150 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI6416U((((((($l1 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF) + 1262008) & 0xFFFFFFFF));
$l1 = $t0;
$l4 = (($l1 >> 10) & 18014398509481983);
$l5 = $l2 << ($l4 & 63);
$l1 = $l1 & 1023;
$l1 = ((($l1 ^ \PHP_INT_MIN) < (617 ^ \PHP_INT_MIN))) ? $l1 : 0;
$l6 = ((($l1 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$t1 = __loadI64((($l6 + 1266624) & 0xFFFFFFFF));
$l7 = $t1;
F20::run(($l3 + 16) & 0xFFFFFFFF, $l5, 0, $l7, 0);
$t2 = __loadI64((($l6 + 1266632) & 0xFFFFFFFF));
F20::run($l3, $l5, 0, $t2, 0);
__storeI64($l0, (\is_int($v64 = 292 - $l1) ? $v64 : __sub64(292, $l1)));
__storeI64($l0 + 24, __add64((($l2 ^ -1) & 1), (__shru64($l7, ((\is_int($v64 = 7 - $l4) ? $v64 : __sub64(7, $l4)))))));
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t4;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (\is_int($v64 = $l2 + $t5) ? $v64 : __add64($l2, $t5));
$l2 = __add64($t3, (((int)((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))))));
__storeI64($l0 + 8, (($l2 >> 6) & 288230376151711743));
__storeI64($l0 + 16, ($l2 << (58 & 63)) | ((($l1 >> 6) & 288230376151711743)));
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
