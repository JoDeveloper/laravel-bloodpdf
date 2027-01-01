<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F231 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l1 & 0xFFFFFFFF);
$l7 = (namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF)));
if ((($l7 > -6917529027641081857))) { goto B10; }
$l8 = ((($l7 >> 56) & 255)) & 31;
$l9 = $l1;
goto B9;
B10:
$l8 = (namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI64($l6));
B9:
if ((($l7 > -6917529027641081857))) { goto B27; }
if ((((23 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B27; }
if ((namespace\__ltu64(((\is_int($v64 = 23 - $l8) ? $v64 : namespace\__sub64(23, $l8))), $l3))) { goto B27; }
F2567::run((\is_int($v64 = $l8 + $l1) ? $v64 : namespace\__add64($l8, $l1)), $l2, $l3);
$t7 = namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF));
$l8 = (((\is_int($v64 = $l8 + $l3) ? $v64 : namespace\__add64($l8, $l3))) << (56 & 63)) | (PHP_INT_MIN);
$l3 = (namespace\__loadI64($l6));
$l10 = ((int)(namespace\__ltu64(-6917529027641081857, $l8))) & ((int)(($l3 === 0)));
$l1 = ($l10) ? 0 : $t7;
if ((namespace\__ltu64($l8, -6917529027641081856))) { goto B41; }
if ((!(($l1 ^ \PHP_INT_MIN) < (2147483648 ^ \PHP_INT_MIN)))) { goto B26; }
B41:
$l11 = ($l10) ? 1097342 : (($l3 & 0xFFFFFFFF));
$l12 = ($l10) ? 0 : ((((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF));
$t11 = namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF));
$l8 = ($l10) ? 0 : (($t11 & 72057594037927935) | $l8);
goto B25;
B27:
F2565::run(($l5 + 8) & 0xFFFFFFFF, $l9, $l8, $l7, $l2, $l3, $l4);
$l8 = (namespace\__loadI64($l5 + 24));
$l1 = (namespace\__loadI64($l5 + 16));
$l12 = (namespace\__loadI32($l5 + 12));
$l11 = (namespace\__loadI32($l5 + 8));
goto B25;
B26:
namespace\__trap();
B25:
namespace\__storeI32($l0, $l11);
namespace\__storeI32($l0 + 4, $l12);
namespace\__storeI64($l0 + 8, $l1);
namespace\__storeI64($l0 + 16, $l8);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
