<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F597 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l3 = 0;
if (($addr = $l1 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = namespace\__loadI64((($l1 + 88) & 0xFFFFFFFF));
$l4 = (F598::run($l1, $t0, $t1, $l2));
if (($addr = $l1 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l4 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B4; }
if (($addr = $l1 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = ((namespace\__loadI6432U((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) << (32 & 63)) | 1;
B4:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, $l3);
}
}
