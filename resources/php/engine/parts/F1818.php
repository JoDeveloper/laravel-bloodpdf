<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1818 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 0;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if ((($t0 != $t1))) { goto B3; }
if (($addr = $l0 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
if ((($t3 !== $t4))) { goto B3; }
$l2 = (F101::run(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF));
B3:
return $l2;
}
}
