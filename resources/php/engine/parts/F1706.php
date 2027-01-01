<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1706 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__fill($__bloodpdfEngineM, ($l3 + 416) & 0xFFFFFFFF, 0, 184);
$l4 = (namespace\__loadI64($l1 + 8));
if (((((int)(($l4 === 0))) === 0))) { goto B19; }
$t2 = namespace\__loadI32($l1);
$t3 = namespace\__loadI64($l1 + 8);
$t4 = namespace\__loadI64($l1 + 16);
F1713::run($t2, $t3, $t4);
goto B18;
B19:
$l5 = 0;
namespace\f78(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l4, 0, 2681115361);
namespace\__storeI64($l3 + 632, 0);
namespace\__storeI32($l3 + 628, 0);
namespace\__storeI64($l3 + 640, (namespace\__loadI64($l3 + 48)));
namespace\__storeI6432($l3 + 624, (namespace\__loadI64($l3 + 32)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== $l5))) { goto B40; }
$l6 = (namespace\__loadI64($l3 + 632));
$l7 = (((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : 1;
$l8 = (namespace\__loadI32($l1));
$l9 = (namespace\__loadI32($l3 + 624));
$l10 = $l9;
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l4))) { goto B57; }
if ((($l5 === $l7))) { goto B56; }
$l11 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l12 = (namespace\__loadI64((($l9 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l13 = (namespace\__loadI32((($l8 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 184))) & 0xFFFFFFFF)));
$l14 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l5 === 0))) === 0))) { goto B70; }
$l5 = 0;
goto B54;
B70:
$l15 = (namespace\__loadI64($l14));
$t17 = namespace\__loadI32((($l8 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 184))) & 0xFFFFFFFF));
if (((($t17 >= 0x80000000 ? $t17 - 0x100000000 : $t17) <= ($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13)))) { goto B54; }
namespace\__storeI64((($l14 + 8) & 0xFFFFFFFF), $l15);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l14 = ($l14 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
B57:
namespace\f78(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, 184, $l4, 0, 2681115361);
namespace\__storeI64($l3 + 608, 0);
namespace\__storeI32($l3 + 604, 0);
namespace\__storeI64($l3 + 616, (namespace\__loadI64($l3 + 24)));
namespace\__storeI6432($l3 + 600, (namespace\__loadI64($l3 + 8)));
$l13 = ((($l3 + 416) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l1 + 16));
$l5 = $l4;
$l14 = $l8;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B100; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 416) & 0xFFFFFFFF, $l14, 184);
if ((($l11 !== 0))) { goto B106; }
F1717::run(($l3 + 416) & 0xFFFFFFFF);
B106:
$l10 = (namespace\f281(($l3 + 600) & 0xFFFFFFFF, 184, 2681115361));
namespace\__copy($__bloodpdfEngineM, ($l10 + 8) & 0xFFFFFFFF, $l13, 176);
namespace\__fill($__bloodpdfEngineM, $l13, 0, 176);
namespace\__storeI328($l10, 1);
$t25 = namespace\__loadI64($l3 + 608);
$l15 = (\is_int($v64 = $t25 + 1) ? $v64 : namespace\__add64($t25, 1));
namespace\__storeI64($l3 + 608, $l15);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l14 = ($l14 + 184) & 0xFFFFFFFF;
continue 1;
}
B100:
$l5 = (namespace\__loadI64(0 + 1298840));
$l12 = $l5 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1)))) | ($l5 & -4294967296));
F1713::run($l8, ($l8) ? ((($l11 === 0)) ? $l4 : 0) : $l4, $l11);
namespace\__storeI6432(0 + 1298840, $l5);
$l12 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l14 = ((((((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + $l9) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l9 = ($l3 + 64) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l3 + 616));
$l10 = (namespace\__loadI32($l3 + 600));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B140; }
if (((($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B139; }
namespace\f48(1340557680, 94);
namespace\__trap();
B140:
F1711::run($l10, $l15, $l11);
if ((((namespace\__loadI64($l3 + 640)) === 0))) { goto B18; }
namespace\f85((namespace\__loadI6432U($l3 + 624)));
goto B18;
B139:
$l5 = (namespace\__loadI64($l14));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B55; }
$l8 = ($l5 & 0xFFFFFFFF);
if ((($l11 !== 0))) { goto B161; }
namespace\__store24($l3 + 648, 0, $l15, $l10);
F1708::run(($l3 + 648) & 0xFFFFFFFF, $l15, $l15, 2681115361);
$l11 = (namespace\__loadI64($l3 + 664));
$l15 = (namespace\__loadI64($l3 + 656));
$l10 = (namespace\__loadI32($l3 + 648));
B161:
$l8 = ($l10 + ((($l8 * 184) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI328U($l8));
namespace\__copy($__bloodpdfEngineM, ($l3 + 57) & 0xFFFFFFFF, ($l8 + 1) & 0xFFFFFFFF, 183);
namespace\__storeI328($l8, 0);
if ((($l13 === 0))) { goto B181; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 240) & 0xFFFFFFFF, $l9, 176);
F1710::run($l0, ($l3 + 240) & 0xFFFFFFFF, $l2);
B181:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l14 = ($l14 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
B56:
namespace\f48(1340557680, 29);
namespace\__trap();
B55:
namespace\f48(1340557680, 106);
namespace\__trap();
B54:
namespace\__storeI64((($l9 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l5 = $l11;
continue 1;
}
B40:
namespace\__storeI64((namespace\f74(($l3 + 624) & 0xFFFFFFFF, 8, 2681115361)), $l5);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B18:
$__bloodpdfEngineG0 = ($l3 + 672) & 0xFFFFFFFF;
}
}
