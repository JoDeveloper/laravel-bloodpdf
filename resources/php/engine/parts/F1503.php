<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1503 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (F1537::run($l2));
$l7 = (F1537::run($l3));
namespace\__storeI328($l5 + 14, $l4);
$l8 = $l6 & 65535;
namespace\__storeI3216($l5 + 10, $l8);
$l9 = $l7 & 65535;
namespace\__storeI3216($l5 + 12, $l9);
$l10 = ($l1 + 72) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32($l1 + 72));
$l7 = 0;
$l4 = $l4 & 255;
$l11 = (namespace\__loadI64($l1 + 80));
$l12 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B28; }
if ((((namespace\__loadI3216U($l6)) !== $l8))) { goto B33; }
if ((((namespace\__loadI3216U((($l6 + 2) & 0xFFFFFFFF))) !== $l9))) { goto B33; }
if ((((namespace\__loadI328U((($l6 + 4) & 0xFFFFFFFF))) === $l4))) { goto B27; }
B33:
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l6 = ($l6 + 6) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B28:
$l6 = (namespace\f69($l10, 6, 644441495));
namespace\__storeI3216($l6 + 4, (namespace\__loadI3216U($l5 + 14)));
namespace\__storeI32($l6, (namespace\__loadI32($l5 + 10)));
$l7 = ($l11 & 0xFFFFFFFF);
if (((namespace\__loadI328U($l1 + 274)))) { goto B27; }
$l6 = (F1538::run($l0, ($l5 + 10) & 0xFFFFFFFF));
namespace\__storeI32((namespace\f69(($l1 + 96) & 0xFFFFFFFF, 4, 644441495)), $l6);
B27:
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return $l7;
}
}
