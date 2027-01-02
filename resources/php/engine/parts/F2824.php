<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2824 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = 0;
$l7 = 0;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
if ((((namespace\__loadI328U((($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 92))) { goto B8; }
$l3 = (\is_int($v64 = $l5 + $l3) ? $v64 : namespace\__add64($l5, $l3));
$l6 = 13;
goto B4;
B8:
$l7 = 0;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3; }
$l6 = 6;
if (((((F2741::run(($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l5 - $l4) ? $v64 : namespace\__sub64($l5, $l4)))) & 1) === 0))) { goto B4; }
goto B3;
B5:
namespace\f48(1597138025, 3);
namespace\__trap();
B4:
namespace\__storeI64($l0 + 64, $l3);
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI328($l0 + 72, $l6);
namespace\__store24($l0 + 40, 0, 3, 1053549);
$l7 = 1;
B3:
namespace\__storeI328($l0, $l7);
}
}
