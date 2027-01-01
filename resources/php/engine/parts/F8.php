<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F8 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
namespace\__storeI32($l0, $l1 | 2);
$l2 = ($l1 + $l0) & 0xFFFFFFFF;
namespace\__storeI32((($l2 + 4294967292) & 0xFFFFFFFF), $l1);
$t0 = namespace\__loadI32(0 + 1293444);
if ((($l2 !== $t0))) { goto B7; }
namespace\__storeI32(0 + 1293448, $l0);
namespace\__storeI32($l0 + 4, 0);
return;
B7:
$l3 = (F5::run($l1));
$l4 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
if (($addr = $l4 + 1293452) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI32($l0 + 8, $l1);
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI32($l4 + 1293452, $l0);
if ((($l1 === 0))) { goto B25; }
namespace\__storeI32($l1 + 4, $l0);
goto B24;
B25:
$t5 = namespace\__loadI32(0 + 1295152);
$l0 = $l3 >> (4 & 31);
namespace\__storeI32(0 + 1295152, $t5 | ((1 << ($l0 & 31)) & 0xFFFFFFFF));
$l0 = ($l0 << (2 & 31)) & 0xFFFFFFFF;
if (($addr = $l0 + 1295052) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l0 + 1295052, (\unpack('V', $__bloodpdfEngineM, $addr)[1]) | ((1 << (($l3 & 15) & 31)) & 0xFFFFFFFF));
B24:
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l2, (\unpack('V', $__bloodpdfEngineM, $addr)[1]) & 4294967293);
}
}
