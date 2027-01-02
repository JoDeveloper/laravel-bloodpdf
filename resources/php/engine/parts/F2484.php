<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2484 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l2 + 16) & 0xFFFFFFFF;
$l6 = 0;
$l7 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B22; }
$l8 = (namespace\__loadI64($l5));
$t2 = namespace\__loadI64((($l5 + 4294967288) & 0xFFFFFFFF));
$l8 = namespace\__add64($l6, ((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t2));
if (((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B21; }
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l6 = $l8;
continue 1;
}
B22:
F597::run($l4, $l0, $l1);
$l5 = ($l3 & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4));
if (((($l7 & 255) === 1))) { goto B19; }
if ((((4194304 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B18; }
$l7 = (namespace\__loadI64($l0 + 264));
if ((namespace\__ltu64(((\is_int($v64 = 4194304 - $l6) ? $v64 : namespace\__sub64(4194304, $l6))), $l7))) { goto B18; }
namespace\__storeI64($l0 + 264, (\is_int($v64 = $l7 + $l6) ? $v64 : namespace\__add64($l7, $l6)));
$l7 = (namespace\__loadI64($l0 + 168));
$l6 = (namespace\__loadI64($l0 + 216));
namespace\__storeI6432((namespace\f69(($l0 + 160) & 0xFFFFFFFF, 4, 2359205543)), $l6);
namespace\__storeI32((namespace\f69(($l0 + 184) & 0xFFFFFFFF, 4, 2359205543)), $l5);
$l9 = ($l0 + 208) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B20; }
$l6 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l4 + 32, $l6);
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2)));
if ((($l6 > 0))) { goto B73; }
if ((($l6 !== -5764607523034234880))) { goto B72; }
B73:
namespace\f115(($l4 + 16) & 0xFFFFFFFF);
B72:
$l5 = (namespace\f69($l9, 24, 2359205543));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l5, (namespace\__loadI64($l4 + 16)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B21:
namespace\f45(1179602771, 9);
namespace\__trap();
B20:
F264::run($l0, $l1, ($l7 & 0xFFFFFFFF));
goto B18;
B19:
$l7 = (($l7 >> 32) & 4294967295);
$l8 = (namespace\__loadI64($l0 + 192));
if (((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B100; }
namespace\f48(1179602771, 31);
namespace\__trap();
B100:
$l1 = (namespace\__loadI32($l0 + 184));
$l9 = ($l7 & 0xFFFFFFFF);
if ((((namespace\__loadI32((($l1 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === $l5))) { goto B109; }
if ((((4194304 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B18; }
$l10 = (namespace\__loadI64($l0 + 264));
if ((namespace\__ltu64(((\is_int($v64 = 4194304 - $l6) ? $v64 : namespace\__sub64(4194304, $l6))), $l10))) { goto B18; }
namespace\__storeI64($l0 + 264, (\is_int($v64 = $l10 + $l6) ? $v64 : namespace\__add64($l10, $l6)));
$l6 = (namespace\__loadI64($l0 + 168));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B123; }
$l11 = (namespace\__loadI32($l0 + 160));
$l12 = (namespace\__loadI32($l0 + 216));
if ((((namespace\__loadI64($l0 + 176)) !== 0))) { goto B132; }
namespace\__store24($l4 + 88, 0, $l6, $l11);
namespace\f579(($l4 + 88) & 0xFFFFFFFF, $l6, $l6, 2359205543);
$l11 = (namespace\__loadI32($l4 + 88));
$l6 = (namespace\__loadI64($l4 + 96));
namespace\__store24($l0 + 160, (namespace\__loadI64($l4 + 104)), $l6, $l11);
B132:
$l13 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
namespace\__storeI32((($l11 + $l13) & 0xFFFFFFFF), $l12);
if ((((namespace\__loadI64($l0 + 200)) !== 0))) { goto B153; }
namespace\__store24($l4 + 88, 0, $l8, $l1);
namespace\f579(($l4 + 88) & 0xFFFFFFFF, $l8, $l8, 2359205543);
$l1 = (namespace\__loadI32($l4 + 88));
$l6 = (namespace\__loadI64($l4 + 96));
namespace\__store24($l0 + 184, (namespace\__loadI64($l4 + 104)), $l6, $l1);
B153:
$l9 = ($l0 + 208) & 0xFFFFFFFF;
namespace\__storeI32((($l1 + $l13) & 0xFFFFFFFF), $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B18; }
$l6 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l4 + 56, $l6);
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4 + 40, (namespace\__loadI64($l2)));
if ((($l6 > 0))) { goto B186; }
if ((($l6 !== -5764607523034234880))) { goto B185; }
B186:
namespace\f115(($l4 + 40) & 0xFFFFFFFF);
B185:
$l5 = (namespace\f69($l9, 24, 2359205543));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l4 + 48)));
namespace\__storeI64($l5, (namespace\__loadI64($l4 + 40)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B123:
namespace\f48(1179602771, 146);
namespace\__trap();
B109:
$t55 = namespace\__loadI64($l0 + 168);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t55 ^ \PHP_INT_MIN)))) { goto B214; }
$l14 = (namespace\__loadI64($l0 + 216));
$l9 = (namespace\__loadI32((((namespace\__loadI32($l0 + 160)) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l15 = $l9;
$l10 = ((($l14 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l14 : $l15;
$l1 = (namespace\__loadI32($l0 + 208));
$l5 = (((((($l9 * 24) & 0xFFFFFFFF)) + $l1) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l7 = 0;
$l8 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B230; }
if ((($l14 === $l10))) { goto B213; }
$l16 = (namespace\__loadI64($l5));
$t64 = namespace\__loadI64((($l5 + 4294967288) & 0xFFFFFFFF));
$l16 = namespace\__add64($l7, ((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t64));
if (((($l16 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B212; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l7 = $l16;
continue 1;
}
B230:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B211; }
$l6 = (\is_int($v64 = $l6 - $l7) ? $v64 : namespace\__sub64($l6, $l7));
if ((((4194304 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B18; }
$l7 = (namespace\__loadI64($l0 + 264));
if ((namespace\__ltu64(((\is_int($v64 = 4194304 - $l6) ? $v64 : namespace\__sub64(4194304, $l6))), $l7))) { goto B18; }
namespace\__storeI64($l0 + 264, (\is_int($v64 = $l7 + $l6) ? $v64 : namespace\__add64($l7, $l6)));
goto B210;
B214:
namespace\f48(1179602771, 38);
namespace\__trap();
B213:
namespace\f48(1179602771, 54);
namespace\__trap();
B212:
namespace\f45(1179602771, 51);
namespace\__trap();
B211:
$l8 = (namespace\__loadI64($l0 + 264));
$l6 = namespace\__add64($l8, ((\is_int($v64 = $l6 - $l7) ? $v64 : namespace\__sub64($l6, $l7))));
namespace\__storeI64($l0 + 264, ((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? 0 : $l6);
B210:
$l9 = (($l9 * 24) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l0 + 224));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B18; }
$l6 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l4 + 80, $l6);
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4 + 64, (namespace\__loadI64($l2)));
if ((($l6 > 0))) { goto B291; }
if ((($l6 !== -5764607523034234880))) { goto B290; }
B291:
namespace\f115(($l4 + 64) & 0xFFFFFFFF);
B290:
if ((!(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B17; }
if ((($l7 !== 0))) { goto B301; }
namespace\__store24($l4 + 88, 0, $l14, $l1);
F1041::run(($l4 + 88) & 0xFFFFFFFF, $l14, $l14, 2359205543);
$l1 = (namespace\__loadI32($l4 + 88));
$l14 = (namespace\__loadI64($l4 + 96));
$l7 = (namespace\__loadI64($l4 + 104));
namespace\__store24($l0 + 208, $l7, $l14, $l1);
B301:
$l5 = ($l1 + $l9) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF))) < 1))) { goto B320; }
namespace\f64($l5);
B320:
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l5, (namespace\__loadI64($l4 + 64)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B18:
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
return;
B17:
namespace\f48(1179602771, 111);
namespace\__trap();
}
}
