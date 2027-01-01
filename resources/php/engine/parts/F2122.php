<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2122 {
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
$l9 = ($__bloodpdfEngineG0 - 1776) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = (namespace\__loadF64($l2 + 576));
$l11 = (int)(($l7 > ($l10 + (0.0001))));
if ((($l11 === 0))) { goto B45; }
namespace\__storeF64($l2 + 576, $l7);
B45:
$l12 = (namespace\__loadI64($l2 + 272));
if ((($l12 === 0))) { goto B53; }
$l13 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
if ((((namespace\__loadI328U($l0 + 4692)) !== 1))) { goto B96; }
$l14 = ($l13 & 0xFFFFFFFF);
$l15 = (namespace\__loadI32($l2 + 264));
if ((((namespace\__loadI64($l2 + 280)) !== 0))) { goto B103; }
namespace\__store24($l9 + 800, 0, $l12, $l15);
namespace\f519(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 264, (namespace\__loadI64($l9 + 816)), $l12, $l15);
B103:
$l12 = (F148::run(($l15 + ((($l14 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l0 + 4104) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l0 + 4112));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B92; }
$l15 = (namespace\__loadI32($l0 + 4104));
if ((((namespace\__loadI64($l0 + 4120)) !== 0))) { goto B130; }
namespace\__store24($l9 + 800, 0, $l16, $l15);
namespace\f149(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l16 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l0 + 4104, (namespace\__loadI64($l9 + 816)), $l16, $l15);
B130:
$l14 = ($l12 & 0xFFFFFFFF);
$l15 = ($l15 + ((($l14 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328((($l15 + 643) & 0xFFFFFFFF), 0);
namespace\__storeI3216((($l15 + 641) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l15 + 644) & 0xFFFFFFFF), $l3);
namespace\__storeI328((($l15 + 640) & 0xFFFFFFFF), 1);
F1171::run(($l9 + 632) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI328U($l9 + 632)) !== 1))) { goto B93; }
$l16 = (namespace\__loadI64($l0 + 4112));
if (((($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B95; }
namespace\f48(1976400506, 56);
namespace\__trap();
B96:
if ((((namespace\__loadI328U($l0 + 4695)) !== 1))) { goto B166; }
if (((((namespace\__loadI328U($l0 + 4696)) & 1) === 0))) { goto B166; }
$l14 = ($l13 & 0xFFFFFFFF);
$l15 = (namespace\__loadI32($l2 + 264));
if ((((namespace\__loadI64($l2 + 280)) !== 0))) { goto B176; }
namespace\__store24($l9 + 800, 0, $l12, $l15);
namespace\f519(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 264, (namespace\__loadI64($l9 + 816)), $l12, $l15);
B176:
$l12 = (F148::run(($l15 + ((($l14 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l0 + 4104) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l0 + 4112));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B91; }
$l15 = (namespace\__loadI32($l0 + 4104));
if ((((namespace\__loadI64($l0 + 4120)) !== 0))) { goto B203; }
namespace\__store24($l9 + 800, 0, $l16, $l15);
namespace\f149(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l16 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l0 + 4104, (namespace\__loadI64($l9 + 816)), $l16, $l15);
B203:
$l15 = ($l15 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
namespace\__storeI328((($l15 + 643) & 0xFFFFFFFF), 0);
namespace\__storeI3216((($l15 + 641) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l15 + 644) & 0xFFFFFFFF), $l3);
namespace\__storeI328((($l15 + 640) & 0xFFFFFFFF), 1);
B166:
F1171::run(($l9 + 608) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI328U($l9 + 608)) !== 1))) { goto B93; }
$l12 = (namespace\__loadI64($l2 + 272));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B89; }
$l7 = (namespace\__loadF64($l9 + 616));
$l15 = (namespace\__loadI32($l2 + 264));
$l14 = ($l13 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 280)) !== 0))) { goto B241; }
namespace\__store24($l9 + 800, 0, $l12, $l15);
namespace\f519(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 264, (namespace\__loadI64($l9 + 816)), $l12, $l15);
B241:
$l12 = (F148::run(($l15 + ((($l14 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l0 + 4104) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l0 + 4112));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B90; }
$l15 = (namespace\__loadI32($l0 + 4104));
if ((((namespace\__loadI64($l0 + 4120)) !== 0))) { goto B268; }
namespace\__store24($l9 + 800, 0, $l16, $l15);
namespace\f149(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l16 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l0 + 4104, (namespace\__loadI64($l9 + 816)), $l16, $l15);
B268:
$l15 = ($l15 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
goto B94;
B95:
$l7 = (namespace\__loadF64($l9 + 640));
$l15 = (namespace\__loadI32($l0 + 4104));
if ((((namespace\__loadI64($l0 + 4120)) !== 0))) { goto B294; }
namespace\__store24($l9 + 800, 0, $l16, $l15);
namespace\f149(($l9 + 800) & 0xFFFFFFFF, $l16, $l16, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l0 + 4104, (namespace\__loadI64($l9 + 816)), $l12, $l15);
B294:
$l15 = ($l15 + ((($l14 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
B94:
namespace\__storeF64((($l15 + 632) & 0xFFFFFFFF), $l7);
B93:
$t71 = namespace\__loadI328U($l2 + 696);
$t72 = namespace\__loadI328U($l0 + 4696);
namespace\__storeI328($l0 + 4696, ($t71 | $t72) & 1);
if (((($l4 & 255) === 18))) { goto B320; }
$l17 = $l3;
goto B59;
B320:
$l12 = (namespace\__loadI64($l2 + 272));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B88; }
$l18 = (namespace\__loadI32($l2 + 264));
$l15 = (namespace\__loadI32($l2 + 648));
if ((((namespace\__loadI64($l2 + 280)) !== 0))) { goto B334; }
namespace\__store24($l9 + 800, 0, $l12, $l18);
namespace\f519(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l18 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 264, (namespace\__loadI64($l9 + 816)), $l12, $l18);
B334:
$l19 = (namespace\__loadI328U($l2 + 687));
namespace\__storeI64($l9 + 728, 0);
namespace\__storeI64($l9 + 736, 0);
namespace\__storeI64($l9 + 744, 0);
namespace\__storeI64($l9 + 751, 0);
$l14 = 0;
$t84 = namespace\__loadI64($l0 + 2432);
$l17 = $l3;
if ((!(($l17 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN)))) { goto B360; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B360:
$t88 = namespace\__loadI64($l0 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t88 ^ \PHP_INT_MIN)))) { goto B87; }
$l20 = (namespace\__loadI32($l0 + 728));
$l12 = (F2030::run(($l0 + 2496) & 0xFFFFFFFF, $l3, 1239632));
if (((($l12 & 255) !== 1))) { goto B374; }
namespace\__storeI6432($l2 + 652, (($l12 >> 32) & 4294967295));
B374:
$l21 = (namespace\__loadI32($l2 + 652));
$l22 = ($l21 + $l15) & 0xFFFFFFFF;
if (((((int)((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < namespace\__s32(0)))) !== ((int)((($l22 >= 0x80000000 ? $l22 - 0x100000000 : $l22) < ($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21))))))) { goto B86; }
$l15 = ($l20 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = (namespace\__loadI328U($l15 + 3068));
namespace\__storeI32($l2 + 652, $l22);
if (((namespace\__loadI328U($l15 + 3069)))) { goto B59; }
F587::run(($l9 + 488) & 0xFFFFFFFF, ($l0 + 1752) & 0xFFFFFFFF, $l3);
$t98 = namespace\__loadI64($l0 + 736);
$l12 = (namespace\__loadI64($l9 + 488));
$l14 = ((($l12 & 255) === 0)) ? $l14 : ((((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF));
if ((!(($l14 ^ \PHP_INT_MIN) < ($t98 ^ \PHP_INT_MIN)))) { goto B85; }
$l23 = (int)(($l20 !== 4));
$l24 = $l19 & 255;
$l25 = ((namespace\__loadI32($l0 + 728)) + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l26 = (namespace\__loadI328U($l25 + 3086));
$t103 = namespace\__loadI32($l25 + 1952);
$t104 = namespace\__loadI64((($l25 + 1960) & 0xFFFFFFFF));
$t105 = namespace\__loadI3216U($l25 + 3012);
$t106 = namespace\__loadI328U($l25 + 3049);
$l27 = (F1176::run($l1, $t103, $t104, $t105, $t106, 100.0));
$l28 = (namespace\__loadI32($l25 + 3028));
namespace\__storeI32($l9 + 1532, $l28);
$l22 = (namespace\__loadI328U($l25 + 3103));
$l29 = (namespace\__loadI328U($l25 + 3102));
$l7 = (namespace\__loadF64($l25 + 2808));
$l30 = (namespace\__loadI328U($l15 + 3104));
$l31 = ($l18 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t113 = namespace\__loadI32($l0 + 4104);
$l12 = (namespace\__loadI64($l0 + 4112));
F459::run(($l9 + 1496) & 0xFFFFFFFF, $l31, ($l0 + 3024) & 0xFFFFFFFF, (($l12 === 0)) ? 1299392 : $t113, $l12);
$l32 = (F117::run($l1, $l27, $l7));
$t116 = F118::run($l1, $l27, $l7);
$l33 = -$t116;
$l34 = (F1177::run($l1, $l27, $l25));
$l14 = 0;
if ((($l27 < 14))) { goto B435; }
$t119 = namespace\__loadI64($l1 + 32);
$l14 = (int)(namespace\__ltu64(((($l27 + 4294967282) & 0xFFFFFFFF)), $t119));
B435:
$l18 = ($l23) ? $l20 : $l19;
$l23 = (int)(($l24 === 21));
F141::run(($l9 + 472) & 0xFFFFFFFF, $l14, $l34, $l32, $l33);
$l33 = (namespace\__loadF64($l9 + 472));
$l19 = ($l0 + 2776) & 0xFFFFFFFF;
$t121 = namespace\__loadI64($l0 + 4112);
$t122 = namespace\__loadI32($l0 + 728);
$l12 = (namespace\__loadI64($l0 + 736));
F1369::run(($l9 + 456) & 0xFFFFFFFF, $l31, $l19, $t121, (($l12 === 0)) ? 1299392 : $t122, $l12, 0);
$l12 = (namespace\__loadI64($l15 + 2016));
namespace\__storeI64($l9 + 1488, $l12);
namespace\__storeI64($l9 + 1472, (namespace\__loadI64($l15 + 2000)));
namespace\__storeI64($l9 + 1480, (namespace\__loadI64($l15 + 2008)));
$l35 = (namespace\__loadF64($l9 + 1504));
$l33 = $l32 + ($l33 + $l35);
$l16 = (namespace\__loadI64($l9 + 456));
$l24 = (int)(($l16 === 0));
$l34 = (namespace\__loadF64($l9 + 464));
if ((($l12 > 0))) { goto B468; }
if ((($l12 !== -5764607523034234880))) { goto B467; }
B468:
namespace\f73(($l9 + 1472) & 0xFFFFFFFF);
B467:
$l14 = ($l23) ? $l20 : $l18;
$l34 = ($l24) ? $l33 : $l34;
if (($l26 & 1)) { goto B482; }
$l12 = (namespace\__loadI64($l9 + 1488));
$l36 = ((($l12 >> 56) & 255)) & 31;
$l37 = (namespace\__loadI64($l9 + 1480));
if (((((($l12 < -6917529027641081856)) ? $l36 : $l37) !== 0))) { goto B482; }
if (((($l14 & 255) === 0))) { goto B481; }
B482:
if ((($l16 !== 0))) { goto B495; }
if (((namespace\__loadI328U((($l15 + 1488) & 0xFFFFFFFF))))) { goto B495; }
$t140 = namespace\__loadI32($l15 + 1952);
$t141 = namespace\__loadI64((($l15 + 1960) & 0xFFFFFFFF));
$t142 = namespace\__loadI3216U($l15 + 3012);
$t143 = namespace\__loadI328U($l15 + 3049);
$t144 = F1176::run($l1, $t140, $t141, $t142, $t143, 100.0);
$l33 = (F1177::run($l1, $t144, $l15));
$l38 = (namespace\__loadF64($l9 + 1520));
if (((((int)(($l38 < $l33))) === 0))) { goto B495; }
$t148 = namespace\__loadF64($l31 + 24);
namespace\__storeF64($l31 + 24, ($l33 - $l38) + $t148);
B495:
if (($l26 & 1)) { goto B480; }
$l12 = (namespace\__loadI64($l9 + 1488));
$l36 = ((($l12 >> 56) & 255)) & 31;
$l37 = (namespace\__loadI64($l9 + 1480));
B481:
$l20 = ($l0 + 4104) & 0xFFFFFFFF;
if (((((($l12 < -6917529027641081856)) ? $l36 : $l37) === 0))) { goto B479; }
$t153 = namespace\__loadF64($l9 + 1512);
F1386::run(($l9 + 1424) & 0xFFFFFFFF, $l0, $l1, ($l9 + 1472) & 0xFFFFFFFF, $l7, $l28, (int)((($l30 & 255) !== 0)), $t153, $l34 - $l35, 0);
if ((((namespace\__loadI64($l9 + 1488)) < 1))) { goto B528; }
namespace\f64(($l9 + 1472) & 0xFFFFFFFF);
B528:
if ((((namespace\__loadI328U($l9 + 1424)) === 0))) { goto B478; }
$l16 = (namespace\__loadI64($l9 + 1448));
$l39 = (namespace\__loadI64($l9 + 1440));
$l19 = (namespace\__loadI32($l9 + 1432));
$l36 = (F148::run($l31, $l20));
$l20 = namespace\__mul32((($l36 & 0xFFFFFFFF)), 696);
$l12 = $l39;
$l15 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B76; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 800) & 0xFFFFFFFF, $l15, 624);
if ((($l16 !== 0))) { goto B553; }
F1866::run(($l9 + 800) & 0xFFFFFFFF);
B553:
$l37 = (namespace\__loadI64($l0 + 4112));
if ((!(($l36 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B84; }
$l14 = (namespace\__loadI32($l0 + 4104));
if ((((namespace\__loadI64($l0 + 4120)) !== 0))) { goto B564; }
namespace\__store24($l9 + 1752, 0, $l37, $l14);
namespace\f149(($l9 + 1752) & 0xFFFFFFFF, $l37, $l37, 2057787771);
$l14 = (namespace\__loadI32($l9 + 1752));
$l37 = (namespace\__loadI64($l9 + 1760));
namespace\__store24($l0 + 4104, (namespace\__loadI64($l9 + 1768)), $l37, $l14);
B564:
$t172 = namespace\f74(((($l14 + $l20) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, 624, 2263002861);
namespace\__copy($__bloodpdfEngineM, $t172, ($l9 + 800) & 0xFFFFFFFF, 624);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l15 = ($l15 + 624) & 0xFFFFFFFF;
continue 1;
}
B480:
if ((((namespace\__loadI64($l9 + 1488)) < 1))) { goto B590; }
namespace\f64(($l9 + 1472) & 0xFFFFFFFF);
B590:
$l15 = ((namespace\__loadI32($l0 + 4628)) + 1) & 0xFFFFFFFF;
if ((($l15 === 0))) { goto B82; }
$l12 = (namespace\__loadI64($l0 + 4304));
namespace\__storeI32($l9 + 828, $l15);
namespace\__storeI32($l9 + 824, $l21);
namespace\__store24($l9 + 800, 0, 9, 1055424);
$l15 = ($l0 + 4296) & 0xFFFFFFFF;
F1720::run($l15, ($l9 + 800) & 0xFFFFFFFF);
$t178 = namespace\__loadI32($l25 + 2144);
$l16 = (namespace\__loadI64($l25 + 2152));
F1198::run(($l9 + 312) & 0xFFFFFFFF, $l0, $l25, (($l16 === 0)) ? 1299392 : $t178, $l16, $l3);
namespace\__storeI64($l9 + 776, (namespace\__loadI64($l9 + 328)));
namespace\__storeI64($l9 + 768, (namespace\__loadI64($l9 + 320)));
namespace\__storeI64($l9 + 760, (namespace\__loadI64($l9 + 312)));
F1404::run($l15, $l12);
goto B70;
B479:
if ((($l12 < 1))) { goto B478; }
namespace\f64(($l9 + 1472) & 0xFFFFFFFF);
B478:
if (((((($l14 + 4294967295) & 0xFFFFFFFF) & 255) > 2))) { goto B627; }
$l33 = 1.0;
$l38 = \floor((($l32 * (1.3333333333333333)) + (0.5)));
$l32 = \floor(((namespace\__fdiv($l38, (3.0))) + (0.5)));
if ((($l32 < (1.0)))) { goto B631; }
if ((($l32 != $l32))) { goto B631; }
$l33 = $l32;
if ((($l32 != (1.0)))) { goto B631; }
$l33 = 1.0;
B631:
$l32 = (namespace\__loadF64($l9 + 1512));
$l12 = (F148::run($l31, $l20));
$l16 = (namespace\__loadI64($l0 + 4112));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B83; }
$l40 = (\floor((((($l7 * (1.3333333333333333)) * (0.625)) + (7.0)) + (0.5)))) * (0.75);
$t192 = $l40 + $l32;
$l32 = $l33 * (0.75);
$l7 = $l32 * (0.5);
$l40 = ($l30 & 255) ? ($t192 - $l7) : ($l7 - $l40);
$l33 = $l7 + (($l34 - $l35) - (((\floor((namespace\__fdiv($l38, (6.0))))) + $l33) * (0.75)));
$l15 = (namespace\__loadI32($l0 + 4104));
$l20 = ($l12 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 4120)) !== 0))) { goto B660; }
namespace\__store24($l9 + 1752, 0, $l16, $l15);
namespace\f149(($l9 + 1752) & 0xFFFFFFFF, $l16, $l16, 2057787771);
$l15 = (namespace\__loadI32($l9 + 1752));
$l12 = (namespace\__loadI64($l9 + 1760));
namespace\__store24($l0 + 4104, (namespace\__loadI64($l9 + 1768)), $l12, $l15);
B660:
F1399::run(((($l15 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, $l14, $l40, $l33, $l7, $l32, $l28);
goto B59;
B627:
$l12 = (namespace\__loadI64((($l15 + 2640) & 0xFFFFFFFF)));
$t200 = namespace\__loadI64((($l15 + 2632) & 0xFFFFFFFF));
$l20 = (int)(($l12 < -6917529027641081856));
$l36 = ($l20) ? (((($l12 >> 56) & 255)) & 31) : $t200;
if ((($l36 === 0))) { goto B682; }
$t202 = namespace\__loadI32($l15 + 2624);
$l20 = ($l20) ? (($l15 + 2624) & 0xFFFFFFFF) : $t202;
$l12 = (namespace\__loadI64($l0 + 2456));
$t204 = namespace\__loadI32($l0 + 2448);
$l15 = ((((namespace\__mul32((($l12 & 0xFFFFFFFF)), 120)) + ((($l12 === 0)) ? 1299392 : $t204)) & 0xFFFFFFFF) + 4294967176) & 0xFFFFFFFF;
$l18 = ($l36 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B700; }
$l16 = (namespace\__loadI64((($l15 + 16) & 0xFFFFFFFF)));
$t207 = namespace\__loadI64((($l15 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l16 < -6917529027641081856));
if ((((($l14) ? (((($l16 >> 56) & 255)) & 31) : $t207) !== $l36))) { goto B706; }
$t209 = namespace\__loadI32($l15);
if ((((namespace\f21(($l14) ? $l15 : $t209, $l20, $l18)) === 0))) { goto B705; }
B706:
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l15 = ($l15 + 4294967176) & 0xFFFFFFFF;
continue 1;
B705:
break;
}
$l12 = (namespace\__loadI64((($l15 + 56) & 0xFFFFFFFF)));
if ((($l12 === 0))) { goto B700; }
$l14 = ($l12 & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l15 + 40));
$t215 = namespace\__loadI64($l15 + 32);
$l20 = (int)(($l16 < -6917529027641081856));
$l16 = namespace\__add64((($l20) ? (((($l16 >> 56) & 255)) & 31) : $t215), -5);
if ((((5 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B698; }
$t217 = namespace\__loadI32($l15 + 24);
$l20 = ($l20) ? (($l15 + 24) & 0xFFFFFFFF) : $t217;
$t218 = ($l16 & 0xFFFFFFFF);
if ($t218 === 0) { goto B741; } elseif ($t218 === 1) { goto B699; } elseif ($t218 === 2) { goto B738; } elseif ($t218 === 3) { goto B740; } elseif ($t218 === 4) { goto B698; } elseif ($t218 === 5) { goto B739; } else { goto B741; }
B741:
$t219 = namespace\__loadI6432U((($l20 + 1) & 0xFFFFFFFF));
$t220 = namespace\__loadI6432U($l20);
if ((((($t219 << (32 & 63)) | $t220) !== 7234320770509859174))) { goto B698; }
if (((($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) < namespace\__s32(1)))) { goto B700; }
if (((($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) > ($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14)))) { goto B700; }
$l14 = ($l21 + 4294967295) & 0xFFFFFFFF;
if ((!(($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B81; }
$l14 = ((namespace\__loadI32($l15 + 48)) + ((($l14 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l14)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l14 + 8)));
$l12 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l9 + 1600, $l12);
if ((($l12 > 0))) { goto B765; }
if ((($l12 !== -5764607523034234880))) { goto B71; }
B765:
namespace\f73(($l9 + 1584) & 0xFFFFFFFF);
goto B71;
B740:
if ((((namespace\__loadI64($l20)) !== 7163375907957995891))) { goto B698; }
if (((($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) < namespace\__s32(1)))) { goto B700; }
if ((($l14 === 0))) { goto B80; }
namespace\__zero24($l9 + 800);
$l18 = ($l21 + 4294967295) & 0xFFFFFFFF;
$l21 = namespace\__divs32($l18, $l14);
$l20 = (($l21 | ((($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) >> (31 & 31)) & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
$l14 = ($l18 - (namespace\__mul32($l21, $l14))) & 0xFFFFFFFF;
$l36 = $l14;
$l18 = (($l14 * 24) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B790; }
if ((!(($l36 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B79; }
$l14 = ((namespace\__loadI32($l15 + 48)) + $l18) & 0xFFFFFFFF;
$t238 = namespace\__loadI32($l14);
$l16 = (namespace\__loadI64($l14 + 16));
$l21 = (int)(($l16 < -6917529027641081856));
$t240 = namespace\__loadI64($l14 + 8);
namespace\f98(($l9 + 800) & 0xFFFFFFFF, ($l21) ? $l14 : $t238, ($l21) ? (((($l16 >> 56) & 255)) & 31) : $t240);
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
B790:
$l14 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
F682::run(($l9 + 408) & 0xFFFFFFFF, (($l12 === 0)) ? 1299392 : $l14, $l12);
namespace\__storeI64($l9 + 1600, (namespace\__loadI64($l9 + 424)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l9 + 416)));
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l9 + 408)));
if ((((namespace\__loadI64($l9 + 816)) === 0))) { goto B71; }
namespace\f85($l14);
goto B71;
B739:
if (((namespace\f21($l20, 1060461, 10)))) { goto B698; }
if (((($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) < namespace\__s32(1)))) { goto B700; }
if (((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < namespace\__s32(2)))) { goto B700; }
namespace\__zero24($l9 + 1752);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) < namespace\__s32(1)))) { goto B836; }
$l20 = ($l21 + 4294967295) & 0xFFFFFFFF;
$l21 = namespace\__divu($l20, $l14);
$l20 = ($l20 - (namespace\__mul32($l21, $l14))) & 0xFFFFFFFF;
if ((!(($l20 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B78; }
$l20 = ((namespace\__loadI32($l15 + 48)) + ((($l20 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 1560, (namespace\__loadI64($l20)));
namespace\__storeI64($l9 + 1568, (namespace\__loadI64($l20 + 8)));
$l16 = (namespace\__loadI64($l20 + 16));
namespace\__storeI64($l9 + 1576, $l16);
if ((($l16 > 0))) { goto B856; }
if ((($l16 !== -5764607523034234880))) { goto B855; }
B856:
namespace\f73(($l9 + 1560) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l9 + 1576));
B855:
$t261 = namespace\__loadI32($l9 + 1560);
$t262 = namespace\__loadI32($l9 + 1564);
$t263 = namespace\__loadI64($l9 + 1568);
F324::run(($l9 + 1752) & 0xFFFFFFFF, $t261, $t262, $t263, $l16);
continue 1;
}
B836:
namespace\__zero24($l9 + 1704);
$l36 = (namespace\__loadI64($l9 + 1760));
$l21 = (namespace\__loadI32($l9 + 1752));
$l14 = ((((namespace\__mul32((($l36 & 0xFFFFFFFF)), 24)) + $l21) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
$l12 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B882; }
$t267 = namespace\__loadI32($l14);
$l16 = (namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF)));
$l20 = (int)(($l16 < -6917529027641081856));
$t269 = namespace\__loadI64((($l14 + 8) & 0xFFFFFFFF));
namespace\f98(($l9 + 1704) & 0xFFFFFFFF, ($l20) ? $l14 : $t267, ($l20) ? (((($l16 >> 56) & 255)) & 31) : $t269);
$l14 = ($l14 + 4294967272) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
continue 1;
}
B882:
$t270 = namespace\__loadI64($l9 + 1768);
namespace\f325($l21, $l36, $t270);
$l14 = (namespace\__loadI32($l9 + 1704));
$l12 = (namespace\__loadI64($l9 + 1712));
F682::run(($l9 + 432) & 0xFFFFFFFF, (($l12 === 0)) ? 1299392 : $l14, $l12);
namespace\__storeI64($l9 + 1600, (namespace\__loadI64($l9 + 448)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l9 + 440)));
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l9 + 432)));
if ((((namespace\__loadI64($l9 + 1720)) === 0))) { goto B71; }
namespace\f85($l14);
goto B71;
B738:
$t278 = namespace\__loadI6432U((($l20 + 3) & 0xFFFFFFFF));
$t279 = namespace\__loadI6432U($l20);
if ((((($t278 << (32 & 63)) | $t279) !== 7163382462128420206))) { goto B698; }
if (((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) >= namespace\__s32(2)))) { goto B697; }
B700:
namespace\__storeI64($l9 + 728, 0);
namespace\__storeI64($l9 + 736, 0);
namespace\__storeI64($l9 + 744, 0);
namespace\__storeI64($l9 + 751, 0);
F1686::run(($l9 + 360) & 0xFFFFFFFF, 4, $l21);
namespace\__storeI64($l9 + 776, (namespace\__loadI64($l9 + 376)));
namespace\__storeI64($l9 + 768, (namespace\__loadI64($l9 + 368)));
namespace\__storeI64($l9 + 760, (namespace\__loadI64($l9 + 360)));
goto B70;
B699:
$t285 = namespace\__loadI6432U((($l20 + 2) & 0xFFFFFFFF));
$t286 = namespace\__loadI6432U($l20);
if ((((($t285 << (32 & 63)) | $t286) === 7163375856585505123))) { goto B72; }
B698:
$l20 = ($l21 + 4294967295) & 0xFFFFFFFF;
if (((($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) < ($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21)))) { goto B73; }
namespace\f45(1377990126, 303);
namespace\__trap();
B697:
if (((($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) > namespace\__s32(4294967295)))) { goto B948; }
if ((($l21 === 2147483648))) { goto B77; }
$l20 = (0 - $l21) & 0xFFFFFFFF;
goto B74;
B948:
$l20 = $l21;
if (($l21)) { goto B74; }
$l14 = (namespace\__loadI32($l15 + 48));
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l14)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l14 + 8)));
$l12 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l9 + 1600, $l12);
if ((($l12 > 0))) { goto B968; }
if ((($l12 !== -5764607523034234880))) { goto B71; }
B968:
namespace\f73(($l9 + 1584) & 0xFFFFFFFF);
goto B71;
B682:
if (((($l14 & 255) === 20))) { goto B75; }
F1686::run(($l9 + 336) & 0xFFFFFFFF, $l14, $l21);
namespace\__storeI64($l9 + 776, (namespace\__loadI64($l9 + 352)));
namespace\__storeI64($l9 + 768, (namespace\__loadI64($l9 + 344)));
namespace\__storeI64($l9 + 760, (namespace\__loadI64($l9 + 336)));
goto B70;
B92:
namespace\f48(1976400506, 43);
namespace\__trap();
B91:
namespace\f48(1976400506, 80);
namespace\__trap();
B90:
namespace\f48(1976400506, 102);
namespace\__trap();
B89:
namespace\f48(1976400506, 99);
namespace\__trap();
B88:
namespace\f48(1976400506, 130);
namespace\__trap();
B87:
namespace\f48(1028893885, 6);
namespace\__trap();
B86:
namespace\f45(1028893885, 42);
namespace\__trap();
B85:
namespace\f48(1028893885, 59);
namespace\__trap();
B84:
namespace\f48(1028893885, 248);
namespace\__trap();
B83:
namespace\f48(1028893885, 365);
namespace\__trap();
B82:
namespace\f45(1028893885, 388);
namespace\__trap();
B81:
namespace\f48(1377990126, 73);
namespace\__trap();
B80:
F46::run(1377990126, 98);
namespace\__trap();
B79:
namespace\f48(1377990126, 119);
namespace\__trap();
B78:
namespace\f48(1377990126, 161);
namespace\__trap();
B77:
namespace\f45(1377990126, 225);
namespace\__trap();
B76:
$l12 = (namespace\__loadI64(0 + 1299160));
$l36 = $l12 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l36 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1)))) | ($l12 & -4294967296));
F330::run($l19, ($l19) ? ((($l16 === 0)) ? $l39 : 0) : $l39, $l16);
namespace\__storeI6432(0 + 1299160, $l12);
goto B59;
B75:
$l12 = (namespace\__loadI64($l15 + 1992));
namespace\__storeI64($l9 + 776, $l12);
namespace\__storeI64($l9 + 768, (namespace\__loadI64($l15 + 1984)));
namespace\__storeI64($l9 + 760, (namespace\__loadI64($l15 + 1976)));
if ((($l12 > 0))) { goto B1051; }
if ((($l12 !== -5764607523034234880))) { goto B70; }
B1051:
namespace\f73(($l9 + 760) & 0xFFFFFFFF);
goto B70;
B74:
namespace\__zero24($l9 + 1680);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) < namespace\__s32(1)))) { goto B1064; }
$l18 = namespace\__divu($l20, $l14);
$l20 = ($l20 - (namespace\__mul32($l18, $l14))) & 0xFFFFFFFF;
if ((!(($l20 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B1063; }
$l20 = ((namespace\__loadI32($l15 + 48)) + ((($l20 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 1536, (namespace\__loadI64($l20)));
namespace\__storeI64($l9 + 1544, (namespace\__loadI64($l20 + 8)));
$l16 = (namespace\__loadI64($l20 + 16));
namespace\__storeI64($l9 + 1552, $l16);
if ((($l16 > 0))) { goto B1083; }
if ((($l16 !== -5764607523034234880))) { goto B1082; }
B1083:
namespace\f73(($l9 + 1536) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l9 + 1552));
B1082:
$t317 = namespace\__loadI32($l9 + 1536);
$t318 = namespace\__loadI32($l9 + 1540);
$t319 = namespace\__loadI64($l9 + 1544);
F324::run(($l9 + 1680) & 0xFFFFFFFF, $t317, $t318, $t319, $l16);
$l20 = $l18;
continue 1;
}
B1064:
namespace\__zero24($l9 + 1656);
if (((($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21) > namespace\__s32(4294967295)))) { goto B1104; }
namespace\f99(($l9 + 1656) & 0xFFFFFFFF, 45);
B1104:
$l36 = (namespace\__loadI64($l9 + 1688));
$l21 = (namespace\__loadI32($l9 + 1680));
$l14 = ((((namespace\__mul32((($l36 & 0xFFFFFFFF)), 24)) + $l21) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
$l12 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B1115; }
$t324 = namespace\__loadI32($l14);
$l16 = (namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF)));
$l20 = (int)(($l16 < -6917529027641081856));
$t326 = namespace\__loadI64((($l14 + 8) & 0xFFFFFFFF));
namespace\f98(($l9 + 1656) & 0xFFFFFFFF, ($l20) ? $l14 : $t324, ($l20) ? (((($l16 >> 56) & 255)) & 31) : $t326);
$l14 = ($l14 + 4294967272) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
continue 1;
}
B1115:
$t327 = namespace\__loadI64($l9 + 1696);
namespace\f325($l21, $l36, $t327);
$l14 = (namespace\__loadI32($l9 + 1656));
$l12 = (namespace\__loadI64($l9 + 1664));
F682::run(($l9 + 384) & 0xFFFFFFFF, (($l12 === 0)) ? 1299392 : $l14, $l12);
namespace\__storeI64($l9 + 1600, (namespace\__loadI64($l9 + 400)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l9 + 392)));
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l9 + 384)));
if ((((namespace\__loadI64($l9 + 1672)) === 0))) { goto B71; }
namespace\f85($l14);
goto B71;
B1063:
namespace\f48(1377990126, 248);
namespace\__trap();
B73:
if ((($l14 === 0))) { goto B1157; }
if ((($l20 !== 2147483648))) { goto B1160; }
if ((($l14 === 4294967295))) { goto B1156; }
B1160:
$l21 = namespace\__rems32($l20, $l14);
$l20 = ($l21 + $l14) & 0xFFFFFFFF;
if (((((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < namespace\__s32(0)))) !== ((int)((($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) < ($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21))))))) { goto B1155; }
if ((($l14 !== 4294967295))) { goto B1170; }
if ((($l20 === 2147483648))) { goto B1154; }
B1170:
$l14 = namespace\__rems32($l20, $l14);
if ((!namespace\__ltu64((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14)), $l12))) { goto B1153; }
$l14 = ((namespace\__loadI32($l15 + 48)) + ((($l14 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l14)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l14 + 8)));
$l12 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l9 + 1600, $l12);
if ((($l12 > 0))) { goto B1188; }
if ((($l12 !== -5764607523034234880))) { goto B71; }
B1188:
namespace\f73(($l9 + 1584) & 0xFFFFFFFF);
goto B71;
B1157:
F46::run(1377990126, 302);
namespace\__trap();
B1156:
namespace\f45(1377990126, 302);
namespace\__trap();
B1155:
namespace\f45(1377990126, 301);
namespace\__trap();
B1154:
namespace\f45(1377990126, 300);
namespace\__trap();
B1153:
namespace\f48(1377990126, 309);
namespace\__trap();
B72:
$l20 = ($l21 + 4294967295) & 0xFFFFFFFF;
if (((($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) >= ($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21)))) { goto B64; }
if ((($l14 === 0))) { goto B65; }
if ((($l20 !== 2147483648))) { goto B1217; }
if ((($l14 === 4294967295))) { goto B66; }
B1217:
$l21 = namespace\__rems32($l20, $l14);
$l20 = ($l21 + $l14) & 0xFFFFFFFF;
if (((((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < namespace\__s32(0)))) !== ((int)((($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) < ($l21 >= 0x80000000 ? $l21 - 0x100000000 : $l21))))))) { goto B67; }
if ((($l14 !== 4294967295))) { goto B1227; }
if ((($l20 === 2147483648))) { goto B68; }
B1227:
$l14 = namespace\__rems32($l20, $l14);
if ((!namespace\__ltu64((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14)), $l12))) { goto B69; }
$l14 = ((namespace\__loadI32($l15 + 48)) + ((($l14 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 1584, (namespace\__loadI64($l14)));
namespace\__storeI64($l9 + 1592, (namespace\__loadI64($l14 + 8)));
$l12 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l9 + 1600, $l12);
if ((($l12 > 0))) { goto B1245; }
if ((($l12 !== -5764607523034234880))) { goto B71; }
B1245:
namespace\f73(($l9 + 1584) & 0xFFFFFFFF);
B71:
namespace\__storeI64($l9 + 1648, (namespace\__loadI64($l9 + 1600)));
namespace\__storeI64($l9 + 1640, (namespace\__loadI64($l9 + 1592)));
namespace\__storeI64($l9 + 1632, (namespace\__loadI64($l9 + 1584)));
namespace\__storeI64($l9 + 1612, 0);
namespace\__storeI32($l9 + 1608, 1098060);
namespace\__storeI64($l9 + 1620, 0);
namespace\__storeI32($l9 + 1628, 0);
namespace\f192(($l15 + 72) & 0xFFFFFFFF, ($l9 + 1608) & 0xFFFFFFFF);
namespace\f192(($l9 + 1632) & 0xFFFFFFFF, ($l9 + 1608) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 1648)) < 1))) { goto B1265; }
namespace\f64(($l9 + 1632) & 0xFFFFFFFF);
B1265:
namespace\f192(($l15 + 96) & 0xFFFFFFFF, ($l9 + 1608) & 0xFFFFFFFF);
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
B70:
$l12 = (namespace\__loadI64($l9 + 776));
namespace\__storeI64($l9 + 1672, $l12);
$l16 = (namespace\__loadI64($l9 + 768));
namespace\__storeI64($l9 + 1664, $l16);
namespace\__storeI64($l9 + 1656, (namespace\__loadI64($l9 + 760)));
if (((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l16) === 0))) { goto B1298; }
if (((($l30 & 255) === 0))) { goto B63; }
$l24 = (namespace\f888(($l9 + 760) & 0xFFFFFFFF, 1244936)) & $l26;
if (($l26 & 1)) { goto B1297; }
if (((((namespace\f888(($l9 + 760) & 0xFFFFFFFF, 1223888)) & 1) === 0))) { goto B1297; }
$l12 = (namespace\__loadI64($l9 + 1672));
$l16 = (($l12 >> 56) & 255);
$l36 = (namespace\__loadI64($l9 + 1664));
$l15 = (int)(($l12 < -6917529027641081856));
if ((namespace\__ltu64((($l15) ? ($l16 & 30) : $l36), 2))) { goto B1297; }
namespace\__storeI32($l9 + 1564, 0);
namespace\__storeI64($l9 + 1576, (($l12 === 0)) ? 0 : -5764607523034234880);
$t382 = namespace\__loadI32($l9 + 1656);
namespace\__storeI32($l9 + 1560, ($l15) ? (($l9 + 1656) & 0xFFFFFFFF) : $t382);
$l12 = ($l15) ? ($l16 & 31) : $l36;
namespace\__storeI64($l9 + 1568, $l12);
namespace\f564(($l9 + 288) & 0xFFFFFFFF, ($l9 + 1560) & 0xFFFFFFFF, 0, (\is_int($v64 = $l12 + -2) ? $v64 : namespace\__add64($l12, -2)), 1, 2057787771);
namespace\__storeI64($l9 + 1768, 0);
namespace\__storeI32($l9 + 1756, 0);
namespace\__storeI32($l9 + 1752, 1089229);
namespace\__storeI64($l9 + 816, (namespace\__loadI64($l9 + 304)));
namespace\__storeI64($l9 + 808, (namespace\__loadI64($l9 + 296)));
namespace\__storeI64($l9 + 800, (namespace\__loadI64($l9 + 288)));
namespace\__storeI64($l9 + 1760, 1);
namespace\f192(($l9 + 800) & 0xFFFFFFFF, ($l9 + 1752) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 1672)) < 1))) { goto B1336; }
namespace\f64(($l9 + 1656) & 0xFFFFFFFF);
B1336:
$l12 = (namespace\__loadI64($l9 + 1768));
$l16 = (namespace\__loadI64($l9 + 1760));
$l15 = (namespace\__loadI32($l9 + 1756));
$l14 = (namespace\__loadI32($l9 + 1752));
goto B60;
B1298:
if ((((namespace\__loadI64($l9 + 1672)) < 1))) { goto B59; }
namespace\f64(($l9 + 1656) & 0xFFFFFFFF);
goto B59;
B1297:
F1034::run(($l9 + 800) & 0xFFFFFFFF, ($l9 + 760) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l9 + 808));
if ((($l16 !== 0))) { goto B1359; }
$l14 = 1098060;
if ((((namespace\__loadI64($l9 + 816)) === 0))) { goto B62; }
namespace\f85((namespace\__loadI6432U($l9 + 800)));
goto B62;
B1359:
$l18 = (namespace\__loadI32($l9 + 800));
F1815::run(($l9 + 1752) & 0xFFFFFFFF, $l18, $l16, 1);
$l12 = (namespace\__loadI64($l9 + 1672));
$t401 = namespace\__loadI64($l9 + 1664);
namespace\f97(($l9 + 1728) & 0xFFFFFFFF, (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t401);
$l20 = ($l18 + 4) & 0xFFFFFFFF;
$l23 = (namespace\__loadI32($l9 + 1752));
$l41 = (namespace\__loadI64($l9 + 1760));
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l41))) { goto B1388; }
$l42 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l15 = ($l23 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64($l15 + 8));
$l37 = (namespace\__loadI64($l15));
if (((namespace\__loadI328U($l15 + 16)) & 1)) { goto B1402; }
$l12 = (\is_int($v64 = $l36 - $l37) ? $v64 : namespace\__sub64($l36, $l37));
$l12 = ((($l36 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? 0 : $l12;
$l36 = (\is_int($v64 = $l16 - $l37) ? $v64 : namespace\__sub64($l16, $l37));
$l36 = ((($l16 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? 0 : $l36;
$l15 = ($l18 + (((($l37 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B1387; }
if ((($l36 === 0))) { goto B1401; }
$t411 = namespace\__loadI32($l15);
F1037::run(($l9 + 1728) & 0xFFFFFFFF, $t411);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
B1402:
namespace\__zero24($l9 + 1704);
namespace\__storeI64($l9 + 1680, 0);
namespace\__storeI64($l9 + 1688, 0);
namespace\__storeI64($l9 + 1696, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l37 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1431; }
$l12 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
$l15 = ($l20 + (((($l37 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 !== $l12))) { goto B1441; }
$l12 = $l36;
goto B1438;
B1441:
if ((!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1400; }
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l14 = (namespace\__loadI32($l15));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
if (((F80::run($l14)) & 1)) { continue 1; }
break;
}
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
B1438:
F802::run(($l9 + 1704) & 0xFFFFFFFF, $l37);
F802::run(($l9 + 1680) & 0xFFFFFFFF, $l12);
$l37 = $l12;
continue 1;
}
B1431:
$l37 = (namespace\__loadI64($l9 + 1712));
$l43 = (\is_int($v64 = $l37 + -1) ? $v64 : namespace\__add64($l37, -1));
$l26 = (namespace\__loadI32($l9 + 1680));
$l44 = (namespace\__loadI64($l9 + 1688));
$l21 = (namespace\__loadI32($l9 + 1704));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l37 === 0))) { goto B1475; }
if ((!(($l43 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN)))) { goto B1399; }
$l37 = (\is_int($v64 = $l37 + -1) ? $v64 : namespace\__add64($l37, -1));
$l15 = ((($l37 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l39 = (namespace\__loadI64((($l21 + $l15) & 0xFFFFFFFF)));
if ((!(($l39 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1398; }
$l36 = (namespace\__loadI64((($l26 + $l15) & 0xFFFFFFFF)));
$l12 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
$l14 = ((($l39 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l15 = ($l20 + $l14) & 0xFFFFFFFF;
$l14 = (F1291::run((namespace\__loadI32((($l18 + $l14) & 0xFFFFFFFF)))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
F1037::run(($l9 + 1728) & 0xFFFFFFFF, $l14);
if ((!(($l12 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { continue 2; }
if ((($l16 === $l12))) { goto B1397; }
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l14 = (namespace\__loadI32($l15));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
break;
}
B1475:
if ((((namespace\__loadI64($l9 + 1696)) === 0))) { goto B1512; }
namespace\f85($l26);
B1512:
$l12 = $l42;
if ((((namespace\__loadI64($l9 + 1720)) === 0))) { continue 1; }
namespace\f85($l21);
goto B1387;
B1401:
namespace\f48(747718083, 44);
namespace\__trap();
B1400:
namespace\f48(747718083, 78);
namespace\__trap();
B1399:
namespace\f48(747718083, 118);
namespace\__trap();
B1398:
namespace\f48(747718083, 125);
namespace\__trap();
B1397:
namespace\f48(747718083, 137);
namespace\__trap();
B1388:
if ((((namespace\__loadI64($l9 + 1768)) === 0))) { goto B1540; }
namespace\f85($l23);
B1540:
if ((((namespace\__loadI64($l9 + 816)) === 0))) { goto B1546; }
namespace\f85($l18);
B1546:
F709::run(($l9 + 264) & 0xFFFFFFFF, ($l9 + 1728) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l9 + 280));
$l16 = (namespace\__loadI64($l9 + 272));
$l14 = (namespace\__loadI32($l9 + 264));
goto B61;
B1387:
$l12 = $l42;
continue 1;
}
B69:
namespace\f48(1377990126, 54);
namespace\__trap();
B68:
namespace\f45(1377990126, 45);
namespace\__trap();
B67:
namespace\f45(1377990126, 46);
namespace\__trap();
B66:
namespace\f45(1377990126, 47);
namespace\__trap();
B65:
F46::run(1377990126, 47);
namespace\__trap();
B64:
namespace\f45(1377990126, 48);
namespace\__trap();
B63:
$l24 = 0;
$l12 = (namespace\__loadI64($l9 + 1672));
$l16 = (namespace\__loadI64($l9 + 1664));
$l15 = (namespace\__loadI32($l9 + 1660));
$l14 = (namespace\__loadI32($l9 + 1656));
goto B60;
B62:
$l16 = 0;
$l12 = 0;
B61:
$l15 = 0;
if ((((namespace\__loadI64($l9 + 1672)) < 1))) { goto B60; }
namespace\f64(($l9 + 1656) & 0xFFFFFFFF);
B60:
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
$l32 = (namespace\__loadF64($l25 + 2824));
if (((((F1376::run($l1, $l27, ($l9 + 1704) & 0xFFFFFFFF)) & 1) === 0))) { goto B1620; }
namespace\f134(($l9 + 1680) & 0xFFFFFFFF, $l27);
namespace\__storeI64($l9 + 1624, (namespace\__loadI64($l9 + 1720)));
namespace\__storeI64($l9 + 1616, (namespace\__loadI64($l9 + 1712)));
namespace\__storeI64($l9 + 1608, (namespace\__loadI64($l9 + 1704)));
$l15 = (namespace\f74(($l9 + 1632) & 0xFFFFFFFF, 24, 2057787771));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l9 + 1624)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l9 + 1616)));
namespace\__storeI64($l15, (namespace\__loadI64($l9 + 1608)));
goto B1619;
B1620:
$l12 = (namespace\__loadI64($l9 + 1720));
$t460 = namespace\__loadI64($l9 + 1712);
$l37 = (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t460;
$l20 = ($l25 + 1960) & 0xFFFFFFFF;
$l36 = 0;
$l15 = 4294967295;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l12 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B1649; }
F120::run(($l9 + 784) & 0xFFFFFFFF, ($l9 + 1704) & 0xFFFFFFFF, $l12);
$l16 = (namespace\__loadI64($l9 + 792));
$t463 = namespace\__loadI32($l25 + 1952);
$t464 = namespace\__loadI64($l20);
$t465 = namespace\__loadI3216U($l25 + 3012);
$t466 = namespace\__loadI328U($l25 + 3049);
$t467 = namespace\__loadI32($l9 + 784);
$l14 = (F1223::run($l1, $l27, $t463, $t464, $t465, $t466, $t467));
if ((($l15 === 4294967295))) { goto B1665; }
if ((($l14 !== $l15))) { goto B1668; }
$l14 = $l15;
goto B1664;
B1668:
namespace\f134(($l9 + 1680) & 0xFFFFFFFF, $l15);
namespace\__storeI32($l9 + 1540, 0);
$l39 = (namespace\__loadI64($l9 + 1720));
namespace\__storeI64($l9 + 1552, (($l39 === 0)) ? 0 : -5764607523034234880);
$t472 = namespace\__loadI32($l9 + 1704);
$l15 = (int)(($l39 < -6917529027641081856));
namespace\__storeI32($l9 + 1536, ($l15) ? (($l9 + 1704) & 0xFFFFFFFF) : $t472);
$t473 = namespace\__loadI64($l9 + 1712);
namespace\__storeI64($l9 + 1544, ($l15) ? (((($l39 >> 56) & 255)) & 31) : $t473);
namespace\f564(($l9 + 216) & 0xFFFFFFFF, ($l9 + 1536) & 0xFFFFFFFF, $l36, $l12, 0, 2057787771);
$l39 = (namespace\__loadI64($l9 + 216));
namespace\__storeI64($l9 + 1608, $l39);
$l36 = (namespace\__loadI64($l9 + 232));
namespace\__storeI64($l9 + 1624, $l36);
$l43 = (namespace\__loadI64($l9 + 224));
namespace\__storeI64($l9 + 1616, $l43);
namespace\__storeI64($l9 + 720, $l36);
namespace\__storeI64($l9 + 704, $l39);
namespace\__storeI64($l9 + 712, $l43);
if ((($l36 > 0))) { goto B1698; }
if ((($l36 !== -5764607523034234880))) { goto B1697; }
B1698:
namespace\f73(($l9 + 704) & 0xFFFFFFFF);
B1697:
if ((($l36 < 1))) { goto B1706; }
namespace\f64(($l9 + 1608) & 0xFFFFFFFF);
B1706:
$t480 = namespace\__loadI32($l9 + 704);
$t481 = namespace\__loadI32($l9 + 708);
$t482 = namespace\__loadI64($l9 + 712);
$t483 = namespace\__loadI64($l9 + 720);
F324::run(($l9 + 1632) & 0xFFFFFFFF, $t480, $t481, $t482, $t483);
B1665:
$l36 = $l12;
B1664:
$l16 = (\is_int($v64 = $l12 + $l16) ? $v64 : namespace\__add64($l12, $l16));
if (((($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B1618; }
$l15 = $l14;
$l12 = $l16;
continue 1;
}
B1649:
if ((($l15 === 4294967295))) { goto B1728; }
if ((!(($l36 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B1727; }
namespace\f134(($l9 + 1680) & 0xFFFFFFFF, $l15);
namespace\__storeI32($l9 + 684, 0);
$l12 = (namespace\__loadI64($l9 + 1720));
namespace\__storeI64($l9 + 696, (($l12 === 0)) ? 0 : -5764607523034234880);
$t488 = namespace\__loadI32($l9 + 1704);
$l15 = (int)(($l12 < -6917529027641081856));
namespace\__storeI32($l9 + 680, ($l15) ? (($l9 + 1704) & 0xFFFFFFFF) : $t488);
$t489 = namespace\__loadI64($l9 + 1712);
namespace\__storeI64($l9 + 688, ($l15) ? (((($l12 >> 56) & 255)) & 31) : $t489);
namespace\f564(($l9 + 240) & 0xFFFFFFFF, ($l9 + 680) & 0xFFFFFFFF, $l36, $l37, 0, 2057787771);
$l16 = (namespace\__loadI64($l9 + 240));
namespace\__storeI64($l9 + 1584, $l16);
$l12 = (namespace\__loadI64($l9 + 256));
namespace\__storeI64($l9 + 1600, $l12);
$l36 = (namespace\__loadI64($l9 + 248));
namespace\__storeI64($l9 + 1592, $l36);
namespace\__storeI64($l9 + 672, $l12);
namespace\__storeI64($l9 + 656, $l16);
namespace\__storeI64($l9 + 664, $l36);
if ((($l12 > 0))) { goto B1757; }
if ((($l12 !== -5764607523034234880))) { goto B1756; }
B1757:
namespace\f73(($l9 + 656) & 0xFFFFFFFF);
B1756:
if ((($l12 < 1))) { goto B1765; }
namespace\f64(($l9 + 1584) & 0xFFFFFFFF);
B1765:
if ((((namespace\__loadI64($l9 + 1720)) < 1))) { goto B1770; }
namespace\f64(($l9 + 1704) & 0xFFFFFFFF);
B1770:
$t498 = namespace\__loadI32($l9 + 656);
$t499 = namespace\__loadI32($l9 + 660);
$t500 = namespace\__loadI64($l9 + 664);
$t501 = namespace\__loadI64($l9 + 672);
F324::run(($l9 + 1632) & 0xFFFFFFFF, $t498, $t499, $t500, $t501);
goto B1619;
B1728:
if ((((namespace\__loadI64($l9 + 1720)) < 1))) { goto B1619; }
namespace\f64(($l9 + 1704) & 0xFFFFFFFF);
goto B1619;
B1727:
if ((((namespace\__loadI64($l9 + 1720)) < 1))) { goto B1619; }
namespace\f64(($l9 + 1704) & 0xFFFFFFFF);
B1619:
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
if ((($l36 === $l12))) { goto B1806; }
if ((($l37 === $l12))) { goto B1617; }
$t512 = namespace\__loadI32($l15);
$t513 = F1187::run($l1, $t512, $l14, $l7, $l32, $l29, $l22);
$l33 = $l33 + $t513;
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l14 = ($l14 + 24) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
}
B1806:
if (((($l30 & 255) === 0))) { goto B1616; }
if (($l24 & 1)) { goto B1824; }
$t516 = F1187::run($l1, $l27, 1244936, $l7, $l32, 0, 0);
$t517 = namespace\__loadF64($l9 + 1496);
$t518 = namespace\__loadF64($l9 + 1512);
$l33 = $t516 + ($t517 + $t518);
goto B1615;
B1824:
$t519 = namespace\__loadF64($l9 + 1496);
$t520 = namespace\__loadF64($l9 + 1512);
$l33 = $t519 + $t520;
goto B1615;
B1618:
namespace\f45(1028893885, 565);
namespace\__trap();
B1617:
namespace\f48(1028893885, 604);
namespace\__trap();
B1616:
$l33 = (namespace\__loadF64($l9 + 1496)) - $l33;
B1615:
$l18 = (namespace\__loadI3216U($l31 + 100));
$l12 = $l18 & 65535;
$l16 = (namespace\__loadI6432U($l31 + 96));
$l39 = (namespace\__loadI64($l0 + 2992));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B1854; }
$t526 = F1160::run($l19, $l16);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
B1854:
$l27 = ($l39 & 0xFFFFFFFF);
$l12 = 0;
$l25 = (($l3 * 28) & 0xFFFFFFFF);
$l15 = $l26;
$l14 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 === $l12))) { goto B1874; }
if ((($l37 !== $l12))) { goto B1873; }
namespace\f48(1028893885, 679);
namespace\__trap();
B1874:
if ((((namespace\__loadI64($l9 + 1696)) === 0))) { goto B1882; }
namespace\f85($l26);
B1882:
namespace\__storeI32($l31 + 96, $l27);
$t531 = namespace\__loadI64($l9 + 1648);
namespace\f325($l21, $l36, $t531);
$l15 = (($l18 & 65535) + ((($l36 & 0xFFFFFFFF)) & 65535)) & 0xFFFFFFFF;
if (((($l15 & 65535) !== $l15))) { goto B1870; }
namespace\__storeI3216($l31 + 100, $l15);
goto B59;
B1873:
$t533 = namespace\__loadI32($l15);
$l20 = (F127::run($l1, $l19, $t533, $l14, $l7, ($l9 + 1532) & 0xFFFFFFFF, $l33, $l34, $l32, 0.0, 1, $l29, $l22, 0));
$t535 = namespace\__loadI64($l0 + 2648);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t535 ^ \PHP_INT_MIN)))) { goto B1900; }
$t538 = namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + $l25) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F106::run($l19, $l20, $t538);
$t539 = namespace\__loadI32($l15);
$t540 = F1187::run($l1, $t539, $l14, $l7, $l32, $l29, $l22);
$l33 = $l33 + $t540;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l14 = ($l14 + 24) & 0xFFFFFFFF;
continue 1;
B1900:
break;
}
namespace\f48(1028893885, 699);
namespace\__trap();
B1870:
namespace\f45(1028893885, 729);
namespace\__trap();
B59:
$l29 = 0;
$l37 = (namespace\__loadI64($l0 + 2432));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B1924; }
$l29 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1924:
$l36 = (namespace\__loadI64($l0 + 736));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1943; }
$l39 = (namespace\__loadI64($l2 + 272));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1942; }
$t549 = namespace\__loadI64($l0 + 3160);
$l21 = (namespace\__loadI32($l2 + 264));
$l25 = ($l13 & 0xFFFFFFFF);
$l20 = ($l21 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32((($l20 + 88) & 0xFFFFFFFF)));
if ((!(($l15 ^ \PHP_INT_MIN) < ($t549 ^ \PHP_INT_MIN)))) { goto B1941; }
$l19 = (namespace\__loadI32($l0 + 728));
$l15 = ((namespace\__loadI32($l0 + 3152)) + ((($l15 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadF64($l15 + 80));
$l35 = (namespace\__loadF64($l15 + 64));
$l38 = (namespace\__loadF64($l15 + 48));
$l40 = (namespace\__loadF64($l15 + 32));
$l45 = (namespace\__loadF64($l15 + 24));
$l46 = (namespace\__loadF64($l15 + 16));
$l34 = (namespace\__loadF64($l15 + 8));
$l47 = (namespace\__loadF64($l15));
if ((((namespace\__loadI328U($l2 + 682)) !== 1))) { goto B1982; }
$l48 = (namespace\__loadF64($l2 + 504));
$l49 = (namespace\__loadF64($l2 + 496));
$l32 = (namespace\__loadF64($l2 + 488));
$l33 = (namespace\__loadF64($l2 + 480));
goto B1981;
B1982:
F1214::run(($l9 + 200) & 0xFFFFFFFF, $l47);
$l32 = (namespace\__loadF64($l9 + 208));
$l33 = (namespace\__loadF64($l9 + 200));
F1214::run(($l9 + 184) & 0xFFFFFFFF, $l46);
$l48 = (namespace\__loadF64($l9 + 192));
$l49 = (namespace\__loadF64($l9 + 184));
B1981:
namespace\__storeI328($l2 + 682, 0);
if ((((namespace\__loadI328U($l2 + 684)) === 0))) { goto B2009; }
$l14 = (namespace\__loadI328U($l2 + 685));
goto B2008;
B2009:
$l22 = ($l36 & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l20 + 40));
$l12 = 0;
$l15 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 !== $l12))) { goto B2025; }
$l12 = $l16;
goto B2022;
B2025:
$l14 = (namespace\__loadI32((((namespace\__loadI32($l20 + 32)) + $l15) & 0xFFFFFFFF)));
if ((($l14 >= $l22))) { goto B1940; }
$l15 = ($l15 + 104) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
if (((namespace\__loadI328U((((($l19 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF))))) { continue 1; }
break;
}
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
B2022:
$l14 = (int)(!(($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)));
B2008:
$l22 = 0;
namespace\__storeI328($l2 + 684, 0);
$l26 = 0;
$l15 = ($l19 + ((($l29 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l15 + 1488) & 0xFFFFFFFF))) === 0))) { goto B2050; }
$t585 = namespace\__loadF64($l2 + 152);
namespace\f552(($l9 + 168) & 0xFFFFFFFF, ($l15 + 1472) & 0xFFFFFFFF, $t585);
$t586 = namespace\__loadI64($l9 + 168);
$t587 = namespace\__loadF64($l9 + 176);
$l26 = ((int)(($t586 === 1))) & (((int)(($t587 <= (0.0001)))) ^ 1);
B2050:
$t588 = namespace\__loadF64($l20 + 24);
if ((((((((((int)(($l40 == (0.0)))) & ((int)(($l38 == (0.0))))) & ((int)(($t588 <= (0.0001))))) & ((int)(($l35 == (0.0))))) & ((int)(($l7 == (0.0))))) & $l14) !== 1))) { goto B2061; }
if (((namespace\__loadI3216U($l20 + 100)))) { goto B2061; }
if (($l4 & 255)) { goto B2061; }
if (((F922::run($l15)) & 1)) { goto B2061; }
if (((namespace\__loadI328U($l15 + 3048)))) { goto B2061; }
if (((namespace\__loadI328U($l15 + 3047)))) { goto B2061; }
if (((namespace\__loadI328U($l15 + 3095)))) { goto B2061; }
$t601 = F528::run(($l0 + 2496) & 0xFFFFFFFF, $l3, 1239320);
if ((($l26 | $t601) & 1)) { goto B2061; }
$t603 = namespace\__loadF64($l2 + 152);
if (((((int)(((namespace\f253(($l15 + 1544) & 0xFFFFFFFF, $t603)) <= (0.0)))) === 0))) { goto B2061; }
$l22 = 1;
B2061:
$l38 = -1.0E+18;
$l14 = (namespace\__loadI328U($l15 + 3088));
if ((($l14 === 0))) { goto B2092; }
$l12 = (namespace\__loadI64($l2 + 320));
if ((($l12 === 0))) { goto B2092; }
if ((((namespace\__loadI328U($l2 + 681)) !== 1))) { goto B2103; }
$t612 = namespace\__loadF64($l2 + 464);
$t613 = namespace\__loadF64($l2 + 472);
F1215::run(($l9 + 152) & 0xFFFFFFFF, $t612, $t613, $l33, $l32);
$l35 = (namespace\__loadF64($l9 + 160));
$l38 = (namespace\__loadF64($l9 + 152));
goto B2102;
B2103:
$l7 = 0.0;
$l35 = $l32;
$l38 = $l33;
if (((($l5 & 1) === 0))) { goto B2101; }
B2102:
$l7 = $l38 + $l35;
B2101:
$l11 = 1;
$t617 = namespace\__loadI32($l2 + 312);
$l7 = $l10 + $l7;
$l38 = (F965::run($t617, $l12, $l14, $l7));
if ((($l38 > ($l7 + (0.0001))))) { goto B2092; }
namespace\__storeF64($l2 + 576, $l10);
$l11 = 0;
$l38 = -1.0E+18;
B2092:
$l14 = 0;
$l29 = (namespace\__loadI32($l2 + 640));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B2136; }
$l14 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l29 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2136:
if ((!(($l14 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1939; }
$l35 = (namespace\__loadF64($l2 + 160));
$l19 = ($l19 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI328U($l19 + 3104));
$l29 = (namespace\__loadI328U($l19 + 3054));
if ((($l29 === 0))) { goto B2152; }
if ((((namespace\__loadI64($l2 + 320)) !== 0))) { goto B2152; }
$l7 = (namespace\__loadF64($l2 + 568));
$l33 = (namespace\__loadF64($l20 + 16));
$t633 = namespace\__loadF64($l2 + 128);
$t634 = namespace\__loadF64($l20);
$l7 = (((($l29 === 1)) ? ((($l35 - $l7) - $l34) - $l33) : ($l45 + $l7)) + $t633) - $t634;
$t635 = namespace\__loadF64($l2 + 136);
$t636 = namespace\__loadF64($l2 + 152);
$l8 = (namespace\__loadF64($l20 + 24));
$t638 = namespace\__loadI328U($l2 + 192);
$l10 = ($l14 & 255) ? (($t638 & 1) ? (($t636 - $l46) - $l8) : $l47) : $l47;
$t639 = namespace\__loadF64($l20 + 8);
$l32 = ($t635 + $l10) - $t639;
if ((((namespace\__loadI64($l2 + 280)) !== 0))) { goto B2175; }
namespace\__store24($l9 + 800, 0, $l39, $l21);
namespace\f519(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
$l21 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 264, (namespace\__loadI64($l9 + 816)), $l12, $l21);
B2175:
F113::run($l0, ($l21 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l7, $l32);
$t645 = namespace\__loadI64($l2 + 552);
$t646 = namespace\__loadI64($l2 + 560);
F2129::run($l0, $t645, $t646, $l7, $l32);
$l12 = (namespace\__loadI64($l2 + 272));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B1938; }
$t649 = namespace\__loadF64($l2 + 152);
$l7 = ((namespace\__loadI328U($l2 + 192))) ? $t649 : (-1.0);
$l15 = (namespace\__loadI32($l2 + 264));
$l32 = (namespace\__loadF64($l2 + 160));
if ((((namespace\__loadI64($l2 + 280)) !== 0))) { goto B2209; }
namespace\__store24($l9 + 800, 0, $l12, $l15);
namespace\f519(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 264, (namespace\__loadI64($l9 + 816)), $l12, $l15);
B2209:
F926::run($l0, ($l15 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l32, $l7, (int)((($l14 & 255) !== 0)));
$t658 = namespace\__loadF64($l2 + 568);
namespace\__storeF64($l2 + 568, ($l34 + ($l45 + $l33)) + $t658);
$l32 = (namespace\__loadF64($l2 + 576));
$t660 = namespace\__loadF64($l2 + 136);
$l7 = $l46 + ($l8 + ($l10 + $t660));
if ((($l32 > $l7))) { goto B2231; }
if ((($l7 != $l7))) { goto B2231; }
if ((($l32 == $l7))) { goto B2240; }
$l32 = $l7;
goto B2231;
B2240:
$l32 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l32))[1]))))[1];
B2231:
namespace\__storeI328($l2 + 683, 1);
namespace\__storeF64($l2 + 576, $l32);
namespace\__storeI3216($l2 + 680, 257);
namespace\__storeI64($l2 + 464, 0);
namespace\__storeI64($l2 + 472, 0);
goto B53;
B2152:
$l29 = $l11 ^ 1;
$l7 = -1.0E+18;
if ((($l22 === 0))) { goto B2257; }
$l26 = (namespace\__loadI328U($l15 + 3088));
if ((($l26 === 0))) { goto B2257; }
$t667 = namespace\__loadI32($l2 + 312);
$l12 = (namespace\__loadI64($l2 + 320));
$l7 = (F965::run((($l12 === 0)) ? 1299392 : $t667, $l12, $l26, -1.0E+18));
B2257:
$l18 = (int)(($l8 > (0.0)));
$l29 = $l22 & $l29;
$l26 = (namespace\__loadI328U($l2 + 681));
if ((($l26 !== 1))) { goto B2274; }
$t672 = namespace\__loadF64($l2 + 464);
$t673 = namespace\__loadF64($l2 + 472);
F1215::run(($l9 + 136) & 0xFFFFFFFF, $t672, $t673, $l33, $l32);
$l47 = (namespace\__loadF64($l9 + 144));
$l46 = (namespace\__loadF64($l9 + 136));
goto B2273;
B2274:
$l40 = 0.0;
$l47 = $l32;
$l46 = $l33;
if (((($l5 & 1) === 0))) { goto B2272; }
B2273:
$l40 = $l46 + $l47;
B2272:
$l47 = ($l18) ? $l8 : $l35;
if (((((((int)(($l7 > (-1.0E+18)))) & ($l5 | $l26)) & $l29) !== 1))) { goto B2298; }
$t678 = namespace\__loadF64($l2 + 136);
if (((((int)(($l7 >= (($l40 + $t678) + (-0.01))))) === 0))) { goto B2297; }
goto B1933;
B2298:
if (($l22 & $l11)) { goto B1933; }
B2297:
if ((($l29 === 0))) { goto B2309; }
F1215::run(($l9 + 56) & 0xFFFFFFFF, $l33, $l32, $l49, $l48);
$t682 = namespace\__loadF64($l2 + 128);
$l7 = $l6 + $t682;
if (((($l14 & 255) === 0))) { goto B2316; }
$t684 = namespace\__loadF64((($l20 + 16) & 0xFFFFFFFF));
$l7 = (($l47 + $l7) - $l34) - $t684;
goto B2315;
B2316:
$l7 = $l45 + $l7;
B2315:
$l33 = (namespace\__loadF64($l9 + 64));
$l8 = (namespace\__loadF64($l9 + 56));
$l10 = (namespace\__loadF64($l20));
$l32 = 0.0;
if ((((namespace\__loadI64((($l20 + 40) & 0xFFFFFFFF))) === 0))) { goto B2332; }
if ((($l26 === 0))) { goto B2337; }
$t691 = namespace\__loadF64($l2 + 464);
$t692 = namespace\__loadF64($l2 + 472);
F1215::run(($l9 + 40) & 0xFFFFFFFF, $t691, $t692, $l8, $l33);
$l34 = (namespace\__loadF64($l9 + 48));
$l6 = (namespace\__loadF64($l9 + 40));
goto B2336;
B2337:
$l34 = $l33;
$l6 = $l8;
if (((($l5 & 1) === 0))) { goto B2332; }
B2336:
$l32 = $l6 + $l34;
B2332:
$l7 = $l7 - $l10;
$t696 = namespace\__loadF64($l2 + 576);
$t697 = namespace\__loadF64((($l20 + 8) & 0xFFFFFFFF));
$l32 = ($l32 + $t696) - $t697;
if ((((namespace\__loadI64($l2 + 280)) !== 0))) { goto B2360; }
namespace\__store24($l9 + 800, 0, $l39, $l21);
namespace\f519(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
$l21 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 264, (namespace\__loadI64($l9 + 816)), $l12, $l21);
B2360:
F113::run($l0, ($l21 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l7, $l32);
$t703 = namespace\__loadI64($l2 + 552);
$t704 = namespace\__loadI64($l2 + 560);
F2129::run($l0, $t703, $t704, $l7, $l32);
$l12 = (namespace\__loadI64($l2 + 272));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B1937; }
$t707 = namespace\__loadF64($l2 + 152);
$l7 = ((namespace\__loadI328U($l2 + 192))) ? $t707 : (-1.0);
$l15 = (namespace\__loadI32($l2 + 264));
$l32 = (namespace\__loadF64($l2 + 160));
if ((((namespace\__loadI64($l2 + 280)) !== 0))) { goto B2394; }
namespace\__store24($l9 + 800, 0, $l12, $l15);
namespace\f519(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 264, (namespace\__loadI64($l9 + 816)), $l12, $l15);
B2394:
F926::run($l0, ($l15 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l32, $l7, (int)((($l14 & 255) !== 0)));
if ((((namespace\__loadI328U($l2 + 681)) !== 1))) { goto B2414; }
$t718 = namespace\__loadF64($l2 + 464);
$t719 = namespace\__loadF64($l2 + 472);
F1215::run(($l9 + 8) & 0xFFFFFFFF, $t718, $t719, $l8, $l33);
$l7 = (namespace\__loadF64($l9 + 8));
namespace\__storeF64($l2 + 472, (namespace\__loadF64($l9 + 16)));
namespace\__storeF64($l2 + 464, $l7);
goto B53;
B2414:
if (($l5 & 1)) { goto B2428; }
$t723 = namespace\__loadF64($l2 + 432);
$t724 = namespace\__loadF64($l2 + 440);
F1215::run(($l9 + 24) & 0xFFFFFFFF, $t723, $t724, $l8, $l33);
$l7 = (namespace\__loadF64($l9 + 24));
namespace\__storeF64($l2 + 440, (namespace\__loadF64($l9 + 32)));
namespace\__storeF64($l2 + 432, $l7);
goto B53;
B2428:
namespace\__storeI328($l2 + 681, 1);
namespace\__storeF64($l2 + 472, $l33);
namespace\__storeF64($l2 + 464, $l8);
goto B53;
B2309:
if ((($l38 > (-1.0E+17)))) { goto B1936; }
if ((($l26 === 0))) { goto B2448; }
$t729 = namespace\__loadF64($l2 + 464);
$t730 = namespace\__loadF64($l2 + 472);
F1215::run(($l9 + 88) & 0xFFFFFFFF, $t729, $t730, $l33, $l32);
$t731 = namespace\__loadF64($l9 + 88);
$t732 = namespace\__loadF64($l9 + 96);
$l7 = $t731 + $t732;
goto B1934;
B2448:
if (((($l5 & 1) === 0))) { goto B2459; }
$l7 = $l33 + $l32;
goto B1934;
B2459:
if ((($l11 === 0))) { goto B2465; }
$l8 = (namespace\__loadF64($l2 + 576));
$l7 = $l10 + ($l33 + $l32);
if ((($l8 > $l7))) { goto B2468; }
if ((($l7 != $l7))) { goto B2468; }
if ((($l8 == $l7))) { goto B2476; }
$l8 = $l7;
goto B2468;
B2476:
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l8))[1]))))[1];
B2468:
namespace\__storeF64($l2 + 576, $l8);
goto B1935;
B2465:
$t739 = namespace\__loadF64($l2 + 432);
$t740 = namespace\__loadF64($l2 + 440);
F1215::run(($l9 + 104) & 0xFFFFFFFF, $t739, $t740, $l33, $l32);
$l7 = (namespace\__loadF64($l9 + 104));
namespace\__storeF64($l2 + 440, (namespace\__loadF64($l9 + 112)));
namespace\__storeF64($l2 + 432, $l7);
goto B1935;
B1943:
namespace\f48(1976400506, 144);
namespace\__trap();
B1942:
namespace\f48(1976400506, 157);
namespace\__trap();
B1941:
namespace\f48(1976400506, 152);
namespace\__trap();
B1940:
namespace\f48(361187192, 8);
namespace\__trap();
B1939:
namespace\f48(1976400506, 380);
namespace\__trap();
B1938:
namespace\f48(1976400506, 508);
namespace\__trap();
B1937:
namespace\f48(1976400506, 852);
namespace\__trap();
B1936:
namespace\__storeF64($l2 + 576, $l38);
B1935:
$l7 = 0.0;
B1934:
$t743 = namespace\__loadF64($l2 + 576);
namespace\__storeF64($l2 + 576, $l7 + $t743);
$l38 = 0.0;
if ((((namespace\__loadI328U($l19 + 3052)) !== 6))) { goto B2525; }
$l38 = 0.0;
if ((((namespace\__loadI328U((($l15 + 1680) & 0xFFFFFFFF))) === 0))) { goto B2525; }
$l38 = 0.0;
if ((((namespace\__loadI328U((($l15 + 1632) & 0xFFFFFFFF))) === 0))) { goto B2525; }
$t750 = namespace\__loadF64((($l20 + 16) & 0xFFFFFFFF));
$l7 = $l34 + ($l45 + $t750);
$l38 = (($l35 > ($l7 + (0.001)))) ? (($l35 - $l7) * (0.5)) : (0.0);
B2525:
$t751 = namespace\__loadF64($l2 + 128);
$l7 = $l6 + $t751;
$l29 = ((int)((($l14 & 255) !== 0))) & ((int)(($l38 == (0.0))));
if (($l29)) { goto B2544; }
$l50 = $l38 + ($l45 + $l7);
goto B2543;
B2544:
$t753 = namespace\__loadF64((($l20 + 16) & 0xFFFFFFFF));
$l50 = (($l47 + $l7) - $l34) - $t753;
B2543:
if ((((namespace\__loadI64($l2 + 320)) === 0))) { goto B2554; }
if (((F1168::run($l0, $l3, $l4)) & 1)) { goto B2558; }
$l39 = (namespace\__loadI64($l2 + 272));
$l21 = (namespace\__loadI32($l2 + 264));
goto B2554;
B2558:
$l39 = (namespace\__loadI64($l2 + 272));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B2569; }
$l32 = 0.0;
$l21 = (namespace\__loadI32($l2 + 264));
$l20 = ($l21 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadF64($l20 + 16));
$l33 = 0.0;
if (((((int)(($l45 >= (0.0)))) === 0))) { goto B2581; }
$l33 = $l45;
if ((($l45 != (0.0)))) { goto B2581; }
$l33 = 0.0;
B2581:
$l7 = (namespace\__loadF64($l20 + 24));
$l33 = $l8 + $l33;
if (((((int)(($l34 >= (0.0)))) === 0))) { goto B2592; }
$l32 = $l34;
if ((($l34 != (0.0)))) { goto B2592; }
$l32 = 0.0;
B2592:
$l40 = (($l7 < (0.01))) ? (0.01) : ((($l7 != $l7)) ? (0.01) : $l7);
$l51 = $l33 + $l32;
$l10 = (namespace\__loadF64($l2 + 128));
$l46 = $l10 + (0.001);
$l32 = $l6 + $l10;
$l6 = $l47 + $l32;
$l22 = 0;
$l20 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B2568; }
$t771 = namespace\__loadI32($l2 + 312);
$l12 = (namespace\__loadI64($l2 + 320));
$l19 = (($l12 === 0)) ? 1299392 : $t771;
$l35 = (namespace\__loadF64($l2 + 160));
$l7 = (namespace\__loadF64($l2 + 576));
$l8 = $l40 + $l7;
F966::run(($l9 + 72) & 0xFFFFFFFF, $l19, $l12, $l10, $l35, $l7, $l8);
$l6 = (namespace\__loadF64($l9 + 80));
$l32 = (namespace\__loadF64($l9 + 72));
$l33 = $l6 - $l32;
if (((((int)(($l32 <= $l46))) === 0))) { goto B2629; }
if ((($l6 >= (($l10 + $l35) + (-0.001))))) { goto B2568; }
if (((((int)((($l33 + (0.5)) >= $l51))) === 0))) { goto B2628; }
goto B2568;
B2629:
if (((($l33 + (0.5)) >= $l51))) { goto B2568; }
B2628:
$l33 = (F1298::run($l19, $l12, $l7, $l8));
if ((($l33 <= ($l7 + (0.001))))) { goto B2568; }
namespace\__storeF64($l2 + 576, $l33);
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l22 = 1;
continue 1;
}
B2569:
namespace\f48(1976400506, 1031);
namespace\__trap();
B2568:
if (((($l22 & 1) === 0))) { goto B2554; }
if ((((namespace\__loadI328U((($l15 + 1464) & 0xFFFFFFFF))) === 0))) { goto B2660; }
if ((((namespace\__loadI328U((($l15 + 1680) & 0xFFFFFFFF))) === 0))) { goto B2660; }
if (((namespace\__loadI328U((($l15 + 1632) & 0xFFFFFFFF))))) { goto B2659; }
B2660:
$l7 = $l6 - $l32;
if (((((int)(((\abs(($l7 - $l47))) > (0.5)))) === 0))) { goto B2659; }
$t791 = namespace\__loadF64($l2 + 152);
F298::run(($l9 + 504) & 0xFFFFFFFF, $l0, $l1, $l3, $l7, $t791, ($l2 + 240) & 0xFFFFFFFF, 0, 0.0);
$t792 = namespace\__loadI64($l0 + 3160);
$l15 = (namespace\__loadI32($l9 + 592));
if ((!(($l15 ^ \PHP_INT_MIN) < ($t792 ^ \PHP_INT_MIN)))) { goto B2658; }
$l12 = (namespace\__loadI64($l2 + 272));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B2657; }
$l15 = ((namespace\__loadI32($l0 + 3152)) + ((($l15 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l45 = (namespace\__loadF64($l15 + 24));
$l34 = (namespace\__loadF64($l15 + 8));
$l15 = (namespace\__loadI32($l2 + 264));
if ((((namespace\__loadI64($l2 + 280)) !== 0))) { goto B2693; }
namespace\__store24($l9 + 800, 0, $l12, $l15);
namespace\f519(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 264, (namespace\__loadI64($l9 + 816)), $l12, $l15);
B2693:
$l15 = ($l15 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t806 = namespace\__loadI32((($l15 + 32) & 0xFFFFFFFF));
$t807 = namespace\__loadI64((($l15 + 40) & 0xFFFFFFFF));
$t808 = namespace\__loadI64((($l15 + 48) & 0xFFFFFFFF));
namespace\f456($t806, $t807, $t808);
namespace\__copy($__bloodpdfEngineM, $l15, ($l9 + 504) & 0xFFFFFFFF, 104);
$l39 = (namespace\__loadI64($l2 + 272));
B2659:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B2656; }
$l21 = (namespace\__loadI32($l2 + 264));
$t812 = namespace\__loadF64((((($l21 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l50 = ($l29) ? (($l6 - $l34) - $t812) : ($l38 + ($l32 + $l45));
goto B2554;
B2658:
namespace\f48(1976400506, 1211);
namespace\__trap();
B2657:
namespace\f48(1976400506, 1229);
namespace\__trap();
B2656:
namespace\f48(1976400506, 1238);
namespace\__trap();
B2554:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B2740; }
$t814 = namespace\__loadF64($l2 + 576);
$l15 = (($l25 * 104) & 0xFFFFFFFF);
$l20 = ($l21 + $l15) & 0xFFFFFFFF;
$t815 = namespace\__loadF64($l20 + 8);
$l7 = $t814 - $t815;
$t816 = namespace\__loadF64($l20);
$l32 = $l50 - $t816;
if ((((namespace\__loadI64($l2 + 280)) !== 0))) { goto B2750; }
namespace\__store24($l9 + 800, 0, $l39, $l21);
namespace\f519(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
$l21 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 264, (namespace\__loadI64($l9 + 816)), $l12, $l21);
B2750:
F113::run($l0, ($l21 + $l15) & 0xFFFFFFFF, $l32, $l7);
$t822 = namespace\__loadI64($l2 + 552);
$t823 = namespace\__loadI64($l2 + 560);
F2129::run($l0, $t822, $t823, $l32, $l7);
$l12 = (namespace\__loadI64($l2 + 272));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B2739; }
$t826 = namespace\__loadF64($l2 + 152);
$l7 = ((namespace\__loadI328U($l2 + 192))) ? $t826 : (-1.0);
$l15 = (namespace\__loadI32($l2 + 264));
$l32 = (namespace\__loadF64($l2 + 160));
if ((((namespace\__loadI64($l2 + 280)) !== 0))) { goto B2784; }
namespace\__store24($l9 + 800, 0, $l12, $l15);
namespace\f519(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 264, (namespace\__loadI64($l9 + 816)), $l12, $l15);
B2784:
$l20 = (($l25 * 104) & 0xFFFFFFFF);
F926::run($l0, ($l15 + $l20) & 0xFFFFFFFF, $l32, $l7, (int)((($l14 & 255) !== 0)));
$t835 = namespace\__loadI64($l2 + 272);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t835 ^ \PHP_INT_MIN)))) { goto B2738; }
$l7 = (namespace\__loadF64((((((namespace\__loadI32($l2 + 264)) + $l20) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
namespace\__storeI328($l2 + 683, 1);
namespace\__storeI3216($l2 + 680, 257);
namespace\__storeI328($l2 + 686, 0);
namespace\__storeF64($l2 + 472, $l48);
namespace\__storeF64($l2 + 464, $l49);
$t839 = namespace\__loadF64($l2 + 576);
namespace\__storeF64($l2 + 576, $l7 + $t839);
goto B53;
B2740:
namespace\f48(1976400506, 1267);
namespace\__trap();
B2739:
namespace\f48(1976400506, 1315);
namespace\__trap();
B2738:
namespace\f48(1976400506, 1327);
namespace\__trap();
B1933:
$l8 = $l10 + $l40;
if ((($l7 > $l8))) { goto B2829; }
if ((($l8 != $l8))) { goto B2829; }
if ((($l7 == $l8))) { goto B2835; }
$l7 = $l8;
goto B2829;
B2835:
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l7))[1]))))[1];
B2829:
$t843 = namespace\__loadF64($l2 + 128);
$l8 = $l6 + $t843;
if (((($l14 & 255) === 0))) { goto B2846; }
$t845 = namespace\__loadF64((($l20 + 16) & 0xFFFFFFFF));
$l10 = (($l47 + $l8) - $l34) - $t845;
goto B2845;
B2846:
$l10 = $l45 + $l8;
B2845:
$t846 = namespace\__loadF64($l20 + 8);
$l8 = $l7 - $t846;
$t847 = namespace\__loadF64($l20);
$l10 = $l10 - $t847;
if ((((namespace\__loadI64($l2 + 280)) !== 0))) { goto B2859; }
namespace\__store24($l9 + 800, 0, $l39, $l21);
namespace\f519(($l9 + 800) & 0xFFFFFFFF, $l39, $l39, 3952801013);
$l21 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 264, (namespace\__loadI64($l9 + 816)), $l12, $l21);
B2859:
F113::run($l0, ($l21 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l8);
$t853 = namespace\__loadI64($l2 + 552);
$t854 = namespace\__loadI64($l2 + 560);
F2129::run($l0, $t853, $t854, $l10, $l8);
$l12 = (namespace\__loadI64($l2 + 272));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B2882; }
$t857 = namespace\__loadF64($l2 + 152);
$l8 = ((namespace\__loadI328U($l2 + 192))) ? $t857 : (-1.0);
$l15 = (namespace\__loadI32($l2 + 264));
$l10 = (namespace\__loadF64($l2 + 160));
if ((((namespace\__loadI64($l2 + 280)) !== 0))) { goto B2894; }
namespace\__store24($l9 + 800, 0, $l12, $l15);
namespace\f519(($l9 + 800) & 0xFFFFFFFF, $l12, $l12, 3952801013);
$l15 = (namespace\__loadI32($l9 + 800));
$l12 = (namespace\__loadI64($l9 + 808));
namespace\__store24($l2 + 264, (namespace\__loadI64($l9 + 816)), $l12, $l15);
B2894:
F926::run($l0, ($l15 + ((($l25 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l8, (int)((($l14 & 255) !== 0)));
namespace\__storeF64($l2 + 576, $l7 - ($l33 + $l32));
F1215::run(($l9 + 120) & 0xFFFFFFFF, $l33, $l32, $l49, $l48);
$l7 = (namespace\__loadF64($l9 + 120));
$l32 = (namespace\__loadF64($l9 + 128));
namespace\__storeI328($l2 + 686, 1);
namespace\__storeI328($l2 + 681, 1);
namespace\__storeF64($l2 + 472, $l32);
namespace\__storeF64($l2 + 464, $l7);
if ((($l11 === 0))) { goto B53; }
namespace\__storeI328($l2 + 683, 1);
namespace\__storeI328($l2 + 680, 1);
goto B53;
B2882:
namespace\f48(1976400506, 703);
namespace\__trap();
B53:
$__bloodpdfEngineG0 = ($l9 + 1776) & 0xFFFFFFFF;
}
}
