<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2660 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l4 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = 0;
$l6 = $l3 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = 1 - $l5) ? $v64 : namespace\__sub64(1, $l5));
$l8 = ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = namespace\__sub64($l5, (((($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l2));
$l10 = 1;
$l11 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = ($l4 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = ($l10 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = (\is_int($v64 = $l2 - $l11) ? $v64 : namespace\__sub64($l2, $l11));
$l15 = 1;
$l16 = $l12;
$l17 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l11 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B36; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B36; }
if (((((\is_int($v64 = $l9 + $l15) ? $v64 : namespace\__add64($l9, $l15))) === 1))) { goto B25; }
$l3 = (namespace\__loadI328U($l16)) & 255;
$l18 = (namespace\__loadI328U($l17));
if ((((($l6) ? ((int)(($l3 > $l18))) : ((int)(($l3 < $l18)))) !== 1))) { goto B45; }
$l11 = (\is_int($v64 = $l11 + $l15) ? $v64 : namespace\__add64($l11, $l15));
$l10 = (\is_int($v64 = $l11 + $l7) ? $v64 : namespace\__add64($l11, $l7));
continue 3;
B45:
if ((($l3 !== $l18))) { goto B24; }
if ((($l10 === $l15))) { goto B58; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
continue 1;
B58:
break;
}
$l12 = ($l12 + $l13) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + $l10) ? $v64 : namespace\__add64($l11, $l10));
continue 1;
B36:
break;
}
break;
}
namespace\__storeI64($l0 + 8, $l10);
namespace\__storeI64($l0, $l5);
return;
B25:
namespace\f48(723109961, 34);
namespace\__trap();
B24:
$l5 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
}
}
