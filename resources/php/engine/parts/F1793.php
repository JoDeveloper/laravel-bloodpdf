<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1793 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = 0;
$l6 = (namespace\__loadI64($l3 + 16));
$t1 = namespace\__loadI64($l3 + 8);
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t1;
if ((($l7 === 0))) { goto B10; }
$l8 = (\is_int($v64 = $l4 + $l7) ? $v64 : namespace\__add64($l4, $l7));
if (((($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B17; }
if (((($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B10; }
$t5 = namespace\__loadI32($l3);
$l9 = (($l6 < -6917529027641081856)) ? $l3 : $t5;
$l2 = (\is_int($v64 = $l2 - $l7) ? $v64 : namespace\__sub64($l2, $l7));
$l10 = ($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B10; }
$l6 = $l7;
$l11 = $l10;
$l12 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B36; }
$l5 = 1;
goto B9;
B36:
$l3 = (namespace\__loadI328U($l12));
$l1 = (namespace\__loadI328U($l11));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
if (((((((((($l1 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l1 | 32) : $l1) & 255) === ((((((($l3 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l3 | 32) : $l3) & 255)))) { continue 1; }
break;
}
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B17:
namespace\f45(1366229826, 10);
namespace\__trap();
B10:
$l4 = 0;
B9:
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0, $l5);
}
}
