<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1726 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l1 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = __loadI64((($l1 + 1960) & 0xFFFFFFFF));
if (($addr = $l1 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = F1173::run($l0, $t0, $t1, $t2, $t3, 100.0);
return $t4;
}
}
