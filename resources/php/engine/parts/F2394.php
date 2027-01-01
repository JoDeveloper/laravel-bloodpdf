<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2394 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
if ((($l1 !== 1))) { goto B7; }
F670::run($l2, $l0);
$l1 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 40, $l1);
$l4 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l2 + 32, $l4);
namespace\__storeI32($l2 + 28, (namespace\__loadI32($l2 + 4)));
$l0 = (namespace\__loadI32($l2));
namespace\__storeI32($l2 + 24, $l0);
$l3 = 0;
$l5 = (int)(($l1 < -6917529027641081856));
if ((((($l5) ? (((($l1 >> 56) & 255)) & 31) : $l4) !== 9))) { goto B23; }
$l3 = (int)(((namespace\f21(($l5) ? (($l2 + 24) & 0xFFFFFFFF) : $l0, 1059156, 9)) === 0));
B23:
if ((($l1 < 1))) { goto B7; }
namespace\f64(($l2 + 24) & 0xFFFFFFFF);
B7:
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l3;
}
}
