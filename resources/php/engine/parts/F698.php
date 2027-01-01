<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F698 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
if ((($l2 !== 0))) { goto B7; }
$l1 = 0;
$l5 = 1097744;
$l2 = 0;
goto B6;
B7:
F2292::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B16; }
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
goto B6;
B16:
$t7 = namespace\__loadI64($l3 + 40);
F2633::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, $t7);
$l1 = 0;
$l2 = (namespace\__loadI64($l3 + 24));
$l4 = (namespace\__loadI64($l3 + 16));
$l5 = (namespace\__loadI32($l3 + 8));
B6:
namespace\__storeI32($l0, $l5);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
