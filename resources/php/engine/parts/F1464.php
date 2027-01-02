<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1464 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 1008) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
if (((namespace\__loadI328U($l2)))) { goto B17; }
if (((namespace\__loadI3216U($l2 + 120)))) { goto B17; }
$l7 = (namespace\__loadI64($l2 + 24));
$t5 = namespace\__loadI64($l2 + 16);
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t5;
if (((($l8 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B17; }
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$l6 = 0;
$l11 = 0;
namespace\f73(($l5 + 72) & 0xFFFFFFFF, 0, 0, 0, 8, (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1)), 0, 1149189797);
namespace\__storeI64($l5 + 992, 0);
namespace\__storeI32($l5 + 988, 0);
namespace\__storeI64($l5 + 1000, (namespace\__loadI64($l5 + 88)));
namespace\__storeI6432($l5 + 984, (namespace\__loadI64($l5 + 72)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l11))) { goto B41; }
$t10 = namespace\__loadI32($l10);
$t11 = namespace\__loadI328S(((((($l7 < -6917529027641081856)) ? $l10 : $t10) + $l6) & 0xFFFFFFFF));
if (((($t11 >= 0x80000000 ? $t11 - 0x100000000 : $t11) < namespace\__s32(4294967232)))) { goto B46; }
F836::run(($l5 + 984) & 0xFFFFFFFF, $l11);
B46:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
B41:
F836::run(($l5 + 984) & 0xFFFFFFFF, $l8);
$l12 = (namespace\__loadI64($l5 + 992));
$l13 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
if (((($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B60; }
if ((((1 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B66; }
$l6 = 0;
if ((((namespace\__loadI64($l5 + 1000)) === 0))) { goto B17; }
namespace\f80((namespace\__loadI6432U($l5 + 984)));
goto B17;
B66:
$l14 = 0.0;
if ((((namespace\__loadI328U($l2 + 344)) !== 1))) { goto B78; }
$l14 = (namespace\__loadF64($l2 + 264));
B78:
$l11 = 0;
$l3 = $l3 - $l14;
if (((((int)(($l3 > (0.0)))) === 0))) { goto B59; }
$l3 = $l3 + (0.001);
$l6 = (namespace\__loadI32($l5 + 984));
$l15 = $l13;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l7;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B59; }
$l7 = namespace\__add64(((\is_int($v64 = $l15 - $l11) ? $v64 : namespace\__sub64($l15, $l11))), 1);
if ((($l7 === 0))) { goto B102; }
$l7 = namespace\__add64(((($l7 >> 1) & 9223372036854775807)), $l11);
if ((!(($l7 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B101; }
$l16 = (namespace\__loadI64((($l6 + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((($l8 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B100; }
namespace\f574($l5, $l10, 0, $l16, 1, 1149189797);
namespace\__storeI64($l5 + 976, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l5 + 968, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l5 + 960, (namespace\__loadI64($l5)));
$t32 = namespace\__loadI32($l2 + 324);
$t33 = namespace\__loadF64($l2 + 96);
$t34 = namespace\__loadF64($l2 + 104);
$t35 = namespace\__loadI328U($l2 + 129);
$t36 = namespace\__loadI328U($l2 + 130);
if ((((F1334::run($l1, $t32, ($l5 + 960) & 0xFFFFFFFF, $t33, $t34, $t35, $t36)) <= $l3))) { continue 1; }
$l15 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B99; }
namespace\f45(574594898, 136);
namespace\__trap();
B102:
namespace\f45(574594898, 93);
namespace\__trap();
B101:
namespace\f48(574594898, 103);
namespace\__trap();
B100:
namespace\f48(574594898, 100);
namespace\__trap();
B99:
$l7 = $l11;
continue 1;
}
B60:
namespace\f45(574594898, 49);
namespace\__trap();
B59:
if (($l4 & 1)) { goto B150; }
if ((($l11 !== 0))) { goto B150; }
$l6 = 0;
if ((((namespace\__loadI64($l5 + 1000)) === 0))) { goto B17; }
namespace\f80((namespace\__loadI6432U($l5 + 984)));
goto B17;
B150:
$l11 = (($l11 !== 0)) ? $l11 : 1;
if (((($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B163; }
$l6 = 0;
if ((((namespace\__loadI64($l5 + 1000)) === 0))) { goto B17; }
namespace\f80((namespace\__loadI6432U($l5 + 984)));
goto B17;
B163:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B176; }
$l6 = (namespace\__loadI32($l5 + 984));
$l7 = (namespace\__loadI64((($l6 + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l5 + 1000)) === 0))) { goto B183; }
namespace\f80($l6);
B183:
if (((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B175; }
namespace\f574(($l5 + 48) & 0xFFFFFFFF, $l10, 0, $l7, 0, 1149189797);
$l15 = (namespace\__loadI64($l5 + 48));
namespace\__storeI64($l5 + 936, $l15);
$l11 = (namespace\__loadI64($l5 + 64));
namespace\__storeI64($l5 + 952, $l11);
$l16 = (namespace\__loadI64($l5 + 56));
namespace\__storeI64($l5 + 944, $l16);
namespace\__storeI64($l5 + 928, $l11);
namespace\__storeI64($l5 + 912, $l15);
namespace\__storeI64($l5 + 920, $l16);
if ((($l11 > 0))) { goto B205; }
if ((($l11 !== -5764607523034234880))) { goto B204; }
B205:
namespace\f115(($l5 + 912) & 0xFFFFFFFF);
B204:
if ((($l11 < 1))) { goto B213; }
namespace\f64(($l5 + 936) & 0xFFFFFFFF);
B213:
namespace\f574(($l5 + 24) & 0xFFFFFFFF, $l10, $l7, $l8, 0, 1149189797);
$l8 = (namespace\__loadI64($l5 + 24));
namespace\__storeI64($l5 + 888, $l8);
$l11 = (namespace\__loadI64($l5 + 40));
namespace\__storeI64($l5 + 904, $l11);
$l7 = (namespace\__loadI64($l5 + 32));
namespace\__storeI64($l5 + 896, $l7);
namespace\__storeI64($l5 + 880, $l11);
namespace\__storeI64($l5 + 864, $l8);
namespace\__storeI64($l5 + 872, $l7);
if ((($l11 > 0))) { goto B232; }
if ((($l11 !== -5764607523034234880))) { goto B231; }
B232:
namespace\f115(($l5 + 864) & 0xFFFFFFFF);
B231:
if ((($l11 < 1))) { goto B240; }
namespace\f64(($l5 + 888) & 0xFFFFFFFF);
B240:
$l6 = (namespace\__loadI32($l2 + 324));
$l3 = (namespace\__loadF64($l2 + 96));
$l14 = (namespace\__loadF64($l2 + 104));
$l10 = (namespace\__loadI328U($l2 + 129));
$l4 = (namespace\__loadI328U($l2 + 130));
$l17 = (F1334::run($l1, $l6, ($l5 + 912) & 0xFFFFFFFF, $l3, $l14, $l10, $l4));
$l3 = (F1334::run($l1, $l6, ($l5 + 864) & 0xFFFFFFFF, $l3, $l14, $l10, $l4));
namespace\__copy($__bloodpdfEngineM, ($l5 + 512) & 0xFFFFFFFF, $l2, 352);
F1243::run(($l5 + 512) & 0xFFFFFFFF);
namespace\__storeI64($l5 + 152, (namespace\__loadI64($l5 + 928)));
namespace\__storeI64($l5 + 144, (namespace\__loadI64($l5 + 920)));
namespace\__storeI64($l5 + 136, (namespace\__loadI64($l5 + 912)));
$l6 = (namespace\__loadI328U($l5 + 512));
if ((($l6 > 7))) { goto B268; }
if ((((1 << ($l6 & 31)) & 0xFFFFFFFF) & 180)) { goto B267; }
B268:
F1249::run(($l5 + 512) & 0xFFFFFFFF);
B267:
namespace\__storeI328($l5 + 512, 0);
namespace\__storeI64($l5 + 513, (namespace\__loadI64($l5 + 129)));
namespace\__storeI64($l5 + 521, (namespace\__loadI64($l5 + 137)));
namespace\__storeI64($l5 + 529, (namespace\__loadI64($l5 + 145)));
namespace\__storeI64($l5 + 536, (namespace\__loadI64($l5 + 152)));
namespace\__storeI64($l5 + 784, 0);
namespace\__storeF64($l5 + 704, $l17);
namespace\__copy($__bloodpdfEngineM, ($l5 + 160) & 0xFFFFFFFF, $l2, 352);
F1243::run(($l5 + 160) & 0xFFFFFFFF);
namespace\__storeI64($l5 + 121, (namespace\__loadI64($l5 + 880)));
namespace\__storeI64($l5 + 113, (namespace\__loadI64($l5 + 872)));
namespace\__storeI64($l5 + 105, (namespace\__loadI64($l5 + 864)));
$l2 = (namespace\__loadI328U($l5 + 160));
if ((($l2 > 7))) { goto B298; }
if ((((1 << ($l2 & 31)) & 0xFFFFFFFF) & 180)) { goto B297; }
B298:
F1249::run(($l5 + 160) & 0xFFFFFFFF);
B297:
namespace\__storeI328($l5 + 160, 0);
namespace\__storeI64($l5 + 161, (namespace\__loadI64($l5 + 98)));
namespace\__storeI64($l5 + 169, (namespace\__loadI64($l5 + 106)));
namespace\__storeI64($l5 + 177, (namespace\__loadI64($l5 + 114)));
namespace\__storeI64($l5 + 184, (namespace\__loadI64($l5 + 121)));
namespace\__storeI64($l5 + 424, 0);
namespace\__storeF64($l5 + 352, $l3);
namespace\__copy($__bloodpdfEngineM, $l9, ($l5 + 512) & 0xFFFFFFFF, 352);
namespace\__copy($__bloodpdfEngineM, ($l0 + 360) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF, 352);
$l6 = 1;
goto B17;
B176:
namespace\f48(574594898, 169);
namespace\__trap();
B175:
namespace\f48(574594898, 174);
namespace\__trap();
B17:
namespace\__storeI328($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 1008) & 0xFFFFFFFF;
}
}
