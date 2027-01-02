<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1411 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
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
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((($l3 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B20; }
if ((((namespace\__loadI328U($l2)) !== 255))) { goto B20; }
if ((((namespace\__loadI328U((($l2 + 1) & 0xFFFFFFFF))) !== 216))) { goto B20; }
$l5 = ($l0 + 56) & 0xFFFFFFFF;
$l6 = ($l0 + 8) & 0xFFFFFFFF;
$l7 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l8 = 2;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B19; }
$l10 = ($l8 & 0xFFFFFFFF);
if ((((namespace\__loadI328U((($l2 + $l10) & 0xFFFFFFFF))) !== 255))) { goto B40; }
$l10 = ($l7 + $l10) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l8;
if ((($l3 === $l11))) { goto B19; }
$l8 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l12 = (namespace\__loadI328U($l10));
if ((($l12 === 255))) { continue 1; }
break;
}
if ((($l12 < 2))) { continue 1; }
if (((((($l12 + 48) & 0xFFFFFFFF) & 255) < 10))) { goto B39; }
$l13 = (\is_int($v64 = $l11 + 3) ? $v64 : namespace\__add64($l11, 3));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B63; }
namespace\__store24($l0 + 8, 0, 29, 1051253);
goto B18;
B63:
$l14 = (F1423::run($l2, $l3, $l8));
$l15 = $l14 & 65535;
if ((($l15 < 2))) { goto B38; }
$l8 = namespace\__add64($l8, ($l14 & 65535));
if (((($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B38; }
if ((($l12 !== 238))) { goto B81; }
if ((($l15 <= 13))) { goto B81; }
if ((((namespace\__loadI328U((($l2 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 65))) { continue 1; }
if ((((namespace\__loadI328U((($l10 + 4) & 0xFFFFFFFF))) !== 100))) { continue 1; }
if ((((namespace\__loadI328U((($l10 + 5) & 0xFFFFFFFF))) !== 111))) { continue 1; }
if ((((namespace\__loadI328U((($l10 + 6) & 0xFFFFFFFF))) !== 98))) { continue 1; }
$l9 = ((int)(((namespace\__loadI328U((($l10 + 7) & 0xFFFFFFFF))) === 101))) | $l9;
continue 1;
B81:
if (((($l12 & 252) === 192))) { goto B103; }
$l15 = ($l12 + 4294967099) & 0xFFFFFFFF;
if ((($l15 > 6))) { goto B106; }
if ((($l15 !== 3))) { goto B103; }
B106:
if (((((($l12 + 51) & 0xFFFFFFFF) & 255) > 2))) { goto B102; }
B103:
if (((($l14 & 65535) > 7))) { goto B116; }
namespace\__store24($l0 + 8, 0, 25, 1054030);
goto B18;
B116:
$l14 = (namespace\__loadI328U((($l2 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l7 = (F1423::run($l2, $l3, (\is_int($v64 = $l11 + 4) ? $v64 : namespace\__add64($l11, 4))));
$l15 = (F1423::run($l2, $l3, (\is_int($v64 = $l11 + 6) ? $v64 : namespace\__add64($l11, 6))));
if (((((((16384 - $l15) & 0xFFFFFFFF) | ((16384 - $l7) & 0xFFFFFFFF)) & 65535) < 16384))) { goto B129; }
namespace\__store24($l0 + 8, 0, 23, 1052971);
goto B18;
B129:
$l12 = 0;
$l16 = 0;
$l10 = (namespace\__loadI328U((($l10 + 8) & 0xFFFFFFFF)));
$t38 = ($l10 + 4294967295) & 0xFFFFFFFF;
if ($t38 === 0) { goto B142; } elseif ($t38 === 1) { goto B144; } elseif ($t38 === 2) { goto B143; } elseif ($t38 === 3) { goto B145; } else { goto B144; }
B145:
$l16 = 2;
goto B142;
B144:
namespace\__store24($l0 + 8, 0, 32, 1050936);
goto B18;
B143:
$l16 = 1;
B142:
namespace\f93(($l4 + 8) & 0xFFFFFFFF, $l3);
namespace\f205(($l4 + 8) & 0xFFFFFFFF, $l2, $l3);
namespace\__zero24($l5);
namespace\__storeI328($l0 + 96, 0);
namespace\__storeI32($l0 + 80, $l1);
namespace\__storeI328($l0 + 101, $l14);
namespace\__storeI32($l0 + 88, $l7 & 65535);
namespace\__storeI32($l0 + 84, $l15 & 65535);
namespace\__storeI328($l0 + 97, $l16);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI64($l0 + 40, 0);
namespace\__storeI64($l0 + 48, 0);
namespace\__storeI64($l6, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l4 + 24)));
namespace\__storeI3216($l0 + 102, 0);
namespace\__storeI3216($l0 + 99, 0);
namespace\__storeI328($l0 + 98, ((int)(($l10 === 4))) & $l9);
namespace\__storeI32($l0 + 92, 0);
goto B17;
B102:
if ((($l12 !== 218))) { continue 1; }
goto B19;
B40:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
B39:
if ((($l12 !== 217))) { continue 1; }
goto B19;
B38:
break;
}
namespace\__store24($l0 + 8, 0, 34, 1056511);
goto B18;
B20:
namespace\__store24($l0 + 8, 0, 23, 1054006);
goto B18;
B19:
namespace\__store24($l0 + 8, 0, 29, 1054159);
B18:
$l12 = 1;
B17:
namespace\__storeI328($l0, $l12);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
