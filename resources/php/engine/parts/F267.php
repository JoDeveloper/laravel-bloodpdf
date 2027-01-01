<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F267 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
namespace\__zero24($l7 + 56);
$l8 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B22; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B26; }
namespace\__zero24($l0);
goto B21;
B26:
$l9 = (namespace\f257($l1, $l2, $l3)) & 65535;
$l10 = namespace\__add64($l8, ((\is_int($v64 = $l9 * 6) ? $v64 : namespace\__mul64($l9, 6))));
if (((($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B34; }
if (((($l4 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B40; }
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l9))) { goto B47; }
$l12 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l10 = 0;
$l13 = 0;
$l14 = namespace\__add64(((\is_int($v64 = $l11 * 6) ? $v64 : namespace\__mul64($l11, 6))), $l8);
$l15 = (F256::run($l1, $l2, $l14));
$l16 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l10))) { goto B46; }
if ((((namespace\__loadI32($l16)) === $l15))) { goto B61; }
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
B61:
break;
}
$l11 = $l12;
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < namespace\__s32(0)))) { continue 1; }
$l11 = (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4));
if (((($l11 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B75; }
$t12 = namespace\f257($l1, $l2, $l11);
$l14 = namespace\__add64($l3, ($t12 & 65535));
if (((($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B79; }
$l17 = (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4));
if (((($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B84; }
$l11 = $l12;
if (((($l4 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { continue 1; }
$l18 = (namespace\f257($l1, $l2, (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2)))) & 65535;
$l14 = namespace\__add64($l17, ($l18 << (1 & 63)));
if (((($l14 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B91; }
$l11 = $l12;
if (((($l4 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { continue 1; }
$l11 = 0;
$l19 = ($l10 & 0xFFFFFFFF);
$l15 = $l19 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l18))) { goto B46; }
$l14 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l20 = (namespace\f257($l1, $l2, namespace\__add64(($l11 << (1 & 63)), $l17)));
$l16 = (namespace\__loadI32($l7 + 56));
$l10 = (namespace\__loadI64($l7 + 64));
$l13 = $l20 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B116; }
if ((((namespace\__loadI3216U($l16)) !== $l13))) { goto B121; }
if ((((namespace\__loadI328U((($l16 + 2) & 0xFFFFFFFF))) === $l15))) { goto B115; }
B121:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l16 = ($l16 + 4) & 0xFFFFFFFF;
continue 1;
}
B116:
$l16 = (namespace\f74(($l7 + 56) & 0xFFFFFFFF, 4, 1337846489));
namespace\__storeI328($l16 + 2, $l19);
namespace\__storeI3216($l16, $l20);
B115:
$l11 = $l14;
continue 1;
}
B91:
namespace\f45(668923244, 101);
namespace\__trap();
B84:
namespace\f45(668923244, 85);
namespace\__trap();
B79:
namespace\f45(668923244, 74);
namespace\__trap();
B75:
namespace\f45(668923244, 79);
namespace\__trap();
B47:
$l6 = (namespace\__loadI64($l7 + 64));
if (((($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B155; }
$l10 = 0;
namespace\f78(($l7 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l6, 0, 1337846489);
namespace\__storeI64($l7 + 40, 0);
namespace\__storeI32($l7 + 36, 0);
namespace\__storeI64($l7 + 48, (namespace\__loadI64($l7 + 24)));
namespace\__storeI6432($l7 + 32, (namespace\__loadI64($l7 + 8)));
$l2 = $l6 << (8 & 63);
$l13 = (namespace\__loadI32($l7 + 56));
$l16 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l10))) { goto B172; }
$l11 = (namespace\__loadI6416U($l16));
$l14 = (namespace\__loadI648U((($l16 + 2) & 0xFFFFFFFF)));
namespace\__storeI64((namespace\f74(($l7 + 32) & 0xFFFFFFFF, 8, 1337846489)), $l14 | (($l11 << (32 & 63)) | $l10));
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 256) ? $v64 : namespace\__add64($l10, 256));
continue 1;
}
B172:
$l15 = (namespace\__loadI32($l7 + 32));
$l10 = (namespace\__loadI64($l7 + 40));
F274::run($l15, $l10);
$l16 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B197; }
if (((((int)(($l6 === 0))) === 0))) { goto B196; }
namespace\f48(668923244, 196);
namespace\__trap();
B197:
if ((((namespace\__loadI64($l7 + 48)) === 0))) { goto B155; }
namespace\f85($l15);
goto B155;
B196:
$l11 = (namespace\__loadI64($l16));
namespace\__storeI648((($l13 + 2) & 0xFFFFFFFF), $l11);
namespace\__storeI6416($l13, (($l11 >> 32) & 4294967295));
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l16 = ($l16 + 8) & 0xFFFFFFFF;
$l13 = ($l13 + 4) & 0xFFFFFFFF;
continue 1;
}
B155:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 72)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l7 + 64)));
namespace\__storeI64($l0, (namespace\__loadI64($l7 + 56)));
goto B21;
B46:
$l11 = $l12;
continue 1;
}
B40:
namespace\__zero24($l0);
goto B21;
B34:
namespace\f45(668923244, 20);
namespace\__trap();
B22:
namespace\f45(668923244, 5);
namespace\__trap();
B21:
$__bloodpdfEngineG0 = ($l7 + 80) & 0xFFFFFFFF;
}
}
