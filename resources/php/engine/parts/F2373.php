<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2373 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (((namespace\f325($l1, 1236024)) & 1)) { goto B15; }
$l3 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l2 + 48, $l3);
namespace\__storeI64($l2 + 40, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2 + 32, (namespace\__loadI64($l1)));
if ((($l3 > 0))) { goto B27; }
if ((($l3 !== -5764607523034234880))) { goto B26; }
B27:
namespace\f115(($l2 + 32) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 48));
B26:
$l4 = (namespace\__loadI64($l2 + 40));
$l1 = (namespace\__loadI32($l2 + 36));
$l5 = (namespace\__loadI32($l2 + 32));
goto B14;
B15:
$l5 = (namespace\__loadI32($l1));
$l3 = (namespace\__loadI64($l1 + 16));
$t13 = namespace\__loadI64($l1 + 8);
$l6 = (int)(($l3 < -6917529027641081856));
$l7 = ($l6) ? (((($l3 >> 56) & 255)) & 31) : $t13;
namespace\f93(($l2 + 56) & 0xFFFFFFFF, $l7);
$l8 = ($l6) ? $l1 : $l5;
$l9 = ($l8 + 2) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = 0;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l4 & 0xFFFFFFFF);
$l5 = ($l9 + $l1) & 0xFFFFFFFF;
$l1 = ($l8 + $l1) & 0xFFFFFFFF;
$l3 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B72; }
$l4 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l6 = (namespace\__loadI328U($l1));
if ((($l6 !== 92))) { goto B76; }
if (((($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B71; }
B76:
$l1 = $l11 & 255;
if ((($l1 === 0))) { goto B84; }
$l11 = (($l6 === $l1)) ? 0 : $l11;
continue 2;
B84:
$l11 = $l6;
if ((($l6 === 34))) { continue 2; }
$l11 = $l6;
if ((($l6 === 39))) { continue 2; }
if ((($l6 !== 47))) { goto B66; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B66; }
if ((((namespace\__loadI328U((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 42))) { goto B66; }
if (((($l3 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B68; }
namespace\f205(($l2 + 56) & 0xFFFFFFFF, ($l8 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l3 - $l10) ? $v64 : namespace\__sub64($l3, $l10)));
namespace\f95(($l2 + 56) & 0xFFFFFFFF, 32);
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if (((($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B111; }
$l10 = $l7;
continue 4;
B111:
if ((((namespace\__loadI328U($l5)) !== 42))) { goto B119; }
if ((((namespace\__loadI328U((($l5 + 1) & 0xFFFFFFFF))) === 47))) { goto B118; }
B119:
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = $l4;
continue 1;
B118:
break;
}
$l10 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
continue 3;
B72:
if (((($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B67; }
namespace\f205(($l2 + 56) & 0xFFFFFFFF, ($l8 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l7 - $l10) ? $v64 : namespace\__sub64($l7, $l10)));
$l6 = (namespace\__loadI32($l2 + 56));
$l3 = (namespace\__loadI64($l2 + 64));
F706::run(($l2 + 8) & 0xFFFFFFFF, (($l3 === 0)) ? 1299584 : $l6, $l3);
$l3 = (namespace\__loadI64($l2 + 24));
$l4 = (namespace\__loadI64($l2 + 16));
$l1 = (namespace\__loadI32($l2 + 12));
$l5 = (namespace\__loadI32($l2 + 8));
if ((((namespace\__loadI64($l2 + 72)) === 0))) { goto B14; }
namespace\f80($l6);
goto B14;
B71:
$l5 = ($l5 + 2) & 0xFFFFFFFF;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
continue 1;
}
B68:
namespace\f48(1391325613, 106);
namespace\__trap();
B67:
namespace\f48(1391325613, 174);
namespace\__trap();
B66:
$l11 = 0;
continue 1;
}
break;
}
B14:
namespace\__storeI32($l0, $l5);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
