<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2619 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if ((($l3 === 0))) { goto B10; }
$l7 = (\is_int($v64 = $l4 + 342) ? $v64 : namespace\__add64($l4, 342));
if (((($l7 ^ \PHP_INT_MIN) < (651 ^ \PHP_INT_MIN)))) { goto B13; }
$l5 = (($l4 < -342)) ? $l5 : ($l5 | 9218868437227405312);
goto B10;
B13:
$t2 = namespace\__loadI64((((((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1283008) & 0xFFFFFFFF));
$l8 = namespace\__clz64($l3);
$l9 = $l3 << ($l8 & 63);
namespace\f20(($l6 + 48) & 0xFFFFFFFF, $t2, 0, $l9, 0);
$l10 = (namespace\__loadI64($l6 + 48));
$l3 = (namespace\__loadI64($l6 + 56));
if (((($l3 & 511) !== 511))) { goto B26; }
$l9 = (F2734::run($l9, $l7));
$l7 = (\is_int($v64 = $l9 + $l10) ? $v64 : namespace\__add64($l9, $l10));
$l3 = namespace\__add64((((int)((($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))))), $l3);
$l10 = -1;
if ((($l7 === -1))) { goto B36; }
$l10 = $l7;
goto B26;
B36:
if (((($l3 & 511) === 511))) { goto B9; }
B26:
$l7 = (($l3 >> 63) & 1);
$l8 = namespace\__add64((namespace\__sub64(((namespace\__add64(((\is_int($v64 = $l4 * 217706) ? $v64 : namespace\__mul64($l4, 217706))), 71106560)) >> (16 & 63)), $l8)), $l7);
if (((($l8 ^ \PHP_INT_MIN) < (2046 ^ \PHP_INT_MIN)))) { goto B45; }
F2735::run(($l6 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l10, $l8, $l5);
$l5 = (namespace\__loadI64($l6 + 24));
$l3 = (namespace\__loadI64($l6 + 16));
goto B8;
B45:
$l4 = namespace\__shru64($l3, ((\is_int($v64 = $l7 + 9) ? $v64 : namespace\__add64($l7, 9))));
if ((($l10 !== 0))) { goto B58; }
if (((($l4 & 3) !== 1))) { goto B58; }
if (((((namespace\__add64((512 << ($l7 & 63)), -1)) & $l3) !== 0))) { goto B58; }
F2736::run(($l6 + 32) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l6 + 40));
$l3 = (namespace\__loadI64($l6 + 32));
goto B8;
B58:
$l5 = (namespace\__add64((namespace\__shru64(((\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1))), 1)), ($l8 << (52 & 63)))) | $l5;
B10:
$l3 = 0;
goto B8;
B9:
F2736::run($l6, $l1, $l2);
$l5 = (namespace\__loadI64($l6 + 8));
$l3 = (namespace\__loadI64($l6));
B8:
namespace\__storeI64($l0, $l3);
namespace\__storeI64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
}
}
