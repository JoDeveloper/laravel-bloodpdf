<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2398 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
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
$l3 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f65(($l3 + 72) & 0xFFFFFFFF, $l2);
$l4 = (namespace\__loadI64($l3 + 88));
namespace\__storeI64($l3 + 256, $l4);
$l5 = (namespace\__loadI64($l3 + 80));
namespace\__storeI64($l3 + 248, $l5);
namespace\__storeI32($l3 + 244, (namespace\__loadI32($l3 + 76)));
$l6 = (namespace\__loadI32($l3 + 72));
namespace\__storeI32($l3 + 240, $l6);
$l7 = (namespace\__loadI64($l1 + 8));
$l8 = (namespace\__loadI64($l1 + 16));
if ((($l8 < -6917529027641081856))) { goto B41; }
if ((((4096 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B40; }
B41:
if ((($l4 < -6917529027641081856))) { goto B39; }
if (((($l5 ^ \PHP_INT_MIN) < (4097 ^ \PHP_INT_MIN)))) { goto B39; }
B40:
$l9 = 0;
$l1 = 0;
$l2 = 1098293;
if ((($l4 < 1))) { goto B37; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
goto B38;
B39:
$l9 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5;
if ((($l9 !== 0))) { goto B62; }
if ((($l4 < 1))) { goto B66; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
B66:
$l10 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 112, $l10);
namespace\__storeI64($l3 + 104, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 96, (namespace\__loadI64($l1)));
if ((($l10 > 0))) { goto B79; }
if ((($l10 !== -5764607523034234880))) { goto B78; }
B79:
namespace\f115(($l3 + 96) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l3 + 112));
B78:
$l9 = (namespace\__loadI64($l3 + 104));
$l1 = (namespace\__loadI32($l3 + 100));
$l2 = (namespace\__loadI32($l3 + 96));
goto B36;
B62:
if (((((namespace\f325(($l3 + 240) & 0xFFFFFFFF, 1248776)) & 1) === 0))) { goto B97; }
namespace\f65(($l3 + 48) & 0xFFFFFFFF, $l1);
$l11 = (namespace\__loadI64($l3 + 64));
namespace\__storeI64($l3 + 280, $l11);
$l10 = (namespace\__loadI64($l3 + 56));
namespace\__storeI64($l3 + 272, $l10);
namespace\__storeI32($l3 + 268, (namespace\__loadI32($l3 + 52)));
$l2 = (namespace\__loadI32($l3 + 48));
namespace\__storeI32($l3 + 264, $l2);
$l9 = (($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l10;
if ((($l9 === 0))) { goto B117; }
if (((((namespace\f325(($l3 + 264) & 0xFFFFFFFF, 1233376)) & 1) === 0))) { goto B116; }
B117:
if ((($l11 >= 1))) { goto B115; }
goto B114;
B116:
if (((((namespace\f66(($l3 + 264) & 0xFFFFFFFF, 1219288)) & 1) === 0))) { goto B129; }
if (((((namespace\f923(($l3 + 264) & 0xFFFFFFFF, 1245272)) & 1) === 0))) { goto B129; }
if ((($l11 >= 1))) { goto B115; }
goto B114;
B129:
$l12 = (($l11 < -6917529027641081856)) ? (($l3 + 264) & 0xFFFFFFFF) : $l2;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = $l14 & 255;
$l10 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B156; }
$l18 = (namespace\__loadI328U($l2));
if ((($l17 === 0))) { goto B157; }
$l19 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((($l18 !== 92))) { goto B167; }
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 2) ? $v64 : namespace\__add64($l10, 2));
if (((($l19 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { continue 1; }
B167:
break;
}
$l14 = (($l18 === $l17)) ? 0 : $l14;
$l13 = $l19;
continue 1;
B157:
$l10 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((($l18 !== 92))) { goto B182; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B182; }
$l13 = (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2));
$l14 = 0;
continue 1;
B182:
$l14 = $l18;
$l13 = $l10;
$t44 = ($l18 + 4294967262) & 0xFFFFFFFF;
if ($t44 === 0) { continue 1; } elseif ($t44 === 1) { goto B194; } elseif ($t44 === 2) { goto B194; } elseif ($t44 === 3) { goto B194; } elseif ($t44 === 4) { goto B194; } elseif ($t44 === 5) { continue 1; } elseif ($t44 === 6) { goto B197; } elseif ($t44 === 7) { goto B196; } else { goto B195; }
B197:
$l2 = ($l16 + 1) & 0xFFFFFFFF;
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < ($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16)))) { goto B155; }
$l14 = 0;
$l16 = $l2;
$l13 = $l10;
continue 1;
B196:
if (((($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) < namespace\__s32(1)))) { goto B193; }
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
goto B150;
B195:
if ((($l18 === 91))) { goto B151; }
B194:
if ((($l18 !== 93))) { goto B193; }
if (((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) > namespace\__s32(0)))) { goto B154; }
B193:
$l14 = 0;
$l13 = $l10;
if (($l16 | $l15)) { continue 1; }
if ((($l18 > 32))) { goto B226; }
if (((((namespace\__shru64(4294981120, $l18)) & 0xFFFFFFFF)) & 1)) { goto B152; }
B226:
$l2 = ($l18 + 4294967253) & 0xFFFFFFFF;
if ((($l2 > 19))) { goto B153; }
if ((((((1 << ($l2 & 31)) & 0xFFFFFFFF) & 524291) === 0))) { goto B153; }
goto B152;
B156:
if ((($l11 < 1))) { goto B114; }
goto B115;
B155:
namespace\f45(2077090177, 120);
namespace\__trap();
B154:
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
goto B150;
B153:
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l13 = $l10;
if ((($l18 !== 126))) { continue 1; }
B152:
if ((($l11 < 1))) { goto B256; }
namespace\f64(($l3 + 264) & 0xFFFFFFFF);
B256:
if ((($l8 < -6917529027641081856))) { goto B261; }
if ((!((4091 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B261; }
$l9 = 0;
$l1 = 0;
$l2 = 1098293;
if ((($l4 < 1))) { goto B37; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
goto B38;
B261:
namespace\__store24($l3 + 216, 0, 4, 1090749);
namespace\f184($l1, ($l3 + 216) & 0xFFFFFFFF);
namespace\f179(($l3 + 216) & 0xFFFFFFFF, 1090604, 1, 944102967);
namespace\__storeI64($l3 + 136, (namespace\__loadI64($l3 + 232)));
namespace\__storeI64($l3 + 128, (namespace\__loadI64($l3 + 224)));
namespace\__storeI64($l3 + 120, (namespace\__loadI64($l3 + 216)));
goto B113;
B151:
$l2 = ($l15 + 1) & 0xFFFFFFFF;
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < ($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15)))) { goto B288; }
$l14 = 0;
$l15 = $l2;
$l13 = $l10;
continue 1;
B288:
namespace\f45(2077090177, 142);
namespace\__trap();
B150:
$l14 = 0;
$l13 = $l10;
continue 1;
}
B115:
namespace\f64(($l3 + 264) & 0xFFFFFFFF);
B114:
namespace\__storeI64($l3 + 120, (namespace\__loadI64($l1)));
namespace\__storeI64($l3 + 128, (namespace\__loadI64($l1 + 8)));
$l10 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 136, $l10);
if ((($l10 > 0))) { goto B314; }
if ((($l10 !== -5764607523034234880))) { goto B113; }
B314:
namespace\f115(($l3 + 120) & 0xFFFFFFFF);
B113:
namespace\__storeI64($l3 + 208, (namespace\__loadI64($l3 + 136)));
namespace\__storeI64($l3 + 200, (namespace\__loadI64($l3 + 128)));
namespace\__storeI64($l3 + 192, (namespace\__loadI64($l3 + 120)));
$l19 = 0;
namespace\__storeI64($l3 + 168, 0);
namespace\__storeI64($l3 + 176, 0);
namespace\__storeI64($l3 + 184, 0);
$l2 = (int)(($l4 < -6917529027641081856));
$l9 = ($l2) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$l16 = ($l2) ? (($l3 + 240) & 0xFFFFFFFF) : $l6;
$l15 = ($l16 + 1) & 0xFFFFFFFF;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l19 & 0xFFFFFFFF);
$l2 = ($l16 + $l18) & 0xFFFFFFFF;
$l18 = ($l15 + $l18) & 0xFFFFFFFF;
$l14 = $l12 & 255;
$l10 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B359; }
$l17 = (namespace\__loadI328U($l2));
if (($l14)) { goto B358; }
$t76 = ($l17 + 4294967262) & 0xFFFFFFFF;
if ($t76 === 0) { goto B353; } elseif ($t76 === 1) { goto B354; } elseif ($t76 === 2) { goto B354; } elseif ($t76 === 3) { goto B354; } elseif ($t76 === 4) { goto B351; } elseif ($t76 === 5) { goto B353; } else { goto B355; }
B359:
if ((((namespace\__loadI64($l3 + 208)) < 1))) { goto B369; }
namespace\f64(($l3 + 192) & 0xFFFFFFFF);
B369:
if (((($l20 & 1) === 0))) { goto B350; }
if ((($l4 < 1))) { goto B377; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
B377:
$l18 = (namespace\__loadI32($l3 + 168));
$l10 = (namespace\__loadI64($l3 + 176));
F706::run($l3, (($l10 === 0)) ? 1299584 : $l18, $l10);
$l10 = (namespace\__loadI64($l3 + 16));
$l9 = (namespace\__loadI64($l3 + 8));
$l1 = (namespace\__loadI32($l3 + 4));
$l2 = (namespace\__loadI32($l3));
if ((((namespace\__loadI64($l3 + 184)) === 0))) { goto B36; }
namespace\f80($l18);
goto B36;
B358:
if ((($l17 === 92))) { goto B401; }
$l5 = (namespace\__loadI64($l3 + 176));
goto B347;
B401:
$l5 = (namespace\__loadI64($l3 + 176));
if ((namespace\__ltu64(((\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1))), $l9))) { goto B410; }
$l17 = 92;
goto B347;
B410:
if (((($l5 ^ \PHP_INT_MIN) < (4095 ^ \PHP_INT_MIN)))) { goto B416; }
if ((((namespace\__loadI64($l3 + 184)) === 0))) { goto B419; }
namespace\f80((namespace\__loadI6432U($l3 + 168)));
B419:
if ((((namespace\__loadI64($l3 + 208)) < 1))) { goto B426; }
namespace\f64(($l3 + 192) & 0xFFFFFFFF);
B426:
$l9 = 0;
$l1 = 0;
$l2 = 1098293;
if ((($l4 < 1))) { goto B37; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
goto B38;
B416:
namespace\f95(($l3 + 168) & 0xFFFFFFFF, 92);
$t100 = namespace\__loadI328U($l18);
namespace\f95(($l3 + 168) & 0xFFFFFFFF, $t100);
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$l18 = ($l18 + 2) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 2) ? $v64 : namespace\__add64($l10, 2));
continue 1;
}
B355:
if ((($l17 === 92))) { goto B352; }
B354:
$l10 = (namespace\__loadI64($l3 + 176));
goto B348;
B353:
if (((((namespace\__loadI64($l3 + 176)) ^ \PHP_INT_MIN) < (4096 ^ \PHP_INT_MIN)))) { goto B456; }
if ((((namespace\__loadI64($l3 + 184)) === 0))) { goto B460; }
namespace\f80((namespace\__loadI6432U($l3 + 168)));
B460:
if ((((namespace\__loadI64($l3 + 208)) < 1))) { goto B467; }
namespace\f64(($l3 + 192) & 0xFFFFFFFF);
B467:
$l9 = 0;
$l1 = 0;
$l2 = 1098293;
if ((($l4 < 1))) { goto B37; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
goto B38;
B456:
namespace\f95(($l3 + 168) & 0xFFFFFFFF, $l17);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l12 = $l17;
continue 1;
B352:
$l17 = 92;
$l10 = (namespace\__loadI64($l3 + 176));
$l5 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B348; }
if (((($l10 ^ \PHP_INT_MIN) < (4095 ^ \PHP_INT_MIN)))) { goto B492; }
if ((((namespace\__loadI64($l3 + 184)) === 0))) { goto B495; }
namespace\f80((namespace\__loadI6432U($l3 + 168)));
B495:
if ((((namespace\__loadI64($l3 + 208)) < 1))) { goto B502; }
namespace\f64(($l3 + 192) & 0xFFFFFFFF);
B502:
$l9 = 0;
$l1 = 0;
$l2 = 1098293;
if ((($l4 < 1))) { goto B37; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
goto B38;
B492:
namespace\f95(($l3 + 168) & 0xFFFFFFFF, 92);
$t120 = namespace\__loadI328U((($l16 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
namespace\f95(($l3 + 168) & 0xFFFFFFFF, $t120);
$l19 = (\is_int($v64 = $l19 + 2) ? $v64 : namespace\__add64($l19, 2));
continue 2;
B351:
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B522; }
$l2 = (namespace\__loadI328S((($l16 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l18 = (F1840::run($l2));
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B530; }
if ((($l2 === 45))) { goto B530; }
if (($l18 & 1)) { goto B530; }
if ((($l2 !== 95))) { goto B522; }
B530:
if ((((namespace\__loadI64($l3 + 184)) === 0))) { goto B540; }
namespace\f80((namespace\__loadI6432U($l3 + 168)));
B540:
if ((((namespace\__loadI64($l3 + 208)) < 1))) { goto B547; }
namespace\f64(($l3 + 192) & 0xFFFFFFFF);
B547:
$l9 = 0;
$l1 = 0;
$l2 = 1098293;
if ((($l4 < 1))) { goto B37; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
goto B38;
B522:
$l5 = (namespace\__loadI64($l3 + 176));
$l10 = (namespace\__loadI64($l3 + 208));
$t136 = namespace\__loadI64($l3 + 200);
$l2 = (int)(($l10 < -6917529027641081856));
$l13 = ($l2) ? (((($l10 >> 56) & 255)) & 31) : $t136;
$l11 = (\is_int($v64 = $l5 + $l13) ? $v64 : namespace\__add64($l5, $l13));
if (((($l11 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B349; }
if (((($l11 ^ \PHP_INT_MIN) < (4097 ^ \PHP_INT_MIN)))) { goto B571; }
if ((((namespace\__loadI64($l3 + 184)) === 0))) { goto B574; }
namespace\f80((namespace\__loadI6432U($l3 + 168)));
$l10 = (namespace\__loadI64($l3 + 208));
B574:
if ((($l10 < 1))) { goto B583; }
namespace\f64(($l3 + 192) & 0xFFFFFFFF);
B583:
$l9 = 0;
$l1 = 0;
$l2 = 1098293;
if ((($l4 < 1))) { goto B37; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
goto B38;
B571:
$t145 = namespace\__loadI32($l3 + 192);
namespace\f94(($l3 + 168) & 0xFFFFFFFF, ($l2) ? (($l3 + 192) & 0xFFFFFFFF) : $t145, $l13);
$l20 = 1;
continue 2;
B350:
if ((((namespace\__loadI64($l3 + 184)) === 0))) { goto B97; }
namespace\f80((namespace\__loadI6432U($l3 + 168)));
goto B97;
B349:
namespace\f45(472051483, 260);
namespace\__trap();
B348:
if ((!((4095 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B611; }
if ((((namespace\__loadI64($l3 + 184)) === 0))) { goto B614; }
namespace\f80((namespace\__loadI6432U($l3 + 168)));
B614:
if ((((namespace\__loadI64($l3 + 208)) < 1))) { goto B621; }
namespace\f64(($l3 + 192) & 0xFFFFFFFF);
B621:
$l9 = 0;
$l1 = 0;
$l2 = 1098293;
if ((($l4 < 1))) { goto B37; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
goto B38;
B611:
namespace\f95(($l3 + 168) & 0xFFFFFFFF, $l17);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
continue 2;
B347:
if (((($l5 ^ \PHP_INT_MIN) < (4096 ^ \PHP_INT_MIN)))) { goto B639; }
if ((((namespace\__loadI64($l3 + 184)) === 0))) { goto B642; }
namespace\f80((namespace\__loadI6432U($l3 + 168)));
B642:
if ((((namespace\__loadI64($l3 + 208)) < 1))) { goto B649; }
namespace\f64(($l3 + 192) & 0xFFFFFFFF);
B649:
$l9 = 0;
$l1 = 0;
$l2 = 1098293;
if ((($l4 < 1))) { goto B37; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
goto B38;
B639:
namespace\f95(($l3 + 168) & 0xFFFFFFFF, $l17);
$l12 = (($l17 === $l14)) ? 0 : $l12;
$l19 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
break;
}
B97:
$l2 = (int)(($l8 < -6917529027641081856));
$l10 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $l7;
if ((namespace\__ltu64((namespace\__add64(((\is_int($v64 = $l10 + $l9) ? $v64 : namespace\__add64($l10, $l9))), 1)), 4097))) { goto B671; }
$l9 = 0;
$l1 = 0;
$l2 = 1098293;
if ((($l4 < 1))) { goto B37; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
goto B38;
B671:
namespace\__zero24($l3 + 144);
$t165 = namespace\__loadI32($l1);
namespace\f94(($l3 + 144) & 0xFFFFFFFF, ($l2) ? $l1 : $t165, $l10);
namespace\f95(($l3 + 144) & 0xFFFFFFFF, 32);
namespace\f94(($l3 + 144) & 0xFFFFFFFF, (($l4 < -6917529027641081856)) ? (($l3 + 240) & 0xFFFFFFFF) : $l6, $l9);
if ((($l4 < 1))) { goto B691; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
B691:
$l18 = (namespace\__loadI32($l3 + 144));
$l10 = (namespace\__loadI64($l3 + 152));
F706::run(($l3 + 24) & 0xFFFFFFFF, (($l10 === 0)) ? 1299584 : $l18, $l10);
$l10 = (namespace\__loadI64($l3 + 40));
$l9 = (namespace\__loadI64($l3 + 32));
$l1 = (namespace\__loadI32($l3 + 28));
$l2 = (namespace\__loadI32($l3 + 24));
if ((((namespace\__loadI64($l3 + 160)) === 0))) { goto B36; }
namespace\f80($l18);
goto B36;
B38:
$l9 = 0;
B37:
$l10 = 0;
B36:
namespace\__storeI32($l0, $l2);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l9);
namespace\__storeI64($l0 + 16, $l10);
$__bloodpdfEngineG0 = ($l3 + 288) & 0xFFFFFFFF;
}
}
