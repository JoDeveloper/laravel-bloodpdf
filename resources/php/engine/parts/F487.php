<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F487 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
$l14 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l14 = 0.0;
$l15 = (F783::run($l12, $l13, (\is_int($v64 = $l0 + 1) ? $v64 : namespace\__add64($l0, 1)), $l1));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B19; }
if ((!(($l0 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B26; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B25; }
$l16 = ($l0 & 0xFFFFFFFF);
$l17 = (namespace\__loadI328U((($l10 + $l16) & 0xFFFFFFFF)));
$t5 = namespace\__loadI328U((($l8 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((((F792::run($l17, $t5)) & 1) === 0))) { goto B19; }
if ((!(($l0 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B18; }
if ((!(($l0 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B17; }
$l14 = 0.0;
$l16 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$l18 = (namespace\__loadF64((($l4 + $l16) & 0xFFFFFFFF)));
$t11 = namespace\__loadF64((($l2 + $l16) & 0xFFFFFFFF));
$l19 = $l18 - $t11;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B43; }
$l14 = $l19;
if ((($l19 != (0.0)))) { goto B43; }
$l14 = 0.0;
B43:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = (F783::run($l12, $l13, (\is_int($v64 = $l0 + 1) ? $v64 : namespace\__add64($l0, 1)), $l1));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B19; }
if ((!(($l0 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B16; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B15; }
$l16 = ($l15 & 0xFFFFFFFF);
$t18 = namespace\__loadI328U((($l8 + $l16) & 0xFFFFFFFF));
if (((((F792::run($l17, $t18)) & 1) === 0))) { goto B19; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B14; }
if ((!(($l0 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B13; }
$l20 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$l21 = (namespace\__loadF64((($l2 + $l20) & 0xFFFFFFFF)));
$l19 = $l21 - $l18;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B76; }
if ((($l19 != (0.0)))) { goto B75; }
B76:
$l19 = 0.0;
B75:
$l0 = (F783::run($l12, $l13, (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1)), $l1));
if ((!(($l0 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B88; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B12; }
if ((!(($l0 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B11; }
$l17 = (namespace\__loadI328U((($l10 + $l16) & 0xFFFFFFFF)));
$t31 = namespace\__loadI328U((($l8 + (($l0 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((((F792::run($l17, $t31)) & 1) === 0))) { goto B88; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B10; }
$l14 = $l14 + $l19;
$l18 = (namespace\__loadF64((($l4 + $l20) & 0xFFFFFFFF)));
$l19 = $l18 - $l21;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B107; }
if ((($l19 != (0.0)))) { goto B106; }
B107:
$l19 = 0.0;
B106:
$l14 = $l14 + $l19;
$l0 = $l15;
continue 1;
B88:
break;
}
if (((($l15 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B24; }
namespace\f48(452605026, 122);
namespace\__trap();
B26:
namespace\f48(452605026, 17);
namespace\__trap();
B25:
namespace\f48(452605026, 20);
namespace\__trap();
B24:
$t39 = namespace\__loadF64((($l6 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = ($l14 + $l19) + $t39;
B19:
$s0 = $l14;
return $s0;
B18:
namespace\f48(452605026, 28);
namespace\__trap();
B17:
namespace\f48(452605026, 31);
namespace\__trap();
B16:
namespace\f48(452605026, 57);
namespace\__trap();
B15:
namespace\f48(452605026, 60);
namespace\__trap();
B14:
namespace\f48(452605026, 68);
namespace\__trap();
B13:
namespace\f48(452605026, 71);
namespace\__trap();
B12:
namespace\f48(452605026, 89);
namespace\__trap();
B11:
namespace\f48(452605026, 92);
namespace\__trap();
B10:
namespace\f48(452605026, 106);
namespace\__trap();
}
}
