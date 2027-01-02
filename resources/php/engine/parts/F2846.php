<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2846 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$l9 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l5));
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l3))) { goto B20; }
if ((($l2 === $l3))) { goto B19; }
$l12 = (namespace\__loadI328U($l9));
if ((($l12 !== 48))) { goto B25; }
$l12 = $l11 & 1;
$l11 = 0;
if ((($l12 === 0))) { goto B15; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
namespace\__storeI64($l5, $l10);
goto B16;
B25:
if ((((($l11 | ((int)(($l12 !== 46)))) & 1) === 0))) { goto B16; }
$l8 = $l3;
B20:
$l3 = 0;
$l13 = 0;
if ((($l8 === $l4))) { goto B17; }
if (($l11 & 1)) { goto B18; }
$l3 = 0;
$l13 = (\is_int($v64 = $l2 - $l8) ? $v64 : namespace\__sub64($l2, $l8));
$l14 = ((($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? 0 : $l13;
$l13 = (\is_int($v64 = $l4 - $l8) ? $v64 : namespace\__sub64($l4, $l8));
$l13 = ((($l4 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? 0 : $l13;
$l9 = ($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l3))) { goto B58; }
if ((($l14 === $l3))) { goto B57; }
if ((((namespace\__loadI328U($l9)) !== 46))) { goto B56; }
$l13 = $l3;
B58:
namespace\__storeI64($l5, (\is_int($v64 = $l10 + $l13) ? $v64 : namespace\__add64($l10, $l13)));
goto B18;
B57:
namespace\f48(112356019, 83);
namespace\__trap();
B56:
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B19:
namespace\f48(112356019, 11);
namespace\__trap();
B18:
namespace\__storeI64($l7 + 8, 0);
$l13 = (F2848::run($l0, 0, 0, $l1, $l2, $l8, $l4, $l5, ($l7 + 8) & 0xFFFFFFFF));
$l3 = (namespace\__loadI64($l7 + 8));
B17:
namespace\__storeI64($l6, $l3);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
$s0 = $l13;
return $s0;
B16:
$l11 = 1;
B15:
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
return $s0;
}
}
