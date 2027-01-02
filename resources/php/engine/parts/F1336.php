<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1336 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = 0;
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B27; }
$l8 = (\is_int($v64 = $l4 - $l3) ? $v64 : namespace\__sub64($l4, $l3));
if ((((255 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B27; }
F1613::run(($l5 + 152) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
if ((((namespace\__loadI328U($l5 + 152)) !== 1))) { goto B35; }
$l7 = (namespace\__loadI64($l5 + 160));
goto B34;
B35:
$l9 = (namespace\__loadI32($l5 + 176));
$l7 = (namespace\__loadI64($l5 + 168));
$l10 = (namespace\__loadI64($l2 + 16));
$l11 = (namespace\__loadI64($l2 + 8));
if ((($l3 === 0))) { goto B58; }
$l6 = ((($l10 >> 56) & 255)) & 31;
goto B57;
B58:
$l6 = ((($l10 >> 56) & 255)) & 31;
if ((($l4 !== ((($l10 < -6917529027641081856)) ? $l6 : $l11)))) { goto B57; }
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l5 + 96, $l4);
namespace\__storeI64($l5 + 88, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l5 + 80, (namespace\__loadI64($l2)));
if ((($l4 > 0))) { goto B74; }
if ((($l4 !== -5764607523034234880))) { goto B56; }
B74:
namespace\f115(($l5 + 80) & 0xFFFFFFFF);
goto B56;
B57:
$l12 = (int)(($l10 < -6917529027641081856));
$l6 = ($l12) ? $l6 : $l11;
if (((($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B55; }
$t17 = namespace\__loadI32($l2);
$l13 = ($l12) ? $l2 : $t17;
$l12 = ($l13 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t18 = namespace\__loadI328S($l12);
if (((($t18 >= 0x80000000 ? $t18 - 0x100000000 : $t18) <= namespace\__s32(4294967231)))) { goto B54; }
if ((($l4 === $l6))) { goto B93; }
$t21 = namespace\__loadI328S((($l13 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t21 >= 0x80000000 ? $t21 - 0x100000000 : $t21) <= namespace\__s32(4294967231)))) { goto B53; }
B93:
F710::run(($l5 + 24) & 0xFFFFFFFF, $l12, $l8, 2488860541);
namespace\__storeI64($l5 + 96, (namespace\__loadI64($l5 + 40)));
namespace\__storeI64($l5 + 88, (namespace\__loadI64($l5 + 32)));
namespace\__storeI64($l5 + 80, (namespace\__loadI64($l5 + 24)));
B56:
$l4 = (namespace\__loadI64($l5 + 96));
F1614::run(($l5 + 128) & 0xFFFFFFFF, $l1, ($l5 + 80) & 0xFFFFFFFF, 1, 1, 0);
if ((($l4 < 1))) { goto B111; }
namespace\f64(($l5 + 80) & 0xFFFFFFFF);
B111:
$l4 = (namespace\__loadI64($l5 + 136));
if (((($l4 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN)))) { goto B116; }
if (((((int)(((namespace\__loadI64($l5 + 144)) === 0))) === 0))) { goto B121; }
$l6 = 0;
$l7 = 0;
goto B27;
B121:
namespace\f80((namespace\__loadI6432U($l5 + 128)));
$l7 = 0;
$l6 = 0;
goto B27;
B116:
$t33 = namespace\__loadI32($l5 + 128);
F1338::run(($l5 + 104) & 0xFFFFFFFF, $l1, (($l4 === 0)) ? 1299584 : $t33, $l4);
$l14 = (namespace\__loadF64($l5 + 112));
$l15 = (namespace\__loadF64($l5 + 104));
$l6 = (namespace\__loadI64($l1 + 1480));
if ((($l6 !== 0))) { goto B141; }
$l12 = ((namespace\f266(49152, 4, 2488860541)) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l1 + 1488)) === 0))) { goto B148; }
namespace\f80((namespace\__loadI6432U($l1 + 1472)));
B148:
namespace\__store24($l1 + 1472, 49152, 49152, $l12);
$l12 = ((namespace\f266(16384, 4, 2488860541)) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l1 + 1512)) === 0))) { goto B161; }
namespace\f80((namespace\__loadI6432U($l1 + 1496)));
B161:
namespace\__store24($l1 + 1496, 16384, 16384, $l12);
$l12 = ((namespace\f266(16384, 4, 2488860541)) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l1 + 1536)) === 0))) { goto B174; }
namespace\f80((namespace\__loadI6432U($l1 + 1520)));
B174:
namespace\__store24($l1 + 1520, 16384, 16384, $l12);
goto B51;
B141:
$l16 = (namespace\__loadI64($l1 + 1552));
$l17 = (namespace\__loadI64($l1 + 1576));
if ((namespace\__ltu64(120000, ((\is_int($v64 = $l4 + $l17) ? $v64 : namespace\__add64($l4, $l17)))))) { goto B189; }
if ((namespace\__ltu64(((\is_int($v64 = $l16 + $l8) ? $v64 : namespace\__add64($l16, $l8))), 393217))) { goto B51; }
B189:
if ((($l16 === 0))) { goto B197; }
namespace\__storeI64($l1 + 1552, 0);
B197:
if ((($l17 === 0))) { goto B202; }
namespace\__storeI64($l1 + 1576, 0);
B202:
$l16 = (namespace\__loadI64($l1 + 1488));
$l13 = (namespace\__loadI32($l1 + 1472));
$l4 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 49152))) { goto B51; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B52; }
if ((($l16 !== 0))) { goto B219; }
namespace\__store24($l5 + 184, 0, $l6, $l13);
namespace\f579(($l5 + 184) & 0xFFFFFFFF, $l6, $l6, 2488860541);
$l13 = (namespace\__loadI32($l5 + 184));
$l6 = (namespace\__loadI64($l5 + 192));
$l16 = (namespace\__loadI64($l5 + 200));
namespace\__store24($l1 + 1472, $l16, $l6, $l13);
B219:
namespace\__storeI32((($l13 + $l12) & 0xFFFFFFFF), 0);
$l4 = (\is_int($v64 = $l4 + 3) ? $v64 : namespace\__add64($l4, 3));
$l12 = ($l12 + 12) & 0xFFFFFFFF;
continue 1;
}
B55:
namespace\f48(1244430270, 45);
namespace\__trap();
B54:
namespace\f52(1244430270, 45);
namespace\__trap();
B53:
namespace\f52(1244430270, 45);
namespace\__trap();
B52:
namespace\f48(1244430270, 128);
namespace\__trap();
B51:
$l12 = (int)(($l10 < -6917529027641081856));
$l4 = ($l12) ? (((($l10 >> 56) & 255)) & 31) : $l11;
$l6 = (\is_int($v64 = $l4 - $l3) ? $v64 : namespace\__sub64($l4, $l3));
$l6 = ((($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? 0 : $l6;
$l13 = ($l1 + 1544) & 0xFFFFFFFF;
$t64 = namespace\__loadI32($l2);
$l12 = ((($l12) ? $l2 : $t64) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l18 = (namespace\__loadI32($l1 + 1552));
$l4 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B266; }
if ((($l6 === 0))) { goto B26; }
$l2 = (namespace\__loadI328U($l12));
namespace\__storeI328((namespace\f69($l13, 1, 2488860541)), $l2);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 1;
}
B266:
$l13 = ($l1 + 1568) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l1 + 1576));
$l16 = (namespace\__loadI64($l5 + 136));
$l4 = $l16;
$l19 = (namespace\__loadI32($l5 + 128));
$l12 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B292; }
namespace\__storeI32($l5 + 72, (namespace\__loadI32($l12 + 24)));
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l5 + 56, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l5 + 48, (namespace\__loadI64($l12)));
$l2 = (namespace\f69($l13, 28, 2488860541));
namespace\__storeI32($l2 + 24, (namespace\__loadI32($l5 + 72)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l5 + 64)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l5 + 56)));
namespace\__storeI64($l2, (namespace\__loadI64($l5 + 48)));
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l12 = ($l12 + 28) & 0xFFFFFFFF;
continue 1;
}
B292:
namespace\f20($l5, $l7, 0, 3, 0);
if (((((int)(((namespace\__loadI64($l5 + 8)) === 0))) === 0))) { goto B25; }
$l4 = (namespace\__loadI64($l5));
$l6 = (namespace\__loadI64($l1 + 1480));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B24; }
$l12 = (namespace\__loadI32($l1 + 1472));
if ((((namespace\__loadI64($l1 + 1488)) !== 0))) { goto B332; }
namespace\__store24($l5 + 184, 0, $l6, $l12);
namespace\f579(($l5 + 184) & 0xFFFFFFFF, $l6, $l6, 2488860541);
$l12 = (namespace\__loadI32($l5 + 184));
$l6 = (namespace\__loadI64($l5 + 192));
namespace\__store24($l1 + 1472, (namespace\__loadI64($l5 + 200)), $l6, $l12);
B332:
namespace\__storeI32((($l12 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l10 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B23; }
namespace\__storeI32((($l12 + (((($l10 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), (($l18 << (8 & 31)) & 0xFFFFFFFF) | (($l8 & 0xFFFFFFFF)));
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
if ((((namespace\__loadI64($l5 + 144)) === 0))) { goto B357; }
namespace\f80($l19);
B357:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B22; }
namespace\__storeI32((($l12 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ((($l16 & 0xFFFFFFFF)) & 255) | (((($l3 & 0xFFFFFFFF)) << (8 & 31)) & 0xFFFFFFFF));
$l4 = (namespace\__loadI64($l1 + 1504));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B21; }
$l20 = namespace\__f32($l15);
$l12 = (namespace\__loadI32($l1 + 1496));
if ((((namespace\__loadI64($l1 + 1512)) !== 0))) { goto B373; }
namespace\__store24($l5 + 184, 0, $l4, $l12);
F1333::run(($l5 + 184) & 0xFFFFFFFF, $l4, $l4, 2488860541);
$l12 = (namespace\__loadI32($l5 + 184));
$l4 = (namespace\__loadI64($l5 + 192));
namespace\__store24($l1 + 1496, (namespace\__loadI64($l5 + 200)), $l4, $l12);
B373:
$l2 = ($l7 & 0xFFFFFFFF);
namespace\__storeF32((($l12 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l20);
$l4 = (namespace\__loadI64($l1 + 1528));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B20; }
$l20 = namespace\__f32($l14);
$l12 = (namespace\__loadI32($l1 + 1520));
if ((((namespace\__loadI64($l1 + 1536)) !== 0))) { goto B401; }
namespace\__store24($l5 + 184, 0, $l4, $l12);
F1333::run(($l5 + 184) & 0xFFFFFFFF, $l4, $l4, 2488860541);
$l12 = (namespace\__loadI32($l5 + 184));
$l4 = (namespace\__loadI64($l5 + 192));
namespace\__store24($l1 + 1520, (namespace\__loadI64($l5 + 200)), $l4, $l12);
B401:
namespace\__storeF32((($l12 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l20);
B34:
$l6 = 1;
B27:
namespace\__storeI64($l0, $l6);
namespace\__storeI64($l0 + 8, $l7);
$__bloodpdfEngineG0 = ($l5 + 208) & 0xFFFFFFFF;
return;
B26:
namespace\f48(1244430270, 149);
namespace\__trap();
B25:
namespace\f45(1244430270, 169);
namespace\__trap();
B24:
namespace\f48(1244430270, 173);
namespace\__trap();
B23:
namespace\f48(1244430270, 179);
namespace\__trap();
B22:
namespace\f48(1244430270, 194);
namespace\__trap();
B21:
namespace\f48(1244430270, 210);
namespace\__trap();
B20:
namespace\f48(1244430270, 217);
namespace\__trap();
}
}
