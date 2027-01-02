<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F735 {
public static function run($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = 0;
if ((($l2 === 0))) { goto B16; }
namespace\f73(($l5 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l2, 0, 3804511395);
$l6 = (namespace\__loadI32($l5 + 24));
$l7 = (namespace\__loadI64($l5 + 40));
B16:
namespace\__store24($l5 + 88, $l7, 0, $l6);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B29; }
$l6 = (namespace\__loadI32($l1));
if ((((($l6 + 1) & 0xFFFFFFFF) < 2))) { goto B34; }
if ((((($l6 + 4294901762) & 0xFFFFFFFF) < 2))) { goto B34; }
if ((($l6 === 65279))) { goto B34; }
$l7 = (namespace\__loadI64($l1));
namespace\__storeI64((namespace\f69(($l5 + 88) & 0xFFFFFFFF, 8, 3804511395)), $l7);
B34:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B29:
$l8 = (namespace\__loadI64($l5 + 96));
$l9 = (((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : 1;
$l10 = (namespace\__loadI32($l5 + 88));
$l11 = $l10;
$l2 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l9))) { goto B63; }
$l7 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l1 = ($l10 + (((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l12 = (namespace\__loadI3216U($l1 + 6));
$l13 = (namespace\__loadI32($l1));
$l14 = (namespace\__loadI3216U($l1 + 4));
$l6 = $l14 & 65535;
$l1 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l2 === 0))) === 0))) { goto B78; }
$l2 = 0;
goto B62;
B78:
if ((((namespace\__loadI3216U((($l1 + 4) & 0xFFFFFFFF))) <= $l6))) { goto B62; }
$t19 = namespace\__loadI64($l1);
namespace\__storeI64((($l1 + 8) & 0xFFFFFFFF), $t19);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
B63:
namespace\f93(($l5 + 64) & 0xFFFFFFFF, namespace\__add64(((\is_int($v64 = $l8 * 20) ? $v64 : namespace\__mul64($l8, 20))), 512));
namespace\f94(($l5 + 64) & 0xFFFFFFFF, 1095161, 244);
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B100; }
$l2 = (\is_int($v64 = $l9 + 100) ? $v64 : namespace\__add64($l9, 100));
$l15 = ((($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l2 : $l8;
$l2 = (\is_int($v64 = $l15 - $l9) ? $v64 : namespace\__sub64($l15, $l9));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B99; }
namespace\f45(1902255697, 126);
namespace\__trap();
B100:
if ((((namespace\__loadI64($l5 + 104)) === 0))) { goto B111; }
namespace\f80($l10);
B111:
namespace\f94(($l5 + 64) & 0xFFFFFFFF, 1095641, 62);
F734::run($l5, ($l5 + 64) & 0xFFFFFFFF);
$l2 = (namespace\__loadI64($l5 + 8));
$l7 = (namespace\__loadI64($l5 + 16));
namespace\__storeI32($l0, (namespace\__loadI32($l5)));
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI64($l0 + 8, $l2);
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
return;
B99:
F738::run(($l5 + 64) & 0xFFFFFFFF, $l2);
namespace\f94(($l5 + 64) & 0xFFFFFFFF, 1094878, 13);
$l16 = ((($l15 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l16))) { goto B133; }
$l6 = ($l10 + (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = (namespace\__loadI32($l6));
$l6 = (namespace\__loadI3216U($l6 + 4));
namespace\f95(($l5 + 64) & 0xFFFFFFFF, 60);
F739::run(($l5 + 64) & 0xFFFFFFFF, $l6);
namespace\f94(($l5 + 64) & 0xFFFFFFFF, 1069299, 3);
if (((($l1 & 3221225472) === 1073741824))) { goto B149; }
$l6 = ($l1 + 4294903040) & 0xFFFFFFFF;
if ((($l6 >= 3))) { goto B148; }
$l11 = 102;
$l6 = (((($l6 * 3) & 0xFFFFFFFF)) + 102) & 0xFFFFFFFF;
goto B147;
B149:
$l1 = $l1 & 1073741823;
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B146; }
$l6 = ($l3 + ((($l1 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI64($l6 + 16));
$t34 = namespace\__loadI64($l6 + 8);
$l7 = (($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t34;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B146; }
F113::run(($l5 + 48) & 0xFFFFFFFF, $l6, $l2);
$l2 = (namespace\__loadI64($l5 + 56));
$l1 = (namespace\__loadI32($l5 + 48));
if ((($l1 < 65536))) { goto B175; }
F739::run(($l5 + 64) & 0xFFFFFFFF, (((($l1 + 67043328) & 0xFFFFFFFF) >> (10 & 31)) + 4294957056) & 0xFFFFFFFF);
$l1 = ($l1 & 1023) | 4294958080;
B175:
F739::run(($l5 + 64) & 0xFFFFFFFF, $l1);
continue 1;
}
B148:
if ((((($l1 + 4294902027) & 0xFFFFFFFF) < 8))) { goto B188; }
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) >= namespace\__s32(0)))) { goto B187; }
$l6 = $l1 & 32767;
$l11 = ($l1 >> (15 & 31)) & 32767;
goto B147;
B188:
$l11 = 1604;
if ((($l1 >= 65271))) { goto B198; }
$l6 = 1570;
goto B147;
B198:
$l6 = (($l1 < 65273)) ? 1571 : ((($l1 < 65275)) ? 1573 : 1575);
goto B147;
B187:
if ((($l1 !== 58744))) { goto B207; }
$l6 = 1410;
$l11 = 1400;
goto B147;
B207:
if ((($l1 < 65536))) { goto B214; }
$l6 = ($l1 & 1023) | 4294958080;
$l11 = (((($l1 + 67043328) & 0xFFFFFFFF) >> (10 & 31)) + 4294957056) & 0xFFFFFFFF;
goto B147;
B214:
$l6 = 0;
$l11 = $l1;
B147:
F739::run(($l5 + 64) & 0xFFFFFFFF, $l11);
if (((($l6 & 65535) === 0))) { goto B146; }
F739::run(($l5 + 64) & 0xFFFFFFFF, $l6);
B146:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
namespace\f94(($l5 + 64) & 0xFFFFFFFF, 1097986, 2);
continue 1;
}
B133:
namespace\f94(($l5 + 64) & 0xFFFFFFFF, 1094892, 10);
$l9 = $l15;
continue 1;
}
B62:
$l1 = ($l10 + (((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI3216($l1 + 6, $l12);
namespace\__storeI3216($l1 + 4, $l14);
namespace\__storeI32($l1, $l13);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l2 = $l7;
continue 1;
}
}
}
