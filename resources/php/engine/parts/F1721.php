<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1721 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$t0 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$l5 = $t0;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
$t5 = F1188::run($l5, $l1, $l6, $l7, $l8, $l9);
$t6 = F1113::run($l0, $t5, $l2, $l6, $l7, $l8, $l9);
$l2 = $t6;
$t7 = F1034::run($l0, ($l5) ? (((($l2 + $l6) + $l7) + $l8) + $l9) : $l2, $l3, $l4);
return $t7;
}
}
