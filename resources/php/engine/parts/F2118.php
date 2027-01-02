<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2118 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l11 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
if ((($l9 > 3))) { goto B28; }
$t1 = namespace\__loadI3216U($l0 + 772);
if (((($l1 & 65535) >= $t1))) { goto B28; }
$l12 = (namespace\__loadI3216U($l0 + 770));
if ((($l12 > 1))) { goto B28; }
$l13 = $l1 & 65535;
$l14 = (namespace\__loadI6432U($l0 + 716));
if ((namespace\__ltu64($l14, (((\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2))) << ((($l12) ? 2 : 1) & 63))))) { goto B28; }
$t7 = namespace\__loadI6432U($l0 + 712);
$t8 = namespace\__loadI64($l0 + 48);
$t9 = (\is_int($v64 = $t7 + $l14) ? $v64 : namespace\__add64($t7, $l14));
$l14 = $t8;
if (((($l14 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN)))) { goto B28; }
$l12 = (namespace\__loadI32($l0 + 724));
$l15 = (namespace\__loadI32($l0 + 720));
if ((namespace\__ltu64($l14, ((\is_int($v64 = $l12 + $l15) ? $v64 : namespace\__add64($l12, $l15)))))) { goto B28; }
$l16 = (namespace\__loadI32($l0 + 40));
$l1 = 1;
$l17 = (F718::run($l0, $l13));
$l18 = (F718::run($l0, (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1))));
if ((($l17 === $l18))) { goto B27; }
if ((($l18 > $l12))) { goto B28; }
$l14 = $l17;
$l13 = $l18;
if ((namespace\__ltu64($l13, ((\is_int($v64 = $l14 + 10) ? $v64 : namespace\__add64($l14, 10)))))) { goto B28; }
$l12 = ((($l16 + $l15) & 0xFFFFFFFF) + $l17) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 - $l14) ? $v64 : namespace\__sub64($l13, $l14));
$l15 = (F719::run($l12, $l13, 0));
if (((($l15 & 65535) === 0))) { goto B27; }
if (((namespace\__s32((namespace\__s16_32($l15 & 65535))) > namespace\__s32(4294967295)))) { goto B78; }
$l17 = ($l9 + 1) & 0xFFFFFFFF;
$l14 = 10;
$l15 = 32;
$l9 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l9 & 1) === 0))) { goto B76; }
if ((($l15 === 0))) { goto B76; }
$l19 = (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4));
if (((($l19 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B77; }
$l9 = 1;
if (((($l13 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B76; }
$l1 = (namespace\f720($l12, $l13, $l14));
$l18 = (namespace\f720($l12, $l13, (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2))));
if (((($l1 & 2) === 0))) { goto B76; }
if (((($l1 & 1) === 0))) { goto B104; }
$l20 = (\is_int($v64 = $l14 + 8) ? $v64 : namespace\__add64($l14, 8));
if (((($l13 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B76; }
$t32 = F719::run($l12, $l13, $l19);
$l21 = (float)namespace\__s32((namespace\__s16_32($t32 & 65535)));
$t33 = F719::run($l12, $l13, (\is_int($v64 = $l14 + 6) ? $v64 : namespace\__add64($l14, 6)));
$l22 = (float)namespace\__s32((namespace\__s16_32($t33 & 65535)));
goto B103;
B104:
$l20 = (\is_int($v64 = $l14 + 6) ? $v64 : namespace\__add64($l14, 6));
if (((($l13 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B76; }
$l16 = (namespace\__loadI328S((($l12 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l23 = $l16 & 255;
$l21 = (float)namespace\__s32((((($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) < namespace\__s32(0))) ? ($l23 | 4294967040) : $l23));
$l16 = (namespace\__loadI328S((((($l12 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 5) & 0xFFFFFFFF)));
$l23 = $l16 & 255;
$l22 = (float)namespace\__s32((((($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) < namespace\__s32(0))) ? ($l23 | 4294967040) : $l23));
B103:
if (((($l1 & 8) === 0))) { goto B129; }
$l14 = (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2));
if (((($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B76; }
$l24 = 0.0;
$l25 = 0.0;
$t39 = F719::run($l12, $l13, $l20);
$l26 = ((float)namespace\__s32((namespace\__s16_32($t39 & 65535)))) * (6.103515625E-5);
$l27 = $l26;
goto B128;
B129:
if (((($l1 & 64) === 0))) { goto B142; }
$l14 = (\is_int($v64 = $l20 + 4) ? $v64 : namespace\__add64($l20, 4));
if (((($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B76; }
$t42 = F719::run($l12, $l13, $l20);
$l27 = ((float)namespace\__s32((namespace\__s16_32($t42 & 65535)))) * (6.103515625E-5);
$t43 = F719::run($l12, $l13, (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2)));
$l26 = ((float)namespace\__s32((namespace\__s16_32($t43 & 65535)))) * (6.103515625E-5);
$l24 = 0.0;
$l25 = 0.0;
goto B128;
B142:
if (($l1 & 128)) { goto B156; }
$l24 = 0.0;
$l26 = 1.0;
$l25 = 0.0;
$l27 = 1.0;
$l14 = $l20;
goto B128;
B156:
$l14 = (\is_int($v64 = $l20 + 8) ? $v64 : namespace\__add64($l20, 8));
if (((($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B76; }
$t46 = F719::run($l12, $l13, $l20);
$l27 = ((float)namespace\__s32((namespace\__s16_32($t46 & 65535)))) * (6.103515625E-5);
$t47 = F719::run($l12, $l13, (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2)));
$l24 = ((float)namespace\__s32((namespace\__s16_32($t47 & 65535)))) * (6.103515625E-5);
$t48 = F719::run($l12, $l13, (\is_int($v64 = $l20 + 4) ? $v64 : namespace\__add64($l20, 4)));
$l25 = ((float)namespace\__s32((namespace\__s16_32($t48 & 65535)))) * (6.103515625E-5);
$t49 = F719::run($l12, $l13, (\is_int($v64 = $l20 + 6) ? $v64 : namespace\__add64($l20, 6)));
$l26 = ((float)namespace\__s32((namespace\__s16_32($t49 & 65535)))) * (6.103515625E-5);
B128:
$l9 = 1;
if (((((F2118::run($l0, $l18, $l2 + ($l4 * (($l6 * $l22) + ($l5 * $l21))), $l3 - ($l4 * (($l8 * $l22) + ($l7 * $l21))), $l4, ($l6 * $l24) + ($l5 * $l27), ($l6 * $l26) + ($l5 * $l25), ($l8 * $l24) + ($l7 * $l27), ($l8 * $l26) + ($l7 * $l25), $l17, $l10)) & 1) === 0))) { goto B76; }
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l1 & 32) >> (5 & 31);
continue 1;
}
B78:
if (((($l15 & 65535) > 8192))) { goto B28; }
$l28 = $l15 & 65535;
$l29 = $l28 << (1 & 63);
$l30 = (\is_int($v64 = $l29 + 12) ? $v64 : namespace\__add64($l29, 12));
if (((($l13 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B28; }
$l31 = (\is_int($v64 = $l29 + 10) ? $v64 : namespace\__add64($l29, 10));
$l20 = 0;
$l14 = -2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l19 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
if ((($l29 === $l19))) { goto B197; }
$l0 = (namespace\f720($l12, $l13, (\is_int($v64 = $l14 + 12) ? $v64 : namespace\__add64($l14, 12))));
if (((($l0 & 65535) > 8191))) { goto B28; }
$l32 = $l0 & 65535;
$l0 = (int)((($l32 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)));
$l14 = $l19;
$l20 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
if (($l0)) { goto B28; }
continue 1;
}
B197:
$l1 = 0;
$t58 = namespace\f720($l12, $l13, $l31);
$l19 = namespace\__add64($l30, ($t58 & 65535));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B27; }
$l0 = 0;
$l14 = 0;
if ((($l20 === 0))) { goto B223; }
namespace\f73($l11, 0, 0, 0, 24, $l20, 0, 1661531695);
$l0 = (namespace\__loadI32($l11));
$l14 = (namespace\__loadI64($l11 + 16));
B223:
namespace\__store24($l11 + 24, $l14, 0, $l0);
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l32 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B239; }
$l16 = (namespace\__loadI32($l11 + 24));
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 !== 2))) { goto B248; }
$l0 = $l16;
goto B245;
B248:
$l0 = (int)(($l29 === 0));
$l17 = ($l0) ? 16 : 32;
$l18 = ($l0) ? 2 : 4;
$l31 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l1 = 0;
$l14 = $l20;
$l0 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l14 === 0))) === 0))) { goto B263; }
$l29 = $l31;
continue 2;
B263:
$l9 = (namespace\__loadI328U((($l0 + 16) & 0xFFFFFFFF)));
if (((($l9 & $l18) === 0))) { goto B272; }
if (((($l19 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B271; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B27; }
namespace\f80($l16);
goto B27;
B272:
if (($l9 & $l17)) { goto B269; }
$l30 = (\is_int($v64 = $l19 + 2) ? $v64 : namespace\__add64($l19, 2));
if (((($l30 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B270; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B291; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B27; }
namespace\f80($l16);
goto B27;
B291:
$t77 = F719::run($l12, $l13, $l19);
$l1 = ($l1 + (namespace\__s16_32($t77 & 65535))) & 0xFFFFFFFF;
$l19 = $l30;
goto B269;
B271:
$l15 = (namespace\__loadI328U((($l12 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l1 = ((($l9 & $l17) ? $l15 : ((0 - $l15) & 0xFFFFFFFF)) + $l1) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
goto B269;
B270:
namespace\f45(830765847, 763);
namespace\__trap();
B269:
if ((((($l1 + 4294934528) & 0xFFFFFFFF) > 4294901759))) { goto B315; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B27; }
namespace\f80($l16);
goto B27;
B315:
$l21 = (float)($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1);
if ((($l29 !== 0))) { goto B327; }
namespace\__storeF64($l0, $l21);
goto B326;
B327:
namespace\__storeF64((($l0 + 8) & 0xFFFFFFFF), $l21);
B326:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
B245:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B342; }
$l1 = ($l0 + 8) & 0xFFFFFFFF;
$l21 = (namespace\__loadF64($l0));
$l22 = (namespace\__loadF64($l1));
namespace\__storeF64($l1, $l3 - ($l4 * (($l7 * $l21) + ($l8 * $l22))));
namespace\__storeF64($l0, $l2 + ($l4 * (($l5 * $l21) + ($l6 * $l22))));
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
B342:
$l14 = 0;
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l31 === $l28))) { goto B364; }
$l20 = (namespace\f720($l12, $l13, namespace\__add64(($l31 << (1 & 63)), 10))) & 65535;
if ((!(($l20 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B367; }
$l33 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if ((!(($l33 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B363; }
B367:
namespace\f48(830765847, 885);
namespace\__trap();
B364:
$l1 = 1;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B27; }
namespace\f80($l16);
goto B27;
B363:
$l30 = (\is_int($v64 = $l33 - $l14) ? $v64 : namespace\__sub64($l33, $l14));
if ((($l30 === 0))) { goto B386; }
$l1 = ($l16 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l1 + 8));
$l8 = (namespace\__loadF64($l1));
$l14 = 1;
if (((((namespace\__loadI328U($l1 + 16)) & 1) === 0))) { goto B397; }
$l19 = $l30;
$l2 = $l8;
$l21 = $l4;
goto B396;
B397:
$l19 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l0 = ($l1 + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l21 = (namespace\__loadF64($l0 + 8));
$l2 = (namespace\__loadF64($l0));
$l14 = 0;
if (((namespace\__loadI328U($l0 + 16)) & 1)) { goto B396; }
$l2 = ($l8 + $l2) * (0.5);
$l21 = ($l4 + $l21) * (0.5);
$l19 = $l30;
B396:
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
$l0 = (namespace\f69($l10, 56, 3057805571));
namespace\__storeF64($l0 + 16, $l21);
namespace\__storeF64($l0 + 8, $l2);
namespace\__storeI328($l0, 0);
$l5 = $l2;
$l3 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B432; }
$l20 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l0 = ($l1 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l0 + 8));
$l8 = (namespace\__loadF64($l0));
if (((((namespace\__loadI328U($l0 + 16)) & 1) === 0))) { goto B441; }
$l0 = (namespace\f69($l10, 56, 3057805571));
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeF64($l0 + 8, $l8);
namespace\__storeI328($l0, 1);
$l14 = $l20;
$l5 = $l8;
$l3 = $l4;
continue 1;
B441:
$l29 = $l19;
$l7 = $l2;
$l6 = $l21;
if ((($l20 === $l19))) { goto B430; }
if (((($l20 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B460; }
namespace\f48(1528902785, 110);
namespace\__trap();
B460:
$l0 = ($l1 + (namespace\__mul32((($l20 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l0 + 16)) & 1) === 0))) { goto B431; }
$l29 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
$l6 = (namespace\__loadF64($l0 + 8));
$l7 = (namespace\__loadF64($l0));
goto B430;
B432:
namespace\__storeI328((namespace\f69($l10, 56, 3057805571)), 3);
$l14 = $l33;
continue 2;
B431:
$t115 = namespace\__loadF64($l0 + 8);
$l6 = ($l4 + $t115) * (0.5);
$t116 = namespace\__loadF64($l0);
$l7 = ($l8 + $t116) * (0.5);
$l29 = $l20;
B430:
$l0 = (namespace\f69($l10, 56, 3057805571));
namespace\__storeF64($l0 + 48, $l6);
namespace\__storeF64($l0 + 40, $l7);
namespace\__storeI328($l0, 2);
namespace\__storeF64($l0 + 24, $l7 + (($l8 - $l7) * (0.6666666666666666)));
namespace\__storeF64($l0 + 8, $l5 + (($l8 - $l5) * (0.6666666666666666)));
namespace\__storeF64($l0 + 32, $l6 + (($l4 - $l6) * (0.6666666666666666)));
namespace\__storeF64($l0 + 16, $l3 + (($l4 - $l3) * (0.6666666666666666)));
$l14 = $l29;
$l5 = $l7;
$l3 = $l6;
continue 1;
}
B386:
break;
}
namespace\f48(1528902785, 6);
namespace\__trap();
B239:
if (((($l19 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B508; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B27; }
namespace\f80((namespace\__loadI6432U($l11 + 24)));
goto B27;
B508:
$l1 = (namespace\__loadI328S((($l12 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > namespace\__s32(4294967295)))) { goto B519; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B27; }
namespace\f80((namespace\__loadI6432U($l11 + 24)));
goto B27;
B519:
$l14 = 1;
$l29 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
if (($l1 & 8)) { goto B535; }
$l19 = $l29;
goto B534;
B535:
if (((($l29 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B541; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B27; }
namespace\f80((namespace\__loadI6432U($l11 + 24)));
goto B27;
B541:
$l19 = (\is_int($v64 = $l19 + 2) ? $v64 : namespace\__add64($l19, 2));
$t132 = namespace\__loadI648U((($l12 + (($l29 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = (\is_int($v64 = $t132 + 1) ? $v64 : namespace\__add64($t132, 1));
B534:
if ((!namespace\__ltu64(((\is_int($v64 = $l20 - $l32) ? $v64 : namespace\__sub64($l20, $l32))), $l14))) { goto B556; }
$l1 = 0;
if ((((namespace\__loadI64($l11 + 40)) === 0))) { goto B27; }
namespace\f80((namespace\__loadI6432U($l11 + 24)));
goto B27;
B556:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B567; }
$l0 = (namespace\f69(($l11 + 24) & 0xFFFFFFFF, 24, 1661531695));
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI328($l0 + 16, $l1);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
continue 1;
}
B567:
$l32 = (namespace\__loadI64($l11 + 32));
continue 1;
}
B77:
namespace\f45(830765847, 155);
namespace\__trap();
B76:
$l1 = $l9 ^ 1;
goto B27;
B28:
$l1 = 0;
B27:
$__bloodpdfEngineG0 = ($l11 + 48) & 0xFFFFFFFF;
return $l1;
}
}
