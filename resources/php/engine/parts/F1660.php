<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1660 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 32) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 72, $l3);
$l4 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 64, $l4);
$l5 = (namespace\__loadI32($l2 + 36));
namespace\__storeI32($l2 + 60, $l5);
$l1 = (namespace\__loadI32($l2 + 32));
namespace\__storeI32($l2 + 56, $l1);
$l6 = (int)(($l3 < -6917529027641081856));
$l7 = ($l6) ? (((($l3 >> 56) & 255)) & 31) : $l4;
if (((($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B23; }
$l6 = ($l6) ? (($l2 + 56) & 0xFFFFFFFF) : $l1;
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = (namespace\__loadI328U((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l6 = (namespace\__loadI328U($l6));
if ((($l6 !== 34))) { goto B33; }
if (((($l8 & 255) === 34))) { goto B32; }
goto B23;
B33:
if ((($l6 !== 39))) { goto B23; }
if (((($l8 & 255) !== 39))) { goto B23; }
B32:
namespace\f67(($l2 + 8) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF, 1, $l7);
$l6 = (int)(($l3 < 1));
$l3 = (namespace\__loadI64($l2 + 24));
$l4 = (namespace\__loadI64($l2 + 16));
$l5 = (namespace\__loadI32($l2 + 12));
$l1 = (namespace\__loadI32($l2 + 8));
if (($l6)) { goto B23; }
namespace\f64(($l2 + 56) & 0xFFFFFFFF);
B23:
namespace\__storeI32($l0, $l1);
namespace\__storeI32($l0 + 4, $l5);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
