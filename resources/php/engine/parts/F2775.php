<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2775 {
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
$l4 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = 0;
$l6 = $l3 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = namespace\__sub64($l5, (((($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l2));
$l9 = 1;
$l10 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = ($l4 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = ($l9 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = (\is_int($v64 = $l2 - $l10) ? $v64 : namespace\__sub64($l2, $l10));
$l14 = 1;
$l15 = $l11;
$l16 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l10 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B34; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B34; }
if (((((\is_int($v64 = $l8 + $l14) ? $v64 : namespace\__add64($l8, $l14))) === 1))) { goto B23; }
$l3 = (namespace\__loadI328U($l15)) & 255;
$l17 = (namespace\__loadI328U($l16));
if ((((($l6) ? ((int)(($l3 > $l17))) : ((int)(($l3 < $l17)))) !== 1))) { goto B43; }
$l10 = (\is_int($v64 = $l10 + $l14) ? $v64 : namespace\__add64($l10, $l14));
$l9 = namespace\__add64(((\is_int($v64 = $l10 - $l5) ? $v64 : namespace\__sub64($l10, $l5))), 1);
continue 3;
B43:
if ((($l3 !== $l17))) { goto B22; }
if ((($l9 === $l14))) { goto B56; }
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
B56:
break;
}
$l11 = ($l11 + $l12) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + $l9) ? $v64 : namespace\__add64($l10, $l9));
continue 1;
B34:
break;
}
break;
}
namespace\__storeI64($l0 + 8, $l9);
namespace\__storeI64($l0, $l5);
return;
B23:
namespace\f48(723109961, 34);
namespace\__trap();
B22:
$l5 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
}
}
