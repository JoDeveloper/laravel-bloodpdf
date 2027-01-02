<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2556 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineG0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l10 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (F2056::run($l0, $l1, 1239976));
$l12 = (namespace\__loadI328U((($l2 + 1488) & 0xFFFFFFFF)));
if ((($l12 === 0))) { goto B10; }
namespace\__storeI32($l10 + 24, (namespace\__loadI32($l2 + 1489)));
namespace\__storeI32($l10 + 27, (namespace\__loadI32($l2 + 1492)));
$l13 = (namespace\__loadF64($l2 + 1480));
$l14 = (namespace\__loadI64($l2 + 1472));
goto B9;
B10:
F1692::run(($l10 + 8) & 0xFFFFFFFF, $l0, $l1, 1247936);
$t7 = namespace\__loadI64($l10 + 16);
$l12 = (int)(((namespace\__loadI64($l10 + 8)) === 1));
$l14 = ($l12) ? $t7 : 0;
$l13 = 0.0;
B9:
$l1 = $l4 & 1;
if (((($l5 & 1) === 0))) { goto B35; }
$l15 = (namespace\__loadI64($l6));
$l0 = (namespace\f69($l7, 24, 446345665));
namespace\__storeI32($l0 + 16, $l3);
namespace\__storeI64($l0 + 8, $l11);
namespace\__storeI64($l0, $l15);
if (((F985::run($l2)) & 1)) { goto B34; }
$l0 = (F978::run($l2));
if (($l4 & 1)) { goto B34; }
if (((($l0 & 1) === 0))) { goto B33; }
goto B34;
B35:
if (((($l4 & 1) === 0))) { goto B33; }
B34:
namespace\__storeI328($l9, 1);
B33:
$l4 = (F1649::run($l8, 64, 446345665));
namespace\__storeI64($l4 + 48, $l11);
namespace\__storeI328($l4 + 16, $l12);
namespace\__storeF64($l4 + 8, $l13);
namespace\__storeI64($l4, $l14);
namespace\__storeI328($l4 + 56, $l1);
namespace\__storeI64($l4 + 40, (namespace\__loadI64($l2 + 1536)));
namespace\__storeI64($l4 + 32, (namespace\__loadI64($l2 + 1528)));
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l2 + 1520)));
namespace\__storeI32($l4 + 17, (namespace\__loadI32($l10 + 24)));
namespace\__storeI32($l4 + 20, (namespace\__loadI32($l10 + 27)));
$t24 = namespace\__loadI64($l8 + 8);
namespace\__storeI64($l8 + 8, (\is_int($v64 = $t24 + 1) ? $v64 : namespace\__add64($t24, 1)));
$l14 = (namespace\__loadI64($l6));
$l11 = (\is_int($v64 = $l14 + $l11) ? $v64 : namespace\__add64($l14, $l11));
if (((($l11 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B80; }
namespace\__storeI64($l6, $l11);
$__bloodpdfEngineG0 = ($l10 + 32) & 0xFFFFFFFF;
return;
B80:
namespace\f45(223172832, 60);
namespace\__trap();
}
}
