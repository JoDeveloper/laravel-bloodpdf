<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2415 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l4 = 0;
if ((((namespace\__loadI64($l0 + 8)) !== 8192))) { goto B7; }
$l2 = (namespace\__loadI64($l0 + 72));
$l3 = (\is_int($v64 = $l2 + $l1) ? $v64 : namespace\__add64($l2, $l1));
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
if (((($l3 ^ \PHP_INT_MIN) < (65537 ^ \PHP_INT_MIN)))) { goto B6; }
B7:
$l4 = ((namespace\f272(8192, 2, 24090971)) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 16)) === 0))) { goto B21; }
namespace\f85((namespace\__loadI6432U($l0)));
B21:
namespace\__store24($l0, 8192, 8192, $l4);
$l2 = 1;
B6:
$l1 = (\is_int($v64 = $l2 + $l1) ? $v64 : namespace\__add64($l2, $l1));
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B4; }
namespace\__storeI64($l0 + 72, $l1);
$s0 = $l2;
return $s0;
B5:
namespace\f45(12045485, 9);
namespace\__trap();
B4:
namespace\f45(12045485, 33);
namespace\__trap();
}
}
