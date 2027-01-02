<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F137 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!namespace\__ltu64(($l2 & 65535), $t0))) { goto B1; }
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32(($l2 & 65535), 20))) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l2 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l0 + 16, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
return;
B1:
namespace\__storeI328($l0 + 18, 0);
namespace\__storeI32($l0 + 14, 4278190080);
namespace\__storeI32($l0, 1094713344);
namespace\__storeI64($l0 + 4, 0);
namespace\__storeI3216($l0 + 12, 0);
}
}
