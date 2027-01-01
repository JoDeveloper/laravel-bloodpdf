<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F93 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l1 & 0xFFFFFFFF);
$l7 = (namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF)));
if ((($l7 < 1))) { goto B9; }
$l8 = (namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF)));
if (((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B9; }
if ((namespace\__ltu64(((\is_int($v64 = $l7 - $l8) ? $v64 : namespace\__sub64($l7, $l8))), $l3))) { goto B9; }
$l9 = (namespace\__loadI64($l6));
if ((($l9 === 0))) { goto B9; }
if ((($l3 !== 1))) { goto B25; }
$l10 = ($l9 & 0xFFFFFFFF);
$t8 = namespace\__loadI328U((($l2 & 0xFFFFFFFF)));
namespace\__storeI328((($l10 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t8);
$l3 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
namespace\__storeI64((($l6 + 8) & 0xFFFFFFFF), $l3);
if ((!(($l7 ^ \PHP_INT_MIN) < (2147483648 ^ \PHP_INT_MIN)))) { goto B8; }
$l6 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B7;
B25:
if (((($l3 ^ \PHP_INT_MIN) < (33 ^ \PHP_INT_MIN)))) { goto B38; }
F2792::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l9, $l8, $l7, $l2, $l3);
$l7 = (namespace\__loadI64($l5 + 40));
$l3 = (namespace\__loadI64($l5 + 32));
$l6 = (namespace\__loadI32($l5 + 28));
$l10 = (namespace\__loadI32($l5 + 24));
goto B7;
B38:
F2576::run((\is_int($v64 = $l9 + $l8) ? $v64 : namespace\__add64($l9, $l8)), $l2, $l3);
$l3 = (\is_int($v64 = $l8 + $l3) ? $v64 : namespace\__add64($l8, $l3));
namespace\__storeI64((($l6 + 8) & 0xFFFFFFFF), $l3);
if ((!namespace\__ltu64(($l3 | $l7), 2147483648))) { goto B8; }
$l6 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l10 = ($l9 & 0xFFFFFFFF);
goto B7;
B9:
F232::run($l5, $l1, $l2, $l3, $l4);
$l7 = (namespace\__loadI64($l5 + 16));
$l3 = (namespace\__loadI64($l5 + 8));
$l6 = (namespace\__loadI32($l5 + 4));
$l10 = (namespace\__loadI32($l5));
goto B7;
B8:
namespace\__trap();
B7:
namespace\__storeI32($l0, $l10);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
