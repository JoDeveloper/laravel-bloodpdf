<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1552 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F2106::run($l1, $l3 << (3 & 63));
$l7 = (namespace\__loadI64($l0 + 40));
$l8 = (namespace\__loadI64($l0 + 32));
$l9 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l9 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B20; }
$t3 = namespace\__loadF32($l2);
$l10 = (F1551::run($l4 + $t3));
$t5 = namespace\__loadF32((($l2 + 4) & 0xFFFFFFFF));
$l11 = (F1551::run($l5 + $t5));
$t7 = (int)(($l8 > 0));
$l8 = (\is_int($v64 = $l10 - $l8) ? $v64 : namespace\__sub64($l10, $l8));
if ((($t7 !== ((int)(($l8 < $l10)))))) { goto B19; }
F2107::run($l1, $l8);
namespace\f95($l1, 32);
$l8 = (\is_int($v64 = $l11 - $l7) ? $v64 : namespace\__sub64($l11, $l7));
if (((((int)(($l7 > 0))) !== ((int)(($l8 < $l11)))))) { goto B18; }
F2107::run($l1, $l8);
namespace\f94($l1, 1060626, 3);
namespace\__storeI64($l0 + 40, $l11);
namespace\__storeI64($l0 + 32, $l10);
namespace\__storeI32($l6 + 12, 174740542);
namespace\__storeI328($l6 + 7, 60);
$l12 = (namespace\__loadF32((($l2 + 8) & 0xFFFFFFFF)));
$l13 = (($l12 > (0.0))) ? (namespace\__sat_u32($l12)) : 0;
namespace\__storeI328($l6 + 11, (namespace\__loadI328U(((($l13 & 15) + 1245320) & 0xFFFFFFFF))));
namespace\__storeI328($l6 + 10, (namespace\__loadI328U((((($l13 >> (4 & 31)) & 15) + 1245320) & 0xFFFFFFFF))));
namespace\__storeI328($l6 + 9, (namespace\__loadI328U((((($l13 >> (8 & 31)) & 15) + 1245320) & 0xFFFFFFFF))));
namespace\__storeI328($l6 + 8, (namespace\__loadI328U((((($l13 >> (12 & 31)) & 15) + 1245320) & 0xFFFFFFFF))));
namespace\f205($l1, ($l6 + 7) & 0xFFFFFFFF, 9);
$l9 = (\is_int($v64 = $l9 + 3) ? $v64 : namespace\__add64($l9, 3));
$l2 = ($l2 + 12) & 0xFFFFFFFF;
$l7 = $l11;
$l8 = $l10;
continue 1;
}
B20:
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
return;
B19:
namespace\f45(90234102, 39);
namespace\__trap();
B18:
namespace\f45(90234102, 48);
namespace\__trap();
}
}
