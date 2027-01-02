<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2358 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F2713::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B7; }
F710::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 3248831385);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 24, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__storeI64($l0 + 16, $l2);
namespace\__storeI32($l0 + 12, $l4);
namespace\__storeI32($l0 + 8, $l1);
$l1 = 0;
goto B6;
B7:
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 40)));
$l1 = 1;
B6:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
