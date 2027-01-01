<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1477 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
if ((($l6 === 0))) { goto B21; }
if (((((int)(($l7 <= (0.1)))) === 0))) { goto B20; }
B21:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B10; }
if ((($l1 === 0))) { goto B19; }
if ((($l3 === 0))) { goto B18; }
namespace\__storeF64($l2, (namespace\__loadF64($l0)));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B20:
if ((($l10 < 1))) { goto B11; }
$l11 = (\is_int($v64 = 0 - $l10) ? $v64 : namespace\__sub64(0, $l10));
$l4 = (int)(($l10 < 0));
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l6))) { goto B10; }
$l13 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l7 = 0.0;
$l5 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 > $l10))) { goto B57; }
$l14 = (\is_int($v64 = $l12 + $l5) ? $v64 : namespace\__add64($l12, $l5));
if (((((int)(($l5 < 0))) !== ((int)(($l14 < $l12)))))) { goto B17; }
if ((($l14 < 0))) { goto B65; }
if ((($l14 >= $l6))) { goto B65; }
$l15 = (\is_int($v64 = $l5 + $l10) ? $v64 : namespace\__add64($l5, $l10));
if ((($l4 !== ((int)(($l15 < $l5)))))) { goto B16; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B15; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B14; }
$t15 = namespace\__loadF64((($l0 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t16 = namespace\__loadF64((($l8 + (((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $l7 + ($t15 * $t16);
B65:
$l14 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((($l14 < $l5))) { goto B13; }
$l5 = $l14;
continue 1;
}
B57:
if ((($l12 === $l3))) { goto B12; }
namespace\__storeF64((($l2 + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$l12 = $l13;
continue 1;
}
B19:
namespace\f48(1571544602, 17);
namespace\__trap();
B18:
namespace\f48(1571544602, 13);
namespace\__trap();
B17:
namespace\f45(1571544602, 52);
namespace\__trap();
B16:
namespace\f45(1571544602, 76);
namespace\__trap();
B15:
namespace\f48(1571544602, 69);
namespace\__trap();
B14:
namespace\f48(1571544602, 73);
namespace\__trap();
B13:
namespace\f45(1571544602, 82);
namespace\__trap();
B12:
namespace\f48(1571544602, 88);
namespace\__trap();
B11:
$l14 = namespace\__sat_s64((\floor((($l7 * (1.8799712)) + (0.5)))));
if ((($l14 > 1))) { goto B119; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B10; }
if ((($l1 === 0))) { goto B8; }
if ((($l3 === 0))) { goto B7; }
namespace\__storeF64($l2, (namespace\__loadF64($l0)));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B119:
if (((($l14 & 1) === 0))) { goto B9; }
$l14 = namespace\__shru64(((\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1))), 1);
F2494::run($l0, $l1, $l2, $l3, $l6, $l14, $l14);
F2494::run($l2, $l3, $l4, $l5, $l6, $l14, $l14);
F2494::run($l4, $l5, $l2, $l3, $l6, $l14, $l14);
B10:
return;
B9:
$l14 = (($l14 >> 1) & 9223372036854775807);
$l12 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
F2494::run($l0, $l1, $l2, $l3, $l6, $l14, $l12);
F2494::run($l2, $l3, $l4, $l5, $l6, $l12, $l14);
F2494::run($l4, $l5, $l2, $l3, $l6, $l14, $l14);
return;
B8:
namespace\f48(1571544602, 117);
namespace\__trap();
B7:
namespace\f48(1571544602, 113);
namespace\__trap();
}
}
