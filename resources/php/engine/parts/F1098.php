<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1098 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = (namespace\f63(1231248, $l0));
if ((($l2 < 4))) { goto B11; }
namespace\f65(($l1 + 8) & 0xFFFFFFFF, $l0);
$l3 = (namespace\__loadI64($l1 + 24));
namespace\__storeI64($l1 + 72, $l3);
namespace\__storeI64($l1 + 64, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l1 + 56, (namespace\__loadI64($l1 + 8)));
namespace\f968(($l1 + 32) & 0xFFFFFFFF, ($l1 + 56) & 0xFFFFFFFF);
if ((($l3 < 1))) { goto B25; }
namespace\f64(($l1 + 56) & 0xFFFFFFFF);
B25:
$l3 = (namespace\__loadI64($l1 + 48));
$l0 = (namespace\__loadI32($l1 + 32));
$l4 = (namespace\__loadI64($l1 + 40));
$l5 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if ((((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B35; }
$t10 = ($l5 & 0xFFFFFFFF);
if ($t10 === 0) { goto B41; } elseif ($t10 === 1) { goto B34; } else { goto B41; }
B41:
$l2 = (namespace\f63(1231392, $l0));
namespace\f315($l0, 1, $l3);
if ((($l2 < 6))) { goto B10; }
goto B9;
B35:
namespace\f315($l0, $l4, $l3);
goto B9;
B34:
$l2 = (F1096::run($l0)) & 255;
if ((($l2 === 4))) { goto B55; }
$l6 = (F1096::run(($l0 + 24) & 0xFFFFFFFF));
namespace\f315($l0, 2, $l3);
$l0 = $l6 & 255;
if ((($l0 === 4))) { goto B9; }
$l3 = ((F1097::run($l2, $l0)) << (8 & 63)) | 1;
goto B8;
B55:
namespace\f315($l0, 2, $l3);
goto B9;
B11:
$l3 = ((($l2 << (8 & 31)) & 0xFFFFFFFF) | 1);
goto B8;
B10:
$l3 = ((($l2 << (8 & 31)) & 0xFFFFFFFF) | 1);
goto B8;
B9:
$l3 = 0;
B8:
$__bloodpdfEngineG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l3;
}
}
