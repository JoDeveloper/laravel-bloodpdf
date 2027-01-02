<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1893 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = (\is_int($v64 = $l4 + $l6) ? $v64 : namespace\__add64($l4, $l6));
if (((($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B16; }
$l9 = 0;
if (((($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B12; }
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 !== $l5))) { goto B26; }
$l9 = 1;
goto B12;
B26:
$l8 = (\is_int($v64 = $l3 + $l10) ? $v64 : namespace\__add64($l3, $l10));
namespace\f20($l7, $l8, 0, $l2, 0);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l11 = (int)((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
$l12 = (int)(((namespace\__loadI64($l7 + 8)) !== 0));
$l13 = (namespace\__loadI64($l7));
$l8 = $l6;
$l14 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { continue 2; }
if (($l11)) { goto B15; }
if (($l12)) { goto B14; }
$l15 = (\is_int($v64 = $l13 + $l14) ? $v64 : namespace\__add64($l13, $l14));
if (((($l15 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B13; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B53; }
if (((namespace\__loadI328U((($l0 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF))))) { goto B12; }
B53:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
break;
}
B16:
namespace\f45(247092474, 3);
namespace\__trap();
B15:
namespace\f45(247092474, 19);
namespace\__trap();
B14:
namespace\f45(247092474, 18);
namespace\__trap();
B13:
namespace\f45(247092474, 17);
namespace\__trap();
B12:
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
return $l9;
}
}
