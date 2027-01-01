<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2719 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if ((($l5 === 0))) { goto B11; }
$t1 = namespace\__loadI32($l3);
$t2 = namespace\__loadI64($l3 + 8);
F2608::run($t1, $t2, 0, $l1, $l2, 0, $l5);
B11:
namespace\__storeI64($l6 + 8, $l5);
$l7 = (namespace\__loadI64($l3 + 8));
$l3 = (namespace\__loadI32($l3));
$l8 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B25; }
$l9 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B25; }
if ((((namespace\__loadI328U((($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 92))) { goto B43; }
$l5 = (F2611::run($l1, $l2, ($l6 + 8) & 0xFFFFFFFF, $l2, 0));
if (((($l5 & 255) === 0))) { goto B47; }
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI328($l0 + 72, 6);
namespace\__store24($l0 + 40, 0, 3, 1053474);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 64, (\is_int($v64 = $l9 + $l4) ? $v64 : namespace\__add64($l9, $l4)));
goto B24;
B47:
$l10 = (($l5 >> 32) & 4294967295);
if ((((549755813887 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B63; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B42; }
namespace\__storeI648((($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l10);
$l9 = 1;
goto B35;
B63:
if ((((8796093022207 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B72; }
if (((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B75; }
if ((!namespace\__ltu64(((\is_int($v64 = $l7 - $l8) ? $v64 : namespace\__sub64($l7, $l8))), 2))) { goto B41; }
B75:
namespace\f48(1033193304, 30);
namespace\__trap();
B72:
$l9 = 0;
if ((((4785074604081151 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B35; }
if (((($l5 & 8998403161718784) === 237494511599616))) { goto B35; }
$l9 = (\is_int($v64 = $l7 - $l8) ? $v64 : namespace\__sub64($l7, $l8));
if ((((281474976710655 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B90; }
if (((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B93; }
if ((!(($l9 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B40; }
B93:
namespace\f48(1033193304, 92);
namespace\__trap();
B90:
if (((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B39; }
if (((($l9 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B39; }
$l11 = ($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328((($l11 + 3) & 0xFFFFFFFF), ((($l10 & 0xFFFFFFFF)) & 63) | 128);
namespace\__storeI328($l11, ((((($l5 >> 50) & 16383)) & 0xFFFFFFFF)) | 240);
namespace\__storeI328((($l11 + 2) & 0xFFFFFFFF), (((((($l5 >> 38) & 67108863)) & 0xFFFFFFFF)) & 63) | 128);
namespace\__storeI328((($l11 + 1) & 0xFFFFFFFF), (((((($l5 >> 44) & 1048575)) & 0xFFFFFFFF)) & 63) | 128);
$l9 = 4;
goto B35;
B43:
$l10 = (F2632::run($l1, $l2, $l9));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B37; }
$l12 = ($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI328S($l12));
if (((($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) > namespace\__s32(4294967295)))) { goto B118; }
$l5 = (F2628::run($l1, $l2, $l10));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B124; }
if ((((namespace\__loadI328U((($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 92))) { goto B124; }
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI328($l0 + 72, 13);
namespace\__store24($l0 + 40, 0, 3, 1053474);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 64, (\is_int($v64 = $l5 + $l4) ? $v64 : namespace\__add64($l5, $l4)));
goto B24;
B124:
if (((($l5 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B38; }
if (((($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B38; }
if (((F2635::run($l12, (\is_int($v64 = $l5 - $l10) ? $v64 : namespace\__sub64($l5, $l10)))) & 1)) { goto B36; }
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI328($l0 + 72, 6);
namespace\__store24($l0 + 40, 0, 3, 1053474);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 64, (\is_int($v64 = $l9 + $l4) ? $v64 : namespace\__add64($l9, $l4)));
goto B24;
B118:
if ((($l11 === 92))) { goto B37; }
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI328($l0 + 72, 13);
namespace\__store24($l0 + 40, 0, 3, 1053474);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 64, (\is_int($v64 = $l10 + $l4) ? $v64 : namespace\__add64($l10, $l4)));
goto B24;
B42:
namespace\f48(1033193304, 5);
namespace\__trap();
B41:
$l11 = ($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328((($l11 + 1) & 0xFFFFFFFF), ((($l10 & 0xFFFFFFFF)) & 63) | 128);
namespace\__storeI328($l11, ((((($l5 >> 38) & 67108863)) & 0xFFFFFFFF)) | 192);
$l9 = 2;
goto B35;
B40:
$l11 = ($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328((($l11 + 2) & 0xFFFFFFFF), ((($l10 & 0xFFFFFFFF)) & 63) | 128);
namespace\__storeI328($l11, ((((($l5 >> 44) & 1048575)) & 0xFFFFFFFF)) | 224);
namespace\__storeI328((($l11 + 1) & 0xFFFFFFFF), (((((($l5 >> 38) & 67108863)) & 0xFFFFFFFF)) & 63) | 128);
$l9 = 3;
goto B35;
B39:
namespace\f48(1033193304, 149);
namespace\__trap();
B38:
namespace\f48(1781641591, 119);
namespace\__trap();
B37:
$l5 = $l10;
B36:
if ((($l5 === $l9))) { continue 2; }
$l10 = (\is_int($v64 = $l5 - $l9) ? $v64 : namespace\__sub64($l5, $l9));
F2608::run($l3, $l7, $l8, $l1, $l2, $l9, $l10);
namespace\__storeI64($l6 + 8, $l5);
$l8 = (\is_int($v64 = $l10 + $l8) ? $v64 : namespace\__add64($l10, $l8));
continue 2;
B35:
$l8 = (\is_int($v64 = $l9 + $l8) ? $v64 : namespace\__add64($l9, $l8));
$l9 = (namespace\__loadI64($l6 + 8));
continue 1;
}
break;
}
B25:
namespace\__storeI64($l0 + 8, $l8);
namespace\__storeI328($l0, 0);
B24:
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
}
}
