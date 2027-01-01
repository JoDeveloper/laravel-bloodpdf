<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1526 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = (namespace\__loadI64($l3 + 24));
$t1 = namespace\__loadI64($l2 + 24);
$l6 = (\is_int($v64 = $l5 - $t1) ? $v64 : namespace\__sub64($l5, $t1));
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B3; }
F1013::run($l1, ($l0 + 3176) & 0xFFFFFFFF, $l6, $l4);
$l5 = (namespace\__loadI64($l3 + 32));
$t4 = namespace\__loadI64($l2 + 32);
$l6 = (\is_int($v64 = $l5 - $t4) ? $v64 : namespace\__sub64($l5, $t4));
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B2; }
F1013::run(($l1 + 24) & 0xFFFFFFFF, ($l0 + 3200) & 0xFFFFFFFF, $l6, $l4);
$l5 = (namespace\__loadI64($l3 + 40));
$t7 = namespace\__loadI64($l2 + 40);
$l6 = (\is_int($v64 = $l5 - $t7) ? $v64 : namespace\__sub64($l5, $t7));
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1; }
F1012::run(($l1 + 48) & 0xFFFFFFFF, ($l0 + 3152) & 0xFFFFFFFF, $l6, $l4);
return;
B3:
namespace\f45(1688183247, 6);
namespace\__trap();
B2:
namespace\f45(1688183247, 17);
namespace\__trap();
B1:
namespace\f45(1688183247, 28);
namespace\__trap();
}
}
