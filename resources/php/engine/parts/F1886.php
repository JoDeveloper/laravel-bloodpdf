<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1886 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
$t0 = F1884::run($l1, $l2);
$l3 = $t0;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l2 < -6917529027641081856));
$t3 = __ltu64($l3, (($l4) ? (((($l2 >> 56) & 255)) & 31) : $t2));
if ($t3) { break 1; }
__storeI328($l0, 0);
return;
} while (false);
do {
do {
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI328U((((($l4) ? $l1 : $t4) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = ($t5 + 4294967248) & 0xFFFFFFFF;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 2; } else { break 3; }
} while (false);
__storeI328($l0 + 8, 0);
__storeI328($l0, 1);
__storeI64($l0 + 16, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)));
return;
} while (false);
__storeI328($l0 + 8, 1);
__storeI328($l0, 1);
__storeI64($l0 + 16, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)));
return;
} while (false);
__storeI328($l0, 0);
}
}
