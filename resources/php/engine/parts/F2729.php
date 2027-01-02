<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2729 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = \unpack('q', \pack('e', $l2))[1];
$l5 = ((($l4 >> 52) & 4095)) & 2047;
if ((($l5 !== 2047))) { goto B9; }
$l5 = (namespace\__loadI64($l0 + 8));
$l4 = (namespace\__loadI64($l1));
if (((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B16; }
if ((namespace\__ltu64(3, ((\is_int($v64 = $l5 - $l4) ? $v64 : namespace\__sub64($l5, $l4)))))) { goto B15; }
B16:
$l4 = (F2894::run($l0, $l4));
goto B14;
B15:
namespace\__storeI32((((namespace\__loadI32($l0)) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1819047278);
$l4 = (\is_int($v64 = $l4 + 4) ? $v64 : namespace\__add64($l4, 4));
B14:
namespace\__storeI64($l1, $l4);
goto B8;
B9:
$l6 = 0;
$l7 = $l4 & 4503599627370495;
if (((($l5 | $l7) !== 0))) { goto B38; }
$l8 = (int)(($l4 < 0));
F2895::run($l0, $l1, ($l8) ? 808333357 : 3157552, 0, 0, ($l8) ? 4 : 3);
goto B8;
B38:
$l9 = (F2196::run($l5, $l7));
if ((($l9 !== 0))) { goto B46; }
F2749::run($l3, $l5, $l7);
$l6 = (namespace\__loadI64($l3 + 8));
$l9 = (namespace\__loadI64($l3));
B46:
F2750::run(($l3 + 16) & 0xFFFFFFFF, $l9);
$t12 = namespace\__loadI64($l3 + 16);
$t13 = namespace\__loadI64($l3 + 24);
$t14 = namespace\__loadI64($l3 + 32);
$l5 = (namespace\__loadI64($l3 + 40));
F2202::run(($l3 + 16) & 0xFFFFFFFF, $t12, $t13, $t14, $l5, (\is_int($v64 = $l5 + $l6) ? $v64 : namespace\__add64($l5, $l6)), 4, 1);
$l7 = (namespace\__loadI64($l3 + 40));
$l9 = (namespace\__loadI64($l3 + 32));
$l5 = (namespace\__loadI64($l3 + 24));
$l6 = (namespace\__loadI64($l3 + 16));
if ((($l4 > -1))) { goto B72; }
$l9 = ($l9 << (8 & 63)) | ((($l5 >> 56) & 255));
$l5 = ($l5 << (8 & 63)) | ((($l6 >> 56) & 255));
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l6 = ($l6 << (8 & 63)) | 45;
B72:
F2895::run($l0, $l1, $l6, $l5, $l9, $l7);
B8:
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
