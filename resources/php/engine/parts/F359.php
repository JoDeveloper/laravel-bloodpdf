<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F359 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
if (($addr = $l0 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = namespace\__loadI64((($l0 + 88) & 0xFFFFFFFF));
$l3 = (F572::run($l0, $t0, $t1, $l1));
if (($addr = $l0 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l3 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B4; }
if (($addr = $l0 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = ((namespace\__loadI6432U((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) << (32 & 63)) | 1;
B4:
return $l2;
}
}
