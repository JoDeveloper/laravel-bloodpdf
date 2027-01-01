<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2624 {
public static function run($l0, $l1, $l2, $l3, $l4) {
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B3; }
if (((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B3; }
if ((($l3 === $l2))) { goto B8; }
$t3 = namespace\__loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t3 >= 0x80000000 ? $t3 - 0x100000000 : $t3) <= namespace\__s32(4294967231)))) { goto B2; }
B8:
if ((($l4 === $l2))) { goto B15; }
$t6 = namespace\__loadI328S((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t6 >= 0x80000000 ? $t6 - 0x100000000 : $t6) <= namespace\__s32(4294967231)))) { goto B1; }
B15:
F515::run($l0, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l4 - $l3) ? $v64 : namespace\__sub64($l4, $l3)), 1140726275);
return;
B3:
namespace\f48(570363137, 1);
namespace\__trap();
B2:
namespace\f52(570363137, 1);
namespace\__trap();
B1:
namespace\f52(570363137, 1);
namespace\__trap();
}
}
