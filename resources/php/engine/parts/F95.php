<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F95 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0.0;
if ((($l1 < 14))) { goto B10; }
$t1 = namespace\__loadI64($l0 + 32);
$l1 = ($l1 + 4294967282) & 0xFFFFFFFF;
if ((!(($l1 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B10; }
$l1 = ((namespace\__loadI32($l0 + 24)) + ((($l1 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F1303::run($l1, $l6)) & 1) === 0))) { goto B17; }
$l0 = (F79::run($l1, $l2));
$l9 = (F79::run($l1, $l3));
$l10 = (F1016::run($l1, $l2, $l0, $l6));
$l6 = (F1016::run($l1, $l3, $l9, $l6));
$l11 = 1;
if (((($l5 & 1) === 0))) { goto B32; }
$t11 = namespace\__loadI32($l1 + 256);
$l12 = (namespace\__loadI64($l1 + 264));
F1309::run(($l7 + 16) & 0xFFFFFFFF, (($l12 === 0)) ? 1298688 : $t11, $l12, (($l0 << (16 & 31)) & 0xFFFFFFFF) | ($l9 & 65535));
$l11 = (int)(((namespace\__loadI648U($l7 + 16)) === 0));
B32:
if ((((int)((($l10 & 65535) === ($l0 & 65535)))) & ((int)((($l6 & 65535) === ($l9 & 65535)))))) { goto B17; }
if ((($l11 === 0))) { goto B17; }
$l8 = namespace\__fdiv((F1310::run($l1, $l10, $l6)), (1000.0));
if ((($l4 <= (0.0)))) { goto B48; }
$l4 = (namespace\__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B48:
$l8 = $l8 * $l4;
goto B10;
B17:
$l6 = ($l2 + 4294967264) & 0xFFFFFFFF;
$l9 = ($l3 + 4294967264) & 0xFFFFFFFF;
$l0 = ((int)(($l6 < 95))) & ((int)(($l9 < 95)));
if (((($l5 & 1) === 0))) { goto B61; }
if ((($l0 === 0))) { goto B61; }
if (((F1311::run($l1, $l2)) & 1)) { goto B59; }
if ((((namespace\__loadI328U($l1 + 785)) !== 1))) { goto B61; }
if ((($l2 === 32))) { goto B59; }
if ((($l3 !== 32))) { goto B60; }
goto B59;
B61:
if ((($l0 === 0))) { goto B59; }
B60:
if ((((namespace\__loadI328U($l1 + 784)) !== 1))) { goto B10; }
$l12 = (namespace\__loadI64((($l1 + 1432) & 0xFFFFFFFF)));
if ((($l12 === 0))) { goto B87; }
$l13 = namespace\__add64(((\is_int($v64 = $l6 * 95) ? $v64 : namespace\__mul64($l6, 95))), $l9);
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B86; }
$l0 = (namespace\__loadI3216U((((namespace\__loadI32($l1 + 1424)) + (((($l13 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l0 === 0))) { goto B10; }
if ((($l0 === 32768))) { goto B87; }
$t36 = namespace\__loadI3216U($l1 + 768);
$l8 = namespace\__fdiv((namespace\__fdiv((((float)namespace\__s32((namespace\__s16_32($l0 & 65535)))) * (1000.0)), ((float)$t36))), (1000.0));
if ((($l4 <= (0.0)))) { goto B104; }
$l4 = (namespace\__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B104:
$l8 = $l4 * $l8;
goto B10;
B87:
$l12 = (namespace\__loadI64($l1 + 384));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B85; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B84; }
$l0 = (namespace\__loadI32($l1 + 376));
$t42 = namespace\__loadI3216U((($l0 + (($l2 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t43 = namespace\__loadI3216U((($l0 + (($l3 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = namespace\__fdiv((F1312::run($l1, ((($l2 << (8 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, (($t42 << (16 & 31)) & 0xFFFFFFFF) | $t43)), (1000.0));
if ((($l4 <= (0.0)))) { goto B124; }
$l4 = (namespace\__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B124:
$l8 = $l8 * $l4;
goto B10;
B86:
namespace\f48(110980064, 151);
namespace\__trap();
B85:
namespace\f48(110980064, 205);
namespace\__trap();
B84:
namespace\f48(110980064, 213);
namespace\__trap();
B59:
if ((($l4 <= (0.0)))) { goto B141; }
$l4 = (namespace\__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B141:
$l0 = (F79::run($l1, $l2));
$l2 = (F79::run($l1, $l3));
if (((($l5 & 1) === 0))) { goto B151; }
$l12 = (namespace\__loadI64((($l1 + 264) & 0xFFFFFFFF)));
if ((($l12 === 0))) { goto B151; }
$t52 = namespace\__loadI32($l1 + 256);
F1309::run($l7, $t52, $l12, (($l0 << (16 & 31)) & 0xFFFFFFFF) | ($l2 & 65535));
if (((((namespace\__loadI64($l7)) & 255) !== 1))) { goto B151; }
$t55 = namespace\__loadI64($l7 + 8);
$t56 = namespace\__loadI3216U($l1 + 768);
$l8 = namespace\__fdiv((((float)namespace\__s32(((namespace\__s32((($t55 & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF))) * (1000.0)), ((float)$t56));
goto B150;
B151:
$l8 = (F1310::run($l1, $l0, $l2));
B150:
$l8 = $l4 * (namespace\__fdiv($l8, (1000.0)));
B10:
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
return $l8;
}
}
