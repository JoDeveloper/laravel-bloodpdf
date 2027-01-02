<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2586 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = 0;
$l7 = 0;
$l8 = 0;
if (((($l4 & 65535) > 63))) { goto B4; }
$t1 = namespace\__loadI64($l0 + 528);
if ((!namespace\__ltu64(($l5 & 65535), $t1))) { goto B4; }
$s0 = (((namespace\__shru64((namespace\__loadI64((((namespace\__loadI32($l0 + 520)) + ((($l5 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))), ($l4 & 65535))) & 0xFFFFFFFF)) & 1;
return $s0;
B4:
$l6 = 0;
$l7 = (namespace\__loadI6432U($l0 + 748));
if ((($l7 === 0))) { goto B16; }
if (((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B16; }
$l8 = (\is_int($v64 = $l7 + 4) ? $v64 : namespace\__add64($l7, 4));
if (((($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B16; }
$t9 = namespace\f720($l1, $l2, (\is_int($v64 = $l7 + 2) ? $v64 : namespace\__add64($l7, 2)));
if (((($l4 & 65535) >= ($t9 & 65535)))) { goto B16; }
$l8 = namespace\__add64($l8, (($l4 & 65535) << (2 & 63)));
if ((namespace\__ltu64($l3, ((\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4)))))) { goto B16; }
$t12 = F737::run($l1, $l2, $l8);
$l6 = (int)((((F1006::run($l1, $l2, (\is_int($v64 = $t12 + $l7) ? $v64 : namespace\__add64($t12, $l7)), $l3, $l5)) & 255) !== 0));
B16:
return $l6;
}
}
