<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1836 {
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
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F597::run($l4, $l1, $l2);
$l5 = 0;
$l6 = (namespace\__loadI64($l4));
if (((($l6 & 255) !== 1))) { goto B19; }
$l6 = (($l6 >> 32) & 4294967295);
$t2 = namespace\__loadI64($l1 + 168);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B27; }
$t4 = namespace\__loadI64($l1 + 192);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B32; }
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$t6 = namespace\__loadI32($l1 + 184);
$l2 = ((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t7 = namespace\__loadI6432U((($t6 + $l2) & 0xFFFFFFFF));
$l2 = (namespace\__loadI32((((namespace\__loadI32($l1 + 160)) + $l2) & 0xFFFFFFFF)));
$l6 = $l2;
$l8 = (\is_int($v64 = $t7 + $l6) ? $v64 : namespace\__add64($t7, $l6));
$l9 = (namespace\__loadI64($l3 + 16));
$t11 = namespace\__loadI64($l3 + 8);
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? (((($l9 >> 56) & 255)) & 31) : $t11;
$l12 = ($l11 & 0xFFFFFFFF);
$t12 = namespace\__loadI32($l3);
$l13 = ($l10) ? $l3 : $t12;
$l3 = (($l2 * 24) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!namespace\__ltu64(((\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1))), $l8))) { goto B19; }
$l14 = (namespace\__loadI64($l1 + 216));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B26; }
$l15 = (namespace\__loadI32($l1 + 208));
$l2 = ($l15 + $l3) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t18 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
if ((((($l10) ? (((($l9 >> 56) & 255)) & 31) : $t18) !== $l11))) { goto B62; }
if ((($l11 === 0))) { goto B25; }
$t21 = namespace\__loadI32($l2);
if (((namespace\f21(($l10) ? $l2 : $t21, $l13, $l12)))) { goto B62; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
goto B24;
B62:
$l3 = ($l3 + 48) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2));
continue 1;
}
B32:
namespace\f48(205258279, 20);
namespace\__trap();
B27:
namespace\f48(205258279, 12);
namespace\__trap();
B26:
namespace\f48(205258279, 34);
namespace\__trap();
B25:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
B24:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B18; }
$l3 = ($l15 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l7, (namespace\__loadI64($l3)));
$l5 = 1;
$l6 = (namespace\__loadI64($l0 + 24));
if ((($l6 > 0))) { goto B107; }
if ((($l6 !== -5764607523034234880))) { goto B19; }
B107:
namespace\f115($l7);
B19:
namespace\__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return;
B18:
namespace\f48(205258279, 41);
namespace\__trap();
}
}
