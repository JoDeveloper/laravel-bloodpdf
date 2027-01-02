<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2281 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0 + 54) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B1; }
namespace\f94($l1, 1095765, 3);
namespace\__storeI328($l0 + 54, 1);
B1:
if (($addr = $l0 + 53) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B10; }
if (($addr = $l0 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== $l2))) { goto B10; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) == $l3))) { goto B9; }
B10:
namespace\f94($l1, 1062331, 2);
F738::run($l1, $l2);
namespace\f95($l1, 32);
F1530::run($l1, $l3);
namespace\f94($l1, 1095116, 4);
namespace\__storeI32($l0 + 48, $l2);
namespace\__storeI328($l0 + 53, 1);
namespace\__storeF64($l0 + 24, $l3);
B9:
}
}
