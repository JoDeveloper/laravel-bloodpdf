<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1263 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = (\is_int($v64 = $l2 - $l1) ? $v64 : namespace\__sub64($l2, $l1));
if (((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B8; }
$l5 = 0;
$l2 = (namespace\__loadI64($l3 + 16));
$t2 = namespace\__loadI64($l3 + 8);
$l6 = (int)(($l2 < -6917529027641081856));
if ((($l4 !== (($l6) ? (((($l2 >> 56) & 255)) & 31) : $t2)))) { goto B6; }
$l2 = (namespace\__loadI64($l0 + 16));
$t5 = namespace\__loadI64($l0 + 8);
$l7 = (int)(($l2 < -6917529027641081856));
$l2 = ($l7) ? (((($l2 >> 56) & 255)) & 31) : $t5;
$l8 = (\is_int($v64 = $l2 - $l1) ? $v64 : namespace\__sub64($l2, $l1));
$l2 = ((($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 0 : $l8;
$t6 = namespace\__loadI32($l3);
$l6 = ($l6) ? $l3 : $t6;
$t7 = namespace\__loadI32($l0);
$l0 = ((($l7) ? $l0 : $t7) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l4 === 0))) === 0))) { goto B32; }
$l5 = 1;
goto B6;
B32:
if ((($l2 === 0))) { goto B7; }
$l3 = (namespace\__loadI328U($l0));
$l7 = (namespace\__loadI328U($l6));
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
if ((($l7 === ((((((($l3 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l3 | 32) : $l3) & 255)))) { continue 1; }
goto B6;
}
B8:
namespace\f45(1638692854, 1);
namespace\__trap();
B7:
namespace\f48(1638692854, 17);
namespace\__trap();
B6:
return $l5;
}
}
