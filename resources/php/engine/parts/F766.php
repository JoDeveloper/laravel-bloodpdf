<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F766 {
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
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 11696) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F457::run($l0);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((namespace\__loadI64($l0 + 3280)) === 0))) { goto B34; }
if (((namespace\__loadI328U($l0 + 3495)) & 1)) { goto B34; }
if ((($l4 > 999))) { goto B34; }
F453::run($l0);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
B34:
$l5 = (namespace\__loadI64($l0 + 2872));
$l6 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B51; }
$l7 = ($l0 + 2864) & 0xFFFFFFFF;
if (((($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B59; }
$t8 = namespace\__loadI64($l0 + 3416);
if (((($l6 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B59; }
$l4 = ((namespace\__loadI32($l7)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l4 + 600) & 0xFFFFFFFF))) !== 0))) { goto B59; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B58; }
if ((((namespace\__loadI64((($l4 + 744) & 0xFFFFFFFF))) !== 0))) { goto B59; }
if (((namespace\__loadI328U($l4 + 916)))) { goto B59; }
F458::run(($l3 + 6680) & 0xFFFFFFFF, $l7);
if (((namespace\__loadI328U($l3 + 6680)))) { goto B80; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, ($l3 + 6688) & 0xFFFFFFFF, 920);
goto B79;
B80:
F459::run(($l3 + 8) & 0xFFFFFFFF, ($l0 + 2392) & 0xFFFFFFFF, ($l0 + 1640) & 0xFFFFFFFF);
B79:
F460::run(($l3 + 8) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l0 + 2872));
B59:
namespace\__storeI32($l0 + 3472, 0);
$t21 = namespace\__loadI32($l0 + 4624);
$l6 = (namespace\__loadI64($l0 + 4632));
$t23 = namespace\__loadI32($l2);
$l8 = (namespace\__loadI64($l2 + 8));
F456::run($l0, (($l6 === 0)) ? 1299584 : $t21, $l6, $l1, (($l8 === 0)) ? 1299584 : $t23, $l8, $l5);
if ((((namespace\__loadI64($l0 + 4824)) === 0))) { goto B50; }
$l9 = ($l0 + 4816) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, ($l3 + 1392) & 0xFFFFFFFF, 0, 128);
F375::run(($l3 + 1368) & 0xFFFFFFFF, ($l0 + 2712) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l3 + 1376));
$l5 = $l8;
$l10 = (namespace\__loadI32($l3 + 1368));
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B114; }
$t30 = namespace\__loadI64($l0 + 2968);
$l11 = (namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF)));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN)))) { goto B119; }
$l6 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l3 + 1096, $l6);
namespace\__storeI64($l3 + 1088, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l3 + 1080, (namespace\__loadI64($l4)));
if ((($l6 > 0))) { goto B133; }
if ((($l6 !== -5764607523034234880))) { goto B132; }
B133:
namespace\f115(($l3 + 1080) & 0xFFFFFFFF);
B132:
$l11 = ((namespace\__loadI32((((namespace\__loadI32($l0 + 2960)) + (($l11 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B113; }
$t41 = namespace\__loadI32($l3 + 1080);
$t42 = namespace\__loadI32($l3 + 1084);
$t43 = namespace\__loadI64($l3 + 1088);
$t44 = namespace\__loadI64($l3 + 1096);
F338::run(($l3 + 1392) & 0xFFFFFFFF, $t41, $t42, $t43, $t44, $l11);
B119:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
B114:
$t45 = namespace\__loadI64($l3 + 1384);
F376::run($l10, $l8, $t45);
$l10 = (namespace\__loadI32($l0 + 4816));
namespace\__storeI64($l9, 0);
$l8 = (namespace\__loadI64($l0 + 4824));
namespace\__storeI64($l9 + 8, 0);
$l12 = (namespace\__loadI64($l0 + 4832));
namespace\__storeI64($l9 + 16, 0);
$l13 = ($l0 + 3032) & 0xFFFFFFFF;
$l14 = ($l0 + 2840) & 0xFFFFFFFF;
$l15 = ($l0 + 1944) & 0xFFFFFFFF;
$l16 = ($l0 + 2192) & 0xFFFFFFFF;
$l17 = ($l0 + 1328) & 0xFFFFFFFF;
$l18 = ((($l3 + 1137) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l19 = ($l3 + 936) & 0xFFFFFFFF;
$l20 = ((($l3 + 1521) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l21 = ($l3 + 10288) & 0xFFFFFFFF;
$l22 = ($l3 + 10160) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l8))) { goto B183; }
$l4 = ($l10 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l4 + 36));
$l11 = (namespace\__loadI32($l4 + 32));
$l23 = (namespace\__loadF64($l4 + 24));
$l24 = (namespace\__loadF64($l4 + 16));
$l25 = (namespace\__loadF64($l4 + 8));
$l26 = (namespace\__loadF64($l4));
$l6 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l5 = $l6;
if ((((namespace\__loadI64($l0 + 3088)) === 0))) { continue 1; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 952) & 0xFFFFFFFF, ($l3 + 1392) & 0xFFFFFFFF, 128);
F373::run(($l3 + 952) & 0xFFFFFFFF);
$l4 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B208; }
$l5 = (namespace\__loadI64($l0 + 3088));
namespace\__store24($l3 + 6680, 0, $l5, $l4);
F767::run(($l3 + 6680) & 0xFFFFFFFF, $l5, $l5, 2904265227);
$l4 = (namespace\__loadI32($l3 + 6680));
$l5 = (namespace\__loadI64($l3 + 6688));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l3 + 6696)), $l5, $l4);
B208:
if ((($l11 === 4294967295))) { goto B230; }
$t66 = namespace\__loadI64($l4 + 1152);
if (((($l11 ^ \PHP_INT_MIN) < ($t66 ^ \PHP_INT_MIN)))) { goto B229; }
B230:
F340::run(($l3 + 952) & 0xFFFFFFFF);
$l5 = $l6;
continue 1;
B229:
F768::run(($l3 + 6680) & 0xFFFFFFFF, $l4, $l17, $l16, $l15, $l14, $l2, 0);
F340::run($l22);
namespace\__copy($__bloodpdfEngineM, $l22, ($l3 + 952) & 0xFFFFFFFF, 128);
namespace\__copy($__bloodpdfEngineM, ($l3 + 1640) & 0xFFFFFFFF, ($l4 + 1536) & 0xFFFFFFFF, 128);
F769::run(($l3 + 1640) & 0xFFFFFFFF);
F770::run($l21);
namespace\__copy($__bloodpdfEngineM, $l21, ($l3 + 1640) & 0xFFFFFFFF, 128);
namespace\__storeI64($l3 + 6656, 0);
namespace\__storeI64($l3 + 6664, 0);
namespace\__storeI64($l3 + 6672, 0);
F771::run(($l3 + 6680) & 0xFFFFFFFF, $l1, $l11, $l24, $l23, 1245920, 0, 0.0, ($l3 + 6656) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l3 + 1640) & 0xFFFFFFFF, ($l3 + 6680) & 0xFFFFFFFF, 5016);
F772::run(($l3 + 1640) & 0xFFFFFFFF, $l4, $l17, $l16, $l15, $l14, $l2, $l1);
$l27 = (namespace\__loadI64($l3 + 6672));
$l11 = (namespace\__loadI32($l3 + 6656));
$l5 = (namespace\__loadI64($l3 + 6664));
if ((($l5 === 0))) { goto B258; }
namespace\__copy($__bloodpdfEngineM, $l20, $l11, 112);
$l28 = (namespace\__loadI64(0 + 1299352));
$l29 = $l28 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)))) | ($l28 & -4294967296));
if ((($l27 === 0))) { goto B182; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l11 + 144) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l5 === 0))) === 0))) { goto B274; }
$l5 = 0;
goto B182;
B274:
$t75 = namespace\__loadI32($l4);
$t76 = namespace\__loadI64($l4 + 8);
$t77 = namespace\__loadI64($l4 + 16);
namespace\f442($t75, $t76, $t77);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 112) & 0xFFFFFFFF;
continue 1;
}
B258:
$l5 = (namespace\__loadI64(0 + 1299352));
$l29 = $l5 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)))) | ($l5 & -4294967296));
namespace\f150($l11, 0, $l27);
namespace\__storeI6432(0 + 1299352, $l5);
$l5 = $l6;
continue 1;
B183:
F340::run(($l3 + 1392) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64(0 + 1299352));
$l5 = $l6 & 4294967295;
$l6 = ((($l5 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)))) | ($l6 & -4294967296);
namespace\__storeI64(0 + 1299352, $l6);
if ((($l12 === 0))) { goto B304; }
namespace\f80($l10);
$l6 = (namespace\__loadI64(0 + 1299352));
B304:
namespace\__storeI64(0 + 1299352, ($l6 & -4294967296) | $l5);
goto B50;
B182:
namespace\f150($l11, $l5, $l27);
namespace\__storeI6432(0 + 1299352, $l29);
namespace\__copy($__bloodpdfEngineM, ($l3 + 1137) & 0xFFFFFFFF, ($l3 + 1521) & 0xFFFFFFFF, 119);
namespace\__copy($__bloodpdfEngineM, ($l3 + 1256) & 0xFFFFFFFF, $l18, 112);
$t82 = namespace\__loadI64($l0 + 3184);
$l5 = $l9;
if ((!(($l5 ^ \PHP_INT_MIN) < ($t82 ^ \PHP_INT_MIN)))) { goto B319; }
$t84 = namespace\__loadI32($l0 + 3176);
$l4 = (($l9 * 248) & 0xFFFFFFFF);
$l23 = (namespace\__loadF64((($t84 + $l4) & 0xFFFFFFFF) + 184));
$l24 = (namespace\__loadF64($l3 + 1256));
$l30 = (namespace\__loadF64($l3 + 1264));
F431::run($l0, ($l3 + 1256) & 0xFFFFFFFF, $l1, 0);
F612::run(($l3 + 1256) & 0xFFFFFFFF, ($l26 + $l23) - $l24, $l25 - $l30, $l15, $l14);
F773::run($l0, ($l3 + 1256) & 0xFFFFFFFF, $l9, 0);
F488::run($l13, 0);
$l29 = (namespace\__loadI64($l0 + 2848));
$l28 = (namespace\__loadI64($l0 + 2160));
$t90 = namespace\__loadI64($l0 + 2872);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t90 ^ \PHP_INT_MIN)))) { goto B341; }
$t92 = namespace\__loadI32($l7);
F774::run(($l3 + 1104) & 0xFFFFFFFF, ($t92 + ((($l9 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF);
goto B340;
B341:
namespace\__storeI64($l3 + 1112, 0);
namespace\__storeI64($l3 + 1104, 0);
namespace\__storeI64($l3 + 1128, -4616189618054758400);
namespace\__storeI64($l3 + 1120, -4616189618054758400);
B340:
$t93 = namespace\__loadI32($l2);
$l27 = (namespace\__loadI64($l2 + 8));
F775::run($l13, ($l3 + 1256) & 0xFFFFFFFF, $l17, $l16, $l15, $l14, $l1, (($l27 === 0)) ? 1299584 : $t93, $l27, ($l3 + 1104) & 0xFFFFFFFF);
$l27 = (namespace\__loadI64($l0 + 3112));
if ((($l27 === 0))) { goto B358; }
$t97 = namespace\__loadI64($l0 + 3184);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t97 ^ \PHP_INT_MIN)))) { goto B318; }
$l11 = (namespace\__loadI32($l0 + 3104));
$l9 = ((namespace\__loadI32($l0 + 3176)) + $l4) & 0xFFFFFFFF;
$l23 = (namespace\__loadF64($l9 + 176));
$l24 = (namespace\__loadF64($l9 + 168));
$l9 = (namespace\__loadI328U($l0 + 3501));
if ((((namespace\__loadI64($l0 + 3120)) !== 0))) { goto B376; }
namespace\__store24($l3 + 6680, 0, $l27, $l11);
F776::run(($l3 + 6680) & 0xFFFFFFFF, $l27, $l27, 2904265227);
$l11 = (namespace\__loadI32($l3 + 6680));
$l27 = (namespace\__loadI64($l3 + 6688));
namespace\__store24($l0 + 3104, (namespace\__loadI64($l3 + 6696)), $l27, $l11);
B376:
$l11 = (F777::run($l0, $l11, $l24, $l23, $l13, $l1, $l9));
$l27 = (namespace\__loadI64($l0 + 3184));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B179; }
namespace\__storeI64($l19, 0);
namespace\__storeI64($l19 + 8, 0);
namespace\__storeI32($l3 + 928, $l11);
$l11 = (namespace\__loadI32($l0 + 3176));
if ((((namespace\__loadI64($l0 + 3192)) !== 0))) { goto B406; }
namespace\__store24($l3 + 6680, 0, $l27, $l11);
F778::run(($l3 + 6680) & 0xFFFFFFFF, $l27, $l27, 2904265227);
$l11 = (namespace\__loadI32($l3 + 6680));
$l5 = (namespace\__loadI64($l3 + 6688));
namespace\__store24($l0 + 3176, (namespace\__loadI64($l3 + 6696)), $l5, $l11);
B406:
F779::run(((($l11 + $l4) & 0xFFFFFFFF) + 144) & 0xFFFFFFFF, ($l3 + 928) & 0xFFFFFFFF);
B358:
F780::run($l15, $l28);
F494::run($l14, $l29);
$l5 = $l6;
continue 1;
B319:
$t118 = namespace\__loadI32($l3 + 1288);
$t119 = namespace\__loadI64($l3 + 1296);
$t120 = namespace\__loadI64($l3 + 1304);
namespace\f442($t118, $t119, $t120);
$l5 = $l6;
continue 1;
B318:
break;
}
namespace\f48(1452132613, 211);
namespace\__trap();
B179:
namespace\f48(1452132613, 236);
namespace\__trap();
B113:
namespace\f45(1452132613, 30);
namespace\__trap();
B58:
namespace\f48(1229170683, 69);
namespace\__trap();
B51:
namespace\f45(1229170683, 36);
namespace\__trap();
B50:
$l4 = ($l0 + 4624) & 0xFFFFFFFF;
F462::run($l0);
$t121 = namespace\__loadI32($l0 + 3080);
$t122 = namespace\__loadI64($l0 + 3088);
$t123 = namespace\__loadI64($l0 + 3096);
F465::run($t121, $t122, $t123);
namespace\__zero24($l0 + 3080);
if ((((namespace\__loadI64($l0 + 3304)) !== 0))) { goto B465; }
if (((namespace\__loadI328U($l0 + 3504)) & 255)) { goto B465; }
F474::run(($l3 + 6680) & 0xFFFFFFFF);
$l11 = ($l0 + 1328) & 0xFFFFFFFF;
F475::run($l11);
namespace\__copy($__bloodpdfEngineM, $l11, ($l3 + 6680) & 0xFFFFFFFF, 312);
F476::run(($l3 + 6680) & 0xFFFFFFFF);
$l11 = ($l0 + 2192) & 0xFFFFFFFF;
F477::run($l11);
namespace\__copy($__bloodpdfEngineM, $l11, ($l3 + 6680) & 0xFFFFFFFF, 200);
F478::run(($l3 + 6680) & 0xFFFFFFFF);
$l11 = ($l0 + 1944) & 0xFFFFFFFF;
F479::run($l11);
namespace\__copy($__bloodpdfEngineM, $l11, ($l3 + 6680) & 0xFFFFFFFF, 248);
$t128 = namespace\__loadI32($l0 + 2840);
$t129 = namespace\__loadI64($l0 + 2848);
$t130 = namespace\__loadI64($l0 + 2856);
F480::run($t128, $t129, $t130);
namespace\__zero24($l0 + 2840);
B465:
$t131 = namespace\__loadI32($l0 + 2864);
$t132 = namespace\__loadI64($l0 + 2872);
$t133 = namespace\__loadI64($l0 + 2880);
F485::run($t131, $t132, $t133);
namespace\__zero24($l7);
$t134 = namespace\__loadI32($l0 + 4648);
$t135 = namespace\__loadI64($l0 + 4656);
$t136 = namespace\__loadI64($l0 + 4664);
namespace\f150($t134, $t135, $t136);
namespace\__zero24($l0 + 4648);
$t137 = namespace\__loadI32($l0 + 4672);
$t138 = namespace\__loadI64($l0 + 4680);
$t139 = namespace\__loadI64($l0 + 4688);
namespace\f150($t137, $t138, $t139);
namespace\__zero24($l0 + 4672);
$t140 = namespace\__loadI32($l0 + 4624);
$t141 = namespace\__loadI64($l0 + 4632);
$t142 = namespace\__loadI64($l0 + 4640);
namespace\f150($t140, $t141, $t142);
namespace\__zero24($l4);
$__bloodpdfEngineG0 = ($l3 + 11696) & 0xFFFFFFFF;
}
}
