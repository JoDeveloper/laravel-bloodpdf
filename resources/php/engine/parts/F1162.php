<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1162 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l0 + 48) & 0xFFFFFFFF;
$l4 = (((namespace\__loadI64($l0 + 232)) >> 11) & 9007199254740991);
$l5 = (namespace\__loadI64($l0 + 56));
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B7; }
namespace\f78($l2, 0, 0, 0, 4, (($l5 === 0)) ? 256 : 2048, 0, 3065408097);
$l5 = (namespace\__loadI64($l2));
$l6 = (namespace\__loadI64($l2 + 16));
$l7 = (namespace\f74($l3, 24, 3065408097));
namespace\__storeI64($l7 + 16, $l6);
namespace\__storeI64($l7 + 8, 0);
namespace\__storeI32($l7 + 4, 0);
namespace\__storeI6432($l7, $l5);
$l5 = (namespace\__loadI64($l0 + 56));
B7:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B29; }
$l3 = (namespace\__loadI32($l3));
$l7 = ($l4 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 64)) !== 0))) { goto B35; }
namespace\__store24($l2 + 24, 0, $l5, $l3);
F1335::run(($l2 + 24) & 0xFFFFFFFF, $l5, $l5, 3065408097);
$l3 = (namespace\__loadI32($l2 + 24));
$l4 = (namespace\__loadI64($l2 + 32));
namespace\__store24($l0 + 48, (namespace\__loadI64($l2 + 40)), $l4, $l3);
B35:
namespace\__storeF32((namespace\f74(($l3 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, 4, 2263002861)), $l1);
$t15 = namespace\__loadI64($l0 + 232);
$l4 = (\is_int($v64 = $t15 + 1) ? $v64 : namespace\__add64($t15, 1));
if ((($l4 === 0))) { goto B28; }
namespace\__storeI64($l0 + 232, $l4);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
B29:
namespace\f48(1532704048, 29);
namespace\__trap();
B28:
namespace\f45(1532704048, 34);
namespace\__trap();
}
}
