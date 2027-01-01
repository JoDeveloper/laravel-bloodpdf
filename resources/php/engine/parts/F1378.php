<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1378 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0.0;
$l7 = 0.0;
$l5 = 1;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B4; }
$l5 = 0;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l1 >= $l7))) === 0))) { goto B4; }
if (((((int)(($l3 <= ($l7 + $l6)))) === 0))) { goto B4; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l2 >= $l1))) === 0))) { goto B4; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (((((int)(($l4 <= ($l1 + $t7)))) === 0))) { goto B4; }
$l5 = 1;
B4:
return $l5;
}
}
