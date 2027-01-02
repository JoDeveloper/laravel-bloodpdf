<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F592 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__storeI32((namespace\f69(($l0 + 48) & 0xFFFFFFFF, 4, 2689783887)), $l2);
$l7 = (namespace\__loadI64($l0 + 72));
$l4 = $l4 | ((int)((($l7 & 9223372036854775807) === 0)));
if (($l4 & 1)) { goto B13; }
namespace\__storeI64($l0 + 72, (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1)));
$l7 = $l1;
$l8 = (($l7 >> 3) & 2305843009213693951);
$l9 = (namespace\__loadI64($l0 + 8));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B12; }
$l10 = $l7 << (3 & 63);
$l3 = ((($l2 >> (25 & 31))) << ($l10 & 63)) | ($l3 & ((255 << ($l10 & 63)) ^ -1));
$l2 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B30; }
namespace\__store24($l6 + 8, 0, $l9, $l2);
F586::run(($l6 + 8) & 0xFFFFFFFF, $l9, $l9, 2689783887);
$l2 = (namespace\__loadI32($l6 + 8));
$l10 = (namespace\__loadI64($l6 + 16));
namespace\__store24($l0, (namespace\__loadI64($l6 + 24)), $l10, $l2);
B30:
namespace\__storeI64((($l2 + (((($l8 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
$l3 = (namespace\__loadI64($l0 + 32));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B11; }
$l2 = (namespace\__loadI32($l0 + 24));
$l11 = ($l5 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B57; }
namespace\__store24($l6 + 8, 0, $l3, $l2);
namespace\f579(($l6 + 8) & 0xFFFFFFFF, $l3, $l3, 2689783887);
$l2 = (namespace\__loadI32($l6 + 8));
$l7 = (namespace\__loadI64($l6 + 16));
namespace\__store24($l0 + 24, (namespace\__loadI64($l6 + 24)), $l7, $l2);
B57:
namespace\__storeI32((($l2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
B13:
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
B12:
namespace\f48(1344891943, 40);
namespace\__trap();
B11:
namespace\f48(1344891943, 56);
namespace\__trap();
}
}
