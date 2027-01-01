<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1155 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l0 + 21) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 1))) { goto B7; }
F583::run($l3, $l1);
if (($addr = $l3 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l1 === 0))) { goto B7; }
if (($addr = $l0 + 20) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B19; }
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__storeI328($l0 + 20, 1);
goto B18;
B19:
$l4 = (namespace\__loadI328U($l0 + 12));
if ((($l4 === 1))) { goto B7; }
if ((($l1 !== 1))) { goto B37; }
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l3)));
goto B18;
B37:
$l5 = (namespace\__loadF64($l3));
$l6 = (namespace\__loadF64($l0));
if (((((int)(($l5 > ($l6 + (0.0001))))) === 0))) { goto B46; }
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l3)));
goto B18;
B46:
if (((($l5 + (0.0001)) < $l6))) { goto B7; }
$t19 = namespace\__loadI32((($l1 << (2 & 31)) & 0xFFFFFFFF) + 1244776);
$t20 = namespace\__loadI32((($l4 << (2 & 31)) & 0xFFFFFFFF) + 1244776);
if ((($t19 <= $t20))) { goto B7; }
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l3)));
B18:
namespace\__storeI32($l0 + 16, $l2);
B7:
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
