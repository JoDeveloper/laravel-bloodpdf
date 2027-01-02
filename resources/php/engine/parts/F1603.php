<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1603 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = (namespace\__loadI64($l3 + 144));
$t1 = namespace\__loadI64($l2 + 144);
$l5 = (\is_int($v64 = $l4 - $t1) ? $v64 : namespace\__sub64($l4, $t1));
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3; }
F1051::run($l1, ($l0 + 4448) & 0xFFFFFFFF, $l5);
$l4 = (namespace\__loadI64($l3 + 152));
$t4 = namespace\__loadI64($l2 + 152);
$l5 = (\is_int($v64 = $l4 - $t4) ? $v64 : namespace\__sub64($l4, $t4));
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B2; }
F1051::run(($l1 + 24) & 0xFFFFFFFF, ($l0 + 4472) & 0xFFFFFFFF, $l5);
$l4 = (namespace\__loadI64($l3 + 160));
$t7 = namespace\__loadI64($l2 + 160);
$l5 = (\is_int($v64 = $l4 - $t7) ? $v64 : namespace\__sub64($l4, $t7));
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1; }
F1050::run(($l1 + 48) & 0xFFFFFFFF, ($l0 + 4424) & 0xFFFFFFFF, $l5);
return;
B3:
namespace\f45(1688183247, 6);
namespace\__trap();
B2:
namespace\f45(1688183247, 16);
namespace\__trap();
B1:
namespace\f45(1688183247, 26);
namespace\__trap();
}
}
