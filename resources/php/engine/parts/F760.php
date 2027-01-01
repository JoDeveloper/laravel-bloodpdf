<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F760 {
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
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__storeI32($l0 + 80, 0);
$l3 = (namespace\__loadI64($l1 + 16));
$l4 = (namespace\__loadI64($l1 + 8));
$l5 = (namespace\__loadI32($l1));
$l6 = (namespace\__loadI6416U($l0 + 100));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l7))) { goto B27; }
$t5 = namespace\__loadI6432U($l0 + 96);
$l8 = (\is_int($v64 = $l7 + $t5) ? $v64 : namespace\__add64($l7, $t5));
$l9 = (($l8 >> 9) & 36028797018963967);
if ((!(($l9 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B26; }
$l8 = $l8 & 511;
if ((($l3 !== 0))) { goto B38; }
namespace\__store24($l2 + 8, 0, $l4, $l5);
F107::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l4, 3642179557);
$l5 = (namespace\__loadI32($l2 + 8));
$l4 = (namespace\__loadI64($l2 + 16));
$l3 = (namespace\__loadI64($l2 + 24));
namespace\__store24($l1, $l3, $l4, $l5);
B38:
$l10 = ($l5 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l10 + 8));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B25; }
$l11 = (namespace\__loadI32($l10));
if ((((namespace\__loadI64($l10 + 16)) !== 0))) { goto B64; }
namespace\__store24($l2 + 8, 0, $l9, $l11);
F108::run(($l2 + 8) & 0xFFFFFFFF, $l9, $l9, 3642179557);
$l11 = (namespace\__loadI32($l2 + 8));
$l9 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l10, (namespace\__loadI64($l2 + 24)), $l9, $l11);
B64:
namespace\__storeI32((((($l11 + (((($l8 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), 0);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B27:
$l11 = (namespace\__loadI32($l0 + 32));
$l10 = 0;
$l8 = (namespace\__loadI64($l0 + 40));
$l9 = $l8;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l7))) { goto B95; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B24; }
if ((((namespace\__loadI64($l0 + 48)) !== 0))) { goto B102; }
namespace\__store24($l2 + 8, 0, $l9, $l11);
namespace\f539(($l2 + 8) & 0xFFFFFFFF, $l9, $l9, 3308936133);
$l11 = (namespace\__loadI32($l2 + 8));
$l9 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0 + 32, (namespace\__loadI64($l2 + 24)), $l9, $l11);
B102:
F760::run(($l11 + $l10) & 0xFFFFFFFF, $l1);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l10 = ($l10 + 104) & 0xFFFFFFFF;
continue 1;
}
B95:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
B26:
namespace\f48(1821089778, 0);
namespace\__trap();
B25:
namespace\f48(1821089778, 0);
namespace\__trap();
B24:
namespace\f48(1654468066, 26);
namespace\__trap();
}
}
