<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F122 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l5 = (int)(($l3 < -6917529027641081856));
$l3 = ($l5) ? (((($l3 >> 56) & 255)) & 31) : (((($l4 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l4 : 65535);
if ((($l3 === 0))) { goto B4; }
if (($addr = $l0 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1417::run(($l0 + 72) & 0xFFFFFFFF, ($l5) ? $l2 : $t4, $l3);
$l2 = (namespace\f69(($l0 + 96) & 0xFFFFFFFF, 12, 207963299));
namespace\__storeI6416($l2 + 8, $l3);
namespace\__storeI6432($l2 + 4, $l4);
namespace\__storeI32($l2, $l1);
B4:
}
}
