<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2067 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
if ((((namespace\__loadI328U($l1 + 3131)) !== 1))) { goto B8; }
$l6 = 0;
$l1 = 1098293;
$l7 = 0;
goto B7;
B8:
$l7 = (namespace\__loadI64($l1 + 2488));
if (((($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B17; }
$t4 = namespace\__loadI32($l1 + 2480);
$l6 = $l2;
$l7 = (($l7 >> 1) & 9223372036854775807);
$l1 = ($t4 + (namespace\__mul32((((((((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l6 : ((\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1)))) << (1 & 63)) | ((($l3 ^ 4294967295)) & 1)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 8)));
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 24, $l7);
if ((($l7 > 0))) { goto B34; }
if ((($l7 !== -5764607523034234880))) { goto B33; }
B34:
namespace\f115(($l4 + 8) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 24));
B33:
$l6 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI32($l4 + 12));
$l1 = (namespace\__loadI32($l4 + 8));
goto B7;
B17:
$l1 = $l3 & 1;
$l1 = ($l2) ? (($l1) ? 1049010 : 1049006) : (($l1) ? 1049002 : 1048998);
$l7 = 0;
$l6 = 3;
B7:
namespace\__storeI32($l0, $l1);
namespace\__storeI32($l0 + 4, $l5);
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
