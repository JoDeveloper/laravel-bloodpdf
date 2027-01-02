<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2726 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (F2776::run($l1, $l2, $l4));
if ((($l6 === 0))) { goto B7; }
if (((F2724::run($l1, $l2, $l6)) & 1)) { goto B6; }
B7:
F2777::run(($l0 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 1233256);
namespace\__storeI328($l0, 1);
goto B5;
B6:
if (((($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B20; }
if (((($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B20; }
$l7 = ($l0 + 40) & 0xFFFFFFFF;
F2778::run($l5, ($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l6 - $l4) ? $v64 : namespace\__sub64($l6, $l4)));
if ((((namespace\__loadI64($l5)) !== 0))) { goto B28; }
$l2 = (namespace\__loadI64($l5 + 8));
namespace\__storeI64($l3, $l6);
if ((namespace\__ltu64(($l2 & 9223372036854775807), 9218868437227405312))) { goto B27; }
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI328($l0 + 72, 7);
namespace\__storeI64($l0 + 64, $l4);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l7, (namespace\__loadI64(0 + 1233256)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64(0 + 1233264)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64(0 + 1233272)));
goto B5;
B28:
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI328($l0 + 72, 7);
namespace\__storeI64($l0 + 64, $l4);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l7, (namespace\__loadI64(0 + 1233256)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64(0 + 1233264)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64(0 + 1233272)));
goto B5;
B27:
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI328($l0, 0);
goto B5;
B20:
namespace\f48(222625019, 28);
namespace\__trap();
B5:
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
