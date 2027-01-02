<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2167 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 1232) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
if (((($l4 & 6) !== 2))) { goto B26; }
$l10 = 0;
$t1 = namespace\__loadI64($l0 + 2432);
$l11 = (namespace\__loadI32($l2 + 696));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B30; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B30:
$t6 = namespace\__loadI64($l0 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B25; }
$t8 = namespace\__loadF64($l2 + 520);
$t9 = namespace\__loadF64($l2 + 528);
$t10 = namespace\__loadI328U($l2 + 737);
$t11 = namespace\__loadF64($l2 + 632);
$l12 = (($t10) ? ($t8 + $t9) : (0.0)) + $t11;
$l13 = (namespace\__loadF64($l2 + 112));
$l14 = (namespace\__loadF64($l2 + 128));
$l5 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l10 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128));
$t16 = namespace\__loadI32($l2 + 344);
$l15 = (namespace\__loadI64($l2 + 352));
if (((((F1237::run((($l15 === 0)) ? 1299584 : $t16, $l15)) & 1) === 0))) { goto B18; }
$l10 = 0;
$t20 = namespace\__loadI64($l0 + 2432);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B62; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B62:
$t24 = namespace\__loadI64($l0 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN)))) { goto B24; }
if (((F1269::run((namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l10 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3059)))) & 1)) { goto B18; }
F1169::run(($l9 + 744) & 0xFFFFFFFF, $l0);
$l15 = 0;
$l10 = 0;
$l16 = 0;
$l17 = (namespace\__loadI64($l0 + 4768));
if ((($l17 === 0))) { goto B82; }
namespace\f73(($l9 + 32) & 0xFFFFFFFF, 0, 0, 0, 4, $l17, 0, 2890712165);
$l15 = (namespace\__loadI64($l0 + 4768));
$l10 = (namespace\__loadI32($l9 + 32));
$l16 = (namespace\__loadI64($l9 + 48));
B82:
$l6 = ($l2 + 344) & 0xFFFFFFFF;
namespace\__store24($l9 + 720, $l16, 0, $l10);
$l10 = 216;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === 0))) { goto B101; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l0 + 4760)) + $l10) & 0xFFFFFFFF)));
namespace\__storeI32((namespace\f69(($l9 + 720) & 0xFFFFFFFF, 4, 2890712165)), $l11);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l10 = ($l10 + 232) & 0xFFFFFFFF;
continue 1;
}
B101:
namespace\__storeI64($l9 + 712, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l9 + 704, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l9 + 696, (namespace\__loadI64($l6)));
F2421::run(($l9 + 696) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l2 + 384));
namespace\__storeI64($l9 + 688, $l16);
$l15 = (namespace\__loadI64($l2 + 376));
namespace\__storeI64($l9 + 680, $l15);
$l17 = (namespace\__loadI64($l2 + 368));
namespace\__storeI64($l9 + 672, $l17);
if ((($l16 === 0))) { goto B132; }
if ((($l15 !== 0))) { goto B135; }
namespace\__zero24($l9 + 672);
goto B132;
B135:
namespace\f2422(($l9 + 8) & 0xFFFFFFFF, (($l17 & 0xFFFFFFFF)), $l15, $l15, 40, 8, 1);
namespace\__storeI32($l9 + 676, 0);
namespace\__storeI64($l9 + 688, (namespace\__loadI64($l9 + 24)));
namespace\__storeI64($l9 + 680, (namespace\__loadI64($l9 + 16)));
namespace\__storeI6432($l9 + 672, (namespace\__loadI64($l9 + 8)));
B132:
namespace\__zero24($l9 + 648);
$t50 = namespace\__loadF64($l2 + 160);
$l18 = (namespace\__loadF64($l2 + 152));
$t52 = namespace\__loadI328U($l2 + 192);
F1258::run(($l9 + 616) & 0xFFFFFFFF, $l0, $l1, ($l9 + 696) & 0xFFFFFFFF, $l14, $l12, $t50, $l18, ($t52) ? $l18 : (-1.0), $l5, $l7, 0, 0, ($l9 + 672) & 0xFFFFFFFF, ($l9 + 648) & 0xFFFFFFFF);
$t53 = namespace\__loadI32($l9 + 648);
$t54 = namespace\__loadI64($l9 + 656);
$t55 = namespace\__loadI64($l9 + 664);
namespace\f150($t53, $t54, $t55);
if ((((namespace\__loadI64($l9 + 688)) === 0))) { goto B164; }
namespace\f80((namespace\__loadI6432U($l9 + 672)));
B164:
$l18 = (namespace\__loadF64($l9 + 640));
$t60 = namespace\__loadI32($l9 + 616);
$t61 = namespace\__loadI64($l9 + 624);
$t62 = namespace\__loadI64($l9 + 632);
F2423::run($t60, $t61, $t62);
F1180::run($l0, ($l9 + 744) & 0xFFFFFFFF);
$t63 = namespace\__loadI32($l9 + 856);
$t64 = namespace\__loadI64($l9 + 864);
$t65 = namespace\__loadI64($l9 + 872);
F1170::run($t63, $t64, $t65);
$l10 = 216;
$l16 = (namespace\__loadI64($l9 + 728));
$l7 = (namespace\__loadI32($l9 + 720));
$l2 = $l7;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l15))) { goto B192; }
$l17 = (namespace\__loadI64($l0 + 4768));
if (((($l15 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B191; }
namespace\f48(1445356082, 139);
namespace\__trap();
B192:
if ((((namespace\__loadI64($l9 + 736)) === 0))) { goto B202; }
namespace\f80($l7);
B202:
$l12 = $l12 + $l18;
goto B18;
B191:
$l11 = (namespace\__loadI32($l0 + 4760));
$l1 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l0 + 4776)) !== 0))) { goto B215; }
namespace\__store24($l9 + 1072, 0, $l17, $l11);
F125::run(($l9 + 1072) & 0xFFFFFFFF, $l17, $l17, 2890712165);
$l11 = (namespace\__loadI32($l9 + 1072));
$l17 = (namespace\__loadI64($l9 + 1080));
namespace\__store24($l0 + 4760, (namespace\__loadI64($l9 + 1088)), $l17, $l11);
B215:
namespace\__storeI32((($l11 + $l10) & 0xFFFFFFFF), $l1);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 232) & 0xFFFFFFFF;
continue 1;
}
B26:
$l10 = 0;
$t80 = namespace\__loadI64($l0 + 2432);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t80 ^ \PHP_INT_MIN)))) { goto B242; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B242:
$t84 = namespace\__loadI64($l0 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN)))) { goto B23; }
$l11 = ((namespace\__loadI32($l0 + 728)) + ((($l10 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64((($l11 + 2616) & 0xFFFFFFFF)));
$t88 = namespace\__loadI64((($l11 + 2608) & 0xFFFFFFFF));
if (((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t88) === 0))) { goto B253; }
if (((namespace\__loadI328U($l0 + 5010)) & 1)) { goto B253; }
$l11 = (F1356::run($l0, $l1, $l3, $l10, $l8));
namespace\__storeI64($l9 + 240, 0);
namespace\__storeI64($l9 + 248, 0);
namespace\__storeI64($l9 + 96, 0);
namespace\__storeI64($l9 + 104, 0);
namespace\__storeI64($l9 + 112, 0);
namespace\__storeF64($l9 + 224, (namespace\__loadF64($l2 + 128)));
$t94 = namespace\__loadF64($l2 + 520);
$t95 = namespace\__loadF64($l2 + 528);
$t96 = namespace\__loadI328U($l2 + 737);
$t97 = namespace\__loadF64($l2 + 632);
namespace\__storeF64($l9 + 232, (($t96) ? ($t94 + $t95) : (0.0)) + $t97);
$t98 = namespace\__loadI32($l0 + 776);
F141::run(($l9 + 368) & 0xFFFFFFFF, 0, ($l9 + 224) & 0xFFFFFFFF, $t98, 0, 0, 0, ($l9 + 96) & 0xFFFFFFFF);
$l15 = (F143::run(($l9 + 368) & 0xFFFFFFFF, ($l0 + 4352) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l0 + 4360));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B22; }
$l10 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B288; }
namespace\__store24($l9 + 1072, 0, $l16, $l10);
namespace\f144(($l9 + 1072) & 0xFFFFFFFF, $l16, $l16, 2890712165);
$l10 = (namespace\__loadI32($l9 + 1072));
$l16 = (namespace\__loadI64($l9 + 1080));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l9 + 1088)), $l16, $l10);
B288:
namespace\__storeI32((($l10 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 684, $l11);
namespace\f145(($l2 + 320) & 0xFFFFFFFF, ($l9 + 368) & 0xFFFFFFFF);
goto B17;
B253:
if ((((namespace\__loadI328U($l11 + 3139)) !== 1))) { goto B311; }
if (((namespace\__loadI328U($l0 + 5009)) & 1)) { goto B311; }
$l11 = 1;
$t112 = namespace\__loadI32($l2 + 344);
$l15 = (namespace\__loadI64($l2 + 352));
if (((((F1237::run((($l15 === 0)) ? 1299584 : $t112, $l15)) & 1) === 0))) { goto B319; }
$t116 = namespace\__loadF64($l2 + 160);
F1355::run($l0, $l1, ($l2 + 344) & 0xFFFFFFFF, $l3, $l10, $l7, $t116, $l8, ($l2 + 756) & 0xFFFFFFFF);
goto B16;
B319:
$l10 = (F1961::run($l0, $l1, $l3, $l10, $l7, $l8));
namespace\__storeI64($l9 + 208, 0);
namespace\__storeI64($l9 + 216, 0);
namespace\__storeI64($l9 + 72, 0);
namespace\__storeI64($l9 + 80, 0);
namespace\__storeI64($l9 + 88, 0);
namespace\__storeF64($l9 + 192, (namespace\__loadF64($l2 + 128)));
$t119 = namespace\__loadF64($l2 + 520);
$t120 = namespace\__loadF64($l2 + 528);
$t121 = namespace\__loadI328U($l2 + 737);
$t122 = namespace\__loadF64($l2 + 632);
namespace\__storeF64($l9 + 200, (($t121) ? ($t119 + $t120) : (0.0)) + $t122);
$t123 = namespace\__loadI32($l0 + 776);
F141::run(($l9 + 256) & 0xFFFFFFFF, 0, ($l9 + 192) & 0xFFFFFFFF, $t123, 0, 0, 0, ($l9 + 72) & 0xFFFFFFFF);
$l15 = (F143::run(($l9 + 256) & 0xFFFFFFFF, ($l0 + 4352) & 0xFFFFFFFF));
namespace\f70(($l9 + 56) & 0xFFFFFFFF, 0, 0, 0, 4, 2890712165);
$l16 = (namespace\__loadI64($l9 + 64));
$l11 = (namespace\__loadI32($l9 + 56));
namespace\__storeI32($l11, $l10);
$l17 = (namespace\__loadI64($l0 + 4360));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B21; }
$l10 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B360; }
namespace\__store24($l9 + 1072, 0, $l17, $l10);
namespace\f144(($l9 + 1072) & 0xFFFFFFFF, $l17, $l17, 2890712165);
$l10 = (namespace\__loadI32($l9 + 1072));
$l17 = (namespace\__loadI64($l9 + 1080));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l9 + 1088)), $l17, $l10);
B360:
$l0 = ($l10 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 544)) === 0))) { goto B379; }
namespace\f80((namespace\__loadI6432U($l0 + 528)));
B379:
namespace\__store24($l0 + 528, $l16, 1, $l11);
namespace\f145(($l2 + 320) & 0xFFFFFFFF, ($l9 + 256) & 0xFFFFFFFF);
goto B17;
B311:
if (($l5 & 255)) { goto B394; }
$l11 = 0;
goto B16;
B394:
$l10 = ($l2 + 344) & 0xFFFFFFFF;
$t139 = namespace\__loadI32($l2 + 344);
$l15 = (namespace\__loadI64($l2 + 352));
if (((((F1237::run((($l15 === 0)) ? 1299584 : $t139, $l15)) & 1) === 0))) { goto B401; }
$t143 = namespace\__loadI64($l0 + 736);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t143 ^ \PHP_INT_MIN)))) { goto B20; }
$l0 = ((namespace\__loadI32($l0 + 728)) + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t146 = namespace\__loadI32($l0 + 1976);
$t147 = namespace\__loadI64((($l0 + 1984) & 0xFFFFFFFF));
$t148 = namespace\__loadI3216U($l0 + 3036);
$t149 = namespace\__loadI328U($l0 + 3073);
$l11 = (F1239::run($l1, $t146, $t147, $t148, $t149, 100.0));
$l2 = ($l9 + 1088) & 0xFFFFFFFF;
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l2, (namespace\__loadI64($l8)));
$l15 = (namespace\__loadI64($l9 + 1104));
if ((($l15 > 0))) { goto B427; }
if ((($l15 !== -5764607523034234880))) { goto B426; }
B427:
namespace\f115($l2);
B426:
namespace\__storeI64($l9 + 1124, 0);
namespace\__storeI32($l9 + 1120, 1098293);
namespace\__storeI32($l9 + 1112, 4294967295);
namespace\__storeI328($l9 + 1085, $l6);
namespace\__storeI328($l9 + 1084, $l5);
namespace\__storeI32($l9 + 1080, $l3);
namespace\__storeI328($l9 + 1072, 9);
namespace\__storeI64($l9 + 1132, 0);
namespace\__storeI32($l9 + 1140, 0);
F1272::run(($l9 + 120) & 0xFFFFFFFF, $l0);
F1257::run($l10, ($l9 + 1072) & 0xFFFFFFFF, ($l9 + 120) & 0xFFFFFFFF, $l11, 0.0, 0.0, 0.0, 0.0, $l8);
goto B17;
B401:
F1238::run($l10);
$t157 = namespace\__loadI64($l0 + 736);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t157 ^ \PHP_INT_MIN)))) { goto B19; }
$l10 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128));
$l13 = (namespace\__loadF64($l2 + 128));
$l18 = (namespace\__loadF64($l2 + 632));
$l11 = (namespace\__loadI328U($l2 + 737));
$l19 = (namespace\__loadF64($l2 + 528));
$l20 = (namespace\__loadF64($l2 + 520));
$l4 = (namespace\__loadI328U($l2 + 192));
$l14 = (namespace\__loadF64($l2 + 160));
$l12 = (namespace\__loadF64($l2 + 152));
namespace\__fill($__bloodpdfEngineM, ($l9 + 1072) & 0xFFFFFFFF, 0, 160);
F1462::run(($l9 + 1072) & 0xFFFFFFFF, $l0, $l1, $l3, $l14, $l12, $l8);
namespace\__copy($__bloodpdfEngineM, ($l9 + 960) & 0xFFFFFFFF, ($l9 + 1072) & 0xFFFFFFFF, 112);
namespace\__fill($__bloodpdfEngineM, ($l9 + 1072) & 0xFFFFFFFF, 0, 112);
F1001::run($l0, ($l9 + 960) & 0xFFFFFFFF, ((($l9 + 1072) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF, $l5, $l6, $l13, $l14, ($l4) ? $l12 : (-1.0), $l10, $l18 + (($l11) ? ($l20 + $l19) : (0.0)), ($l2 + 368) & 0xFFFFFFFF, ($l2 + 320) & 0xFFFFFFFF);
goto B17;
B25:
namespace\f48(1445356082, 22);
namespace\__trap();
B24:
namespace\f48(1445356082, 55);
namespace\__trap();
B23:
namespace\f48(1445356082, 195);
namespace\__trap();
B22:
namespace\f48(1445356082, 249);
namespace\__trap();
B21:
namespace\f48(1445356082, 349);
namespace\__trap();
B20:
namespace\f48(1445356082, 375);
namespace\__trap();
B19:
namespace\f48(1445356082, 441);
namespace\__trap();
B18:
$l14 = ($l5) ? ($l14 + $l13) : $l14;
$l10 = ($l9 + 520) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l10, (namespace\__loadI64($l8)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI328($l9 + 480, 0);
$l13 = ($l5) ? (1.0) : (0.0);
$l15 = (namespace\__loadI64($l9 + 536));
if ((($l15 > 0))) { goto B512; }
if ((($l15 !== -5764607523034234880))) { goto B511; }
B512:
namespace\f115($l10);
B511:
namespace\__storeI32($l9 + 600, $l3);
namespace\__storeI64($l9 + 548, 0);
namespace\__storeI32($l9 + 544, 1098293);
namespace\__storeI64($l9 + 556, 0);
namespace\__storeI32($l9 + 564, 0);
namespace\__storeI3216($l9 + 612, 256);
namespace\__storeF64($l9 + 576, $l12);
namespace\__storeF64($l9 + 568, $l14);
namespace\__storeI64($l9 + 604, 0);
namespace\__storeI64($l9 + 592, 0);
namespace\__storeF64($l9 + 584, $l13);
if (((($l4 & 255) !== 3))) { goto B533; }
F539::run(($l0 + 4472) & 0xFFFFFFFF, ($l9 + 480) & 0xFFFFFFFF);
goto B17;
B533:
F539::run(($l0 + 4448) & 0xFFFFFFFF, ($l9 + 480) & 0xFFFFFFFF);
B17:
$l11 = 1;
B16:
$__bloodpdfEngineG0 = ($l9 + 1232) & 0xFFFFFFFF;
return $l11;
}
}
