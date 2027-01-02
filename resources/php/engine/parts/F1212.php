<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1212 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l12 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0.0;
if ((($l2 == (0.0)))) { goto B13; }
$t1 = namespace\__loadF64($l3 + 16);
$l14 = $l2 + $t1;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B16; }
$l13 = $l14;
if ((($l14 != (0.0)))) { goto B16; }
$l13 = 0.0;
B16:
namespace\__storeF64($l3 + 16, $l13);
$l15 = (namespace\__loadI64($l4 + 8));
if ((($l15 === 0))) { goto B13; }
$l3 = (namespace\__loadI32($l4));
$l16 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l17 = ($l16 & 0xFFFFFFFF);
if ((((namespace\__loadI328U((($l3 + ((($l17 * 192) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 106)) !== 6))) { goto B13; }
$l18 = 0;
if ((((namespace\__loadI64($l4 + 16)) !== 0))) { goto B39; }
namespace\__store24($l12 + 40, 0, $l15, $l3);
F1201::run(($l12 + 40) & 0xFFFFFFFF, $l15, $l15, 2554995215);
$l3 = (namespace\__loadI32($l12 + 40));
$l15 = (namespace\__loadI64($l12 + 48));
$l19 = (namespace\__loadI64($l12 + 56));
namespace\__store24($l4, $l19, $l15, $l3);
$l18 = (int)(($l19 === 0));
B39:
$l20 = ($l3 + ((($l17 * 192) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64($l20 + 16, $l1);
if (((((int)(($l2 < (0.0)))) === 0))) { goto B13; }
$t15 = namespace\__loadI32($l0 + 2840);
$l19 = (namespace\__loadI64($l0 + 2848));
F755::run(($l12 + 8) & 0xFFFFFFFF, $l20, ($l0 + 1328) & 0xFFFFFFFF, ($l0 + 2192) & 0xFFFFFFFF, ($l0 + 1944) & 0xFFFFFFFF, (($l19 === 0)) ? 1299584 : $t15, $l19, $l11, 0);
if ((!(($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B68; }
if ((($l18 === 0))) { goto B71; }
namespace\__store24($l12 + 40, 0, $l15, $l3);
F1201::run(($l12 + 40) & 0xFFFFFFFF, $l15, $l15, 2554995215);
$l3 = (namespace\__loadI32($l12 + 40));
$l15 = (namespace\__loadI64($l12 + 48));
namespace\__store24($l4, (namespace\__loadI64($l12 + 56)), $l15, $l3);
B71:
$l18 = (($l17 * 192) & 0xFFFFFFFF);
$l3 = ($l3 + $l18) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 136, (namespace\__loadI64($l12 + 32)));
namespace\__storeI64($l3 + 128, (namespace\__loadI64($l12 + 24)));
namespace\__storeI64($l3 + 120, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l3 + 112, (namespace\__loadI64($l12 + 8)));
$l19 = (namespace\__loadI64($l4 + 16));
$l15 = (namespace\__loadI64($l4 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== 0))) { goto B105; }
$l3 = (($l17 * 192) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 !== 0))) { goto B111; }
$l7 = (($l17 * 192) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B13; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B119; }
$l5 = (namespace\__loadI32($l4));
if ((($l19 !== 0))) { goto B124; }
namespace\__store24($l12 + 40, 0, $l15, $l5);
F1201::run(($l12 + 40) & 0xFFFFFFFF, $l15, $l15, 2554995215);
$l5 = (namespace\__loadI32($l12 + 40));
$l15 = (namespace\__loadI64($l12 + 48));
$l19 = (namespace\__loadI64($l12 + 56));
namespace\__store24($l4, $l19, $l15, $l5);
B124:
F1202::run(($l5 + $l7) & 0xFFFFFFFF, $l9, 0.0, 0.0, $l0, $l11);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l9 = ($l9 + 112) & 0xFFFFFFFF;
continue 1;
B119:
break;
}
namespace\f48(1277497607, 98);
namespace\__trap();
B111:
if ((!(($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B153; }
$l5 = (namespace\__loadI32($l4));
if ((($l19 !== 0))) { goto B158; }
namespace\__store24($l12 + 40, 0, $l15, $l5);
F1201::run(($l12 + 40) & 0xFFFFFFFF, $l15, $l15, 2554995215);
$l5 = (namespace\__loadI32($l12 + 40));
$l15 = (namespace\__loadI64($l12 + 48));
$l19 = (namespace\__loadI64($l12 + 56));
namespace\__store24($l4, $l19, $l15, $l5);
B158:
F1202::run(($l5 + $l3) & 0xFFFFFFFF, $l7, 0.0, 0.0, $l0, $l11);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 112) & 0xFFFFFFFF;
continue 1;
B153:
break;
}
namespace\f48(1277497607, 87);
namespace\__trap();
B105:
if ((!(($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B187; }
$l3 = (namespace\__loadI32($l4));
if ((($l19 !== 0))) { goto B192; }
namespace\__store24($l12 + 40, 0, $l15, $l3);
F1201::run(($l12 + 40) & 0xFFFFFFFF, $l15, $l15, 2554995215);
$l3 = (namespace\__loadI32($l12 + 40));
$l15 = (namespace\__loadI64($l12 + 48));
$l19 = (namespace\__loadI64($l12 + 56));
namespace\__store24($l4, $l19, $l15, $l3);
B192:
F1202::run(($l3 + $l18) & 0xFFFFFFFF, $l5, 0.0, 0.0, $l0, $l11);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
B187:
break;
}
namespace\f48(1277497607, 76);
namespace\__trap();
B68:
namespace\f48(1277497607, 50);
namespace\__trap();
B13:
$__bloodpdfEngineG0 = ($l12 + 64) & 0xFFFFFFFF;
}
}
