<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2485 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l7 = ($l5 & 0xFFFFFFFF);
$l8 = ($l0 - (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l10 = namespace\__fdiv((1.0), (namespace\__u64tof(((\is_int($v64 = $l9 + $l5) ? $v64 : namespace\__add64($l9, $l5))))));
$l11 = 0.0;
$l12 = (\is_int($v64 = 0 - $l5) ? $v64 : namespace\__sub64(0, $l5));
$l5 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 !== $l5))) { goto B16; }
$l8 = ($l0 - (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l0 = ((((((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B13; }
if ((($l3 === 0))) { goto B11; }
namespace\__storeF64($l2, $l10 * $l11);
if ((($l12 < 0))) { goto B29; }
if ((($l12 >= $l4))) { goto B29; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B10; }
$t6 = namespace\__loadF64($l8);
$l11 = $l11 - $t6;
B29:
if ((($l9 >= $l4))) { goto B39; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B9; }
$t9 = namespace\__loadF64($l0);
$l11 = $l11 + $t9;
B39:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
B16:
if ((($l5 < 0))) { goto B57; }
if ((($l5 >= $l4))) { goto B57; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B12; }
$t13 = namespace\__loadF64($l8);
$l11 = $l11 + $t13;
B57:
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B13:
return;
B12:
namespace\f48(7967311, 38);
namespace\__trap();
B11:
namespace\f48(7967311, 55);
namespace\__trap();
B10:
namespace\f48(7967311, 87);
namespace\__trap();
B9:
namespace\f48(7967311, 104);
namespace\__trap();
}
}
