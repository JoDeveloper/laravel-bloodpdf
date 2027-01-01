<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F523 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l2 !== 1))) { goto B3; }
namespace\__storeI328($l0 + 12, 1);
namespace\__storeI64($l0, 0);
namespace\__storeI3216($l0 + 13, 0);
namespace\__storeI32($l0 + 8, 0);
return;
B3:
if ((($l2 === 0))) { goto B15; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l3 <= (0.0)))) { goto B15; }
namespace\__storeI3216($l0 + 13, 0);
namespace\__storeI328($l0 + 12, $l2);
namespace\__storeF64($l0, (F1557::run($l3)));
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l0 + 8, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
return;
B15:
namespace\__storeI64($l0 + 7, 0);
namespace\__storeI64($l0, 0);
}
}
