<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2708 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l6 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$l8 = (F2619::run($l1, $l2, $l5));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B13; }
$l9 = (namespace\__loadI328U((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 < 32))) { goto B13; }
$l10 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l9 !== 34))) { goto B31; }
namespace\__storeI64($l3, $l11);
goto B30;
B31:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B13; }
if ((((namespace\__loadI328U((($l1 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))) < 32))) { goto B13; }
$l12 = ($l1 + 3) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = (F2619::run($l1, $l2, $l13));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B13; }
$l14 = ($l11 & 0xFFFFFFFF);
$l9 = (namespace\__loadI328U((($l1 + $l14) & 0xFFFFFFFF)));
if ((($l9 === 34))) { goto B50; }
if ((($l9 < 32))) { goto B13; }
$l13 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B13; }
if ((((namespace\__loadI328U((($l1 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF))) < 32))) { goto B13; }
$l11 = (\is_int($v64 = $l11 + 3) ? $v64 : namespace\__add64($l11, 3));
$l9 = ($l12 + $l14) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { continue 2; }
if ((((namespace\__loadI328U((($l9 + 4294967295) & 0xFFFFFFFF))) !== 92))) { continue 2; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B13; }
$l11 = (\is_int($v64 = $l11 + 2) ? $v64 : namespace\__add64($l11, 2));
$l14 = (namespace\__loadI328U($l9));
$l9 = ($l9 + 2) & 0xFFFFFFFF;
if ((($l14 >= 32))) { continue 1; }
goto B13;
}
B50:
break;
}
$l13 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l13 === $l4))) { goto B13; }
namespace\__storeI64($l3, $l13);
if ((($l8 !== $l11))) { goto B29; }
B30:
if (((($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B28; }
if (((F2626::run(($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l5) ? $v64 : namespace\__sub64($l8, $l5)))) & 1)) { goto B96; }
namespace\__storeI64($l0 + 64, $l4);
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI328($l0 + 72, 6);
namespace\__store24($l0 + 40, 0, 3, 1053233);
namespace\__storeI328($l0, 1);
goto B12;
B96:
if ((($l8 !== $l10))) { goto B111; }
$l11 = 0;
$l9 = 1097352;
$l14 = 0;
$l2 = 0;
goto B110;
B111:
if (((($l8 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B27; }
F642::run(($l6 + 8) & 0xFFFFFFFF, ($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l10) ? $v64 : namespace\__sub64($l8, $l10)), 3145218743);
$l2 = (namespace\__loadI64($l6 + 24));
$l11 = (namespace\__loadI64($l6 + 16));
$l14 = (namespace\__loadI32($l6 + 12));
$l9 = (namespace\__loadI32($l6 + 8));
B110:
namespace\__storeI64($l0 + 24, $l2);
namespace\__storeI64($l0 + 16, $l11);
namespace\__storeI32($l0 + 12, $l14);
namespace\__storeI32($l0 + 8, $l9);
namespace\__storeI328($l0, 0);
goto B12;
B29:
if (((($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B26; }
if ((($l11 !== $l10))) { goto B141; }
namespace\__storeI64($l0 + 12, 0);
namespace\__storeI32($l0 + 8, 1097352);
namespace\__storeI328($l0, 0);
namespace\__storeI64($l0 + 20, 0);
namespace\__storeI32($l0 + 28, 0);
goto B12;
B141:
$l2 = (\is_int($v64 = $l8 - $l10) ? $v64 : namespace\__sub64($l8, $l10));
$l13 = (\is_int($v64 = $l5 - $l10) ? $v64 : namespace\__sub64($l5, $l10));
$l9 = ($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 - $l10) ? $v64 : namespace\__sub64($l11, $l10));
if ((((23 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B156; }
F2709::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l11, $l10, $l13, $l2);
if (((namespace\__loadI328U($l6 + 160)))) { goto B155; }
namespace\__storeI64($l6 + 136, 0);
namespace\__storeI64($l6 + 144, 0);
namespace\__storeI64($l6 + 152, 0);
namespace\__storeI64($l6 + 128, 24);
namespace\__storeI32($l6 + 120, ($l6 + 136) & 0xFFFFFFFF);
F2710::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l11, ($l6 + 120) & 0xFFFFFFFF, $l10, $l2);
if (((namespace\__loadI328U($l6 + 160)))) { goto B170; }
$l11 = (namespace\__loadI64($l6 + 168));
if ((!(($l11 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN)))) { goto B25; }
F642::run(($l6 + 32) & 0xFFFFFFFF, ($l6 + 136) & 0xFFFFFFFF, $l11, 1013399583);
$l9 = (namespace\__loadI32($l6 + 32));
$l14 = (namespace\__loadI32($l6 + 36));
$l11 = (namespace\__loadI64($l6 + 40));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l6 + 48)));
namespace\__storeI64($l0 + 16, $l11);
namespace\__storeI32($l0 + 12, $l14);
namespace\__storeI32($l0 + 8, $l9);
namespace\__storeI328($l0, 0);
goto B12;
B170:
namespace\__copy($__bloodpdfEngineM, $l7, ($l6 + 168) & 0xFFFFFFFF, 72);
goto B154;
B156:
F2709::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l11, $l10, $l13, $l2);
if (((namespace\__loadI328U($l6 + 160)))) { goto B199; }
namespace\f78(($l6 + 56) & 0xFFFFFFFF, 0, 0, 0, 0, $l11, 1, 3280318015);
namespace\__storeI64($l6 + 248, $l11);
$l8 = (namespace\__loadI64($l6 + 56));
$l14 = ($l8 & 0xFFFFFFFF);
namespace\__storeI32($l6 + 240, $l14);
$l13 = (namespace\__loadI64($l6 + 72));
F2710::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l11, ($l6 + 240) & 0xFFFFFFFF, $l10, $l2);
if ((((namespace\__loadI328U($l6 + 160)) === 0))) { goto B197; }
$l11 = (namespace\__loadI64($l6 + 192));
$l2 = (namespace\__loadI64($l6 + 184));
$l13 = (namespace\__loadI64($l6 + 176));
$l9 = (namespace\__loadI32($l6 + 172));
$l14 = (namespace\__loadI32($l6 + 168));
namespace\__copy($__bloodpdfEngineM, ($l6 + 80) & 0xFFFFFFFF, ((($l6 + 160) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 40);
namespace\f85($l8 & 4294967295);
goto B198;
B199:
$l11 = (namespace\__loadI64($l6 + 192));
$l2 = (namespace\__loadI64($l6 + 184));
$l13 = (namespace\__loadI64($l6 + 176));
$l9 = (namespace\__loadI32($l6 + 172));
$l14 = (namespace\__loadI32($l6 + 168));
namespace\__copy($__bloodpdfEngineM, ($l6 + 80) & 0xFFFFFFFF, ((($l6 + 160) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 40);
B198:
namespace\__storeI64($l0 + 32, $l11);
namespace\__storeI64($l0 + 24, $l2);
namespace\__storeI64($l0 + 16, $l13);
namespace\__storeI32($l0 + 12, $l9);
namespace\__storeI32($l0 + 8, $l14);
namespace\__copy($__bloodpdfEngineM, ($l0 + 40) & 0xFFFFFFFF, ($l6 + 80) & 0xFFFFFFFF, 40);
goto B154;
B197:
$l2 = (namespace\__loadI64($l6 + 168));
if (((($l11 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B24; }
if ((($l2 !== 0))) { goto B253; }
namespace\f85($l8 & 4294967295);
$l14 = 0;
$l13 = 0;
B253:
namespace\__store24($l0 + 8, $l13, $l2, $l14);
namespace\__storeI328($l0, 0);
goto B12;
B155:
namespace\__copy($__bloodpdfEngineM, $l7, ($l6 + 168) & 0xFFFFFFFF, 72);
B154:
$l9 = (namespace\__loadI328U($l0 + 72));
F181::run($l7);
namespace\__storeI64($l0 + 64, $l4);
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI328($l0 + 72, $l9);
namespace\__store24($l0 + 40, 0, 3, 1053233);
namespace\__storeI328($l0, 1);
goto B12;
B28:
namespace\f48(1572609371, 25);
namespace\__trap();
B27:
namespace\f48(1572609371, 43);
namespace\__trap();
B26:
namespace\f48(1572609371, 51);
namespace\__trap();
B25:
namespace\f48(506699791, 64);
namespace\__trap();
B24:
namespace\f48(506699791, 78);
namespace\__trap();
B13:
namespace\__storeI64($l3, $l4);
$l9 = ((($l6 + 160) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
F1126::run($l9, $l1, $l2, $l4);
namespace\__copy($__bloodpdfEngineM, $l7, $l9, 72);
namespace\__storeI328($l0, 1);
B12:
$__bloodpdfEngineG0 = ($l6 + 256) & 0xFFFFFFFF;
}
}
