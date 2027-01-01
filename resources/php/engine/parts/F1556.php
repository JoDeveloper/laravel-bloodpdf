<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1556 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l3 = 0.0;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l5 = 0.0;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t1 - $l6) - $t3;
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B13; }
$l5 = $l7;
if ((($l7 != (0.0)))) { goto B13; }
$l5 = 0.0;
B13:
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t8 - $l4) - $t9;
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B35; }
$l3 = $l9;
if ((($l9 != (0.0)))) { goto B35; }
$l3 = 0.0;
B35:
namespace\__storeF64($l0 + 24, $l3);
namespace\__storeF64($l0 + 16, $l5);
namespace\__storeF64($l0 + 8, $l7 + $l4);
namespace\__storeF64($l0, $l8 + $l6);
}
}
