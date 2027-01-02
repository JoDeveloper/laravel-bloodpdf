<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1374 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l6 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F113::run(($l6 + 72) & 0xFFFFFFFF, $l4, $l5);
$l7 = (namespace\__loadI32($l6 + 72));
$l8 = (namespace\__loadI64($l6 + 80));
$l9 = (F2400::run($l4, $l7, $l8));
$l10 = (namespace\__loadI64($l4 + 8));
$l11 = (namespace\__loadI64($l4 + 16));
F155::run(($l6 + 176) & 0xFFFFFFFF, $l4, $l5);
$l12 = (($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l10;
$l13 = ($l6 + 176) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l6 + 184));
$l15 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = (namespace\__loadI32($l13));
if (((($l13 & 4294967294) !== 8204))) { goto B53; }
$l10 = (\is_int($v64 = $l15 + $l14) ? $v64 : namespace\__add64($l15, $l14));
if (((($l10 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B52; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B53; }
F155::run(($l6 + 120) & 0xFFFFFFFF, $l4, $l10);
$l13 = ($l6 + 120) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l6 + 128));
$l15 = $l10;
continue 1;
}
B53:
$l16 = (namespace\__loadI32($l3 + 1976));
$l17 = (namespace\__loadI64((($l3 + 1984) & 0xFFFFFFFF)));
$l18 = (namespace\__loadI3216U($l3 + 3036));
$l19 = (namespace\__loadI328U($l3 + 3073));
$l20 = (F1286::run($l1, $l2, $l16, $l17, $l18, $l19, $l13));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B47; }
if (((($l9 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B51; }
if (((($l12 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B51; }
$t19 = namespace\__loadI32($l4);
$l13 = (($l11 < -6917529027641081856)) ? $l4 : $t19;
if ((($l5 === $l12))) { goto B91; }
$t21 = namespace\__loadI328S((($l13 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t21 >= 0x80000000 ? $t21 - 0x100000000 : $t21) <= namespace\__s32(4294967231)))) { goto B50; }
B91:
if ((($l9 === $l12))) { goto B98; }
$t24 = namespace\__loadI328S((($l13 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t24 >= 0x80000000 ? $t24 - 0x100000000 : $t24) <= namespace\__s32(4294967231)))) { goto B49; }
B98:
namespace\__storeI64($l6 + 16, -5764607523034234880);
namespace\__storeI32($l6 + 4, 0);
namespace\__storeI64($l6 + 8, (\is_int($v64 = $l9 - $l5) ? $v64 : namespace\__sub64($l9, $l5)));
namespace\__storeI32($l6, ($l13 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF);
F1067::run(($l6 + 248) & 0xFFFFFFFF, $l6);
$l13 = (namespace\f325($l6, 1233400));
namespace\__storeI3216($l6 + 246, 1);
$l21 = (namespace\__loadI32($l6 + 248));
$l14 = (namespace\__loadI64($l6 + 256));
$l22 = (($l14 === 0)) ? 1299584 : $l21;
$l23 = ($l6 + 184) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l1 + 32));
$l24 = $l13 ^ 4294967295;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 2))) { goto B48; }
$l11 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l10 = 0;
$l13 = 0;
$l25 = (namespace\__loadI328U((((($l6 + 246) & 0xFFFFFFFF) + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l26 = $l25 & 255;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 !== $l10))) { goto B138; }
$l5 = $l11;
continue 2;
B138:
$l3 = ((namespace\__loadI32($l1 + 24)) + $l13) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l3 + 1609) & 0xFFFFFFFF))) !== $l26))) { goto B145; }
$l28 = (F2406::run($l3, $l22, $l14, 0));
if ((($l24 | ((int)((($l28 & 65535) !== 0)))) & 1)) { goto B151; }
$l28 = (F2406::run($l3, $l22, $l14, 1));
B151:
if (((($l28 & 65535) === 0))) { goto B145; }
if (((((F733::run($l3, $l28)) & 65535) === 0))) { goto B145; }
if (((($l25 & 1) === 0))) { goto B144; }
F267::run(($l6 + 176) & 0xFFFFFFFF, $l3, $l10);
if ((((namespace\__loadI328U($l6 + 176)) !== 1))) { goto B145; }
namespace\__copy($__bloodpdfEngineM, ($l6 + 120) & 0xFFFFFFFF, $l23, 56);
namespace\__storeI64($l6 + 96, 0);
namespace\__storeI64($l6 + 104, 0);
namespace\__storeI64($l6 + 112, 0);
namespace\__storeI32($l6 + 92, 4278190080);
$l3 = (F2115::run(($l6 + 96) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF, $l3, $l28, 0.0, 0.0, 1.0, ($l6 + 92) & 0xFFFFFFFF));
$t46 = namespace\__loadI32($l6 + 96);
$t47 = namespace\__loadI64($l6 + 104);
$t48 = namespace\__loadI64($l6 + 112);
F2402::run($t46, $t47, $t48);
if (((($l3 & 1) === 0))) { goto B145; }
if (((((int)(((namespace\__loadI64($l6 + 264)) === 0))) === 0))) { goto B124; }
goto B123;
B145:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l13 = ($l13 + 1624) & 0xFFFFFFFF;
$l27 = ($l27 + 1) & 0xFFFFFFFF;
continue 1;
B144:
break;
}
break;
}
if ((((namespace\__loadI64($l6 + 264)) === 0))) { goto B123; }
B124:
namespace\f80($l21);
B123:
$l20 = ($l27 + 14) & 0xFFFFFFFF;
if ((($l20 >= $l27))) { goto B44; }
namespace\f45(1237494333, 93);
namespace\__trap();
B52:
namespace\f45(817526842, 21);
namespace\__trap();
B51:
namespace\f48(1226677753, 26);
namespace\__trap();
B50:
namespace\f52(1226677753, 26);
namespace\__trap();
B49:
namespace\f52(1226677753, 26);
namespace\__trap();
B48:
if ((((namespace\__loadI64($l6 + 264)) === 0))) { goto B221; }
namespace\f80($l21);
B221:
F113::run(($l6 + 56) & 0xFFFFFFFF, $l4, $l8);
$l10 = (namespace\__loadI64($l6 + 64));
$l13 = (namespace\__loadI32($l6 + 56));
if ((($l13 === 65039))) { goto B231; }
$l9 = $l10;
goto B230;
B231:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B47; }
F113::run(($l6 + 40) & 0xFFFFFFFF, $l4, $l10);
$l9 = (namespace\__loadI64($l6 + 48));
$l13 = (namespace\__loadI32($l6 + 40));
B230:
if ((((($l13 + 4294839301) & 0xFFFFFFFF) < 5))) { goto B247; }
if ((($l13 !== 8419))) { goto B47; }
B247:
$l28 = 0;
if ((($l20 < 14))) { goto B45; }
if (((((F1342::run($l1, $l20, $l7)) & 1) === 0))) { goto B45; }
$l10 = (\is_int($v64 = $l20 + -14) ? $v64 : namespace\__add64($l20, -14));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B46; }
$l28 = (F74::run(((namespace\__loadI32($l1 + 24)) + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF, $l7));
goto B44;
B47:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l28 = 0;
$l9 = $l8;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B44; }
F113::run(($l6 + 24) & 0xFFFFFFFF, $l4, $l9);
$l13 = (namespace\__loadI32($l6 + 24));
$l8 = (namespace\__loadI64($l6 + 32));
$t74 = F2400::run($l4, $l13, $l8);
if (((($l8 ^ \PHP_INT_MIN) < ($t74 ^ \PHP_INT_MIN)))) { goto B44; }
if ((((($l13 + 4294839301) & 0xFFFFFFFF) < 5))) { goto B44; }
if ((($l13 === 8419))) { goto B44; }
if ((((($l13 + 4294959090) & 0xFFFFFFFF) > 4294967293))) { continue 1; }
if (((((F75::run($l13)) & 1) === 0))) { goto B287; }
if (((F1342::run($l1, $l20, $l13)) & 1)) { continue 1; }
B287:
if ((((F1286::run($l1, $l2, $l16, $l17, $l18, $l19, $l13)) !== $l20))) { goto B44; }
continue 1;
}
B46:
namespace\f48(1226677753, 85);
namespace\__trap();
B45:
$l9 = $l8;
B44:
namespace\__storeI3216($l0 + 16, $l28);
namespace\__storeI64($l0 + 8, $l9);
namespace\__storeI32($l0, $l20);
$__bloodpdfEngineG0 = ($l6 + 272) & 0xFFFFFFFF;
}
}
