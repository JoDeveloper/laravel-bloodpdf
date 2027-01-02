<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F806 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l6 = ($__bloodpdfEngineG0 - 3280) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if (($l2 & 1)) { goto B16; }
if ((($l3 !== 0))) { goto B16; }
if (((($l4 & 255) === 0))) { goto B16; }
$l2 = (namespace\__loadI32($l1 + 92));
if ((($l2 === 4294967295))) { goto B24; }
$l3 = (namespace\__loadI64($l0 + 2848));
$l7 = $l2;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B24; }
$l4 = (namespace\__loadI32($l0 + 2840));
if ((((namespace\__loadI328U((($l4 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 0))) { goto B24; }
if (((((int)(($l5 <= (0.0)))) === 0))) { goto B16; }
if ((((namespace\__loadI64($l0 + 2856)) === 0))) { goto B41; }
$l8 = 0;
$l9 = ($l4 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l9, 0);
$l10 = (namespace\__loadI64($l9 + 104));
goto B23;
B41:
namespace\__store24($l6 + 3256, 0, $l3, $l4);
namespace\f144(($l6 + 3256) & 0xFFFFFFFF, $l3, $l3, 156972943);
$l4 = (namespace\__loadI32($l6 + 3256));
$l3 = (namespace\__loadI64($l6 + 3264));
$l11 = (namespace\__loadI64($l6 + 3272));
namespace\__store24($l0 + 2840, $l11, $l3, $l4);
$l9 = ($l4 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U($l9));
namespace\__storeI328($l9, 0);
if ((($l8 === 0))) { goto B16; }
$l10 = (namespace\__loadI64($l9 + 104));
$l8 = (int)(($l11 === 0));
goto B23;
B24:
$l12 = ($l0 + 1328) & 0xFFFFFFFF;
$l13 = ($l6 + 2824) & 0xFFFFFFFF;
$l14 = ($l6 + 2856) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32($l1 + 32));
$l7 = (namespace\__loadI64($l1 + 40));
$l16 = $l7;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = ((($l3 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l16 : $l3;
$l4 = ($l3 & 0xFFFFFFFF);
$l2 = ((($l15 + ((($l4 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF;
$l17 = (namespace\__loadI32($l0 + 1584));
$l10 = (namespace\__loadI64($l0 + 1592));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l3))) { goto B16; }
if ((($l11 === $l3))) { goto B102; }
$l9 = (namespace\__loadI32($l2));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B101; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l8 = ($l17 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l8 + 2732)))) { goto B100; }
if ((((namespace\__loadI328U($l8 + 2764)) < 2))) { goto B100; }
F554::run(($l6 + 104) & 0xFFFFFFFF, $l17, $l10, $l9);
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l14 + 8)));
namespace\__storeI64($l13, (namespace\__loadI64($l14)));
$l2 = (F134::run($l12, ($l6 + 104) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l1 + 48)) !== 0))) { goto B124; }
namespace\__store24($l6 + 3256, 0, $l16, $l15);
namespace\f528(($l6 + 3256) & 0xFFFFFFFF, $l16, $l16, 156972943);
$l15 = (namespace\__loadI32($l6 + 3256));
$l16 = (namespace\__loadI64($l6 + 3264));
namespace\__store24($l1 + 32, (namespace\__loadI64($l6 + 3272)), $l16, $l15);
B124:
namespace\__storeI32((($l15 + ((($l4 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84, $l2);
continue 2;
B102:
namespace\f48(78486471, 77);
namespace\__trap();
B101:
namespace\f48(78486471, 88);
namespace\__trap();
B100:
$l2 = ($l2 + 112) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
B23:
namespace\__copy($__bloodpdfEngineM, ($l6 + 8) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF, 96);
if (((($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B160; }
namespace\f48(78486471, 56);
namespace\__trap();
B160:
$l7 = (($l10 >> 8) & 72057594037927935);
if (($l8)) { goto B168; }
$l2 = ($l4 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
goto B167;
B168:
namespace\__store24($l6 + 3256, 0, $l3, $l4);
namespace\f144(($l6 + 3256) & 0xFFFFFFFF, $l3, $l3, 156972943);
$l4 = (namespace\__loadI32($l6 + 3256));
$l3 = (namespace\__loadI64($l6 + 3264));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l6 + 3272)), $l3, $l4);
$l2 = ($l4 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l2)) !== 1))) { goto B167; }
F791::run($l2);
B167:
namespace\__storeI328($l2, 1);
namespace\__copy($__bloodpdfEngineM, ($l2 + 1) & 0xFFFFFFFF, ($l6 + 1) & 0xFFFFFFFF, 103);
namespace\__storeI648((($l2 + 111) & 0xFFFFFFFF), (($l7 >> 48) & 65535));
namespace\__storeI6416((($l2 + 109) & 0xFFFFFFFF), (($l7 >> 32) & 4294967295));
namespace\__storeI6432($l2 + 105, $l7);
namespace\__storeI328($l2 + 104, 1);
B16:
$__bloodpdfEngineG0 = ($l6 + 3280) & 0xFFFFFFFF;
}
}
