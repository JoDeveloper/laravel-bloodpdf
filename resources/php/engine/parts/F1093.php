<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1093 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f968($l3, $l1);
$l4 = (namespace\__loadI64($l3 + 16));
$l5 = (namespace\__loadI32($l3));
$l6 = (namespace\__loadI64($l3 + 8));
if ((namespace\__ltu64(((\is_int($v64 = $l6 + -5) ? $v64 : namespace\__add64($l6, -5))), -4))) { goto B24; }
$l7 = ($l0 + 80) & 0xFFFFFFFF;
$l8 = ($l0 + 56) & 0xFFFFFFFF;
$l9 = ($l0 + 32) & 0xFFFFFFFF;
$l10 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = 0;
namespace\__storeI328($l3 + 168, 0);
namespace\__storeI64($l3 + 160, 0);
namespace\__storeI64($l3 + 152, 0);
namespace\__storeI64($l3 + 80, 0);
namespace\__storeI64($l3 + 88, 0);
namespace\__storeI328($l3 + 96, 0);
namespace\__storeI64($l3 + 104, 0);
namespace\__storeI64($l3 + 112, 0);
namespace\__storeI328($l3 + 120, 0);
namespace\__storeI64($l3 + 128, 0);
namespace\__storeI64($l3 + 136, 0);
namespace\__storeI328($l3 + 144, 0);
$l11 = ((($l3 + 48) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B48; }
F927::run(($l3 + 48) & 0xFFFFFFFF, ($l5 + $l1) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l3 + 48)) !== 1))) { goto B24; }
$l13 = ((($l3 + 80) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l11));
namespace\__storeI64($l13, $l14);
$l15 = (namespace\__loadI64($l11 + 8));
namespace\__storeI64($l13 + 8, $l15);
$l16 = (namespace\__loadI64($l11 + 16));
namespace\__storeI64($l13 + 16, $l16);
namespace\__storeI64($l3 + 40, $l16);
namespace\__storeI64($l3 + 32, $l15);
namespace\__storeI64($l3 + 24, $l14);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B48:
namespace\f315($l5, $l6, $l4);
F969::run(($l3 + 48) & 0xFFFFFFFF, $l6);
$l16 = (namespace\__loadI64($l3 + 48));
if ((((3 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B77; }
$l15 = (namespace\__loadI64($l3 + 72));
$l14 = (namespace\__loadI64($l3 + 64));
$l12 = (namespace\__loadI64($l3 + 56));
$l1 = ((($l3 + 80) & 0xFFFFFFFF) + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l10, (namespace\__loadI64($l1)));
if ((!(($l12 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B97; }
$l1 = ((($l3 + 80) & 0xFFFFFFFF) + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l1)));
if ((!(($l14 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B96; }
$l1 = ((($l3 + 80) & 0xFFFFFFFF) + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l1)));
if ((!(($l15 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B95; }
$l1 = ((($l3 + 80) & 0xFFFFFFFF) + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l7, (namespace\__loadI64($l1)));
$l1 = 1;
goto B23;
B97:
namespace\f48(895291200, 46);
namespace\__trap();
B96:
namespace\f48(895291200, 49);
namespace\__trap();
B95:
namespace\f48(895291200, 52);
namespace\__trap();
B77:
namespace\f48(895291200, 43);
namespace\__trap();
B24:
namespace\f315($l5, $l6, $l4);
$l1 = 0;
B23:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
