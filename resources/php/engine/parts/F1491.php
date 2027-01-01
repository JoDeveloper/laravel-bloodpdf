<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1491 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l6 = ($__bloodpdfEngineG0 - 4320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (namespace\__loadI328U($l2 + 3108));
$t1 = namespace\__loadI328U($l0 + 1320);
$l8 = ((int)(($l7 !== 0))) & ((int)(($t1 !== 0)));
if ((($l8 === 0))) { goto B29; }
$l9 = (namespace\__loadI64($l2 + 2496));
namespace\__storeI64($l6 + 16, $l9);
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l2 + 2488)));
namespace\__storeI64($l6, (namespace\__loadI64($l2 + 2480)));
$l5 = ($l4 & 255) ? $l5 : (0.0);
$l4 = (int)(($l7 === 2));
if ((($l9 > 0))) { goto B46; }
if ((($l9 !== -5764607523034234880))) { goto B45; }
B46:
namespace\f73($l6);
B45:
namespace\__storeI32($l6 + 48, $l1);
namespace\__storeI328($l6 + 52, $l4);
namespace\__storeF64($l6 + 32, $l5);
namespace\__storeF64($l6 + 24, $l3);
namespace\__storeF64($l6 + 40, (namespace\__loadF64($l2 + 2808)));
$t9 = namespace\f74(($l0 + 4320) & 0xFFFFFFFF, 56, 403783513);
namespace\__copy($__bloodpdfEngineM, $t9, $l6, 56);
$l10 = (namespace\__loadI64($l0 + 4328));
$l11 = (int)(($l10 === 0));
if (($l11)) { goto B29; }
if ((((namespace\__loadI32($l0 + 2488)) > 65535))) { goto B29; }
$l12 = (namespace\__loadI64($l0 + 2648));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B29; }
$l7 = (namespace\__loadI32($l0 + 2640));
$l4 = ((($l7 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l4)) === 4294967295))) { goto B29; }
$l13 = (namespace\__loadI32($l0 + 4320));
$l5 = (namespace\__loadF64($l0 + 4552));
$l3 = (namespace\__loadF64($l0 + 4544));
$l2 = (namespace\__loadI328U($l0));
namespace\__storeI328($l0, 0);
if ((($l2 === 0))) { goto B90; }
namespace\__copy($__bloodpdfEngineM, ($l6 + 1336) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 464);
goto B89;
B90:
if ((((namespace\__loadI328U($l0 + 1320)) === 0))) { goto B29; }
F346::run(($l6 + 1336) & 0xFFFFFFFF, ($l0 + 1328) & 0xFFFFFFFF);
B89:
$l14 = ($l0 + 2496) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l6 + 3856) & 0xFFFFFFFF, ($l6 + 1336) & 0xFFFFFFFF, 464);
$l2 = (namespace\__loadI328U($l0 + 1072));
namespace\__storeI328($l0 + 1072, 0);
if ((($l2 === 0))) { goto B108; }
$l2 = ($l0 + 1080) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l6 + 3616) & 0xFFFFFFFF, $l2, 240);
if ((((namespace\__loadI64($l6 + 3792)) !== $l12))) { goto B107; }
namespace\__copy($__bloodpdfEngineM, ($l6 + 1096) & 0xFFFFFFFF, $l2, 240);
goto B106;
B108:
$t30 = namespace\__loadI328U($l6 + 4312);
$t31 = namespace\__loadI328U($l6 + 4313);
$t32 = namespace\__loadI328U($l6 + 4314);
$t33 = namespace\__loadI328U($l6 + 4315);
F1008::run(($l6 + 1096) & 0xFFFFFFFF, $l14, ($l6 + 4112) & 0xFFFFFFFF, $t30, $t31, $t32, $t33);
goto B106;
B107:
F1645::run(($l6 + 3616) & 0xFFFFFFFF);
$t34 = namespace\__loadI328U($l6 + 4312);
$t35 = namespace\__loadI328U($l6 + 4313);
$t36 = namespace\__loadI328U($l6 + 4314);
$t37 = namespace\__loadI328U($l6 + 4315);
F1008::run(($l6 + 1096) & 0xFFFFFFFF, $l14, ($l6 + 4112) & 0xFFFFFFFF, $t34, $t35, $t36, $t37);
B106:
namespace\__copy($__bloodpdfEngineM, ($l6 + 3376) & 0xFFFFFFFF, ($l6 + 1096) & 0xFFFFFFFF, 240);
$l2 = (namespace\__loadI328U($l0 + 784));
namespace\__storeI328($l0 + 784, 0);
if ((($l2 === 0))) { goto B138; }
$l15 = ($l0 + 792) & 0xFFFFFFFF;
goto B137;
B138:
namespace\__fill($__bloodpdfEngineM, ($l6 + 3256) & 0xFFFFFFFF, 0, 117);
namespace\__fill($__bloodpdfEngineM, ($l6 + 3096) & 0xFFFFFFFF, 0, 129);
$l15 = ($l6 + 3096) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 1320)) === 0))) { goto B137; }
$l9 = (namespace\__loadI64($l0 + 1432));
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B137; }
$t44 = namespace\__loadI32($l0 + 1424);
namespace\__copy($__bloodpdfEngineM, ($l6 + 592) & 0xFFFFFFFF, ($t44 + $l2) & 0xFFFFFFFF, 80);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l2 = ($l2 + 80) & 0xFFFFFFFF;
F2117::run(($l6 + 592) & 0xFFFFFFFF);
F972::run(($l6 + 3096) & 0xFFFFFFFF, ($l6 + 592) & 0xFFFFFFFF);
continue 1;
}
B137:
$l16 = ($l11) ? 1299392 : $l13;
$l17 = ($l0 + 1) & 0xFFFFFFFF;
$l18 = ($l0 + 1073) & 0xFFFFFFFF;
$l19 = ($l0 + 1072) & 0xFFFFFFFF;
$l20 = ($l0 + 785) & 0xFFFFFFFF;
$l21 = ($l0 + 784) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l6 + 2816) & 0xFFFFFFFF, $l15, 280);
namespace\__storeI64($l6 + 2808, (namespace\__loadI64($l0 + 2416)));
namespace\__storeI64($l6 + 2800, (namespace\__loadI64($l0 + 2408)));
namespace\__storeI64($l6 + 2792, (namespace\__loadI64($l0 + 2400)));
namespace\__storeI64($l6 + 2784, (namespace\__loadI64($l0 + 2392)));
F2118::run(($l6 + 2784) & 0xFFFFFFFF);
namespace\__storeF64($l6 + 2776, (namespace\__loadF64($l0 + 2472)));
namespace\__storeF64($l6 + 2768, (namespace\__loadF64($l0 + 2480)));
namespace\__fill($__bloodpdfEngineM, ($l6 + 2640) & 0xFFFFFFFF, 0, 128);
namespace\__zero24($l6 + 2616);
$l2 = ((F271::run(64, 4, 1377830443)) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, $l2, 255, 256);
namespace\__store24($l6 + 2592, 64, 64, $l2);
namespace\__storeI64($l6 + 2568, 0);
namespace\__storeI64($l6 + 2576, 0);
namespace\__storeI64($l6 + 2584, 0);
namespace\__storeI64($l6 + 2544, 0);
namespace\__storeI64($l6 + 2552, 0);
namespace\__storeI64($l6 + 2560, 0);
namespace\__storeI64($l6 + 2520, 0);
namespace\__storeI64($l6 + 2528, 0);
namespace\__storeI64($l6 + 2536, 0);
namespace\__storeI64($l6 + 2496, 0);
namespace\__storeI64($l6 + 2504, 0);
namespace\__storeI64($l6 + 2512, 0);
namespace\__storeI64($l6 + 2472, 0);
namespace\__storeI64($l6 + 2480, 0);
namespace\__storeI64($l6 + 2488, 0);
namespace\__zero24($l6 + 2448);
namespace\__zero24($l6 + 2424);
namespace\__zero24($l6 + 2400);
namespace\__zero24($l6 + 2376);
namespace\__zero24($l6 + 2352);
namespace\__storeI64($l6 + 2328, 0);
namespace\__storeI64($l6 + 2336, 0);
namespace\__storeI64($l6 + 2344, 0);
namespace\__zero24($l6 + 2304);
namespace\__zero24($l6 + 2280);
namespace\__zero24($l6 + 2256);
namespace\__zero24($l6 + 2232);
namespace\__zero24($l6 + 2208);
namespace\__zero24($l6 + 2184);
namespace\__zero24($l6 + 2160);
namespace\__zero24($l6 + 2136);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (namespace\__loadI32($l4));
if ((($l2 === 4294967295))) { goto B257; }
namespace\__storeI32((namespace\f74(($l6 + 2136) & 0xFFFFFFFF, 4, 1377830443)), $l2);
if ((!(($l2 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B256; }
$l4 = ((($l7 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
B257:
$l9 = (namespace\__loadI64($l6 + 2144));
$l13 = (namespace\__loadI32($l6 + 2136));
$l2 = ((((((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l13) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B277; }
$l11 = (namespace\__loadI32($l2));
$l4 = (namespace\f74(($l6 + 2160) & 0xFFFFFFFF, 16, 1377830443));
namespace\__storeI64($l4 + 8, -4294967295);
namespace\__storeI32($l4 + 4, $l1);
namespace\__storeI32($l4, $l11);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
continue 1;
}
B277:
if ((((namespace\__loadI64($l6 + 2152)) === 0))) { goto B294; }
namespace\f85($l13);
B294:
F486::run(($l6 + 592) & 0xFFFFFFFF);
$l22 = ($l0 + 472) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l6 + 1824) & 0xFFFFFFFF, $l22, 312);
namespace\__copy($__bloodpdfEngineM, $l22, ($l6 + 592) & 0xFFFFFFFF, 312);
$l23 = ($l0 + 2264) & 0xFFFFFFFF;
$l24 = ($l0 + 2136) & 0xFFFFFFFF;
$l25 = ($l0 + 2008) & 0xFFFFFFFF;
$l26 = ($l0 + 1880) & 0xFFFFFFFF;
$l27 = ($l0 + 1752) & 0xFFFFFFFF;
$l28 = ($l0 + 1624) & 0xFFFFFFFF;
$l29 = ($l0 + 1496) & 0xFFFFFFFF;
$l30 = ($l0 + 2424) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (namespace\__loadI64($l6 + 2168));
if ((($l9 === 0))) { goto B317; }
$l1 = (namespace\__loadI32($l0 + 2488));
if ((($l1 <= 65535))) { goto B316; }
if ((((namespace\__loadI64($l6 + 2176)) === 0))) { goto B326; }
namespace\f85((namespace\__loadI6432U($l6 + 2160)));
B326:
$t70 = namespace\__loadI32($l6 + 2184);
$t71 = namespace\__loadI64($l6 + 2192);
$t72 = namespace\__loadI64($l6 + 2200);
F1697::run($t70, $t71, $t72);
$t73 = namespace\__loadI32($l6 + 2208);
$t74 = namespace\__loadI64($l6 + 2216);
$t75 = namespace\__loadI64($l6 + 2224);
F1697::run($t73, $t74, $t75);
$t76 = namespace\__loadI32($l6 + 2232);
$t77 = namespace\__loadI64($l6 + 2240);
$t78 = namespace\__loadI64($l6 + 2248);
F1697::run($t76, $t77, $t78);
$t79 = namespace\__loadI32($l6 + 2256);
$t80 = namespace\__loadI64($l6 + 2264);
$t81 = namespace\__loadI64($l6 + 2272);
F1697::run($t79, $t80, $t81);
$t82 = namespace\__loadI32($l6 + 2280);
$t83 = namespace\__loadI64($l6 + 2288);
$t84 = namespace\__loadI64($l6 + 2296);
F1697::run($t82, $t83, $t84);
$t85 = namespace\__loadI32($l6 + 2304);
$t86 = namespace\__loadI64($l6 + 2312);
$t87 = namespace\__loadI64($l6 + 2320);
F1697::run($t85, $t86, $t87);
$t88 = namespace\__loadI32($l6 + 2328);
$t89 = namespace\__loadI64($l6 + 2336);
$t90 = namespace\__loadI64($l6 + 2344);
F1697::run($t88, $t89, $t90);
$t91 = namespace\__loadI32($l6 + 2352);
$t92 = namespace\__loadI64($l6 + 2360);
$t93 = namespace\__loadI64($l6 + 2368);
F1697::run($t91, $t92, $t93);
if ((((namespace\__loadI64($l6 + 2392)) === 0))) { goto B365; }
namespace\f85((namespace\__loadI6432U($l6 + 2376)));
B365:
if ((((namespace\__loadI64($l6 + 2416)) === 0))) { goto B372; }
namespace\f85((namespace\__loadI6432U($l6 + 2400)));
B372:
if ((((namespace\__loadI64($l6 + 2440)) === 0))) { goto B379; }
namespace\f85((namespace\__loadI6432U($l6 + 2424)));
B379:
if ((((namespace\__loadI64($l6 + 2464)) === 0))) { goto B386; }
namespace\f85((namespace\__loadI6432U($l6 + 2448)));
B386:
if ((((namespace\__loadI64($l6 + 2488)) === 0))) { goto B393; }
namespace\f85((namespace\__loadI6432U($l6 + 2472)));
B393:
if ((((namespace\__loadI64($l6 + 2512)) === 0))) { goto B400; }
namespace\f85((namespace\__loadI6432U($l6 + 2496)));
B400:
if ((((namespace\__loadI64($l6 + 2536)) === 0))) { goto B407; }
namespace\f85((namespace\__loadI6432U($l6 + 2520)));
B407:
if ((((namespace\__loadI64($l6 + 2560)) === 0))) { goto B414; }
namespace\f85((namespace\__loadI6432U($l6 + 2544)));
B414:
$t118 = namespace\__loadI32($l6 + 2568);
$t119 = namespace\__loadI64($l6 + 2576);
$t120 = namespace\__loadI64($l6 + 2584);
F1782::run($t118, $t119, $t120);
if ((((namespace\__loadI64($l6 + 2608)) === 0))) { goto B254; }
goto B255;
B317:
if ((((namespace\__loadI64($l6 + 2176)) === 0))) { goto B430; }
namespace\f85((namespace\__loadI6432U($l6 + 2160)));
B430:
$t126 = namespace\__loadI32($l6 + 2184);
$t127 = namespace\__loadI64($l6 + 2192);
$t128 = namespace\__loadI64($l6 + 2200);
F1697::run($t126, $t127, $t128);
$t129 = namespace\__loadI32($l6 + 2208);
$t130 = namespace\__loadI64($l6 + 2216);
$t131 = namespace\__loadI64($l6 + 2224);
F1697::run($t129, $t130, $t131);
$t132 = namespace\__loadI32($l6 + 2232);
$t133 = namespace\__loadI64($l6 + 2240);
$t134 = namespace\__loadI64($l6 + 2248);
F1697::run($t132, $t133, $t134);
$t135 = namespace\__loadI32($l6 + 2256);
$t136 = namespace\__loadI64($l6 + 2264);
$t137 = namespace\__loadI64($l6 + 2272);
F1697::run($t135, $t136, $t137);
$t138 = namespace\__loadI32($l6 + 2280);
$t139 = namespace\__loadI64($l6 + 2288);
$t140 = namespace\__loadI64($l6 + 2296);
F1697::run($t138, $t139, $t140);
$t141 = namespace\__loadI32($l6 + 2304);
$t142 = namespace\__loadI64($l6 + 2312);
$t143 = namespace\__loadI64($l6 + 2320);
F1697::run($t141, $t142, $t143);
$t144 = namespace\__loadI32($l6 + 2328);
$t145 = namespace\__loadI64($l6 + 2336);
$t146 = namespace\__loadI64($l6 + 2344);
F1697::run($t144, $t145, $t146);
$t147 = namespace\__loadI32($l6 + 2352);
$t148 = namespace\__loadI64($l6 + 2360);
$t149 = namespace\__loadI64($l6 + 2368);
F1697::run($t147, $t148, $t149);
if ((((namespace\__loadI64($l6 + 2392)) === 0))) { goto B469; }
namespace\f85((namespace\__loadI6432U($l6 + 2376)));
B469:
if ((((namespace\__loadI64($l6 + 2416)) === 0))) { goto B476; }
namespace\f85((namespace\__loadI6432U($l6 + 2400)));
B476:
if ((((namespace\__loadI64($l6 + 2440)) === 0))) { goto B483; }
namespace\f85((namespace\__loadI6432U($l6 + 2424)));
B483:
if ((((namespace\__loadI64($l6 + 2464)) === 0))) { goto B490; }
namespace\f85((namespace\__loadI6432U($l6 + 2448)));
B490:
if ((((namespace\__loadI64($l6 + 2488)) === 0))) { goto B497; }
namespace\f85((namespace\__loadI6432U($l6 + 2472)));
B497:
if ((((namespace\__loadI64($l6 + 2512)) === 0))) { goto B504; }
namespace\f85((namespace\__loadI6432U($l6 + 2496)));
B504:
if ((((namespace\__loadI64($l6 + 2536)) === 0))) { goto B511; }
namespace\f85((namespace\__loadI6432U($l6 + 2520)));
B511:
if ((((namespace\__loadI64($l6 + 2560)) === 0))) { goto B518; }
namespace\f85((namespace\__loadI6432U($l6 + 2544)));
B518:
$t174 = namespace\__loadI32($l6 + 2568);
$t175 = namespace\__loadI64($l6 + 2576);
$t176 = namespace\__loadI64($l6 + 2584);
F1782::run($t174, $t175, $t176);
if (((((int)(((namespace\__loadI64($l6 + 2608)) === 0))) === 0))) { goto B255; }
goto B254;
B316:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
namespace\__storeI64($l6 + 2168, $l9);
$l2 = ((namespace\__loadI32($l6 + 2160)) + (((($l9 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l2));
$l9 = $l11;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { continue 1; }
$l4 = (namespace\__loadI32($l2 + 12));
$l31 = (namespace\__loadI32($l2 + 8));
$l2 = (namespace\__loadI32($l2 + 4));
namespace\__storeI32($l0 + 2488, ($l1 + 1) & 0xFFFFFFFF);
$l1 = ($l7 + ((($l11 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l1 + 26) & 0xFFFFFFFF))) === 1))) { goto B550; }
$l32 = (namespace\__loadI64($l0 + 2432));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B312; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B313; }
$l1 = (namespace\__loadI32($l0 + 2424));
$l2 = (namespace\__loadI32((($l1 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l0 + 2440)) !== 0))) { goto B565; }
namespace\__store24($l6 + 592, 0, $l32, $l1);
F569::run(($l6 + 592) & 0xFFFFFFFF, $l32, $l32, 1377830443);
$l1 = (namespace\__loadI32($l6 + 592));
$l9 = (namespace\__loadI64($l6 + 600));
namespace\__store24($l0 + 2424, (namespace\__loadI64($l6 + 608)), $l9, $l1);
B565:
namespace\__storeI32((($l1 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
continue 1;
B550:
namespace\__zero24($l6 + 1064);
namespace\__storeI64($l6 + 1088, 4294967295);
$l2 = (F976::run($l14, ($l6 + 3376) & 0xFFFFFFFF, ($l6 + 3856) & 0xFFFFFFFF, $l11, $l2, $l4, $l16, $l10, ($l6 + 1064) & 0xFFFFFFFF, 0, ($l6 + 2776) & 0xFFFFFFFF, ($l6 + 2768) & 0xFFFFFFFF, $l3, $l5, ($l6 + 1824) & 0xFFFFFFFF, $l30, $l29, $l28, $l27, $l26, $l25, $l24, $l23, ($l6 + 2816) & 0xFFFFFFFF, ($l6 + 2640) & 0xFFFFFFFF, ($l6 + 2616) & 0xFFFFFFFF, ($l6 + 2592) & 0xFFFFFFFF, ($l6 + 2568) & 0xFFFFFFFF, ($l6 + 2544) & 0xFFFFFFFF, ($l6 + 2520) & 0xFFFFFFFF, ($l6 + 2496) & 0xFFFFFFFF, ($l6 + 2472) & 0xFFFFFFFF, ($l6 + 2448) & 0xFFFFFFFF, ($l6 + 2424) & 0xFFFFFFFF, ($l6 + 2400) & 0xFFFFFFFF, ($l6 + 2376) & 0xFFFFFFFF, ($l6 + 2352) & 0xFFFFFFFF, ($l6 + 2328) & 0xFFFFFFFF, ($l6 + 2304) & 0xFFFFFFFF, ($l6 + 2280) & 0xFFFFFFFF, ($l6 + 2256) & 0xFFFFFFFF, ($l6 + 2232) & 0xFFFFFFFF, ($l6 + 2208) & 0xFFFFFFFF, ($l6 + 2184) & 0xFFFFFFFF, ($l6 + 2784) & 0xFFFFFFFF));
if ((($l31 > 127))) { continue 1; }
$l32 = (namespace\__loadI64($l0 + 2432));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B595; }
$l13 = ($l2 & 1) ? $l11 : $l4;
namespace\__storeI64($l6 + 1800, 0);
namespace\__storeI64($l6 + 1808, 0);
namespace\__storeI64($l6 + 1816, 0);
$l2 = ($l1 + 4) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l30));
$l15 = (namespace\__loadI32((($l4 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (namespace\__loadI32($l2));
if ((($l2 === 4294967295))) { goto B614; }
$l9 = $l2;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B613; }
$l1 = ($l7 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l1 + 26) & 0xFFFFFFFF))) !== 1))) { goto B622; }
namespace\__storeI32((namespace\f74(($l6 + 1800) & 0xFFFFFFFF, 4, 1377830443)), $l2);
goto B611;
B622:
if (((($l9 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B612; }
namespace\f48(688915221, 402);
namespace\__trap();
B614:
$l15 = ($l31 + 1) & 0xFFFFFFFF;
$l31 = (namespace\__loadI32($l6 + 1800));
$l9 = (namespace\__loadI64($l6 + 1808));
$l1 = ((($l31 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B642; }
$l4 = (namespace\__loadI32($l1));
$l2 = (namespace\f74(($l6 + 2160) & 0xFFFFFFFF, 16, 1377830443));
namespace\__storeI32($l2 + 12, $l13);
namespace\__storeI32($l2 + 8, $l15);
namespace\__storeI32($l2 + 4, $l11);
namespace\__storeI32($l2, $l4);
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
continue 1;
}
B642:
if ((((namespace\__loadI64($l6 + 1816)) === 0))) { continue 2; }
namespace\f85($l31);
continue 2;
B613:
namespace\f48(688915221, 397);
namespace\__trap();
B612:
if ((((namespace\__loadI64($l0 + 2440)) !== 0))) { goto B669; }
namespace\__store24($l6 + 592, 0, $l32, $l4);
F569::run(($l6 + 592) & 0xFFFFFFFF, $l32, $l32, 1377830443);
$l4 = (namespace\__loadI32($l6 + 592));
$l32 = (namespace\__loadI64($l6 + 600));
namespace\__store24($l0 + 2424, (namespace\__loadI64($l6 + 608)), $l32, $l4);
B669:
namespace\__storeI32((($l4 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
B611:
$l2 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B595:
break;
}
namespace\f48(688915221, 369);
namespace\__trap();
B313:
namespace\f48(688915221, 285);
namespace\__trap();
B312:
namespace\f48(688915221, 290);
namespace\__trap();
B256:
namespace\f48(688915221, 187);
namespace\__trap();
B255:
namespace\f85((namespace\__loadI6432U($l6 + 2592)));
B254:
$t223 = namespace\__loadI32($l6 + 2616);
$t224 = namespace\__loadI64($l6 + 2624);
$t225 = namespace\__loadI64($l6 + 2632);
F991::run($t223, $t224, $t225);
namespace\f665(($l6 + 2640) & 0xFFFFFFFF);
$t226 = namespace\__loadI32($l6 + 2784);
$t227 = namespace\__loadI64($l6 + 2792);
$t228 = namespace\__loadI64($l6 + 2800);
F373::run($t226, $t227, $t228);
F487::run($l22);
namespace\__copy($__bloodpdfEngineM, $l22, ($l6 + 1824) & 0xFFFFFFFF, 312);
namespace\__copy($__bloodpdfEngineM, ((($l6 + 592) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l6 + 3856) & 0xFFFFFFFF, 464);
if ((((namespace\__loadI328U($l0)) !== 1))) { goto B723; }
F541::run($l0);
B723:
namespace\__storeI328($l0, 1);
namespace\__copy($__bloodpdfEngineM, $l17, ($l6 + 592) & 0xFFFFFFFF, 471);
namespace\__copy($__bloodpdfEngineM, ((($l6 + 345) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l6 + 3376) & 0xFFFFFFFF, 240);
if ((((namespace\__loadI328U($l0 + 1072)) !== 1))) { goto B732; }
F542::run($l19);
B732:
namespace\__storeI328($l19, 1);
namespace\__copy($__bloodpdfEngineM, $l18, ($l6 + 345) & 0xFFFFFFFF, 247);
namespace\__copy($__bloodpdfEngineM, ($l6 + 65) & 0xFFFFFFFF, ($l6 + 2816) & 0xFFFFFFFF, 280);
if ((((namespace\__loadI328U($l21)) !== 1))) { goto B741; }
F543::run($l21);
B741:
namespace\__storeI328($l21, 1);
namespace\__copy($__bloodpdfEngineM, $l20, ($l6 + 58) & 0xFFFFFFFF, 287);
B29:
$__bloodpdfEngineG0 = ($l6 + 4320) & 0xFFFFFFFF;
return $l8;
}
}
