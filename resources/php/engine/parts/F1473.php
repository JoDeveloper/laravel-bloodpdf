<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1473 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
if ((($l1 <= (0.1)))) { goto B13; }
if ((($l1 > (1.2)))) { goto B13; }
$l2 = namespace\__sat_s64((\ceil(($l1 * (3.0)))));
if ((!namespace\__ltu64(((\is_int($v64 = $l2 + -9) ? $v64 : namespace\__add64($l2, -9))), -8))) { goto B18; }
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
return;
B18:
$l3 = 0;
$l4 = (\is_int($v64 = 0 - $l2) ? $v64 : namespace\__sub64(0, $l2));
$l5 = namespace\__fdiv((-0.5), ($l1 * $l1));
$l1 = 0.0;
$l6 = $l2 << (1 & 63);
$l7 = $l6 | 1;
$l8 = ((namespace\f267($l7, 8, 2235021993)) & 0xFFFFFFFF);
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = (\is_int($v64 = $l4 + $l3) ? $v64 : namespace\__add64($l4, $l3));
if ((($l10 > $l2))) { goto B37; }
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B12; }
$l11 = (float)$l10;
$l11 = (F1755::run($l5 * ($l11 * $l11)));
namespace\__storeF64($l9, $l11);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l1 = $l1 + $l11;
continue 1;
}
B37:
if (((((int)(($l1 > (0.0)))) === 0))) { goto B55; }
$l3 = $l7;
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B55; }
namespace\__storeF64($l9, namespace\__fdiv((namespace\__loadF64($l9)), $l1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B55:
namespace\__storeI64($l0 + 24, $l2);
namespace\__store24($l0, $l7, $l7, $l8);
return;
B13:
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
return;
B12:
namespace\f48(1117510996, 73);
namespace\__trap();
}
}
