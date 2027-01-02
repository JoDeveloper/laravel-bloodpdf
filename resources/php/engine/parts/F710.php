<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F710 {
public static function run($l0, $l1, $l2, $l3) {
if (namespace\__packText($l0, $l1, $l2)) return;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((((15 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B8; }
if (((($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B12; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l5 = 0;
if ((($l2 === 8))) { goto B11; }
$l5 = namespace\__shru64((namespace\__loadI64((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF))), (namespace\__sub64(128, ($l2 << (3 & 63)))));
goto B11;
B12:
if (((($l2 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B25; }
$l3 = (\is_int($v64 = $l2 + -4) ? $v64 : namespace\__add64($l2, -4));
$t6 = namespace\__loadI6432U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = namespace\__loadI6432U($l1);
$l3 = ($t6 << (($l3 << (3 & 63)) & 63)) | $t7;
$l5 = 0;
goto B11;
B25:
if (((($l2 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B35; }
$l3 = (namespace\__loadI6416U($l1));
$l5 = 0;
if ((($l2 === 2))) { goto B11; }
$l3 = ((namespace\__loadI648U($l1 + 2)) << (16 & 63)) | $l3;
goto B11;
B35:
$l5 = 0;
if (((((int)(($l2 === 0))) === 0))) { goto B48; }
$l3 = 0;
goto B11;
B48:
$l3 = (namespace\__loadI648U($l1));
B11:
$l2 = ($l2 << (56 & 63)) | (PHP_INT_MIN);
$l1 = (((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l6 = ($l3 & 0xFFFFFFFF);
goto B7;
B8:
if ((((23 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B62; }
$l5 = (namespace\__loadI64($l1 + 8));
$l3 = (namespace\__loadI64($l1));
$l7 = 0;
if ((($l2 === 16))) { goto B70; }
$l7 = namespace\__shru64((namespace\__loadI64((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF))), (namespace\__sub64(192, ($l2 << (3 & 63)))));
B70:
$l2 = (($l2 << (56 & 63)) | $l7) | (PHP_INT_MIN);
$l1 = (((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l6 = ($l3 & 0xFFFFFFFF);
goto B7;
B62:
F1008::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$l2 = (namespace\__loadI64($l4 + 24));
$l5 = (namespace\__loadI64($l4 + 16));
$l1 = (namespace\__loadI32($l4 + 12));
$l6 = (namespace\__loadI32($l4 + 8));
B7:
namespace\__storeI32($l0, $l6);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
