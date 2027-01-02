<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2614 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
if (((namespace\__loadI328U($l0 + 865)))) { goto B9; }
$l7 = (namespace\__loadI64($l0 + 832));
$t3 = namespace\__loadI64($l0 + 696);
$l8 = (\is_int($v64 = $l7 + $t3) ? $v64 : namespace\__add64($l7, $t3));
if (((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B7; }
$l9 = (\is_int($v64 = $l8 + $l3) ? $v64 : namespace\__add64($l8, $l3));
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B6; }
$l8 = (\is_int($v64 = $l9 + $l5) ? $v64 : namespace\__add64($l9, $l5));
if (((($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B5; }
if ((!((16777216 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B8; }
B9:
namespace\__storeI328($l0 + 865, 1);
return;
B8:
$l10 = ($l0 + 688) & 0xFFFFFFFF;
F2326::run($l10, $l7, ($l0 + 712) & 0xFFFFFFFF, $l1);
namespace\f94($l10, 1094458, 3);
if ((($l3 === 0))) { goto B34; }
namespace\f205($l10, $l2, $l3);
namespace\f95($l10, 32);
B34:
$l0 = $l6 & 1;
namespace\f94($l10, ($l0) ? 1093246 : 1093279, ($l0) ? 29 : 8);
F738::run($l10, $l5);
namespace\f94($l10, 1094991, 11);
namespace\f205($l10, $l4, $l5);
namespace\f94($l10, 1095016, 18);
return;
B7:
namespace\f45(226642857, 8);
namespace\__trap();
B6:
namespace\f45(226642857, 7);
namespace\__trap();
B5:
namespace\f45(226642857, 6);
namespace\__trap();
}
}
