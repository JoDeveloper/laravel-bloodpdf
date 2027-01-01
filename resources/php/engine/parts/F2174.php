<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2174 {
public static function run($l0, $l1) {
$l4 = 0;
$l2 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
if ((!(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B3; }
$t3 = namespace\__loadI32($l0);
$l0 = ($l3) ? $l0 : $t3;
$l4 = (F2108::run((namespace\__loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF)))));
if (((($l4 & 255) !== 1))) { goto B11; }
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B19; }
namespace\f48(1537268260, 9);
namespace\__trap();
B19:
$l1 = (F2108::run((namespace\__loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF)))));
if (((($l1 & 255) === 1))) { goto B2; }
B11:
$s0 = 0;
return $s0;
B3:
namespace\f48(1537268260, 2);
namespace\__trap();
B2:
if ((!((4095 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B38; }
namespace\f45(1537268260, 18);
namespace\__trap();
B38:
$l0 = ((((($l4 & 0xFFFFFFFF)) >> (4 & 31)) & 255) + ((((($l1 >> 8) & 72057594037927935)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((($l0 & 255) !== $l0))) { goto B44; }
$s0 = (($l0 & 255) << (8 & 63)) | 1;
return $s0;
B44:
namespace\f45(1537268260, 17);
namespace\__trap();
}
}
