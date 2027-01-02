<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1925 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l0 = (namespace\f69($l0, 28, 2978246673));
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l0 + 24, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
}
}
