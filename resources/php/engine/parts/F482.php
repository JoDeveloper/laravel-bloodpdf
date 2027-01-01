<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F482 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 0;
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l2 = $t3;
$l3 = (($l2 === 4294967295)) ? 0 : (($l2 << (32 & 63)) | 1);
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, $l3);
}
}
