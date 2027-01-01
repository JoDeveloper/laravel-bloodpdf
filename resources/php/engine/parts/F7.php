<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F7 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$t0 = namespace\__loadI32(0 + 1293128);
if ((($l0 !== $t0))) { goto B2; }
namespace\__storeI32(0 + 1293128, 0);
return;
B2:
if (($addr = $l0 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l0 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l0 === 0))) { goto B12; }
namespace\__storeI32($l0 + 4, $l2);
B12:
if ((($l2 === 0))) { goto B21; }
namespace\__storeI32($l2 + 8, $l0);
goto B20;
B21:
$l2 = (F5::run($l1));
namespace\__storeI32((($l2 << (2 & 31)) & 0xFFFFFFFF) + 1293132, $l0);
if (($l0)) { goto B20; }
F4::run($l2);
return;
B20:
}
}
