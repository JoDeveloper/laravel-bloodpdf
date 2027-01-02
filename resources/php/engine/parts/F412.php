<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F412 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l12 = 0;
$l11 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
namespace\f94($l1, 1069283, 2);
$l12 = (namespace\__loadI32($l10 + 268));
if ((($l12 === 0))) { goto B13; }
F410::run($l1, 1240112, $l12);
$l4 = (int)(((namespace\__loadI64((($l10 + 224) & 0xFFFFFFFF))) === 0));
goto B12;
B13:
if ((($l5 !== 0))) { goto B24; }
if ((((namespace\__loadI64((($l10 + 200) & 0xFFFFFFFF))) === 0))) { goto B23; }
B24:
namespace\f94($l1, 1069172, 9);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B32; }
if ((($l3 === 0))) { goto B11; }
$t8 = namespace\__loadI6432U($l2);
$t9 = namespace\__loadI32($l4);
F1823::run($l1, 1246040, $t8, $t9);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
B32:
$l3 = (namespace\__loadI64($l10 + 200));
$l5 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l5))) { goto B53; }
$t13 = namespace\__loadI32((((namespace\__loadI32($l10 + 192)) + $l4) & 0xFFFFFFFF));
F1823::run($l1, 1247480, $l5, $t13);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B53:
namespace\f94($l1, 1068933, 3);
B23:
$l4 = 1;
B12:
if ((($l4 === 0))) { goto B70; }
if ((($l9 !== 0))) { goto B70; }
if ((((namespace\__loadI64((($l10 + 176) & 0xFFFFFFFF))) === 0))) { goto B7; }
B70:
namespace\f94($l1, 1069182, 12);
if ((($l4 === 0))) { goto B9; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B8; }
if ((($l7 === 0))) { goto B10; }
$t21 = namespace\__loadI6432U($l6);
$t22 = namespace\__loadI32($l8);
F1823::run($l1, 1247840, $t21, $t22);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
B11:
namespace\f48(590451694, 35);
namespace\__trap();
B10:
namespace\f48(590451694, 114);
namespace\__trap();
B9:
$l8 = ($l0 + 104) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l10 + 224));
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l3))) { goto B8; }
$l7 = (namespace\__loadI64($l0 + 112));
$l6 = (namespace\__loadI32((((namespace\__loadI32($l10 + 216)) + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l5 = $l6;
if (((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B112; }
F2294::run($l8, namespace\__add64(((\is_int($v64 = $l5 - $l7) ? $v64 : namespace\__sub64($l5, $l7))), 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t29 = namespace\__loadI64($l0 + 112);
if (((($l5 ^ \PHP_INT_MIN) < ($t29 ^ \PHP_INT_MIN)))) { goto B112; }
namespace\__storeI32((namespace\f69($l8, 4, 2396089911)), 0);
continue 1;
}
B112:
$t32 = namespace\__loadI32($l8);
$l4 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32((($t32 + $l4) & 0xFFFFFFFF)));
if (($l6)) { goto B133; }
$l6 = (F96::run($l0));
$l7 = (namespace\__loadI64($l0 + 112));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B132; }
$l2 = (namespace\__loadI32($l0 + 104));
if ((((namespace\__loadI64($l0 + 120)) !== 0))) { goto B148; }
namespace\__store24($l11 + 8, 0, $l7, $l2);
namespace\f579(($l11 + 8) & 0xFFFFFFFF, $l7, $l7, 2396089911);
$l2 = (namespace\__loadI32($l11 + 8));
$l7 = (namespace\__loadI64($l11 + 16));
namespace\__store24($l0 + 104, (namespace\__loadI64($l11 + 24)), $l7, $l2);
namespace\__storeI32((($l2 + $l4) & 0xFFFFFFFF), $l6);
if (((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B133; }
namespace\f48(1198044955, 54);
namespace\__trap();
B148:
namespace\__storeI32((($l2 + $l4) & 0xFFFFFFFF), $l6);
B133:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
F1823::run($l1, 1247840, $l5, $l6);
continue 1;
B132:
break;
}
namespace\f48(1198044955, 46);
namespace\__trap();
B8:
$l9 = (namespace\__loadI64($l10 + 176));
$l5 = 0;
$l0 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l5))) { goto B187; }
$t48 = namespace\__loadI32((((namespace\__loadI32($l10 + 168)) + $l0) & 0xFFFFFFFF));
F1823::run($l1, 1246976, $l5, $t48);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B187:
namespace\f94($l1, 1068933, 3);
B7:
$t49 = namespace\__loadI32($l10 + 96);
$l5 = (namespace\__loadI64($l10 + 104));
F2069::run($l1, 1247576, 1246256, (($l5 === 0)) ? 1299584 : $t49, $l5);
$t51 = namespace\__loadI32($l10 + 120);
$l5 = (namespace\__loadI64($l10 + 128));
F2069::run($l1, 1246448, 1246832, (($l5 === 0)) ? 1299584 : $t51, $l5);
$t53 = namespace\__loadI32($l10 + 144);
$l5 = (namespace\__loadI64($l10 + 152));
F2069::run($l1, 1246352, 1246616, (($l5 === 0)) ? 1299584 : $t53, $l5);
namespace\f94($l1, 1068933, 3);
$__bloodpdfEngineG0 = ($l11 + 32) & 0xFFFFFFFF;
}
}
