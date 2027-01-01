<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1878 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
if (($addr = $l1 + 20) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B8; }
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\ord($__bloodpdfEngineM[$addr]));
$t3 = $l2;
if ($t3 === 0) { goto B8; } elseif ($t3 === 1) { goto B7; } else { goto B6; }
B8:
namespace\__storeI64($l0 + 7, 0);
namespace\__storeI64($l0, 0);
$l1 = 4294967295;
goto B4;
B7:
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
goto B5;
B6:
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l3 <= (0.0)))) === 0))) { goto B30; }
namespace\__storeI64($l0 + 7, 0);
namespace\__storeI64($l0, 0);
$l1 = 4294967295;
goto B4;
B30:
$l4 = 7;
$t8 = ($l2 + 4294967288) & 0xFFFFFFFF;
if ($t8 === 0) { goto B42; } elseif ($t8 === 1) { goto B44; } else { goto B43; }
B44:
$l4 = 6;
goto B42;
B43:
$l4 = $l2;
B42:
namespace\__storeI3216($l0 + 13, 0);
namespace\__storeI328($l0 + 12, $l4);
namespace\__storeF64($l0, $l3);
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l0 + 8, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
B5:
if (($addr = $l1 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
B4:
namespace\__storeI32($l0 + 16, $l1);
}
}
