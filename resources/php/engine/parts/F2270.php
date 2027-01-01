<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2270 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
if (((namespace\__loadI328U($l0 + 865)))) { goto B8; }
$l5 = (namespace\__loadI64($l0 + 832));
$t3 = namespace\__loadI64($l0 + 696);
$l6 = (\is_int($v64 = $l5 + $t3) ? $v64 : namespace\__add64($l5, $t3));
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B6; }
$l7 = (\is_int($v64 = $l6 + $l3) ? $v64 : namespace\__add64($l6, $l3));
if (((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B5; }
if ((!((16777216 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B7; }
B8:
namespace\__storeI328($l0 + 865, 1);
return;
B7:
$l8 = ($l0 + 688) & 0xFFFFFFFF;
F2271::run($l8, $l5, ($l0 + 712) & 0xFFFFFFFF, $l1);
$l0 = $l4 & 1;
namespace\f98($l8, ($l0) ? 1093010 : 1093043, ($l0) ? 32 : 11);
F713::run($l8, $l3);
namespace\f98($l8, 1094758, 11);
namespace\f213($l8, $l2, $l3);
namespace\f98($l8, 1094783, 18);
return;
B6:
namespace\f45(405131272, 7);
namespace\__trap();
B5:
namespace\f45(405131272, 6);
namespace\__trap();
}
}
