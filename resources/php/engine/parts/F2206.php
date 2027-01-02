<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2206 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
if ((($l0 > 125311))) { goto B5; }
$l2 = $l0 >> (5 & 31);
$t1 = namespace\__loadI328U(((($l2 | 1) + 1062374) & 0xFFFFFFFF));
$t2 = namespace\__loadI328U(((($l2 & 4094) + 1062374) & 0xFFFFFFFF));
$l3 = namespace\__add64((namespace\__add64((((($t1 + 96) & 0xFFFFFFFF) & 127)), (($l0 & 63)))), ((((($t2 + 96) & 0xFFFFFFFF) & 127)) << (7 & 63)));
if ((((4134 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B4; }
$l2 = ((($l3 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$t4 = namespace\__loadI328U((($l2 + 1252585) & 0xFFFFFFFF));
$t5 = namespace\__loadI328U((($l2 + 1252586) & 0xFFFFFFFF));
$l3 = ((((($t4 + 96) & 0xFFFFFFFF) & 127)) << (7 & 63)) | (((($t5 + 96) & 0xFFFFFFFF) & 127));
if ((($l3 === 0))) { goto B5; }
$l1 = namespace\__add64(((\is_int($v64 = $l3 * 3) ? $v64 : namespace\__mul64($l3, 3))), $l1);
if ((!(($l1 ^ \PHP_INT_MIN) < (588 ^ \PHP_INT_MIN)))) { goto B3; }
$l2 = namespace\__mul32((($l1 & 0xFFFFFFFF)), 3);
$t8 = namespace\__loadI328U((($l2 + 1250820) & 0xFFFFFFFF));
$t9 = namespace\__loadI328U((($l2 + 1250822) & 0xFFFFFFFF));
$t10 = namespace\__loadI328U((($l2 + 1250821) & 0xFFFFFFFF));
$l0 = (((((((((((($t8 + 96) & 0xFFFFFFFF) & 127) << (14 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + ((($t9 + 96) & 0xFFFFFFFF) & 127)) & 0xFFFFFFFF) + ((((($t10 + 96) & 0xFFFFFFFF) & 127) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4293918720) & 0xFFFFFFFF;
B5:
$s0 = $l0;
return $s0;
B4:
namespace\f48(1640754338, 39);
namespace\__trap();
B3:
namespace\f48(1535662753, 13);
namespace\__trap();
}
}
