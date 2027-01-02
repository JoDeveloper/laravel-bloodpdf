<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2161 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0.0;
$l39 = 0;
$l40 = 0.0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 1776) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = (namespace\__loadF64($l2 + 632));
$l11 = (int)(($l7 > ($l10 + (0.0001))));
if ((($l11 === 0))) { goto B47; }
namespace\__storeF64($l2 + 632, $l7);
B47:
$l12 = (namespace\__loadI64($l2 + 328));
if ((($l12 === 0))) { goto B56; }
$l13 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
if ((((namespace\__loadI328U($l0 + 5000)) !== 1))) { goto B88; }
$l14 = ($l13 & 0xFFFFFFFF);
$l15 = (namespace\__loadI32($l2 + 320));
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B95; }
namespace\__store24($l9 + 800, 0, $l12, $l15);
namespace\f528(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 320, (namespace\__loadI64($l9 + 816)), $l12, $l15);
B95:
$l12 = (F143::run(($l15 + ((($l14 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l0 + 4352) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l0 + 4360));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B84; }
$l15 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B122; }
namespace\__store24($l9 + 800, 0, $l16, $l15);
namespace\f144(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l16 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l9 + 816)), $l16, $l15);
B122:
$l14 = ($l12 & 0xFFFFFFFF);
$l15 = ($l15 + ((($l14 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI3216($l15 + 641, 0);
namespace\__storeI32($l15 + 644, $l3);
namespace\__storeI328($l15 + 640, 1);
namespace\__storeI328((($l15 + 643) & 0xFFFFFFFF), 0);
F1234::run(($l9 + 632) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI328U($l9 + 632)) !== 1))) { goto B85; }
$l16 = (namespace\__loadI64($l0 + 4360));
if (((($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B87; }
namespace\f48(1976400506, 56);
namespace\__trap();
B88:
if ((((namespace\__loadI328U($l0 + 5003)) !== 1))) { goto B158; }
if (((((namespace\__loadI328U($l0 + 5004)) & 1) === 0))) { goto B158; }
$l14 = ($l13 & 0xFFFFFFFF);
$l15 = (namespace\__loadI32($l2 + 320));
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B168; }
namespace\__store24($l9 + 800, 0, $l12, $l15);
namespace\f528(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 320, (namespace\__loadI64($l9 + 816)), $l12, $l15);
B168:
$l12 = (F143::run(($l15 + ((($l14 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l0 + 4352) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l0 + 4360));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B83; }
$l15 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B195; }
namespace\__store24($l9 + 800, 0, $l16, $l15);
namespace\f144(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l16 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l9 + 816)), $l16, $l15);
B195:
$l15 = ($l15 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
namespace\__storeI3216($l15 + 641, 0);
namespace\__storeI32($l15 + 644, $l3);
namespace\__storeI328($l15 + 640, 1);
namespace\__storeI328((($l15 + 643) & 0xFFFFFFFF), 0);
B158:
F1234::run(($l9 + 608) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI328U($l9 + 608)) !== 1))) { goto B85; }
$l12 = (namespace\__loadI64($l2 + 328));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B81; }
$l7 = (namespace\__loadF64($l9 + 616));
$l15 = (namespace\__loadI32($l2 + 320));
$l14 = ($l13 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B233; }
namespace\__store24($l9 + 800, 0, $l12, $l15);
namespace\f528(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 320, (namespace\__loadI64($l9 + 816)), $l12, $l15);
B233:
$l12 = (F143::run(($l15 + ((($l14 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l0 + 4352) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l0 + 4360));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B82; }
$l15 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B260; }
namespace\__store24($l9 + 800, 0, $l16, $l15);
namespace\f144(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l16 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l9 + 816)), $l16, $l15);
B260:
$l15 = ($l15 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
goto B86;
B87:
$l7 = (namespace\__loadF64($l9 + 640));
$l15 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B286; }
namespace\__store24($l9 + 800, 0, $l16, $l15);
namespace\f144(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l9 + 816)), $l12, $l15);
B286:
$l15 = ($l15 + ((($l14 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
B86:
namespace\__storeF64($l15 + 632, $l7);
B85:
$t71 = namespace\__loadI328U($l2 + 752);
$t72 = namespace\__loadI328U($l0 + 5004);
namespace\__storeI328($l0 + 5004, ($t71 | $t72) & 1);
if (((($l4 & 255) === 18))) { goto B312; }
$l17 = $l3;
goto B62;
B312:
$l12 = (namespace\__loadI64($l2 + 328));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B80; }
$l18 = (namespace\__loadI32($l2 + 320));
$l15 = (namespace\__loadI32($l2 + 704));
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B326; }
namespace\__store24($l9 + 800, 0, $l12, $l18);
namespace\f528(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l18 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 320, (namespace\__loadI64($l9 + 816)), $l12, $l18);
B326:
$l19 = (namespace\__loadI328U($l2 + 743));
namespace\__storeI64($l9 + 728, 0);
namespace\__storeI64($l9 + 736, 0);
namespace\__storeI64($l9 + 744, 0);
namespace\__storeI64($l9 + 751, 0);
$l14 = 0;
$t84 = namespace\__loadI64($l0 + 2432);
$l17 = $l3;
if ((!(($l17 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN)))) { goto B352; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B352:
$t88 = namespace\__loadI64($l0 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t88 ^ \PHP_INT_MIN)))) { goto B79; }
$l20 = (namespace\__loadI32($l0 + 728));
$l12 = (F2057::run(($l0 + 2496) & 0xFFFFFFFF, $l3, 1239848));
if (((($l12 & 255) !== 1))) { goto B366; }
namespace\__storeI6432($l2 + 708, (($l12 >> 32) & 4294967295));
B366:
$l21 = (namespace\__loadI32($l2 + 708));
$l22 = ($l21 + $l15) & 0xFFFFFFFF;
if (((((int)((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < namespace\__s32(0)))) !== ((int)((($l22 >= 0x80000000 ? $l22 - 0x100000000 : $l22) < ($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21))))))) { goto B78; }
$l15 = ($l20 + ((($l14 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = (namespace\__loadI328U($l15 + 3092));
namespace\__storeI32($l2 + 708, $l22);
if (((namespace\__loadI328U($l15 + 3093)))) { goto B62; }
F597::run(($l9 + 480) & 0xFFFFFFFF, ($l0 + 1752) & 0xFFFFFFFF, $l3);
$t98 = namespace\__loadI64($l0 + 736);
$l12 = (namespace\__loadI64($l9 + 480));
$l14 = ((($l12 & 255) === 0)) ? $l14 : ((((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF));
if ((!(($l14 ^ \PHP_INT_MIN) < ($t98 ^ \PHP_INT_MIN)))) { goto B77; }
$l23 = (($l20 === 4)) ? $l19 : $l20;
$l24 = (int)((($l19 & 255) === 21));
$l25 = ((namespace\__loadI32($l0 + 728)) + ((($l14 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l26 = (namespace\__loadI328U($l25 + 3110));
$t103 = namespace\__loadI32($l25 + 1976);
$t104 = namespace\__loadI64((($l25 + 1984) & 0xFFFFFFFF));
$t105 = namespace\__loadI3216U($l25 + 3036);
$t106 = namespace\__loadI328U($l25 + 3073);
$l27 = (F1239::run($l1, $t103, $t104, $t105, $t106, 100.0));
$l28 = (namespace\__loadI32($l25 + 3052));
namespace\__storeI32($l9 + 1532, $l28);
$l22 = (namespace\__loadI328U($l25 + 3127));
$l29 = (namespace\__loadI328U($l25 + 3126));
$l7 = (namespace\__loadF64($l25 + 2832));
$l30 = (namespace\__loadI328U($l15 + 3128));
$l31 = ($l18 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t113 = namespace\__loadI32($l0 + 4352);
$l12 = (namespace\__loadI64($l0 + 4360));
F446::run(($l9 + 1496) & 0xFFFFFFFF, $l31, ($l0 + 3024) & 0xFFFFFFFF, (($l12 === 0)) ? 1299584 : $t113, $l12);
$l32 = (F110::run($l1, $l27, $l7));
$l33 = (F111::run($l1, $l27, $l7));
$l34 = (F1240::run($l1, $l27, $l25));
$t118 = namespace\__loadI64($l1 + 32);
F135::run(($l9 + 464) & 0xFFFFFFFF, ((int)(($l27 > 13))) & ((int)(namespace\__ltu64(((($l27 + 4294967282) & 0xFFFFFFFF)), $t118))), $l34, $l32, -$l33);
$l33 = (namespace\__loadF64($l9 + 464));
$l19 = ($l0 + 2776) & 0xFFFFFFFF;
$t120 = namespace\__loadI64($l0 + 4360);
$t121 = namespace\__loadI32($l0 + 728);
$l12 = (namespace\__loadI64($l0 + 736));
F1364::run(($l9 + 448) & 0xFFFFFFFF, $l31, $l19, $t120, (($l12 === 0)) ? 1299584 : $t121, $l12, 0);
$l12 = (namespace\__loadI64($l15 + 2040));
namespace\__storeI64($l9 + 1488, $l12);
namespace\__storeI64($l9 + 1472, (namespace\__loadI64($l15 + 2024)));
namespace\__storeI64($l9 + 1480, (namespace\__loadI64($l15 + 2032)));
$l35 = (namespace\__loadF64($l9 + 1504));
$l33 = $l32 + ($l33 + $l35);
$l16 = (namespace\__loadI64($l9 + 448));
$l18 = (int)(($l16 === 0));
$l34 = (namespace\__loadF64($l9 + 456));
if ((($l12 > 0))) { goto B452; }
if ((($l12 !== -5764607523034234880))) { goto B451; }
B452:
namespace\f115(($l9 + 1472) & 0xFFFFFFFF);
B451:
$l14 = ($l24) ? $l20 : $l23;
$l34 = ($l18) ? $l33 : $l34;
if (($l26 & 1)) { goto B466; }
$l12 = (namespace\__loadI64($l9 + 1488));
$l36 = ((($l12 >> 56) & 255)) & 31;
$l37 = (namespace\__loadI64($l9 + 1480));
if (((((($l12 < -6917529027641081856)) ? $l36 : $l37) !== 0))) { goto B466; }
if (((($l14 & 255) === 0))) { goto B465; }
B466:
if ((($l16 !== 0))) { goto B479; }
if (((namespace\__loadI328U((($l15 + 1512) & 0xFFFFFFFF))))) { goto B479; }
$t139 = namespace\__loadI32($l15 + 1976);
$t140 = namespace\__loadI64((($l15 + 1984) & 0xFFFFFFFF));
$t141 = namespace\__loadI3216U($l15 + 3036);
$t142 = namespace\__loadI328U($l15 + 3073);
$t143 = F1239::run($l1, $t139, $t140, $t141, $t142, 100.0);
$l33 = (F1240::run($l1, $t143, $l15));
$l38 = (namespace\__loadF64($l9 + 1520));
if (((((int)(($l38 < $l33))) === 0))) { goto B479; }
$t147 = namespace\__loadF64($l31 + 24);
namespace\__storeF64($l31 + 24, ($l33 - $l38) + $t147);
B479:
if (($l26 & 1)) { goto B464; }
$l12 = (namespace\__loadI64($l9 + 1488));
$l36 = ((($l12 >> 56) & 255)) & 31;
$l37 = (namespace\__loadI64($l9 + 1480));
B465:
$l20 = ($l0 + 4352) & 0xFFFFFFFF;
if (((((($l12 < -6917529027641081856)) ? $l36 : $l37) === 0))) { goto B463; }
$t152 = namespace\__loadF64($l9 + 1512);
F1383::run(($l9 + 1424) & 0xFFFFFFFF, $l0, $l1, ($l9 + 1472) & 0xFFFFFFFF, $l7, $l28, (int)((($l30 & 255) !== 0)), $t152, $l34 - $l35, 0);
if ((((namespace\__loadI64($l9 + 1488)) < 1))) { goto B512; }
namespace\f64(($l9 + 1472) & 0xFFFFFFFF);
B512:
if ((((namespace\__loadI328U($l9 + 1424)) === 0))) { goto B462; }
$l16 = (namespace\__loadI64($l9 + 1448));
$l39 = (namespace\__loadI64($l9 + 1440));
$l19 = (namespace\__loadI32($l9 + 1432));
$l36 = (F143::run($l31, $l20));
$l20 = namespace\__mul32((($l36 & 0xFFFFFFFF)), 696);
$l12 = $l39;
$l15 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B73; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 800) & 0xFFFFFFFF, $l15, 624);
if ((($l16 !== 0))) { goto B537; }
F1882::run(($l9 + 800) & 0xFFFFFFFF);
B537:
$l37 = (namespace\__loadI64($l0 + 4360));
if ((!(($l36 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B76; }
$l14 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B548; }
namespace\__store24($l9 + 1752, 0, $l37, $l14);
namespace\f144(($l9 + 1752) & 0xFFFFFFFF, $l37, $l37, 2057787771);
$l14 = (namespace\__loadI32($l9 + 1752));
$l37 = (namespace\__loadI64($l9 + 1760));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l9 + 1768)), $l37, $l14);
B548:
$t171 = namespace\f69(((($l14 + $l20) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, 624, 2263002861);
namespace\__copy($__bloodpdfEngineM, $t171, ($l9 + 800) & 0xFFFFFFFF, 624);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l15 = ($l15 + 624) & 0xFFFFFFFF;
continue 1;
}
B464:
if ((((namespace\__loadI64($l9 + 1488)) < 1))) { goto B574; }
namespace\f64(($l9 + 1472) & 0xFFFFFFFF);
B574:
$l15 = ((namespace\__loadI32($l0 + 4924)) + 1) & 0xFFFFFFFF;
if ((($l15 === 0))) { goto B74; }
$l12 = (namespace\__loadI64($l0 + 4552));
namespace\__storeI32($l9 + 828, $l15);
namespace\__storeI32($l9 + 824, $l21);
namespace\__store24($l9 + 800, 0, 9, 1055535);
$l15 = ($l0 + 4544) & 0xFFFFFFFF;
F1747::run($l15, ($l9 + 800) & 0xFFFFFFFF);
$t177 = namespace\__loadI32($l25 + 2168);
$l16 = (namespace\__loadI64($l25 + 2176));
F1261::run(($l9 + 304) & 0xFFFFFFFF, $l0, $l25, (($l16 === 0)) ? 1299584 : $t177, $l16, $l3);
namespace\__storeI64($l9 + 776, (namespace\__loadI64($l9 + 320)));
namespace\__storeI64($l9 + 768, (namespace\__loadI64($l9 + 312)));
namespace\__storeI64($l9 + 760, (namespace\__loadI64($l9 + 304)));
F1402::run($l15, $l12);
goto B68;
B463:
if ((($l12 < 1))) { goto B462; }
namespace\f64(($l9 + 1472) & 0xFFFFFFFF);
B462:
if (((((($l14 + 4294967295) & 0xFFFFFFFF) & 255) > 2))) { goto B611; }
$l33 = 1.0;
$l38 = \floor((($l32 * (1.3333333333333333)) + (0.5)));
$l32 = \floor(((namespace\__fdiv($l38, (3.0))) + (0.5)));
if ((($l32 < (1.0)))) { goto B615; }
if ((($l32 != $l32))) { goto B615; }
$l33 = $l32;
if ((($l32 != (1.0)))) { goto B615; }
$l33 = 1.0;
B615:
$l32 = (namespace\__loadF64($l9 + 1512));
$l12 = (F143::run($l31, $l20));
$l16 = (namespace\__loadI64($l0 + 4360));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B75; }
$l40 = (\floor((((($l7 * (1.3333333333333333)) * (0.625)) + (7.0)) + (0.5)))) * (0.75);
$t191 = $l40 + $l32;
$l32 = $l33 * (0.75);
$l7 = $l32 * (0.5);
$l40 = ($l30 & 255) ? ($t191 - $l7) : ($l7 - $l40);
$l33 = $l7 + (($l34 - $l35) - (((\floor((namespace\__fdiv($l38, (6.0))))) + $l33) * (0.75)));
$l15 = (namespace\__loadI32($l0 + 4352));
$l20 = ($l12 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B644; }
namespace\__store24($l9 + 1752, 0, $l16, $l15);
namespace\f144(($l9 + 1752) & 0xFFFFFFFF, $l16, $l16, 2057787771);
$l15 = (namespace\__loadI32($l9 + 1752));
$l12 = (namespace\__loadI64($l9 + 1760));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l9 + 1768)), $l12, $l15);
B644:
F1397::run(((($l15 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, $l14, $l40, $l33, $l7, $l32, $l28);
goto B62;
B611:
$l12 = (namespace\__loadI64((($l15 + 2664) & 0xFFFFFFFF)));
$t199 = namespace\__loadI64((($l15 + 2656) & 0xFFFFFFFF));
$l20 = (int)(($l12 < -6917529027641081856));
$l36 = ($l20) ? (((($l12 >> 56) & 255)) & 31) : $t199;
if ((($l36 === 0))) { goto B666; }
$t201 = namespace\__loadI32($l15 + 2648);
$l20 = ($l20) ? (($l15 + 2648) & 0xFFFFFFFF) : $t201;
$l12 = (namespace\__loadI64($l0 + 2456));
$t203 = namespace\__loadI32($l0 + 2448);
$l15 = ((((namespace\__mul32((($l12 & 0xFFFFFFFF)), 120)) + ((($l12 === 0)) ? 1299584 : $t203)) & 0xFFFFFFFF) + 4294967176) & 0xFFFFFFFF;
$l18 = ($l36 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B684; }
$l16 = (namespace\__loadI64((($l15 + 16) & 0xFFFFFFFF)));
$t206 = namespace\__loadI64((($l15 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l16 < -6917529027641081856));
if ((((($l14) ? (((($l16 >> 56) & 255)) & 31) : $t206) !== $l36))) { goto B690; }
$t208 = namespace\__loadI32($l15);
if ((((namespace\f21(($l14) ? $l15 : $t208, $l20, $l18)) === 0))) { goto B689; }
B690:
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l15 = ($l15 + 4294967176) & 0xFFFFFFFF;
continue 1;
B689:
break;
}
$l12 = (namespace\__loadI64((($l15 + 56) & 0xFFFFFFFF)));
if ((($l12 === 0))) { goto B684; }
$l16 = ($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21);
$l36 = (namespace\__loadI64($l15 + 40));
$t214 = namespace\__loadI64($l15 + 32);
$l14 = (int)(($l36 < -6917529027641081856));
$l36 = namespace\__add64((($l14) ? (((($l36 >> 56) & 255)) & 31) : $t214), -5);
if ((((5 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B682; }
$t216 = namespace\__loadI32($l15 + 24);
$l14 = ($l14) ? (($l15 + 24) & 0xFFFFFFFF) : $t216;
$t217 = ($l36 & 0xFFFFFFFF);
if ($t217 === 0) { goto B725; } elseif ($t217 === 1) { goto B683; } elseif ($t217 === 2) { goto B722; } elseif ($t217 === 3) { goto B724; } elseif ($t217 === 4) { goto B682; } elseif ($t217 === 5) { goto B723; } else { goto B725; }
B725:
$t218 = namespace\__loadI6432U((($l14 + 1) & 0xFFFFFFFF));
$t219 = namespace\__loadI6432U($l14);
if ((((($t218 << (32 & 63)) | $t219) !== 7234320770509859174))) { goto B682; }
if (((($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) < namespace\__s32(1)))) { goto B684; }
if ((($l12 < $l16))) { goto B684; }
$l14 = ((((namespace\__loadI32($l15 + 48)) + ((($l21 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l14)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l14 + 8)));
$l12 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l9 + 1600, $l12);
if ((($l12 > 0))) { goto B746; }
if ((($l12 !== -5764607523034234880))) { goto B69; }
B746:
namespace\f115(($l9 + 1584) & 0xFFFFFFFF);
goto B69;
B724:
if ((((namespace\__loadI64($l14)) !== 7163375907957995891))) { goto B682; }
if (((($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) < namespace\__s32(1)))) { goto B684; }
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l36 = namespace\__divu64($l16, $l12);
if ((((99 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B684; }
$l14 = ((namespace\__loadI32($l15 + 48)) + (namespace\__mul32((((namespace\__sub64($l16, ((\is_int($v64 = $l36 * $l12) ? $v64 : namespace\__mul64($l36, $l12))))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64($l14 + 16));
$t235 = namespace\__loadI64($l14 + 8);
if ((namespace\__ltu64(4096, (namespace\__mul64(((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t235), ((\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1)))))))) { goto B684; }
$l12 = 0;
namespace\__zero24($l9 + 800);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 > $l36))) { goto B775; }
$t238 = namespace\__loadI32($l14);
$l16 = (namespace\__loadI64($l14 + 16));
$l20 = (int)(($l16 < -6917529027641081856));
$t240 = namespace\__loadI64($l14 + 8);
namespace\f94(($l9 + 800) & 0xFFFFFFFF, ($l20) ? $l14 : $t238, ($l20) ? (((($l16 >> 56) & 255)) & 31) : $t240);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
}
B775:
$l14 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
F706::run(($l9 + 400) & 0xFFFFFFFF, (($l12 === 0)) ? 1299584 : $l14, $l12);
namespace\__storeI64($l9 + 1600, (namespace\__loadI64($l9 + 416)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l9 + 408)));
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l9 + 400)));
if ((((namespace\__loadI64($l9 + 816)) === 0))) { goto B69; }
namespace\f80($l14);
goto B69;
B723:
if (((namespace\f21($l14, 1060652, 10)))) { goto B682; }
if (((($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) < namespace\__s32(1)))) { goto B684; }
if ((($l12 === 1))) { goto B684; }
namespace\__zero24($l9 + 1752);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 < 1))) { goto B817; }
$t253 = namespace\__loadI32($l15 + 48);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$t254 = $l16;
$l16 = namespace\__divu64($l16, $l12);
$l14 = ($t253 + (namespace\__mul32((((namespace\__sub64($t254, ((\is_int($v64 = $l16 * $l12) ? $v64 : namespace\__mul64($l16, $l12))))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 1560, (namespace\__loadI64($l14)));
namespace\__storeI64($l9 + 1568, (namespace\__loadI64($l14 + 8)));
$l36 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l9 + 1576, $l36);
if ((($l36 > 0))) { goto B835; }
if ((($l36 !== -5764607523034234880))) { goto B834; }
B835:
namespace\f115(($l9 + 1560) & 0xFFFFFFFF);
$l36 = (namespace\__loadI64($l9 + 1576));
B834:
$t261 = namespace\__loadI32($l9 + 1560);
$t262 = namespace\__loadI32($l9 + 1564);
$t263 = namespace\__loadI64($l9 + 1568);
F327::run(($l9 + 1752) & 0xFFFFFFFF, $t261, $t262, $t263, $l36);
continue 1;
}
B817:
namespace\__zero24($l9 + 1704);
$l36 = (namespace\__loadI64($l9 + 1760));
$l21 = (namespace\__loadI32($l9 + 1752));
$l14 = ((((namespace\__mul32((($l36 & 0xFFFFFFFF)), 24)) + $l21) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
$l12 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B861; }
$t267 = namespace\__loadI32($l14);
$l16 = (namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF)));
$l20 = (int)(($l16 < -6917529027641081856));
$t269 = namespace\__loadI64((($l14 + 8) & 0xFFFFFFFF));
namespace\f94(($l9 + 1704) & 0xFFFFFFFF, ($l20) ? $l14 : $t267, ($l20) ? (((($l16 >> 56) & 255)) & 31) : $t269);
$l14 = ($l14 + 4294967272) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
continue 1;
}
B861:
$t270 = namespace\__loadI64($l9 + 1768);
namespace\f315($l21, $l36, $t270);
$l14 = (namespace\__loadI32($l9 + 1704));
$l12 = (namespace\__loadI64($l9 + 1712));
F706::run(($l9 + 424) & 0xFFFFFFFF, (($l12 === 0)) ? 1299584 : $l14, $l12);
namespace\__storeI64($l9 + 1600, (namespace\__loadI64($l9 + 440)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l9 + 432)));
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l9 + 424)));
if ((((namespace\__loadI64($l9 + 1720)) === 0))) { goto B69; }
namespace\f80($l14);
goto B69;
B722:
$t278 = namespace\__loadI6432U((($l14 + 3) & 0xFFFFFFFF));
$t279 = namespace\__loadI6432U($l14);
if ((((($t278 << (32 & 63)) | $t279) !== 7163382462128420206))) { goto B682; }
if ((($l12 !== 1))) { goto B681; }
B684:
namespace\__storeI64($l9 + 728, 0);
namespace\__storeI64($l9 + 736, 0);
namespace\__storeI64($l9 + 744, 0);
namespace\__storeI64($l9 + 751, 0);
F1707::run(($l9 + 352) & 0xFFFFFFFF, 4, $l21);
namespace\__storeI64($l9 + 776, (namespace\__loadI64($l9 + 368)));
namespace\__storeI64($l9 + 768, (namespace\__loadI64($l9 + 360)));
namespace\__storeI64($l9 + 760, (namespace\__loadI64($l9 + 352)));
goto B68;
B683:
$t285 = namespace\__loadI6432U((($l14 + 2) & 0xFFFFFFFF));
$t286 = namespace\__loadI6432U($l14);
if ((((($t285 << (32 & 63)) | $t286) === 7163375856585505123))) { goto B70; }
B682:
$l16 = namespace\__rems64((namespace\__add64((namespace\__rems64(((\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1))), $l12)), $l12)), $l12);
if (((($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B71; }
namespace\f48(1377990126, 331);
namespace\__trap();
B681:
if (($l21)) { goto B927; }
$l14 = (namespace\__loadI32($l15 + 48));
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l14)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l14 + 8)));
$l12 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l9 + 1600, $l12);
if ((($l12 > 0))) { goto B939; }
if ((($l12 !== -5764607523034234880))) { goto B69; }
B939:
namespace\f115(($l9 + 1584) & 0xFFFFFFFF);
goto B69;
B927:
namespace\__zero24($l9 + 1680);
$l36 = $l16 >> (63 & 63);
$l16 = namespace\__sub64(($l16 ^ $l36), $l36);
$l20 = (namespace\__loadI32($l15 + 48));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B955; }
$l36 = namespace\__divu64($l16, $l12);
$l14 = ($l20 + (namespace\__mul32((((namespace\__sub64($l16, ((\is_int($v64 = $l36 * $l12) ? $v64 : namespace\__mul64($l36, $l12))))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l9 + 1552, $l16);
namespace\__storeI64($l9 + 1544, (namespace\__loadI64($l14 + 8)));
namespace\__storeI64($l9 + 1536, (namespace\__loadI64($l14)));
if ((($l16 > 0))) { goto B970; }
if ((($l16 !== -5764607523034234880))) { goto B969; }
B970:
namespace\f115(($l9 + 1536) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l9 + 1552));
B969:
$t304 = namespace\__loadI32($l9 + 1536);
$t305 = namespace\__loadI32($l9 + 1540);
$t306 = namespace\__loadI64($l9 + 1544);
F327::run(($l9 + 1680) & 0xFFFFFFFF, $t304, $t305, $t306, $l16);
$l16 = $l36;
continue 1;
}
B955:
namespace\__zero24($l9 + 1656);
if (((($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) > namespace\__s32(4294967295)))) { goto B991; }
namespace\f95(($l9 + 1656) & 0xFFFFFFFF, 45);
B991:
$l36 = (namespace\__loadI64($l9 + 1688));
$l21 = (namespace\__loadI32($l9 + 1680));
$l14 = ((((namespace\__mul32((($l36 & 0xFFFFFFFF)), 24)) + $l21) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
$l12 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B1002; }
$t311 = namespace\__loadI32($l14);
$l16 = (namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF)));
$l20 = (int)(($l16 < -6917529027641081856));
$t313 = namespace\__loadI64((($l14 + 8) & 0xFFFFFFFF));
namespace\f94(($l9 + 1656) & 0xFFFFFFFF, ($l20) ? $l14 : $t311, ($l20) ? (((($l16 >> 56) & 255)) & 31) : $t313);
$l14 = ($l14 + 4294967272) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
continue 1;
}
B1002:
$t314 = namespace\__loadI64($l9 + 1696);
namespace\f315($l21, $l36, $t314);
$l14 = (namespace\__loadI32($l9 + 1656));
$l12 = (namespace\__loadI64($l9 + 1664));
F706::run(($l9 + 376) & 0xFFFFFFFF, (($l12 === 0)) ? 1299584 : $l14, $l12);
namespace\__storeI64($l9 + 1600, (namespace\__loadI64($l9 + 392)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l9 + 384)));
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l9 + 376)));
if ((((namespace\__loadI64($l9 + 1672)) === 0))) { goto B69; }
namespace\f80($l14);
goto B69;
B666:
if (((($l14 & 255) === 20))) { goto B72; }
F1707::run(($l9 + 328) & 0xFFFFFFFF, $l14, $l21);
namespace\__storeI64($l9 + 776, (namespace\__loadI64($l9 + 344)));
namespace\__storeI64($l9 + 768, (namespace\__loadI64($l9 + 336)));
namespace\__storeI64($l9 + 760, (namespace\__loadI64($l9 + 328)));
goto B68;
B84:
namespace\f48(1976400506, 43);
namespace\__trap();
B83:
namespace\f48(1976400506, 80);
namespace\__trap();
B82:
namespace\f48(1976400506, 102);
namespace\__trap();
B81:
namespace\f48(1976400506, 99);
namespace\__trap();
B80:
namespace\f48(1976400506, 130);
namespace\__trap();
B79:
namespace\f48(1028893885, 6);
namespace\__trap();
B78:
namespace\f45(1028893885, 42);
namespace\__trap();
B77:
namespace\f48(1028893885, 59);
namespace\__trap();
B76:
namespace\f48(1028893885, 248);
namespace\__trap();
B75:
namespace\f48(1028893885, 365);
namespace\__trap();
B74:
namespace\f45(1028893885, 388);
namespace\__trap();
B73:
$l12 = (namespace\__loadI64(0 + 1299352));
$l36 = $l12 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l36 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1)))) | ($l12 & -4294967296));
F300::run($l19, ($l19) ? ((($l16 === 0)) ? $l39 : 0) : $l39, $l16);
namespace\__storeI6432(0 + 1299352, $l12);
goto B62;
B72:
$l12 = (namespace\__loadI64($l15 + 2016));
namespace\__storeI64($l9 + 776, $l12);
namespace\__storeI64($l9 + 768, (namespace\__loadI64($l15 + 2008)));
namespace\__storeI64($l9 + 760, (namespace\__loadI64($l15 + 2000)));
if ((($l12 > 0))) { goto B1096; }
if ((($l12 !== -5764607523034234880))) { goto B68; }
B1096:
namespace\f115(($l9 + 760) & 0xFFFFFFFF);
goto B68;
B71:
$l14 = ((namespace\__loadI32($l15 + 48)) + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l14)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l14 + 8)));
$l12 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l9 + 1600, $l12);
if ((($l12 > 0))) { goto B1114; }
if ((($l12 !== -5764607523034234880))) { goto B69; }
B1114:
namespace\f115(($l9 + 1584) & 0xFFFFFFFF);
goto B69;
B70:
$l16 = namespace\__rems64((namespace\__add64((namespace\__rems64(((\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1))), $l12)), $l12)), $l12);
if ((!(($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B67; }
$l14 = ((namespace\__loadI32($l15 + 48)) + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l14)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l14 + 8)));
$l12 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l9 + 1600, $l12);
if ((($l12 > 0))) { goto B1135; }
if ((($l12 !== -5764607523034234880))) { goto B69; }
B1135:
namespace\f115(($l9 + 1584) & 0xFFFFFFFF);
B69:
namespace\__storeI64($l9 + 1648, (namespace\__loadI64($l9 + 1600)));
namespace\__storeI64($l9 + 1640, (namespace\__loadI64($l9 + 1592)));
namespace\__storeI64($l9 + 1632, (namespace\__loadI64($l9 + 1584)));
namespace\__storeI64($l9 + 1612, 0);
namespace\__storeI32($l9 + 1608, 1098293);
namespace\__storeI64($l9 + 1620, 0);
namespace\__storeI32($l9 + 1628, 0);
namespace\f184(($l15 + 72) & 0xFFFFFFFF, ($l9 + 1608) & 0xFFFFFFFF);
namespace\f184(($l9 + 1632) & 0xFFFFFFFF, ($l9 + 1608) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 1648)) < 1))) { goto B1155; }
namespace\f64(($l9 + 1632) & 0xFFFFFFFF);
B1155:
namespace\f184(($l15 + 96) & 0xFFFFFFFF, ($l9 + 1608) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l9 + 1616));
namespace\__storeI64($l9 + 743, $l12);
$l16 = (namespace\__loadI64($l9 + 1624));
namespace\__storeI64($l9 + 751, $l16);
$l36 = (namespace\__loadI64($l9 + 1608));
namespace\__storeI64($l9 + 735, $l36);
namespace\__storeI64($l9 + 760, $l36);
namespace\__storeI64($l9 + 768, $l12);
namespace\__storeI64($l9 + 776, $l16);
namespace\__storeI64($l9 + 744, 0);
namespace\__storeI64($l9 + 728, 0);
namespace\__storeI64($l9 + 736, 0);
namespace\__storeI64($l9 + 751, 0);
B68:
$l12 = (namespace\__loadI64($l9 + 776));
namespace\__storeI64($l9 + 1672, $l12);
$l16 = (namespace\__loadI64($l9 + 768));
namespace\__storeI64($l9 + 1664, $l16);
namespace\__storeI64($l9 + 1656, (namespace\__loadI64($l9 + 760)));
if (((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l16) === 0))) { goto B1188; }
if (((($l30 & 255) === 0))) { goto B66; }
$l24 = (namespace\f923(($l9 + 760) & 0xFFFFFFFF, 1245176)) & $l26;
if (($l26 & 1)) { goto B1187; }
if (((((namespace\f923(($l9 + 760) & 0xFFFFFFFF, 1222120)) & 1) === 0))) { goto B1187; }
$l12 = (namespace\__loadI64($l9 + 1672));
$l16 = (($l12 >> 56) & 255);
$l36 = (namespace\__loadI64($l9 + 1664));
$l15 = (int)(($l12 < -6917529027641081856));
if ((namespace\__ltu64((($l15) ? ($l16 & 30) : $l36), 2))) { goto B1187; }
namespace\__storeI32($l9 + 1564, 0);
namespace\__storeI64($l9 + 1576, (($l12 === 0)) ? 0 : -5764607523034234880);
$t365 = namespace\__loadI32($l9 + 1656);
namespace\__storeI32($l9 + 1560, ($l15) ? (($l9 + 1656) & 0xFFFFFFFF) : $t365);
$l12 = ($l15) ? ($l16 & 31) : $l36;
namespace\__storeI64($l9 + 1568, $l12);
namespace\f574(($l9 + 280) & 0xFFFFFFFF, ($l9 + 1560) & 0xFFFFFFFF, 0, (\is_int($v64 = $l12 + -2) ? $v64 : namespace\__add64($l12, -2)), 1, 2057787771);
namespace\__storeI64($l9 + 1768, 0);
namespace\__storeI32($l9 + 1756, 0);
namespace\__storeI32($l9 + 1752, 1089462);
namespace\__storeI64($l9 + 816, (namespace\__loadI64($l9 + 296)));
namespace\__storeI64($l9 + 808, (namespace\__loadI64($l9 + 288)));
namespace\__storeI64($l9 + 800, (namespace\__loadI64($l9 + 280)));
namespace\__storeI64($l9 + 1760, 1);
namespace\f184(($l9 + 800) & 0xFFFFFFFF, ($l9 + 1752) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 1672)) < 1))) { goto B1226; }
namespace\f64(($l9 + 1656) & 0xFFFFFFFF);
B1226:
$l12 = (namespace\__loadI64($l9 + 1768));
$l16 = (namespace\__loadI64($l9 + 1760));
$l15 = (namespace\__loadI32($l9 + 1756));
$l14 = (namespace\__loadI32($l9 + 1752));
goto B63;
B1188:
if ((((namespace\__loadI64($l9 + 1672)) < 1))) { goto B62; }
namespace\f64(($l9 + 1656) & 0xFFFFFFFF);
goto B62;
B1187:
F1067::run(($l9 + 800) & 0xFFFFFFFF, ($l9 + 760) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l9 + 808));
if ((($l16 !== 0))) { goto B1249; }
$l14 = 1098293;
if ((((namespace\__loadI64($l9 + 816)) === 0))) { goto B65; }
namespace\f80((namespace\__loadI6432U($l9 + 800)));
goto B65;
B1249:
$l18 = (namespace\__loadI32($l9 + 800));
F1827::run(($l9 + 1752) & 0xFFFFFFFF, $l18, $l16, 1);
$l12 = (namespace\__loadI64($l9 + 1672));
$t384 = namespace\__loadI64($l9 + 1664);
namespace\f93(($l9 + 1728) & 0xFFFFFFFF, (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t384);
$l20 = ($l18 + 4) & 0xFFFFFFFF;
$l23 = (namespace\__loadI32($l9 + 1752));
$l41 = (namespace\__loadI64($l9 + 1760));
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l41))) { goto B1278; }
$l42 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l15 = ($l23 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64($l15 + 8));
$l37 = (namespace\__loadI64($l15));
if (((namespace\__loadI328U($l15 + 16)) & 1)) { goto B1292; }
$l12 = (\is_int($v64 = $l36 - $l37) ? $v64 : namespace\__sub64($l36, $l37));
$l12 = ((($l36 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? 0 : $l12;
$l36 = (\is_int($v64 = $l16 - $l37) ? $v64 : namespace\__sub64($l16, $l37));
$l36 = ((($l16 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? 0 : $l36;
$l15 = ($l18 + (((($l37 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B1277; }
if ((($l36 === 0))) { goto B1291; }
$t394 = namespace\__loadI32($l15);
F1070::run(($l9 + 1728) & 0xFFFFFFFF, $t394);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
B1292:
namespace\__zero24($l9 + 1704);
namespace\__storeI64($l9 + 1680, 0);
namespace\__storeI64($l9 + 1688, 0);
namespace\__storeI64($l9 + 1696, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l37 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1321; }
$l12 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
$l15 = ($l20 + (((($l37 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 !== $l12))) { goto B1331; }
$l12 = $l36;
goto B1328;
B1331:
if ((!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1290; }
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l14 = (namespace\__loadI32($l15));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
if (((F75::run($l14)) & 1)) { continue 1; }
break;
}
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
B1328:
F836::run(($l9 + 1704) & 0xFFFFFFFF, $l37);
F836::run(($l9 + 1680) & 0xFFFFFFFF, $l12);
$l37 = $l12;
continue 1;
}
B1321:
$l37 = (namespace\__loadI64($l9 + 1712));
$l43 = (\is_int($v64 = $l37 + -1) ? $v64 : namespace\__add64($l37, -1));
$l26 = (namespace\__loadI32($l9 + 1680));
$l44 = (namespace\__loadI64($l9 + 1688));
$l21 = (namespace\__loadI32($l9 + 1704));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l37 === 0))) { goto B1365; }
if ((!(($l43 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN)))) { goto B1289; }
$l37 = (\is_int($v64 = $l37 + -1) ? $v64 : namespace\__add64($l37, -1));
$l15 = ((($l37 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l39 = (namespace\__loadI64((($l21 + $l15) & 0xFFFFFFFF)));
if ((!(($l39 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1288; }
$l36 = (namespace\__loadI64((($l26 + $l15) & 0xFFFFFFFF)));
$l12 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
$l14 = ((($l39 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l15 = ($l20 + $l14) & 0xFFFFFFFF;
$l14 = (F1454::run((namespace\__loadI32((($l18 + $l14) & 0xFFFFFFFF)))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
F1070::run(($l9 + 1728) & 0xFFFFFFFF, $l14);
if ((!(($l12 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { continue 2; }
if ((($l16 === $l12))) { goto B1287; }
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l14 = (namespace\__loadI32($l15));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
break;
}
B1365:
if ((((namespace\__loadI64($l9 + 1696)) === 0))) { goto B1402; }
namespace\f80($l26);
B1402:
$l12 = $l42;
if ((((namespace\__loadI64($l9 + 1720)) === 0))) { continue 1; }
namespace\f80($l21);
goto B1277;
B1291:
namespace\f48(747718083, 44);
namespace\__trap();
B1290:
namespace\f48(747718083, 78);
namespace\__trap();
B1289:
namespace\f48(747718083, 118);
namespace\__trap();
B1288:
namespace\f48(747718083, 125);
namespace\__trap();
B1287:
namespace\f48(747718083, 137);
namespace\__trap();
B1278:
if ((((namespace\__loadI64($l9 + 1768)) === 0))) { goto B1430; }
namespace\f80($l23);
B1430:
if ((((namespace\__loadI64($l9 + 816)) === 0))) { goto B1436; }
namespace\f80($l18);
B1436:
F734::run(($l9 + 256) & 0xFFFFFFFF, ($l9 + 1728) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l9 + 272));
$l16 = (namespace\__loadI64($l9 + 264));
$l14 = (namespace\__loadI32($l9 + 256));
goto B64;
B1277:
$l12 = $l42;
continue 1;
}
B67:
namespace\f48(1377990126, 57);
namespace\__trap();
B66:
$l24 = 0;
$l12 = (namespace\__loadI64($l9 + 1672));
$l16 = (namespace\__loadI64($l9 + 1664));
$l15 = (namespace\__loadI32($l9 + 1660));
$l14 = (namespace\__loadI32($l9 + 1656));
goto B63;
B65:
$l16 = 0;
$l12 = 0;
B64:
$l15 = 0;
if ((((namespace\__loadI64($l9 + 1672)) < 1))) { goto B63; }
namespace\f64(($l9 + 1656) & 0xFFFFFFFF);
B63:
namespace\__storeI64($l9 + 1720, $l12);
namespace\__storeI64($l9 + 1712, $l16);
namespace\__storeI32($l9 + 1708, $l15);
namespace\__storeI32($l9 + 1704, $l14);
namespace\__storeI64($l9 + 1680, 0);
namespace\__storeI64($l9 + 1688, 0);
namespace\__storeI64($l9 + 1696, 0);
namespace\__storeI64($l9 + 1632, 0);
namespace\__storeI64($l9 + 1640, 0);
namespace\__storeI64($l9 + 1648, 0);
$l32 = (namespace\__loadF64($l25 + 2848));
if (((((F1371::run($l1, $l27, ($l9 + 1704) & 0xFFFFFFFF)) & 1) === 0))) { goto B1495; }
namespace\f128(($l9 + 1680) & 0xFFFFFFFF, $l27);
namespace\__storeI64($l9 + 1624, (namespace\__loadI64($l9 + 1720)));
namespace\__storeI64($l9 + 1616, (namespace\__loadI64($l9 + 1712)));
namespace\__storeI64($l9 + 1608, (namespace\__loadI64($l9 + 1704)));
$l15 = (namespace\f69(($l9 + 1632) & 0xFFFFFFFF, 24, 2057787771));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l9 + 1624)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l9 + 1616)));
namespace\__storeI64($l15, (namespace\__loadI64($l9 + 1608)));
goto B1494;
B1495:
$l12 = (namespace\__loadI64($l9 + 1720));
$t443 = namespace\__loadI64($l9 + 1712);
$l37 = (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t443;
$l20 = ($l25 + 1984) & 0xFFFFFFFF;
$l36 = 0;
$l15 = 4294967295;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l12 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B1524; }
F113::run(($l9 + 784) & 0xFFFFFFFF, ($l9 + 1704) & 0xFFFFFFFF, $l12);
$l16 = (namespace\__loadI64($l9 + 792));
$t446 = namespace\__loadI32($l25 + 1976);
$t447 = namespace\__loadI64($l20);
$t448 = namespace\__loadI3216U($l25 + 3036);
$t449 = namespace\__loadI328U($l25 + 3073);
$t450 = namespace\__loadI32($l9 + 784);
$l14 = (F1286::run($l1, $l27, $t446, $t447, $t448, $t449, $t450));
if ((($l15 === 4294967295))) { goto B1540; }
if ((($l14 !== $l15))) { goto B1543; }
$l14 = $l15;
goto B1539;
B1543:
namespace\f128(($l9 + 1680) & 0xFFFFFFFF, $l15);
namespace\__storeI32($l9 + 1540, 0);
$l39 = (namespace\__loadI64($l9 + 1720));
namespace\__storeI64($l9 + 1552, (($l39 === 0)) ? 0 : -5764607523034234880);
$t455 = namespace\__loadI32($l9 + 1704);
$l15 = (int)(($l39 < -6917529027641081856));
namespace\__storeI32($l9 + 1536, ($l15) ? (($l9 + 1704) & 0xFFFFFFFF) : $t455);
$t456 = namespace\__loadI64($l9 + 1712);
namespace\__storeI64($l9 + 1544, ($l15) ? (((($l39 >> 56) & 255)) & 31) : $t456);
namespace\f574(($l9 + 208) & 0xFFFFFFFF, ($l9 + 1536) & 0xFFFFFFFF, $l36, $l12, 0, 2057787771);
$l39 = (namespace\__loadI64($l9 + 208));
namespace\__storeI64($l9 + 1608, $l39);
$l36 = (namespace\__loadI64($l9 + 224));
namespace\__storeI64($l9 + 1624, $l36);
$l43 = (namespace\__loadI64($l9 + 216));
namespace\__storeI64($l9 + 1616, $l43);
namespace\__storeI64($l9 + 720, $l36);
namespace\__storeI64($l9 + 704, $l39);
namespace\__storeI64($l9 + 712, $l43);
if ((($l36 > 0))) { goto B1573; }
if ((($l36 !== -5764607523034234880))) { goto B1572; }
B1573:
namespace\f115(($l9 + 704) & 0xFFFFFFFF);
B1572:
if ((($l36 < 1))) { goto B1581; }
namespace\f64(($l9 + 1608) & 0xFFFFFFFF);
B1581:
$t463 = namespace\__loadI32($l9 + 704);
$t464 = namespace\__loadI32($l9 + 708);
$t465 = namespace\__loadI64($l9 + 712);
$t466 = namespace\__loadI64($l9 + 720);
F327::run(($l9 + 1632) & 0xFFFFFFFF, $t463, $t464, $t465, $t466);
B1540:
$l36 = $l12;
B1539:
$l16 = (\is_int($v64 = $l12 + $l16) ? $v64 : namespace\__add64($l12, $l16));
if (((($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B1493; }
$l15 = $l14;
$l12 = $l16;
continue 1;
}
B1524:
if ((($l15 === 4294967295))) { goto B1603; }
if ((!(($l36 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B1602; }
namespace\f128(($l9 + 1680) & 0xFFFFFFFF, $l15);
namespace\__storeI32($l9 + 684, 0);
$l12 = (namespace\__loadI64($l9 + 1720));
namespace\__storeI64($l9 + 696, (($l12 === 0)) ? 0 : -5764607523034234880);
$t471 = namespace\__loadI32($l9 + 1704);
$l15 = (int)(($l12 < -6917529027641081856));
namespace\__storeI32($l9 + 680, ($l15) ? (($l9 + 1704) & 0xFFFFFFFF) : $t471);
$t472 = namespace\__loadI64($l9 + 1712);
namespace\__storeI64($l9 + 688, ($l15) ? (((($l12 >> 56) & 255)) & 31) : $t472);
namespace\f574(($l9 + 232) & 0xFFFFFFFF, ($l9 + 680) & 0xFFFFFFFF, $l36, $l37, 0, 2057787771);
$l16 = (namespace\__loadI64($l9 + 232));
namespace\__storeI64($l9 + 1584, $l16);
$l12 = (namespace\__loadI64($l9 + 248));
namespace\__storeI64($l9 + 1600, $l12);
$l36 = (namespace\__loadI64($l9 + 240));
namespace\__storeI64($l9 + 1592, $l36);
namespace\__storeI64($l9 + 672, $l12);
namespace\__storeI64($l9 + 656, $l16);
namespace\__storeI64($l9 + 664, $l36);
if ((($l12 > 0))) { goto B1632; }
if ((($l12 !== -5764607523034234880))) { goto B1631; }
B1632:
namespace\f115(($l9 + 656) & 0xFFFFFFFF);
B1631:
if ((($l12 < 1))) { goto B1640; }
namespace\f64(($l9 + 1584) & 0xFFFFFFFF);
B1640:
if ((((namespace\__loadI64($l9 + 1720)) < 1))) { goto B1645; }
namespace\f64(($l9 + 1704) & 0xFFFFFFFF);
B1645:
$t481 = namespace\__loadI32($l9 + 656);
$t482 = namespace\__loadI32($l9 + 660);
$t483 = namespace\__loadI64($l9 + 664);
$t484 = namespace\__loadI64($l9 + 672);
F327::run(($l9 + 1632) & 0xFFFFFFFF, $t481, $t482, $t483, $t484);
goto B1494;
B1603:
if ((((namespace\__loadI64($l9 + 1720)) < 1))) { goto B1494; }
namespace\f64(($l9 + 1704) & 0xFFFFFFFF);
goto B1494;
B1602:
if ((((namespace\__loadI64($l9 + 1720)) < 1))) { goto B1494; }
namespace\f64(($l9 + 1704) & 0xFFFFFFFF);
B1494:
$l33 = 0.0;
$l12 = 0;
$l37 = (namespace\__loadI64($l9 + 1688));
$l36 = (namespace\__loadI64($l9 + 1640));
$l26 = (namespace\__loadI32($l9 + 1680));
$l15 = $l26;
$l21 = (namespace\__loadI32($l9 + 1632));
$l14 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 === $l12))) { goto B1681; }
if ((($l37 === $l12))) { goto B1492; }
$t495 = namespace\__loadI32($l15);
$t496 = F1250::run($l1, $t495, $l14, $l7, $l32, $l29, $l22);
$l33 = $l33 + $t496;
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l14 = ($l14 + 24) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
}
B1681:
if (((($l30 & 255) === 0))) { goto B1491; }
if (($l24 & 1)) { goto B1699; }
$t499 = F1250::run($l1, $l27, 1245176, $l7, $l32, 0, 0);
$t500 = namespace\__loadF64($l9 + 1496);
$t501 = namespace\__loadF64($l9 + 1512);
$l33 = $t499 + ($t500 + $t501);
goto B1490;
B1699:
$t502 = namespace\__loadF64($l9 + 1496);
$t503 = namespace\__loadF64($l9 + 1512);
$l33 = $t502 + $t503;
goto B1490;
B1493:
namespace\f45(1028893885, 565);
namespace\__trap();
B1492:
namespace\f48(1028893885, 604);
namespace\__trap();
B1491:
$l33 = (namespace\__loadF64($l9 + 1496)) - $l33;
B1490:
$l18 = (namespace\__loadI3216U($l31 + 104));
$l12 = $l18 & 65535;
$l16 = (namespace\__loadI6432U($l31 + 100));
$l39 = (namespace\__loadI64($l0 + 2992));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B1729; }
$t509 = F1223::run($l19, $l16);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
B1729:
$l27 = ($l39 & 0xFFFFFFFF);
$l12 = 0;
$l25 = (($l3 * 28) & 0xFFFFFFFF);
$l15 = $l26;
$l14 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 === $l12))) { goto B1749; }
if ((($l37 !== $l12))) { goto B1748; }
namespace\f48(1028893885, 679);
namespace\__trap();
B1749:
if ((((namespace\__loadI64($l9 + 1696)) === 0))) { goto B1757; }
namespace\f80($l26);
B1757:
namespace\__storeI32($l31 + 100, $l27);
$t514 = namespace\__loadI64($l9 + 1648);
namespace\f315($l21, $l36, $t514);
$l15 = (($l18 & 65535) + ((($l36 & 0xFFFFFFFF)) & 65535)) & 0xFFFFFFFF;
if (((($l15 & 65535) !== $l15))) { goto B1745; }
namespace\__storeI3216($l31 + 104, $l15);
goto B62;
B1748:
$t516 = namespace\__loadI32($l15);
$l20 = (F121::run($l1, $l19, $t516, $l14, $l7, ($l9 + 1532) & 0xFFFFFFFF, $l33, $l34, $l32, 0.0, 1, $l29, $l22, 0));
$t518 = namespace\__loadI64($l0 + 2648);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t518 ^ \PHP_INT_MIN)))) { goto B1775; }
$t521 = namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l25) & 0xFFFFFFFF) + 20);
F102::run($l19, $l20, $t521);
$t522 = namespace\__loadI32($l15);
$t523 = F1250::run($l1, $t522, $l14, $l7, $l32, $l29, $l22);
$l33 = $l33 + $t523;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l14 = ($l14 + 24) & 0xFFFFFFFF;
continue 1;
B1775:
break;
}
namespace\f48(1028893885, 699);
namespace\__trap();
B1745:
namespace\f45(1028893885, 729);
namespace\__trap();
B62:
$l29 = 0;
$l37 = (namespace\__loadI64($l0 + 2432));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B1799; }
$l29 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1799:
$l36 = (namespace\__loadI64($l0 + 736));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1818; }
$l39 = (namespace\__loadI64($l2 + 328));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1817; }
$t532 = namespace\__loadI64($l0 + 3160);
$l21 = (namespace\__loadI32($l2 + 320));
$l25 = ($l13 & 0xFFFFFFFF);
$l20 = ($l21 + ((($l25 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32($l20 + 88));
if ((!(($l15 ^ \PHP_INT_MIN) < ($t532 ^ \PHP_INT_MIN)))) { goto B1816; }
$l19 = (namespace\__loadI32($l0 + 728));
$l15 = ((namespace\__loadI32($l0 + 3152)) + ((($l15 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l40 = (namespace\__loadF64($l15 + 80));
$l45 = (namespace\__loadF64($l15 + 64));
$l46 = (namespace\__loadF64($l15 + 48));
$l47 = (namespace\__loadF64($l15 + 32));
$l38 = (namespace\__loadF64($l15 + 24));
$l34 = (namespace\__loadF64($l15 + 16));
$l35 = (namespace\__loadF64($l15 + 8));
$l33 = (namespace\__loadF64($l15));
if ((((namespace\__loadI328U($l2 + 738)) !== 1))) { goto B1857; }
$l48 = (namespace\__loadF64($l2 + 560));
$l49 = (namespace\__loadF64($l2 + 552));
$l7 = (namespace\__loadF64($l2 + 544));
$l32 = (namespace\__loadF64($l2 + 536));
goto B1856;
B1857:
F1277::run(($l9 + 192) & 0xFFFFFFFF, $l33);
$l7 = (namespace\__loadF64($l9 + 200));
$l32 = (namespace\__loadF64($l9 + 192));
F1277::run(($l9 + 176) & 0xFFFFFFFF, $l34);
$l48 = (namespace\__loadF64($l9 + 184));
$l49 = (namespace\__loadF64($l9 + 176));
B1856:
namespace\__storeI328($l2 + 738, 0);
if ((((namespace\__loadI328U($l2 + 740)) === 0))) { goto B1884; }
$l15 = (namespace\__loadI328U($l2 + 741));
goto B1883;
B1884:
$l22 = ($l36 & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l20 + 40));
$l12 = 0;
$l15 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 !== $l12))) { goto B1900; }
$l12 = $l16;
goto B1897;
B1900:
$l14 = (namespace\__loadI32((((namespace\__loadI32($l20 + 32)) + $l15) & 0xFFFFFFFF)));
if ((($l14 >= $l22))) { goto B1815; }
$l15 = ($l15 + 112) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
if (((namespace\__loadI328U((($l19 + ((($l14 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3111)))) { continue 1; }
break;
}
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
B1897:
$l15 = (int)(!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)));
B1883:
$l22 = 0;
namespace\__storeI328($l2 + 740, 0);
$l26 = 0;
$l14 = ($l19 + ((($l29 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l14 + 1512) & 0xFFFFFFFF))) === 0))) { goto B1925; }
$t568 = namespace\__loadF64($l2 + 152);
namespace\f562(($l9 + 160) & 0xFFFFFFFF, ($l14 + 1496) & 0xFFFFFFFF, $t568);
$t569 = namespace\__loadI64($l9 + 160);
$t570 = namespace\__loadF64($l9 + 168);
$l26 = ((int)(($t569 === 1))) & (((int)(($t570 <= (0.0001)))) ^ 1);
B1925:
$t571 = namespace\__loadF64($l20 + 24);
if ((((((((((int)(($l47 == (0.0)))) & ((int)(($l46 == (0.0))))) & ((int)(($t571 <= (0.0001))))) & ((int)(($l45 == (0.0))))) & ((int)(($l40 == (0.0))))) & $l15) !== 1))) { goto B1936; }
if (((namespace\__loadI3216U($l20 + 104)))) { goto B1936; }
if (($l4 & 255)) { goto B1936; }
if (((F956::run($l14)) & 1)) { goto B1936; }
if (((namespace\__loadI328U($l14 + 3072)))) { goto B1936; }
if (((namespace\__loadI328U($l14 + 3071)))) { goto B1936; }
if (((namespace\__loadI328U($l14 + 3119)))) { goto B1936; }
$t584 = F536::run(($l0 + 2496) & 0xFFFFFFFF, $l3, 1239536);
if ((($l26 | $t584) & 1)) { goto B1936; }
$t586 = namespace\__loadF64($l2 + 152);
if (((((int)(((namespace\f245(($l14 + 1568) & 0xFFFFFFFF, $t586)) <= (0.0)))) === 0))) { goto B1936; }
$l22 = 1;
B1936:
$l45 = -1.0E+18;
$l15 = (namespace\__loadI328U($l14 + 3112));
if ((($l15 === 0))) { goto B1967; }
$l12 = (namespace\__loadI64($l2 + 376));
if ((($l12 === 0))) { goto B1967; }
if ((((namespace\__loadI328U($l2 + 737)) !== 1))) { goto B1978; }
$t595 = namespace\__loadF64($l2 + 520);
$t596 = namespace\__loadF64($l2 + 528);
F1278::run(($l9 + 144) & 0xFFFFFFFF, $t595, $t596, $l32, $l7);
$l45 = (namespace\__loadF64($l9 + 152));
$l46 = (namespace\__loadF64($l9 + 144));
goto B1977;
B1978:
$l40 = 0.0;
$l45 = $l7;
$l46 = $l32;
if (((($l5 & 1) === 0))) { goto B1976; }
B1977:
$l40 = $l46 + $l45;
B1976:
$l11 = 1;
$t600 = namespace\__loadI32($l2 + 368);
$l40 = $l10 + $l40;
$l45 = (F1002::run($t600, $l12, $l15, $l40));
if ((($l45 > ($l40 + (0.0001))))) { goto B1967; }
namespace\__storeF64($l2 + 632, $l10);
$l11 = 0;
$l45 = -1.0E+18;
B1967:
$l15 = 0;
$l29 = (namespace\__loadI32($l2 + 696));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B2011; }
$l15 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l29 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2011:
if ((!(($l15 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1814; }
$l40 = (namespace\__loadF64($l2 + 160));
$l19 = ($l19 + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI328U($l19 + 3128));
$l29 = (namespace\__loadI328U($l19 + 3078));
if ((($l29 === 0))) { goto B2027; }
if ((((namespace\__loadI64($l2 + 376)) !== 0))) { goto B2027; }
$l7 = (namespace\__loadF64($l2 + 624));
$l8 = (namespace\__loadF64($l20 + 16));
$t616 = namespace\__loadF64($l2 + 128);
$t617 = namespace\__loadF64($l20);
$l7 = (((($l29 === 1)) ? ((($l40 - $l7) - $l35) - $l8) : ($l38 + $l7)) + $t616) - $t617;
$t618 = namespace\__loadF64($l2 + 136);
$t619 = namespace\__loadF64($l2 + 152);
$l10 = (namespace\__loadF64($l20 + 24));
$t621 = namespace\__loadI328U($l2 + 192);
$l33 = ($l15 & 255) ? (($t621 & 1) ? (($t619 - $l34) - $l10) : $l33) : $l33;
$t622 = namespace\__loadF64($l20 + 8);
$l32 = ($t618 + $l33) - $t622;
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B2050; }
namespace\__store24($l9 + 800, 0, $l39, $l21);
namespace\f528(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
$l21 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 320, (namespace\__loadI64($l9 + 816)), $l12, $l21);
B2050:
F580::run($l0, ($l21 + ((($l25 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l7, $l32);
$t628 = namespace\__loadI64($l2 + 608);
$t629 = namespace\__loadI64($l2 + 616);
F2169::run($l0, $t628, $t629, $l7, $l32);
$l12 = (namespace\__loadI64($l2 + 328));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B1813; }
$t632 = namespace\__loadF64($l2 + 152);
$l7 = ((namespace\__loadI328U($l2 + 192))) ? $t632 : (-1.0);
$l14 = (namespace\__loadI32($l2 + 320));
$l32 = (namespace\__loadF64($l2 + 160));
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B2084; }
namespace\__store24($l9 + 800, 0, $l12, $l14);
namespace\f528(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l14 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 320, (namespace\__loadI64($l9 + 816)), $l12, $l14);
B2084:
F960::run($l0, ($l14 + ((($l25 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l32, $l7, (int)((($l15 & 255) !== 0)));
$t641 = namespace\__loadF64($l2 + 624);
namespace\__storeF64($l2 + 624, ($l35 + ($l38 + $l8)) + $t641);
$l32 = (namespace\__loadF64($l2 + 632));
$t643 = namespace\__loadF64($l2 + 136);
$l7 = $l34 + ($l10 + ($l33 + $t643));
if ((($l32 > $l7))) { goto B2106; }
if ((($l7 != $l7))) { goto B2106; }
if ((($l32 == $l7))) { goto B2115; }
$l32 = $l7;
goto B2106;
B2115:
$l32 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l32))[1]))))[1];
B2106:
namespace\__storeI328($l2 + 739, 1);
namespace\__storeF64($l2 + 632, $l32);
namespace\__storeI3216($l2 + 736, 257);
namespace\__storeI64($l2 + 520, 0);
namespace\__storeI64($l2 + 528, 0);
goto B56;
B2027:
$l29 = $l11 ^ 1;
$l33 = -1.0E+18;
if ((($l22 === 0))) { goto B2132; }
$l26 = (namespace\__loadI328U($l14 + 3112));
if ((($l26 === 0))) { goto B2132; }
$t650 = namespace\__loadI32($l2 + 368);
$l12 = (namespace\__loadI64($l2 + 376));
$l33 = (F1002::run((($l12 === 0)) ? 1299584 : $t650, $l12, $l26, -1.0E+18));
B2132:
$l18 = (int)(($l8 > (0.0)));
$l29 = $l22 & $l29;
$l26 = (namespace\__loadI328U($l2 + 737));
if ((($l26 !== 1))) { goto B2149; }
$t655 = namespace\__loadF64($l2 + 520);
$t656 = namespace\__loadF64($l2 + 528);
F1278::run(($l9 + 128) & 0xFFFFFFFF, $t655, $t656, $l32, $l7);
$l46 = (namespace\__loadF64($l9 + 136));
$l47 = (namespace\__loadF64($l9 + 128));
goto B2148;
B2149:
$l34 = 0.0;
$l46 = $l7;
$l47 = $l32;
if (((($l5 & 1) === 0))) { goto B2147; }
B2148:
$l34 = $l47 + $l46;
B2147:
$l46 = ($l18) ? $l8 : $l40;
if (((((((int)(($l33 > (-1.0E+18)))) & ($l5 | $l26)) & $l29) !== 1))) { goto B2173; }
$t661 = namespace\__loadF64($l2 + 136);
if (((((int)(($l33 >= (($l34 + $t661) + (-0.01))))) === 0))) { goto B2172; }
goto B1808;
B2173:
if (($l22 & $l11)) { goto B1808; }
B2172:
if ((($l29 === 0))) { goto B2184; }
F1278::run(($l9 + 48) & 0xFFFFFFFF, $l32, $l7, $l49, $l48);
$t665 = namespace\__loadF64($l2 + 128);
$l7 = $l6 + $t665;
if (((($l15 & 255) === 0))) { goto B2191; }
$t667 = namespace\__loadF64($l20 + 16);
$l7 = (($l46 + $l7) - $l35) - $t667;
goto B2190;
B2191:
$l7 = $l38 + $l7;
B2190:
$l33 = (namespace\__loadF64($l9 + 56));
$l8 = (namespace\__loadF64($l9 + 48));
$l34 = (namespace\__loadF64($l20));
$l32 = 0.0;
if ((((namespace\__loadI64((($l20 + 40) & 0xFFFFFFFF))) === 0))) { goto B2207; }
if ((($l26 === 0))) { goto B2212; }
$t674 = namespace\__loadF64($l2 + 520);
$t675 = namespace\__loadF64($l2 + 528);
F1278::run(($l9 + 32) & 0xFFFFFFFF, $t674, $t675, $l8, $l33);
$l10 = (namespace\__loadF64($l9 + 40));
$l35 = (namespace\__loadF64($l9 + 32));
goto B2211;
B2212:
$l10 = $l33;
$l35 = $l8;
if (((($l5 & 1) === 0))) { goto B2207; }
B2211:
$l32 = $l35 + $l10;
B2207:
$l7 = $l7 - $l34;
$t679 = namespace\__loadF64($l2 + 632);
$t680 = namespace\__loadF64($l20 + 8);
$l32 = ($l32 + $t679) - $t680;
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B2235; }
namespace\__store24($l9 + 800, 0, $l39, $l21);
namespace\f528(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
$l21 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 320, (namespace\__loadI64($l9 + 816)), $l12, $l21);
B2235:
F580::run($l0, ($l21 + ((($l25 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l7, $l32);
$t686 = namespace\__loadI64($l2 + 608);
$t687 = namespace\__loadI64($l2 + 616);
F2169::run($l0, $t686, $t687, $l7, $l32);
$l12 = (namespace\__loadI64($l2 + 328));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B1812; }
$t690 = namespace\__loadF64($l2 + 152);
$l7 = ((namespace\__loadI328U($l2 + 192))) ? $t690 : (-1.0);
$l14 = (namespace\__loadI32($l2 + 320));
$l32 = (namespace\__loadF64($l2 + 160));
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B2269; }
namespace\__store24($l9 + 800, 0, $l12, $l14);
namespace\f528(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l14 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 320, (namespace\__loadI64($l9 + 816)), $l12, $l14);
B2269:
F960::run($l0, ($l14 + ((($l25 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l32, $l7, (int)((($l15 & 255) !== 0)));
if ((((namespace\__loadI328U($l2 + 737)) !== 1))) { goto B2289; }
$t701 = namespace\__loadF64($l2 + 520);
$t702 = namespace\__loadF64($l2 + 528);
F1278::run($l9, $t701, $t702, $l8, $l33);
$l7 = (namespace\__loadF64($l9));
namespace\__storeF64($l2 + 528, (namespace\__loadF64($l9 + 8)));
namespace\__storeF64($l2 + 520, $l7);
goto B56;
B2289:
if (($l5 & 1)) { goto B2303; }
$t706 = namespace\__loadF64($l2 + 488);
$t707 = namespace\__loadF64($l2 + 496);
F1278::run(($l9 + 16) & 0xFFFFFFFF, $t706, $t707, $l8, $l33);
$l7 = (namespace\__loadF64($l9 + 16));
namespace\__storeF64($l2 + 496, (namespace\__loadF64($l9 + 24)));
namespace\__storeF64($l2 + 488, $l7);
goto B56;
B2303:
namespace\__storeI328($l2 + 737, 1);
namespace\__storeF64($l2 + 528, $l33);
namespace\__storeF64($l2 + 520, $l8);
goto B56;
B2184:
if ((($l45 > (-1.0E+17)))) { goto B1811; }
if ((($l26 === 0))) { goto B2323; }
$t712 = namespace\__loadF64($l2 + 520);
$t713 = namespace\__loadF64($l2 + 528);
F1278::run(($l9 + 80) & 0xFFFFFFFF, $t712, $t713, $l32, $l7);
$t714 = namespace\__loadF64($l9 + 80);
$t715 = namespace\__loadF64($l9 + 88);
$l7 = $t714 + $t715;
goto B1809;
B2323:
if (((($l5 & 1) === 0))) { goto B2334; }
$l7 = $l32 + $l7;
goto B1809;
B2334:
if ((($l11 === 0))) { goto B2340; }
$l33 = (namespace\__loadF64($l2 + 632));
$l7 = $l10 + ($l32 + $l7);
if ((($l33 > $l7))) { goto B2343; }
if ((($l7 != $l7))) { goto B2343; }
if ((($l33 == $l7))) { goto B2351; }
$l33 = $l7;
goto B2343;
B2351:
$l33 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l33))[1]))))[1];
B2343:
namespace\__storeF64($l2 + 632, $l33);
goto B1810;
B2340:
$t722 = namespace\__loadF64($l2 + 488);
$t723 = namespace\__loadF64($l2 + 496);
F1278::run(($l9 + 96) & 0xFFFFFFFF, $t722, $t723, $l32, $l7);
$l7 = (namespace\__loadF64($l9 + 96));
namespace\__storeF64($l2 + 496, (namespace\__loadF64($l9 + 104)));
namespace\__storeF64($l2 + 488, $l7);
goto B1810;
B1818:
namespace\f48(1976400506, 144);
namespace\__trap();
B1817:
namespace\f48(1976400506, 157);
namespace\__trap();
B1816:
namespace\f48(1976400506, 152);
namespace\__trap();
B1815:
namespace\f48(361187192, 8);
namespace\__trap();
B1814:
namespace\f48(1976400506, 380);
namespace\__trap();
B1813:
namespace\f48(1976400506, 508);
namespace\__trap();
B1812:
namespace\f48(1976400506, 852);
namespace\__trap();
B1811:
namespace\__storeF64($l2 + 632, $l45);
B1810:
$l7 = 0.0;
B1809:
$t726 = namespace\__loadF64($l2 + 632);
namespace\__storeF64($l2 + 632, $l7 + $t726);
$l45 = 0.0;
if ((((namespace\__loadI328U($l19 + 3076)) !== 6))) { goto B2400; }
$l45 = 0.0;
if ((((namespace\__loadI328U((($l14 + 1704) & 0xFFFFFFFF))) === 0))) { goto B2400; }
$l45 = 0.0;
if ((((namespace\__loadI328U((($l14 + 1656) & 0xFFFFFFFF))) === 0))) { goto B2400; }
$t733 = namespace\__loadF64($l20 + 16);
$l7 = $l35 + ($l38 + $t733);
$l45 = (($l40 > ($l7 + (0.001)))) ? (($l40 - $l7) * (0.5)) : (0.0);
B2400:
$t734 = namespace\__loadF64($l2 + 128);
$l7 = $l6 + $t734;
$l29 = ((int)((($l15 & 255) !== 0))) & ((int)(($l45 == (0.0))));
if (($l29)) { goto B2419; }
$l50 = $l45 + ($l38 + $l7);
goto B2418;
B2419:
$t736 = namespace\__loadF64($l20 + 16);
$l50 = (($l46 + $l7) - $l35) - $t736;
B2418:
if ((((namespace\__loadI64($l2 + 376)) === 0))) { goto B2429; }
if (((F1231::run($l0, $l3, $l4)) & 1)) { goto B2433; }
$l39 = (namespace\__loadI64($l2 + 328));
$l21 = (namespace\__loadI32($l2 + 320));
goto B2429;
B2433:
$l39 = (namespace\__loadI64($l2 + 328));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B2444; }
$l32 = 0.0;
$l21 = (namespace\__loadI32($l2 + 320));
$l20 = ($l21 + ((($l25 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadF64($l20 + 16));
$l33 = 0.0;
if (((((int)(($l38 >= (0.0)))) === 0))) { goto B2456; }
$l33 = $l38;
if ((($l38 != (0.0)))) { goto B2456; }
$l33 = 0.0;
B2456:
$l7 = (namespace\__loadF64($l20 + 24));
$l33 = $l8 + $l33;
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B2467; }
$l32 = $l35;
if ((($l35 != (0.0)))) { goto B2467; }
$l32 = 0.0;
B2467:
$l40 = (($l7 < (0.01))) ? (0.01) : ((($l7 != $l7)) ? (0.01) : $l7);
$t752 = namespace\__loadI32($l2 + 368);
$l12 = (namespace\__loadI64($l2 + 376));
$l19 = (($l12 === 0)) ? 1299584 : $t752;
$l51 = $l33 + $l32;
$l10 = (namespace\__loadF64($l2 + 128));
$l47 = $l10 + (0.001);
$l52 = (namespace\__loadF64($l2 + 160));
$l53 = ($l10 + $l52) + (-0.001);
$l32 = $l6 + $l10;
$l34 = $l46 + $l32;
$l7 = (namespace\__loadF64($l2 + 632));
$l22 = 0;
$l20 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B2443; }
$l8 = $l40 + $l7;
F1003::run(($l9 + 64) & 0xFFFFFFFF, $l19, $l12, $l10, $l52, $l7, $l8);
$l34 = (namespace\__loadF64($l9 + 72));
$l32 = (namespace\__loadF64($l9 + 64));
$l33 = $l34 - $l32;
if (((((int)(($l32 <= $l47))) === 0))) { goto B2505; }
if ((($l34 >= $l53))) { goto B2443; }
if (((((int)((($l33 + (0.5)) >= $l51))) === 0))) { goto B2504; }
goto B2443;
B2505:
if (((($l33 + (0.5)) >= $l51))) { goto B2443; }
B2504:
$l33 = $l7 + (0.001);
$l7 = (F1461::run($l19, $l12, $l7, $l8));
if ((($l7 <= $l33))) { goto B2443; }
namespace\__storeF64($l2 + 632, $l7);
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l22 = 1;
continue 1;
}
B2444:
namespace\f48(1976400506, 1031);
namespace\__trap();
B2443:
if (((($l22 & 1) === 0))) { goto B2429; }
if ((((namespace\__loadI328U((($l14 + 1488) & 0xFFFFFFFF))) === 0))) { goto B2537; }
if ((((namespace\__loadI328U((($l14 + 1704) & 0xFFFFFFFF))) === 0))) { goto B2537; }
if (((namespace\__loadI328U((($l14 + 1656) & 0xFFFFFFFF))))) { goto B2536; }
B2537:
$l7 = $l34 - $l32;
if (((((int)(((\abs(($l7 - $l46))) > (0.5)))) === 0))) { goto B2536; }
$t774 = namespace\__loadF64($l2 + 152);
F508::run(($l9 + 496) & 0xFFFFFFFF, $l0, $l1, $l3, $l7, $t774, ($l2 + 296) & 0xFFFFFFFF, 0, 0.0);
$t775 = namespace\__loadI64($l0 + 3160);
$l14 = (namespace\__loadI32($l9 + 584));
if ((!(($l14 ^ \PHP_INT_MIN) < ($t775 ^ \PHP_INT_MIN)))) { goto B2535; }
$l12 = (namespace\__loadI64($l2 + 328));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B2534; }
$l14 = ((namespace\__loadI32($l0 + 3152)) + ((($l14 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l38 = (namespace\__loadF64($l14 + 24));
$l35 = (namespace\__loadF64($l14 + 8));
$l14 = (namespace\__loadI32($l2 + 320));
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B2570; }
namespace\__store24($l9 + 800, 0, $l12, $l14);
namespace\f528(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l14 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 320, (namespace\__loadI64($l9 + 816)), $l12, $l14);
B2570:
$l14 = ($l14 + ((($l25 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t789 = namespace\__loadI32((($l14 + 32) & 0xFFFFFFFF));
$t790 = namespace\__loadI64((($l14 + 40) & 0xFFFFFFFF));
$t791 = namespace\__loadI64((($l14 + 48) & 0xFFFFFFFF));
namespace\f442($t789, $t790, $t791);
namespace\__copy($__bloodpdfEngineM, $l14, ($l9 + 496) & 0xFFFFFFFF, 112);
$l39 = (namespace\__loadI64($l2 + 328));
B2536:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B2533; }
$l21 = (namespace\__loadI32($l2 + 320));
$t795 = namespace\__loadF64((($l21 + ((($l25 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16);
$l50 = ($l29) ? (($l34 - $l35) - $t795) : ($l45 + ($l32 + $l38));
goto B2429;
B2535:
namespace\f48(1976400506, 1211);
namespace\__trap();
B2534:
namespace\f48(1976400506, 1229);
namespace\__trap();
B2533:
namespace\f48(1976400506, 1238);
namespace\__trap();
B2429:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B2617; }
$t797 = namespace\__loadF64($l2 + 632);
$l14 = (($l25 * 112) & 0xFFFFFFFF);
$l20 = ($l21 + $l14) & 0xFFFFFFFF;
$t798 = namespace\__loadF64($l20 + 8);
$l7 = $t797 - $t798;
$t799 = namespace\__loadF64($l20);
$l32 = $l50 - $t799;
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B2627; }
namespace\__store24($l9 + 800, 0, $l39, $l21);
namespace\f528(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
$l21 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 320, (namespace\__loadI64($l9 + 816)), $l12, $l21);
B2627:
F580::run($l0, ($l21 + $l14) & 0xFFFFFFFF, $l32, $l7);
$t805 = namespace\__loadI64($l2 + 608);
$t806 = namespace\__loadI64($l2 + 616);
F2169::run($l0, $t805, $t806, $l32, $l7);
$l12 = (namespace\__loadI64($l2 + 328));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B2616; }
$t809 = namespace\__loadF64($l2 + 152);
$l7 = ((namespace\__loadI328U($l2 + 192))) ? $t809 : (-1.0);
$l14 = (namespace\__loadI32($l2 + 320));
$l32 = (namespace\__loadF64($l2 + 160));
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B2661; }
namespace\__store24($l9 + 800, 0, $l12, $l14);
namespace\f528(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l14 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 320, (namespace\__loadI64($l9 + 816)), $l12, $l14);
B2661:
$l20 = (($l25 * 112) & 0xFFFFFFFF);
F960::run($l0, ($l14 + $l20) & 0xFFFFFFFF, $l32, $l7, (int)((($l15 & 255) !== 0)));
$t818 = namespace\__loadI64($l2 + 328);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t818 ^ \PHP_INT_MIN)))) { goto B2615; }
$l7 = (namespace\__loadF64((((namespace\__loadI32($l2 + 320)) + $l20) & 0xFFFFFFFF) + 24));
namespace\__storeI328($l2 + 739, 1);
namespace\__storeI3216($l2 + 736, 257);
namespace\__storeI328($l2 + 742, 0);
namespace\__storeF64($l2 + 528, $l48);
namespace\__storeF64($l2 + 520, $l49);
$t822 = namespace\__loadF64($l2 + 632);
namespace\__storeF64($l2 + 632, $l7 + $t822);
goto B56;
B2617:
namespace\f48(1976400506, 1267);
namespace\__trap();
B2616:
namespace\f48(1976400506, 1315);
namespace\__trap();
B2615:
namespace\f48(1976400506, 1327);
namespace\__trap();
B1808:
$l8 = $l10 + $l34;
if ((($l33 > $l8))) { goto B2706; }
if ((($l8 != $l8))) { goto B2706; }
if ((($l33 == $l8))) { goto B2712; }
$l33 = $l8;
goto B2706;
B2712:
$l33 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l33))[1]))))[1];
B2706:
$t826 = namespace\__loadF64($l2 + 128);
$l8 = $l6 + $t826;
if (((($l15 & 255) === 0))) { goto B2723; }
$t828 = namespace\__loadF64($l20 + 16);
$l34 = (($l46 + $l8) - $l35) - $t828;
goto B2722;
B2723:
$l34 = $l38 + $l8;
B2722:
$t829 = namespace\__loadF64($l20 + 8);
$l8 = $l33 - $t829;
$t830 = namespace\__loadF64($l20);
$l34 = $l34 - $t830;
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B2736; }
namespace\__store24($l9 + 800, 0, $l39, $l21);
namespace\f528(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
$l21 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 320, (namespace\__loadI64($l9 + 816)), $l12, $l21);
B2736:
F580::run($l0, ($l21 + ((($l25 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l34, $l8);
$t836 = namespace\__loadI64($l2 + 608);
$t837 = namespace\__loadI64($l2 + 616);
F2169::run($l0, $t836, $t837, $l34, $l8);
$l12 = (namespace\__loadI64($l2 + 328));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B55; }
$t840 = namespace\__loadF64($l2 + 152);
$l8 = ((namespace\__loadI328U($l2 + 192))) ? $t840 : (-1.0);
$l14 = (namespace\__loadI32($l2 + 320));
$l34 = (namespace\__loadF64($l2 + 160));
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B2770; }
namespace\__store24($l9 + 800, 0, $l12, $l14);
namespace\f528(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l14 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 320, (namespace\__loadI64($l9 + 816)), $l12, $l14);
B2770:
F960::run($l0, ($l14 + ((($l25 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l34, $l8, (int)((($l15 & 255) !== 0)));
namespace\__storeF64($l2 + 632, $l33 - ($l32 + $l7));
F1278::run(($l9 + 112) & 0xFFFFFFFF, $l32, $l7, $l49, $l48);
$l7 = (namespace\__loadF64($l9 + 112));
$l32 = (namespace\__loadF64($l9 + 120));
namespace\__storeI328($l2 + 742, 1);
namespace\__storeI328($l2 + 737, 1);
namespace\__storeF64($l2 + 528, $l32);
namespace\__storeF64($l2 + 520, $l7);
if ((($l11 === 0))) { goto B56; }
namespace\__storeI328($l2 + 739, 1);
namespace\__storeI328($l2 + 736, 1);
B56:
$__bloodpdfEngineG0 = ($l9 + 1776) & 0xFFFFFFFF;
return;
B55:
namespace\f48(1976400506, 703);
namespace\__trap();
}
}
