<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F772 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l8 = ($__bloodpdfEngineG0 - 2608) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l0 + 4472) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l0 + 4480));
if ((($l10 === 0))) { goto B16; }
$l11 = (namespace\__loadI32($l0 + 4472));
namespace\__storeI64($l9, 0);
namespace\__storeI64($l9 + 8, 0);
$l12 = (namespace\__loadI64($l0 + 4488));
namespace\__storeI64($l9 + 16, 0);
$l13 = $l10;
$l14 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B30; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 2336) & 0xFFFFFFFF, $l14, 136);
if ((($l12 !== 0))) { goto B36; }
F541::run(($l8 + 2336) & 0xFFFFFFFF);
B36:
namespace\__copy($__bloodpdfEngineM, ($l8 + 2472) & 0xFFFFFFFF, ($l8 + 2336) & 0xFFFFFFFF, 136);
F542::run($l0, $l7, ($l8 + 2472) & 0xFFFFFFFF, 0);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l14 + 136) & 0xFFFFFFFF;
F543::run(($l8 + 2472) & 0xFFFFFFFF);
continue 1;
}
B30:
$l13 = (namespace\__loadI64(0 + 1299352));
$l15 = $l13 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l15 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1)))) | ($l13 & -4294967296));
F511::run($l11, ($l11) ? ((($l12 === 0)) ? $l10 : 0) : $l10, $l12);
namespace\__storeI6432(0 + 1299352, $l13);
B16:
$l16 = ($l0 + 4424) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l0 + 4432));
if ((($l10 === 0))) { goto B57; }
$l17 = (namespace\__loadI32($l0 + 4424));
namespace\__storeI64($l16, 0);
namespace\__storeI64($l16 + 8, 0);
$l12 = (namespace\__loadI64($l0 + 4440));
namespace\__storeI64($l16 + 16, 0);
$l11 = ($l1 + 2648) & 0xFFFFFFFF;
$l13 = $l10;
$l14 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B72; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 2224) & 0xFFFFFFFF, $l14, 112);
if ((($l12 !== 0))) { goto B78; }
F424::run(($l8 + 2224) & 0xFFFFFFFF);
B78:
namespace\f145($l11, ($l8 + 2224) & 0xFFFFFFFF);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l14 + 112) & 0xFFFFFFFF;
continue 1;
}
B72:
$l13 = (namespace\__loadI64(0 + 1299352));
$l15 = $l13 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l15 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1)))) | ($l13 & -4294967296));
namespace\f150($l17, ($l17) ? ((($l12 === 0)) ? $l10 : 0) : $l10, $l12);
namespace\__storeI6432(0 + 1299352, $l13);
B57:
$l18 = ($l0 + 4760) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l0 + 4768));
if ((($l10 === 0))) { goto B99; }
$l19 = (namespace\__loadI32($l0 + 4760));
namespace\__storeI64($l18, 0);
namespace\__storeI64($l18 + 8, 0);
$l12 = (namespace\__loadI64($l0 + 4776));
namespace\__storeI64($l18 + 16, 0);
$l17 = ($l1 + 2696) & 0xFFFFFFFF;
$l13 = $l10;
$l14 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B114; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 1992) & 0xFFFFFFFF, $l14, 232);
if ((($l12 !== 0))) { goto B120; }
F432::run(($l8 + 1992) & 0xFFFFFFFF);
B120:
$t20 = namespace\f69($l17, 232, 3651964271);
namespace\__copy($__bloodpdfEngineM, $t20, ($l8 + 1992) & 0xFFFFFFFF, 232);
$l11 = ((namespace\__loadI32($l1 + 2832)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B98; }
namespace\__storeI32($l1 + 2832, $l11);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l14 + 232) & 0xFFFFFFFF;
continue 1;
}
B114:
$l13 = (namespace\__loadI64(0 + 1299352));
$l15 = $l13 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l15 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1)))) | ($l13 & -4294967296));
F433::run($l19, ($l19) ? ((($l12 === 0)) ? $l10 : 0) : $l10, $l12);
namespace\__storeI6432(0 + 1299352, $l13);
B99:
namespace\__storeI32($l1 + 2840, (namespace\__loadI32($l0 + 4968)));
$l19 = ($l0 + 4784) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l0 + 4792));
if ((($l10 === 0))) { goto B147; }
$l20 = (namespace\__loadI32($l0 + 4784));
namespace\__storeI64($l19, 0);
namespace\__storeI64($l19 + 8, 0);
$l12 = (namespace\__loadI64($l0 + 4800));
namespace\__storeI64($l19 + 16, 0);
$l17 = ($l1 + 2720) & 0xFFFFFFFF;
$l13 = $l10;
$l14 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B162; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 1848) & 0xFFFFFFFF, $l14, 144);
if ((($l12 !== 0))) { goto B168; }
F1195::run(($l8 + 1848) & 0xFFFFFFFF);
B168:
$t31 = namespace\f69($l17, 144, 3651964271);
namespace\__copy($__bloodpdfEngineM, $t31, ($l8 + 1848) & 0xFFFFFFFF, 144);
$l11 = ((namespace\__loadI32($l1 + 2836)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B97; }
namespace\__storeI32($l1 + 2836, $l11);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l14 + 144) & 0xFFFFFFFF;
continue 1;
}
B162:
$l13 = (namespace\__loadI64(0 + 1299352));
$l15 = $l13 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l15 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1)))) | ($l13 & -4294967296));
F430::run($l20, ($l20) ? ((($l12 === 0)) ? $l10 : 0) : $l10, $l12);
namespace\__storeI6432(0 + 1299352, $l13);
B147:
$l14 = ($l0 + 4448) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 4456)) === 0))) { goto B196; }
namespace\__zero24($l8 + 1824);
$l11 = ($l8 + 560) & 0xFFFFFFFF;
$l13 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B195; }
F538::run(($l8 + 552) & 0xFFFFFFFF, $l14);
if (((namespace\__loadI328U($l8 + 552)))) { goto B210; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 1688) & 0xFFFFFFFF, $l11, 136);
F539::run(($l8 + 1824) & 0xFFFFFFFF, ($l8 + 1688) & 0xFFFFFFFF);
B210:
$l13 = (namespace\__loadI64($l0 + 4456));
continue 1;
}
B196:
$l11 = ($l0 + 4328) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 4344)) === 0))) { goto B223; }
namespace\f80((namespace\__loadI6432U($l11)));
B223:
namespace\__zero24($l11);
$l11 = ($l0 + 1320) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 1320)) !== 1))) { goto B234; }
F372::run($l11);
B234:
namespace\__fill($__bloodpdfEngineM, $l11, 0, 176);
if ((((namespace\__loadI328U($l0)) !== 1))) { goto B241; }
F551::run($l0);
B241:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 472);
$l11 = ($l0 + 1072) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 1072)) !== 1))) { goto B249; }
F552::run($l11);
B249:
namespace\__fill($__bloodpdfEngineM, $l11, 0, 248);
$l11 = ($l0 + 784) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 784)) !== 1))) { goto B257; }
F553::run($l11);
B257:
namespace\__fill($__bloodpdfEngineM, $l11, 0, 288);
$t52 = namespace\__loadI32($l0 + 4376);
$t53 = namespace\__loadI64($l0 + 4384);
$t54 = namespace\__loadI64($l0 + 4392);
F510::run($t52, $t53, $t54);
namespace\__zero24($l0 + 4376);
$t55 = namespace\__loadI32($l0 + 4424);
$t56 = namespace\__loadI64($l0 + 4432);
$t57 = namespace\__loadI64($l0 + 4440);
namespace\f150($t55, $t56, $t57);
namespace\__zero24($l16);
$t58 = namespace\__loadI32($l0 + 4448);
$t59 = namespace\__loadI64($l0 + 4456);
$t60 = namespace\__loadI64($l0 + 4464);
F511::run($t58, $t59, $t60);
namespace\__zero24($l14);
$t61 = namespace\__loadI32($l0 + 4472);
$t62 = namespace\__loadI64($l0 + 4480);
$t63 = namespace\__loadI64($l0 + 4488);
F511::run($t61, $t62, $t63);
namespace\__zero24($l9);
$l14 = ($l0 + 4496) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 4512)) === 0))) { goto B293; }
namespace\f80((namespace\__loadI6432U($l14)));
B293:
namespace\__zero24($l14);
$l14 = ($l0 + 4520) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 4536)) === 0))) { goto B304; }
namespace\f80((namespace\__loadI6432U($l14)));
B304:
namespace\__zero24($l14);
$t70 = namespace\__loadI32($l0 + 4544);
$t71 = namespace\__loadI64($l0 + 4552);
$t72 = namespace\__loadI64($l0 + 4560);
F512::run($t70, $t71, $t72);
namespace\__zero24($l0 + 4544);
$t73 = namespace\__loadI32($l0 + 4568);
$t74 = namespace\__loadI64($l0 + 4576);
$t75 = namespace\__loadI64($l0 + 4584);
F513::run($t73, $t74, $t75);
namespace\__zero24($l0 + 4568);
$t76 = namespace\__loadI32($l0 + 4616);
$t77 = namespace\__loadI64($l0 + 4624);
$t78 = namespace\__loadI64($l0 + 4632);
F514::run($t76, $t77, $t78);
namespace\__zero24($l0 + 4616);
$l14 = ($l0 + 4640) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadI64($l0 + 4656)) === 0))) === 0))) { goto B194; }
goto B193;
B195:
namespace\__storeI64($l8 + 1680, (namespace\__loadI64($l0 + 4320)));
namespace\__storeI64($l8 + 1672, (namespace\__loadI64($l0 + 4312)));
namespace\__storeI64($l8 + 1664, (namespace\__loadI64($l0 + 4304)));
namespace\__storeI64($l8 + 1656, (namespace\__loadI64($l0 + 4296)));
F540::run($l0, $l7, ($l8 + 1824) & 0xFFFFFFFF, ($l8 + 1656) & 0xFFFFFFFF, 0, 0, 16, ($l1 + 2672) & 0xFFFFFFFF);
$l11 = ($l0 + 4328) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 4344)) === 0))) { goto B351; }
namespace\f80((namespace\__loadI6432U($l11)));
B351:
namespace\__zero24($l11);
$l11 = ($l0 + 1320) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 1320)) !== 1))) { goto B362; }
F372::run($l11);
B362:
namespace\__fill($__bloodpdfEngineM, $l11, 0, 176);
if ((((namespace\__loadI328U($l0)) !== 1))) { goto B369; }
F551::run($l0);
B369:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 472);
$l11 = ($l0 + 1072) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 1072)) !== 1))) { goto B377; }
F552::run($l11);
B377:
namespace\__fill($__bloodpdfEngineM, $l11, 0, 248);
$l11 = ($l0 + 784) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 784)) !== 1))) { goto B385; }
F553::run($l11);
B385:
namespace\__fill($__bloodpdfEngineM, $l11, 0, 288);
$t96 = namespace\__loadI32($l0 + 4376);
$t97 = namespace\__loadI64($l0 + 4384);
$t98 = namespace\__loadI64($l0 + 4392);
F510::run($t96, $t97, $t98);
namespace\__zero24($l0 + 4376);
$t99 = namespace\__loadI32($l0 + 4424);
$t100 = namespace\__loadI64($l0 + 4432);
$t101 = namespace\__loadI64($l0 + 4440);
namespace\f150($t99, $t100, $t101);
namespace\__zero24($l16);
$t102 = namespace\__loadI32($l0 + 4448);
$t103 = namespace\__loadI64($l0 + 4456);
$t104 = namespace\__loadI64($l0 + 4464);
F511::run($t102, $t103, $t104);
namespace\__zero24($l14);
$t105 = namespace\__loadI32($l0 + 4472);
$t106 = namespace\__loadI64($l0 + 4480);
$t107 = namespace\__loadI64($l0 + 4488);
F511::run($t105, $t106, $t107);
namespace\__zero24($l9);
$l14 = ($l0 + 4496) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 4512)) === 0))) { goto B421; }
namespace\f80((namespace\__loadI6432U($l14)));
B421:
namespace\__zero24($l14);
$l14 = ($l0 + 4520) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 4536)) === 0))) { goto B432; }
namespace\f80((namespace\__loadI6432U($l14)));
B432:
namespace\__zero24($l14);
$t114 = namespace\__loadI32($l0 + 4544);
$t115 = namespace\__loadI64($l0 + 4552);
$t116 = namespace\__loadI64($l0 + 4560);
F512::run($t114, $t115, $t116);
namespace\__zero24($l0 + 4544);
$t117 = namespace\__loadI32($l0 + 4568);
$t118 = namespace\__loadI64($l0 + 4576);
$t119 = namespace\__loadI64($l0 + 4584);
F513::run($t117, $t118, $t119);
namespace\__zero24($l0 + 4568);
$t120 = namespace\__loadI32($l0 + 4616);
$t121 = namespace\__loadI64($l0 + 4624);
$t122 = namespace\__loadI64($l0 + 4632);
F514::run($t120, $t121, $t122);
namespace\__zero24($l0 + 4616);
$l14 = ($l0 + 4640) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 4656)) === 0))) { goto B193; }
B194:
namespace\f80((namespace\__loadI6432U($l14)));
B193:
namespace\__zero24($l14);
$t126 = namespace\__loadI32($l0 + 4688);
$t127 = namespace\__loadI64($l0 + 4696);
$t128 = namespace\__loadI64($l0 + 4704);
F482::run($t126, $t127, $t128);
namespace\__zero24($l0 + 4688);
$t129 = namespace\__loadI32($l0 + 4712);
$t130 = namespace\__loadI64($l0 + 4720);
$t131 = namespace\__loadI64($l0 + 4728);
F515::run($t129, $t130, $t131);
namespace\__zero24($l0 + 4712);
$t132 = namespace\__loadI32($l0 + 4760);
$t133 = namespace\__loadI64($l0 + 4768);
$t134 = namespace\__loadI64($l0 + 4776);
F433::run($t132, $t133, $t134);
namespace\__zero24($l18);
$t135 = namespace\__loadI32($l0 + 4784);
$t136 = namespace\__loadI64($l0 + 4792);
$t137 = namespace\__loadI64($l0 + 4800);
F430::run($t135, $t136, $t137);
namespace\__zero24($l19);
$t138 = namespace\__loadI32($l0 + 4808);
$t139 = namespace\__loadI64($l0 + 4816);
$t140 = namespace\__loadI64($l0 + 4824);
F516::run($t138, $t139, $t140);
namespace\__zero24($l0 + 4808);
namespace\__storeI3216($l1 + 2848, (namespace\__loadI3216U($l0 + 4996)));
$l13 = (namespace\__loadI64($l0 + 4592));
namespace\__storeI64($l0 + 4592, 0);
$l12 = (namespace\__loadI64($l0 + 4600));
namespace\__storeI64($l0 + 4600, 0);
$l10 = (namespace\__loadI64($l0 + 4608));
namespace\__storeI64($l0 + 4608, 0);
namespace\__storeI64($l8 + 864, $l13);
namespace\__storeI64($l8 + 872, $l12);
namespace\__storeI64($l8 + 880, $l10);
$l14 = ($l1 + 2744) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1 + 2760)) < 1))) { goto B524; }
namespace\f64($l14);
B524:
namespace\__storeI64($l14 + 16, (namespace\__loadI64($l8 + 880)));
namespace\__storeI64($l14 + 8, (namespace\__loadI64($l8 + 872)));
namespace\__storeI64($l14, (namespace\__loadI64($l8 + 864)));
namespace\__storeI32($l1 + 2844, (namespace\__loadI32($l0 + 4896)));
$l14 = ($l0 + 2496) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 552) & 0xFFFFFFFF, $l14, 280);
namespace\__fill($__bloodpdfEngineM, $l14, 0, 280);
$l14 = ($l1 + 1000) & 0xFFFFFFFF;
F382::run($l14);
namespace\__copy($__bloodpdfEngineM, $l14, ($l8 + 552) & 0xFFFFFFFF, 280);
$l13 = (namespace\__loadI64($l0 + 4664));
namespace\__storeI64($l0 + 4664, 0);
$l12 = (namespace\__loadI64($l0 + 4672));
namespace\__storeI64($l0 + 4672, 0);
$l10 = (namespace\__loadI64($l0 + 4680));
namespace\__storeI64($l0 + 4680, 0);
namespace\__storeI64($l8 + 568, $l10);
namespace\__storeI64($l8 + 560, $l12);
namespace\__storeI64($l8 + 552, $l13);
$t154 = namespace\__loadI32($l1 + 2528);
$t155 = namespace\__loadI64($l1 + 2536);
$t156 = namespace\__loadI64($l1 + 2544);
namespace\f315($t154, $t155, $t156);
namespace\__storeI64($l1 + 2544, (namespace\__loadI64($l8 + 568)));
namespace\__storeI64($l1 + 2536, (namespace\__loadI64($l8 + 560)));
namespace\__storeI64($l1 + 2528, (namespace\__loadI64($l8 + 552)));
$l13 = (namespace\__loadI64($l0 + 2424));
namespace\__storeI64($l0 + 2424, 0);
$l12 = (namespace\__loadI64($l0 + 2432));
namespace\__storeI64($l0 + 2432, 0);
$l10 = (namespace\__loadI64($l0 + 2440));
namespace\__storeI64($l0 + 2440, 0);
namespace\__storeI64($l8 + 568, $l10);
namespace\__storeI64($l8 + 560, $l12);
namespace\__storeI64($l8 + 552, $l13);
$l14 = ($l1 + 2552) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1 + 2568)) === 0))) { goto B579; }
namespace\f80((namespace\__loadI6432U($l14)));
B579:
namespace\__storeI64($l14 + 16, (namespace\__loadI64($l8 + 568)));
namespace\__storeI64($l14 + 8, (namespace\__loadI64($l8 + 560)));
namespace\__storeI64($l14, (namespace\__loadI64($l8 + 552)));
$l14 = ($l0 + 1496) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 552) & 0xFFFFFFFF, $l14, 128);
namespace\__fill($__bloodpdfEngineM, $l14, 0, 128);
$l14 = ($l1 + 1280) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1528) & 0xFFFFFFFF, $l14, 128);
namespace\__copy($__bloodpdfEngineM, $l14, ($l8 + 552) & 0xFFFFFFFF, 128);
$l14 = ($l0 + 1624) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 552) & 0xFFFFFFFF, $l14, 128);
namespace\__fill($__bloodpdfEngineM, $l14, 0, 128);
$l14 = ($l1 + 1408) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1400) & 0xFFFFFFFF, $l14, 128);
namespace\__copy($__bloodpdfEngineM, $l14, ($l8 + 552) & 0xFFFFFFFF, 128);
$l14 = ($l0 + 1752) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 552) & 0xFFFFFFFF, $l14, 128);
namespace\__fill($__bloodpdfEngineM, $l14, 0, 128);
$l14 = ($l1 + 1664) & 0xFFFFFFFF;
namespace\f689($l14);
namespace\__copy($__bloodpdfEngineM, $l14, ($l8 + 552) & 0xFFFFFFFF, 128);
$l14 = ($l0 + 1880) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 552) & 0xFFFFFFFF, $l14, 128);
namespace\__fill($__bloodpdfEngineM, $l14, 0, 128);
$l14 = ($l1 + 1792) & 0xFFFFFFFF;
namespace\f689($l14);
namespace\__copy($__bloodpdfEngineM, $l14, ($l8 + 552) & 0xFFFFFFFF, 128);
$l14 = ($l0 + 2008) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 552) & 0xFFFFFFFF, $l14, 128);
namespace\__fill($__bloodpdfEngineM, $l14, 0, 128);
$l14 = ($l1 + 1920) & 0xFFFFFFFF;
namespace\f689($l14);
namespace\__copy($__bloodpdfEngineM, $l14, ($l8 + 552) & 0xFFFFFFFF, 128);
$l14 = ($l0 + 2136) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 552) & 0xFFFFFFFF, $l14, 128);
namespace\__fill($__bloodpdfEngineM, $l14, 0, 128);
$l14 = ($l1 + 2048) & 0xFFFFFFFF;
namespace\f689($l14);
namespace\__copy($__bloodpdfEngineM, $l14, ($l8 + 552) & 0xFFFFFFFF, 128);
$l14 = ($l0 + 2264) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 552) & 0xFFFFFFFF, $l14, 128);
namespace\__fill($__bloodpdfEngineM, $l14, 0, 128);
$l14 = ($l1 + 2176) & 0xFFFFFFFF;
namespace\f689($l14);
namespace\__copy($__bloodpdfEngineM, $l14, ($l8 + 552) & 0xFFFFFFFF, 128);
$l13 = (namespace\__loadI64($l0 + 2448));
namespace\__storeI64($l0 + 2448, 0);
$l12 = (namespace\__loadI64($l0 + 2456));
namespace\__storeI64($l0 + 2456, 0);
$l10 = (namespace\__loadI64($l0 + 2464));
namespace\__storeI64($l0 + 2464, 0);
namespace\__storeI64($l8 + 568, $l10);
namespace\__storeI64($l8 + 560, $l12);
namespace\__storeI64($l8 + 552, $l13);
$t172 = namespace\__loadI32($l1 + 2768);
$t173 = namespace\__loadI64($l1 + 2776);
$t174 = namespace\__loadI64($l1 + 2784);
F560::run($t172, $t173, $t174);
namespace\__storeI64($l1 + 2784, (namespace\__loadI64($l8 + 568)));
namespace\__storeI64($l1 + 2776, (namespace\__loadI64($l8 + 560)));
namespace\__storeI64($l1 + 2768, (namespace\__loadI64($l8 + 552)));
$l14 = ($l0 + 472) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 552) & 0xFFFFFFFF, $l14, 312);
namespace\__fill($__bloodpdfEngineM, $l14, 0, 312);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1088) & 0xFFFFFFFF, $l2, 312);
namespace\__copy($__bloodpdfEngineM, $l2, ($l8 + 552) & 0xFFFFFFFF, 312);
$l14 = ($l0 + 3024) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 552) & 0xFFFFFFFF, $l14, 200);
namespace\__fill($__bloodpdfEngineM, $l14, 0, 200);
namespace\__copy($__bloodpdfEngineM, ($l8 + 888) & 0xFFFFFFFF, $l3, 200);
namespace\__copy($__bloodpdfEngineM, $l3, ($l8 + 552) & 0xFFFFFFFF, 200);
$l14 = ($l0 + 2776) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 552) & 0xFFFFFFFF, $l14, 248);
namespace\__fill($__bloodpdfEngineM, $l14, 0, 248);
F479::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l8 + 552) & 0xFFFFFFFF, 248);
$l13 = (namespace\__loadI64($l0 + 4352));
namespace\__storeI64($l0 + 4352, 0);
$l12 = (namespace\__loadI64($l0 + 4360));
namespace\__storeI64($l0 + 4360, 0);
$l10 = (namespace\__loadI64($l0 + 4368));
namespace\__storeI64($l0 + 4368, 0);
namespace\__storeI64($l8 + 568, $l10);
namespace\__storeI64($l8 + 560, $l12);
namespace\__storeI64($l8 + 552, $l13);
$t181 = namespace\__loadI32($l5);
$t182 = namespace\__loadI64($l5 + 8);
$t183 = namespace\__loadI64($l5 + 16);
F480::run($t181, $t182, $t183);
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l8 + 568)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l8 + 560)));
namespace\__storeI64($l5, (namespace\__loadI64($l8 + 552)));
$l13 = (namespace\__loadI64($l0 + 4400));
namespace\__storeI64($l0 + 4400, 0);
$l12 = (namespace\__loadI64($l0 + 4408));
namespace\__storeI64($l0 + 4408, 0);
$l10 = (namespace\__loadI64($l0 + 4416));
namespace\__storeI64($l0 + 4416, 0);
namespace\__storeI64($l8 + 568, $l10);
namespace\__storeI64($l8 + 560, $l12);
namespace\__storeI64($l8 + 552, $l13);
$t190 = namespace\__loadI32($l6);
$t191 = namespace\__loadI64($l6 + 8);
$t192 = namespace\__loadI64($l6 + 16);
F364::run($t190, $t191, $t192);
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l8 + 568)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l8 + 560)));
namespace\__storeI64($l6, (namespace\__loadI64($l8 + 552)));
$l13 = (namespace\__loadI64($l0 + 4736));
namespace\__storeI64($l0 + 4736, 0);
$l12 = (namespace\__loadI64($l0 + 4744));
namespace\__storeI64($l0 + 4744, 0);
$l10 = (namespace\__loadI64($l0 + 4752));
namespace\__storeI64($l0 + 4752, 0);
namespace\__storeI64($l8 + 568, $l10);
namespace\__storeI64($l8 + 560, $l12);
namespace\__storeI64($l8 + 552, $l13);
$l14 = ($l1 + 2624) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1 + 2640)) === 0))) { goto B728; }
namespace\f80((namespace\__loadI6432U($l14)));
B728:
namespace\__storeI64($l14 + 16, (namespace\__loadI64($l8 + 568)));
namespace\__storeI64($l14 + 8, (namespace\__loadI64($l8 + 560)));
namespace\__storeI64($l14, (namespace\__loadI64($l8 + 552)));
namespace\__copy($__bloodpdfEngineM, ($l1 + 2304) & 0xFFFFFFFF, ($l0 + 3960) & 0xFFFFFFFF, 96);
namespace\__storeI32($l1 + 2824, (namespace\__loadI32($l0 + 4956)));
namespace\__copy($__bloodpdfEngineM, ($l1 + 2400) & 0xFFFFFFFF, ($l0 + 4056) & 0xFFFFFFFF, 96);
namespace\__storeI32($l1 + 2828, (namespace\__loadI32($l0 + 4960)));
$l14 = ($l0 + 3224) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 104) & 0xFFFFFFFF, $l14, 128);
namespace\__fill($__bloodpdfEngineM, $l14, 0, 128);
$l14 = ($l0 + 3864) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 8) & 0xFFFFFFFF, $l14, 96);
namespace\__fill($__bloodpdfEngineM, $l14, 0, 96);
namespace\__copy($__bloodpdfEngineM, ($l8 + 240) & 0xFFFFFFFF, ($l8 + 1088) & 0xFFFFFFFF, 312);
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B754; }
F1689::run($l1);
B754:
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l8 + 233) & 0xFFFFFFFF, 319);
namespace\__copy($__bloodpdfEngineM, ($l1 + 320) & 0xFFFFFFFF, ($l8 + 888) & 0xFFFFFFFF, 200);
namespace\__copy($__bloodpdfEngineM, ($l1 + 520) & 0xFFFFFFFF, ($l8 + 1528) & 0xFFFFFFFF, 128);
namespace\__copy($__bloodpdfEngineM, ($l1 + 648) & 0xFFFFFFFF, ($l8 + 1400) & 0xFFFFFFFF, 128);
namespace\__copy($__bloodpdfEngineM, ($l1 + 776) & 0xFFFFFFFF, ($l8 + 104) & 0xFFFFFFFF, 128);
namespace\__copy($__bloodpdfEngineM, ($l1 + 904) & 0xFFFFFFFF, ($l8 + 8) & 0xFFFFFFFF, 96);
F523::run($l0);
$__bloodpdfEngineG0 = ($l8 + 2608) & 0xFFFFFFFF;
return;
B98:
namespace\f45(1825982135, 53);
namespace\__trap();
B97:
namespace\f45(1825982135, 82);
namespace\__trap();
}
}
