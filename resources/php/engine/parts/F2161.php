<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2161 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if ((($l0 > 125311))) { goto B6; }
$l2 = $l0;
$l3 = (($l2 >> 5) & 576460752303423487);
$l4 = $l3 & 4094;
if ((((3915 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B10; }
$t2 = namespace\__loadI328U(((((($l3 & 0xFFFFFFFF)) | 1) + 1061952) & 0xFFFFFFFF));
$t3 = namespace\__loadI328U((((($l4 & 0xFFFFFFFF)) + 1061952) & 0xFFFFFFFF));
$l2 = namespace\__add64((namespace\__add64(($l2 & 63), (((($t2 + 96) & 0xFFFFFFFF) & 127)))), ((((($t3 + 96) & 0xFFFFFFFF) & 127)) << (7 & 63)));
if (((($l2 ^ \PHP_INT_MIN) < (4135 ^ \PHP_INT_MIN)))) { goto B9; }
namespace\f48(1640754338, 39);
namespace\__trap();
B10:
namespace\f48(1640754338, 18);
namespace\__trap();
B9:
$l5 = ((($l2 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$t5 = namespace\__loadI328U((($l5 + 1252073) & 0xFFFFFFFF));
$t6 = namespace\__loadI328U((($l5 + 1252074) & 0xFFFFFFFF));
$l2 = ((((($t5 + 96) & 0xFFFFFFFF) & 127)) << (7 & 63)) | (((($t6 + 96) & 0xFFFFFFFF) & 127));
if ((($l2 === 0))) { goto B6; }
$l1 = namespace\__add64(((\is_int($v64 = $l2 * 3) ? $v64 : namespace\__mul64($l2, 3))), $l1);
if ((!(($l1 ^ \PHP_INT_MIN) < (588 ^ \PHP_INT_MIN)))) { goto B5; }
$l5 = namespace\__mul32((($l1 & 0xFFFFFFFF)), 3);
$t9 = namespace\__loadI328U((($l5 + 1250308) & 0xFFFFFFFF));
$t10 = namespace\__loadI328U((($l5 + 1250310) & 0xFFFFFFFF));
$t11 = namespace\__loadI328U((($l5 + 1250309) & 0xFFFFFFFF));
$l0 = (((((((((((($t9 + 96) & 0xFFFFFFFF) & 127) << (14 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + ((($t10 + 96) & 0xFFFFFFFF) & 127)) & 0xFFFFFFFF) + ((((($t11 + 96) & 0xFFFFFFFF) & 127) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4293918720) & 0xFFFFFFFF;
B6:
$s0 = $l0;
return $s0;
B5:
namespace\f48(1535662753, 13);
namespace\__trap();
}
}
