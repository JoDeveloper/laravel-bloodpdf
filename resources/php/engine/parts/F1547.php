<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1547 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l3 = (namespace\f1588($l2));
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l5 = (namespace\f1588($l4));
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = (namespace\f1588($l2 + $t4));
$l2 = 0.0;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = (namespace\f1588($l4 + $t6));
$l4 = 0.0;
$l6 = $l6 - $l3;
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B27; }
$l4 = $l6;
if ((($l6 != (0.0)))) { goto B27; }
$l4 = 0.0;
B27:
$l6 = $l7 - $l5;
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B36; }
$l2 = $l6;
if ((($l6 != (0.0)))) { goto B36; }
$l2 = 0.0;
B36:
namespace\__storeF64($l0 + 24, $l2);
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeF64($l0, $l3);
}
}
