<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1000 {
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
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F545::run($l4, $l0, $l1);
$l5 = ($l3 & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4));
if (((($l6 & 255) !== 1))) { goto B21; }
$l6 = (($l6 >> 32) & 4294967295);
$l7 = (namespace\__loadI64($l0 + 192));
if (((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B26; }
namespace\f48(1179602771, 16);
namespace\__trap();
B26:
$l1 = (namespace\__loadI32($l0 + 184));
$l8 = ($l6 & 0xFFFFFFFF);
if ((((namespace\__loadI32((($l1 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === $l5))) { goto B19; }
$l9 = (namespace\__loadI64($l0 + 168));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B20; }
$l10 = (namespace\__loadI32($l0 + 160));
$l11 = (namespace\__loadI32($l0 + 216));
if ((((namespace\__loadI64($l0 + 176)) !== 0))) { goto B49; }
namespace\__store24($l4 + 88, 0, $l9, $l10);
F527::run(($l4 + 88) & 0xFFFFFFFF, $l9, $l9, 2359205543);
$l10 = (namespace\__loadI32($l4 + 88));
$l6 = (namespace\__loadI64($l4 + 96));
namespace\__store24($l0 + 160, (namespace\__loadI64($l4 + 104)), $l6, $l10);
B49:
$l12 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
namespace\__storeI32((($l10 + $l12) & 0xFFFFFFFF), $l11);
if ((((namespace\__loadI64($l0 + 200)) !== 0))) { goto B70; }
namespace\__store24($l4 + 88, 0, $l7, $l1);
F527::run(($l4 + 88) & 0xFFFFFFFF, $l7, $l7, 2359205543);
$l1 = (namespace\__loadI32($l4 + 88));
$l6 = (namespace\__loadI64($l4 + 96));
namespace\__store24($l0 + 184, (namespace\__loadI64($l4 + 104)), $l6, $l1);
B70:
$l8 = ($l0 + 208) & 0xFFFFFFFF;
namespace\__storeI32((($l1 + $l12) & 0xFFFFFFFF), $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B18; }
$l6 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l4 + 56, $l6);
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4 + 40, (namespace\__loadI64($l2)));
if ((($l6 > 0))) { goto B103; }
if ((($l6 !== -5764607523034234880))) { goto B102; }
B103:
namespace\f73(($l4 + 40) & 0xFFFFFFFF);
B102:
$l5 = (namespace\f74($l8, 24, 2359205543));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l4 + 48)));
namespace\__storeI64($l5, (namespace\__loadI64($l4 + 40)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B21:
$l7 = (namespace\__loadI64($l0 + 168));
$l6 = (namespace\__loadI64($l0 + 216));
namespace\__storeI6432((namespace\f74(($l0 + 160) & 0xFFFFFFFF, 4, 2359205543)), $l6);
namespace\__storeI32((namespace\f74(($l0 + 184) & 0xFFFFFFFF, 4, 2359205543)), $l5);
$l8 = ($l0 + 208) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B133; }
$l6 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l4 + 32, $l6);
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2)));
if ((($l6 > 0))) { goto B146; }
if ((($l6 !== -5764607523034234880))) { goto B145; }
B146:
namespace\f73(($l4 + 16) & 0xFFFFFFFF);
B145:
$l5 = (namespace\f74($l8, 24, 2359205543));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l5, (namespace\__loadI64($l4 + 16)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B133:
F291::run($l0, $l1, ($l7 & 0xFFFFFFFF));
goto B18;
B20:
namespace\f48(1179602771, 46);
namespace\__trap();
B19:
$t45 = namespace\__loadI64($l0 + 168);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t45 ^ \PHP_INT_MIN)))) { goto B17; }
$l5 = (namespace\__loadI32((((namespace\__loadI32($l0 + 160)) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l8 = (($l5 * 24) & 0xFFFFFFFF);
$l6 = $l5;
$l13 = (namespace\__loadI64($l0 + 224));
$l9 = (namespace\__loadI64($l0 + 216));
$l1 = (namespace\__loadI32($l0 + 208));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B18; }
$l7 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l4 + 80, $l7);
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4 + 64, (namespace\__loadI64($l2)));
if ((($l7 > 0))) { goto B199; }
if ((($l7 !== -5764607523034234880))) { goto B198; }
B199:
namespace\f73(($l4 + 64) & 0xFFFFFFFF);
B198:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B16; }
if ((($l13 !== 0))) { goto B209; }
namespace\__store24($l4 + 88, 0, $l9, $l1);
F1304::run(($l4 + 88) & 0xFFFFFFFF, $l9, $l9, 2359205543);
$l1 = (namespace\__loadI32($l4 + 88));
$l9 = (namespace\__loadI64($l4 + 96));
$l13 = (namespace\__loadI64($l4 + 104));
namespace\__store24($l0 + 208, $l13, $l9, $l1);
B209:
$l5 = ($l1 + $l8) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF))) < 1))) { goto B228; }
namespace\f64($l5);
B228:
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l5, (namespace\__loadI64($l4 + 64)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l8 = ($l8 + 24) & 0xFFFFFFFF;
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B18:
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
return;
B17:
namespace\f48(1179602771, 23);
namespace\__trap();
B16:
namespace\f48(1179602771, 32);
namespace\__trap();
}
}
