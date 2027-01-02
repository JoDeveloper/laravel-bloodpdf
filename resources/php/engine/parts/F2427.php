<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2427 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l2 = (F247::run($l0, 32, 1088152717));
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l2 + 24, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l2 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l2 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l2, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6 + $t7;
if ((($l3 > $l4))) { goto B17; }
if ((($l4 != $l4))) { goto B17; }
if ((($l3 == $l4))) { goto B30; }
$l3 = $l4;
goto B17;
B30:
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
B17:
namespace\__storeF64($l0 + 24, $l3);
}
}
