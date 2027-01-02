<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F937 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
$l6 = 0;
$l7 = 0;
if ((namespace\__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l1))[1]) & 9223372036854775807)))) { goto B4; }
if ((((int)(($l1 <= (0.0)))) & ($l5 ^ 1))) { goto B4; }
if ((((\abs($l1)) == (INF)))) { goto B4; }
$l1 = ($l1 * $l2) + ((($l1 < (0.0))) ? (-0.5) : (0.5));
$l5 = (int)(($l1 < (0.0)));
$l6 = namespace\__sat_u64((($l5) ? (-$l1) : $l1));
if ((($l6 === 0))) { goto B4; }
if ((($l5 === 0))) { goto B16; }
namespace\f95($l0, 45);
B16:
$l7 = namespace\__divu64($l6, $l3);
F738::run($l0, $l7);
$l3 = namespace\__sub64($l6, ((\is_int($v64 = $l7 * $l3) ? $v64 : namespace\__mul64($l7, $l3))));
if ((($l3 === 0))) { goto B3; }
namespace\f95($l0, 46);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B3; }
if ((($l3 === 0))) { goto B3; }
$l6 = namespace\__divu64($l3, $l4);
$l7 = (\is_int($v64 = $l6 + 48) ? $v64 : namespace\__add64($l6, 48));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B33; }
namespace\f45(23699892, 104);
namespace\__trap();
B33:
namespace\f95($l0, ($l7 & 0xFFFFFFFF));
$l3 = namespace\__sub64($l3, ((\is_int($v64 = $l6 * $l4) ? $v64 : namespace\__mul64($l6, $l4))));
$l4 = namespace\__divu64($l4, 10);
continue 1;
}
B4:
namespace\f95($l0, 48);
B3:
}
}
