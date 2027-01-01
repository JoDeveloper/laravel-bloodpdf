<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2020 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
$l7 = 0;
if (((($l5 & 65535) !== ($l4 & 65535)))) { goto B5; }
$l7 = (\is_int($v64 = $l6 + 8) ? $v64 : namespace\__add64($l6, 8));
if (((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B3; }
if (((($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B5; }
if (((((namespace\f695($l1, $l2, $l6)) & 65535) !== 1))) { goto B5; }
$l4 = (namespace\f695($l1, $l2, (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2))));
$t6 = F712::run($l1, $l2, (\is_int($v64 = $l6 + 4) ? $v64 : namespace\__add64($l6, 4)));
$l2 = (\is_int($v64 = $l6 + $t6) ? $v64 : namespace\__add64($l6, $t6));
if (((($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B2; }
if (((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B4; }
B5:
$l4 = $l5;
$l2 = $l6;
B4:
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI3216($l0, $l4);
return;
B3:
namespace\f45(1098204614, 8);
namespace\__trap();
B2:
namespace\f45(1098204614, 32);
namespace\__trap();
}
}
