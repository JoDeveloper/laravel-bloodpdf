<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1705 {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l3 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__fill($__bloodpdfEngineM, ($l3 + 408) & 0xFFFFFFFF, 0, 184);
$l4 = (namespace\__loadI64($l1 + 8));
if (((((int)(($l4 === 0))) === 0))) { goto B26; }
$t2 = namespace\__loadI32($l1);
$t3 = namespace\__loadI64($l1 + 8);
$t4 = namespace\__loadI64($l1 + 16);
F1712::run($t2, $t3, $t4);
goto B25;
B26:
$l5 = 0;
namespace\f78(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l4, 0, 2681115361);
namespace\__storeI64($l3 + 648, 0);
namespace\__storeI32($l3 + 644, 0);
namespace\__storeI64($l3 + 656, (namespace\__loadI64($l3 + 40)));
namespace\__storeI6432($l3 + 640, (namespace\__loadI64($l3 + 24)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l5))) { goto B45; }
namespace\__storeI64((namespace\f74(($l3 + 640) & 0xFFFFFFFF, 8, 2681115361)), $l5);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B45:
if ((($l4 !== 1))) { goto B57; }
$l6 = (namespace\__loadI32($l1));
goto B56;
B57:
namespace\__storeI64($l3 + 632, (namespace\__loadI64($l3 + 656)));
namespace\__storeI64($l3 + 624, (namespace\__loadI64($l3 + 648)));
namespace\__storeI64($l3 + 616, (namespace\__loadI64($l3 + 640)));
F642::run(($l3 + 616) & 0xFFFFFFFF);
$l6 = (namespace\__loadI32($l1));
$l7 = (namespace\__loadI64($l3 + 648));
$l8 = (namespace\__loadI32($l3 + 640));
$l9 = (namespace\__loadI32($l3 + 616));
$l10 = (namespace\__loadI64($l3 + 624));
$l11 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l11 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B82; }
$l12 = $l11 << (1 & 63);
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l13 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B96; }
$l14 = 0;
$l5 = $l4;
$l15 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l5 === 0))) === 0))) { goto B104; }
$l11 = $l12;
continue 3;
B104:
if ((($l15 === 0))) { goto B110; }
$t23 = namespace\__loadI64((($l9 + $l14) & 0xFFFFFFFF));
namespace\__storeI64((($l8 + $l14) & 0xFFFFFFFF), $t23);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l14 = ($l14 + 8) & 0xFFFFFFFF;
continue 1;
B110:
break;
}
namespace\f48(1340557680, 191);
namespace\__trap();
B96:
$l5 = (\is_int($v64 = $l13 + $l12) ? $v64 : namespace\__add64($l13, $l12));
$l16 = ((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l4 : $l5;
$l17 = ($l9 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l13 + $l11) ? $v64 : namespace\__add64($l13, $l11));
$l18 = ((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l4 : $l5;
$l19 = $l18;
$l15 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l15 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B135; }
if (((($l19 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B134; }
B135:
$l5 = 0;
$l20 = (\is_int($v64 = $l18 - $l15) ? $v64 : namespace\__sub64($l18, $l15));
$l20 = ((($l18 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? 0 : $l20;
$l18 = (\is_int($v64 = $l7 - $l15) ? $v64 : namespace\__sub64($l7, $l15));
$l18 = ((($l7 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN))) ? 0 : $l18;
$l21 = ($l8 + (((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l22 = 0;
$l14 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = (\is_int($v64 = $l13 + $l5) ? $v64 : namespace\__add64($l13, $l5));
if ((($l20 !== $l5))) { goto B153; }
$l5 = (\is_int($v64 = $l16 - $l19) ? $v64 : namespace\__sub64($l16, $l19));
$l5 = ((($l16 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l13 = (\is_int($v64 = $l7 - $l19) ? $v64 : namespace\__sub64($l7, $l19));
$l13 = ((($l7 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? 0 : $l13;
$l17 = ($l8 + (((($l19 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l5 === 0))) === 0))) { goto B164; }
$l13 = $l16;
continue 4;
B164:
if ((($l13 === 0))) { goto B170; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B161; }
namespace\__storeI64($l14, (namespace\__loadI64($l17)));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
continue 1;
B170:
break;
}
namespace\f48(1340557680, 162);
namespace\__trap();
B161:
namespace\f48(1340557680, 158);
namespace\__trap();
B153:
if ((($l18 === $l5))) { goto B192; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B149; }
$t33 = namespace\__loadI64((($l21 + $l22) & 0xFFFFFFFF));
namespace\__storeI64((($l17 + $l22) & 0xFFFFFFFF), $t33);
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l22 = ($l22 + 8) & 0xFFFFFFFF;
continue 1;
B192:
break;
}
namespace\f48(1340557680, 136);
namespace\__trap();
B149:
namespace\f48(1340557680, 132);
namespace\__trap();
B134:
if ((!(($l15 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B212; }
$l5 = (namespace\__loadI64((($l8 + (((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B87; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B86; }
$l20 = (namespace\__loadI64((($l8 + (((($l19 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B85; }
$t40 = namespace\__loadI32((($l6 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 184))) & 0xFFFFFFFF));
$t41 = namespace\__loadI32((($l6 + (namespace\__mul32((($l20 & 0xFFFFFFFF)), 184))) & 0xFFFFFFFF));
if (((($t40 >= 0x80000000 ? $t40 - 0x100000000 : $t40) > ($t41 >= 0x80000000 ? $t41 - 0x100000000 : $t41)))) { goto B226; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B84; }
namespace\__storeI64($l17, $l5);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
goto B225;
B226:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B83; }
namespace\__storeI64($l17, $l20);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
B225:
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
B212:
break;
}
break;
}
break;
}
namespace\f48(1340557680, 83);
namespace\__trap();
B87:
namespace\f48(1340557680, 80);
namespace\__trap();
B86:
namespace\f48(1340557680, 89);
namespace\__trap();
B85:
namespace\f48(1340557680, 86);
namespace\__trap();
B84:
namespace\f48(1340557680, 93);
namespace\__trap();
B83:
namespace\f48(1340557680, 106);
namespace\__trap();
B82:
if ((((namespace\__loadI64($l3 + 632)) === 0))) { goto B56; }
namespace\f85($l9);
B56:
namespace\f78($l3, 0, 0, 0, 184, $l4, 0, 2681115361);
namespace\__storeI64($l3 + 600, 0);
namespace\__storeI32($l3 + 596, 0);
namespace\__storeI64($l3 + 608, (namespace\__loadI64($l3 + 16)));
namespace\__storeI6432($l3 + 592, (namespace\__loadI64($l3)));
$l17 = ((($l3 + 408) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l1 + 16));
$l5 = $l4;
$l14 = $l6;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B288; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 408) & 0xFFFFFFFF, $l14, 184);
if ((($l13 !== 0))) { goto B294; }
F1716::run(($l3 + 408) & 0xFFFFFFFF);
B294:
$l22 = (namespace\f255(($l3 + 592) & 0xFFFFFFFF, 184, 2681115361));
namespace\__copy($__bloodpdfEngineM, ($l22 + 8) & 0xFFFFFFFF, $l17, 176);
namespace\__fill($__bloodpdfEngineM, $l17, 0, 176);
namespace\__storeI328($l22, 1);
$t53 = namespace\__loadI64($l3 + 600);
$l15 = (\is_int($v64 = $t53 + 1) ? $v64 : namespace\__add64($t53, 1));
namespace\__storeI64($l3 + 600, $l15);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l14 = ($l14 + 184) & 0xFFFFFFFF;
continue 1;
}
B288:
$l5 = (namespace\__loadI64(0 + 1299160));
$l19 = $l5 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l19 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1)))) | ($l5 & -4294967296));
F1712::run($l6, ($l6) ? ((($l13 === 0)) ? $l4 : 0) : $l4, $l13);
namespace\__storeI6432(0 + 1299160, $l5);
$l19 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$t55 = namespace\__loadI32($l3 + 640);
$l14 = ((((((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + $t55) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l6 = ($l3 + 56) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l3 + 608));
$l8 = (namespace\__loadI32($l3 + 592));
$l10 = (namespace\__loadI64($l3 + 648));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B331; }
if (((($l19 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B330; }
namespace\f48(1340557680, 218);
namespace\__trap();
B331:
F1710::run($l8, $l15, $l13);
if ((((namespace\__loadI64($l3 + 656)) === 0))) { goto B25; }
namespace\f85((namespace\__loadI6432U($l3 + 640)));
goto B25;
B330:
$l5 = (namespace\__loadI64($l14));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B347; }
$l17 = ($l5 & 0xFFFFFFFF);
if ((($l13 !== 0))) { goto B353; }
namespace\__store24($l3 + 664, 0, $l15, $l8);
F1707::run(($l3 + 664) & 0xFFFFFFFF, $l15, $l15, 2681115361);
$l13 = (namespace\__loadI64($l3 + 680));
$l15 = (namespace\__loadI64($l3 + 672));
$l8 = (namespace\__loadI32($l3 + 664));
B353:
$l17 = ($l8 + ((($l17 * 184) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l22 = (namespace\__loadI328U($l17));
namespace\__copy($__bloodpdfEngineM, ($l3 + 49) & 0xFFFFFFFF, ($l17 + 1) & 0xFFFFFFFF, 183);
namespace\__storeI328($l17, 0);
if ((($l22 === 0))) { goto B373; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 232) & 0xFFFFFFFF, $l6, 176);
F1709::run($l0, ($l3 + 232) & 0xFFFFFFFF, $l2);
B373:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l14 = ($l14 + 4294967288) & 0xFFFFFFFF;
continue 1;
B347:
break;
}
namespace\f48(1340557680, 230);
namespace\__trap();
B25:
$__bloodpdfEngineG0 = ($l3 + 688) & 0xFFFFFFFF;
}
}
