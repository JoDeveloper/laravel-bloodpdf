<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1557 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__storeI328($l4, 15);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l4 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l4 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l4 + 24, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l4 + 32, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__copy($__bloodpdfEngineM, ($l4 + 40) & 0xFFFFFFFF, $l2, 64);
namespace\__storeI32($l4 + 104, $l3);
F60::run($l0, $l4);
$__bloodpdfEngineG0 = ($l4 + 624) & 0xFFFFFFFF;
}
}
