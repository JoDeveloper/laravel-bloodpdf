<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1255 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
if (($addr = $l0 + 4956) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l2 === 4294967295))) { goto B4; }
if (((F1806::run(($l0 + 3960) & 0xFFFFFFFF, $l1)) & 1)) { goto B3; }
B4:
$l2 = (namespace\__loadI32($l0 + 4960));
if ((($l2 === 4294967295))) { goto B14; }
if (((F1806::run(($l0 + 4056) & 0xFFFFFFFF, $l1)) & 1)) { goto B3; }
B14:
$l2 = (F140::run(($l0 + 3024) & 0xFFFFFFFF, $l1));
$l3 = ($l0 + 3960) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l0 + 4056) & 0xFFFFFFFF, $l3, 96);
namespace\__storeI32($l0 + 4960, (namespace\__loadI32($l0 + 4956)));
namespace\__copy($__bloodpdfEngineM, $l3, $l1, 96);
namespace\__storeI32($l0 + 4956, $l2);
B3:
return $l2;
}
}
