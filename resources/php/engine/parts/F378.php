<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F378 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
if (($addr = $l0 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = __loadI64((($l0 + 88) & 0xFFFFFFFF));
$t2 = F530::run($l0, $t0, $t1, $l1);
$l3 = $t2;
if (($addr = $l0 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = !(($l3 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
if (($addr = $l0 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI6432U((($t5 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = ($t6 << (32 & 63)) | 1;
} while (false);
return $l2;
}
}
