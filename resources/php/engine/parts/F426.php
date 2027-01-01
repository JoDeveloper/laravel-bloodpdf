<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F426 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
if (($addr = $l0 + 54) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B2; }
namespace\f98($l1, 1095523, 3);
$l2 = (namespace\__loadI64($l0 + 8));
if ((($l2 === 0))) { goto B8; }
$t4 = namespace\__loadI32($l0);
namespace\f213($l1, $t4, $l2);
namespace\__storeI64($l0 + 8, 0);
B8:
namespace\__storeI3216($l0 + 54, 0);
B2:
}
}
