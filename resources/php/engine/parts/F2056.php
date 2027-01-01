<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2056 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 3232) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadI64($l1 + 8));
if ((($l12 === 0))) { goto B31; }
if ((((namespace\__loadI328U($l2 + 485)) !== 1))) { goto B31; }
$l13 = (namespace\__loadF64($l2 + 416));
if ((($l13 <= (0.0)))) { goto B31; }
$l14 = (namespace\__loadI32($l1));
F1919::run(($l11 + 3176) & 0xFFFFFFFF, $l14, $l12);
F1571::run(($l11 + 3152) & 0xFFFFFFFF, $l14, $l12, $l2);
$l15 = (namespace\__loadI32($l11 + 3152));
$l16 = (namespace\__loadI64($l11 + 3160));
F1919::run(($l11 + 3120) & 0xFFFFFFFF, (($l16 === 0)) ? 1299392 : $l15, $l16);
$l17 = (namespace\__loadI32($l2 + 474));
$l18 = 1;
$l19 = 0;
$l20 = 0;
$l1 = $l7 & 1;
if ((($l1 === 0))) { goto B57; }
$l18 = 1;
$l19 = 0;
if ((((namespace\__loadI328U($l2 + 76)) !== 1))) { goto B63; }
$t13 = namespace\__loadI32($l2 + 72);
$l7 = ((namespace\__loadI328U($l2 + 77))) ? $l17 : $t13;
if ((($l7 < 16777216))) { goto B63; }
$l19 = 0;
$l20 = 0;
if (((((int)(((namespace\__loadF64($l2 + 424)) > (0.0)))) === 0))) { goto B57; }
$l19 = 1;
$l18 = 0;
$l20 = $l7;
goto B57;
B63:
$l20 = 0;
B57:
$l7 = (namespace\__loadI328U($l2 + 109));
$l21 = (namespace\__loadI32($l2 + 104));
if ((($l1 === 0))) { goto B91; }
$l1 = ($l2 + 48) & 0xFFFFFFFF;
$l22 = (namespace\__loadF64($l2 + 424));
if ((($l22 > (0.0)))) { goto B95; }
$l23 = 0;
namespace\__storeI328($l11 + 3040, 0);
goto B90;
B95:
F1575::run(($l11 + 3040) & 0xFFFFFFFF, $l0, $l3, $l4, $l1, ($l11 + 3176) & 0xFFFFFFFF, $l2, $l5, $l6, $l17);
$l23 = 1;
if (((namespace\__loadI328U($l11 + 3040)))) { goto B90; }
namespace\__storeI328($l11 + 96, 1);
namespace\__storeI64($l11 + 104, (namespace\__loadI64($l11 + 3120)));
namespace\__storeI64($l11 + 112, (namespace\__loadI64($l11 + 3128)));
namespace\__storeI64($l11 + 120, (namespace\__loadI64($l11 + 3136)));
namespace\__storeI64($l11 + 128, (namespace\__loadI64($l11 + 3144)));
F1576::run(($l11 + 2880) & 0xFFFFFFFF, $l0, $l3, $l4, $l1, ($l11 + 3176) & 0xFFFFFFFF, ($l11 + 96) & 0xFFFFFFFF, $l2, $l5, $l6, $l17);
$l23 = 0;
goto B89;
B91:
$l23 = 0;
namespace\__storeI328($l11 + 2880, 0);
namespace\__storeI328($l11 + 3040, 0);
$l24 = 0;
goto B88;
B90:
namespace\__storeI328($l11 + 2880, 0);
B89:
$l24 = 0;
if ((($l18 ^ 1) | $l23)) { goto B88; }
$l23 = 0;
if (((namespace\__loadI328U($l11 + 2880)))) { goto B88; }
$l16 = (namespace\__loadI64((($l2 + 64) & 0xFFFFFFFF)));
$t33 = namespace\__loadI64((($l2 + 56) & 0xFFFFFFFF));
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t33) === 0))) { goto B88; }
if (((((int)(($l22 > (0.0)))) === 0))) { goto B88; }
$l24 = (F1568::run($l0, $l3, 4, $l1));
B88:
$l25 = 0.75;
if (((namespace\__loadI328U($l2 + 488)))) { goto B148; }
$l25 = (F2057::run($l2));
B148:
$t40 = namespace\__loadF64($l2 + 400);
$l26 = $l25 * $t40;
$l1 = 0;
if ((((namespace\__loadI328U($l2 + 108)) === 1))) { goto B159; }
$l27 = 0;
goto B158;
B159:
$l27 = 0;
$l7 = ($l7) ? $l17 : $l21;
if ((($l7 < 16777216))) { goto B158; }
$l1 = ((int)(((namespace\__loadF64($l2 + 432)) > (0.0)))) & ((int)(($l26 > (0.0))));
$l27 = ($l1) ? $l7 : 0;
B158:
$l22 = (namespace\__loadF64($l2 + 432));
$l28 = ((int)(($l22 > (0.0)))) & ((int)(($l26 > (0.0))));
if (($l28)) { goto B177; }
namespace\__storeI328($l11 + 2800, 0);
goto B176;
B177:
$l7 = ($l2 + 80) & 0xFFFFFFFF;
F1575::run(($l11 + 2800) & 0xFFFFFFFF, $l0, $l3, $l4, $l7, ($l11 + 3176) & 0xFFFFFFFF, $l2, $l5, $l6, $l17);
if ((((namespace\__loadI328U($l11 + 2800)) === 0))) { goto B175; }
B176:
namespace\__storeI328($l11 + 2640, 0);
goto B174;
B175:
namespace\__storeI328($l11 + 56, 1);
namespace\__storeI64($l11 + 64, (namespace\__loadI64($l11 + 3120)));
namespace\__storeI64($l11 + 72, (namespace\__loadI64($l11 + 3128)));
namespace\__storeI64($l11 + 80, (namespace\__loadI64($l11 + 3136)));
namespace\__storeI64($l11 + 88, (namespace\__loadI64($l11 + 3144)));
F1576::run(($l11 + 2640) & 0xFFFFFFFF, $l0, $l3, $l4, $l7, ($l11 + 3176) & 0xFFFFFFFF, ($l11 + 56) & 0xFFFFFFFF, $l2, $l5, $l6, $l17);
$l28 = 0;
B174:
$l21 = 1;
$l7 = 1;
if ((($l18 ^ 1) | $l23)) { goto B209; }
$l7 = 1;
if (((namespace\__loadI328U($l11 + 2880)) & 255)) { goto B209; }
$l7 = (int)((($l24 & 255) !== 0));
B209:
if (($l1 | $l28)) { goto B218; }
$l21 = (namespace\__loadI328U($l11 + 2640));
if (($l7 | $l21)) { goto B218; }
if ((((namespace\__loadI328U($l11 + 2880)) !== 1))) { goto B225; }
F138::run(($l11 + 2880) & 0xFFFFFFFF);
B225:
if ((($l23 === 0))) { goto B231; }
F137::run(($l11 + 3040) & 0xFFFFFFFF);
B231:
if ((((namespace\__loadI64($l11 + 3168)) === 0))) { goto B31; }
namespace\f85($l15);
goto B31;
B218:
$l29 = $l20 << (8 & 63);
$l30 = $l19;
$l31 = (($l24 >> 32) & 4294967295);
$l32 = $l27 << (8 & 63);
$l33 = $l1;
$l34 = $l13 * $l22;
$l17 = (((int)(($l13 < (1.0)))) & $l7) & $l21;
$l35 = (namespace\__loadF64($l2 + 424));
$l36 = $l13 * $l35;
$l1 = 0;
$l18 = 0;
$l37 = 0;
$l16 = (namespace\__loadI64($l2 + 120));
if ((($l16 === 0))) { goto B255; }
namespace\f78(($l11 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l16, 0, 2534058697);
$l18 = (namespace\__loadI32($l11 + 8));
$l37 = (namespace\__loadI64($l11 + 24));
B255:
$l29 = $l29 | $l30;
$l20 = ($l31 & 0xFFFFFFFF);
$l30 = $l32 | $l33;
$l38 = ($l17) ? $l22 : $l34;
$l34 = ($l17) ? $l35 : $l36;
namespace\__store24($l11 + 2616, $l37, 0, $l18);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B275; }
$l22 = (namespace\__loadF64((((namespace\__loadI32($l2 + 112)) + $l1) & 0xFFFFFFFF)));
namespace\__storeF64((namespace\f74(($l11 + 2616) & 0xFFFFFFFF, 8, 2534058697)), $l25 * $l22);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B275:
if ((($l17 === 0))) { goto B290; }
F1833::run($l10, $l13);
B290:
namespace\__storeI6432($l11 + 2600, $l29);
namespace\__storeI648((($l11 + 2604) & 0xFFFFFFFF), (($l29 >> 32) & 4294967295));
namespace\__storeI328($l11 + 2480, 0);
namespace\__storeI64($l11 + 2520, (namespace\__loadI64($l11 + 3152)));
namespace\__storeI64($l11 + 2528, (namespace\__loadI64($l11 + 3160)));
namespace\__storeI64($l11 + 2536, (namespace\__loadI64($l11 + 3168)));
$l18 = (namespace\__loadI328U($l2 + 489));
$l22 = (namespace\__loadF64($l2 + 408));
$l1 = (namespace\__loadI328U($l2 + 479));
$l23 = (namespace\__loadI328U($l2 + 480));
$l19 = (namespace\__loadI328U($l2 + 481));
$l27 = ($l11 + 2320) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l27, ($l11 + 3040) & 0xFFFFFFFF, 80);
namespace\__storeI6432($l11 + 2605, $l30);
namespace\__storeI648((($l11 + 2609) & 0xFFFFFFFF), (($l30 >> 32) & 4294967295));
namespace\__storeI328($l11 + 2610, $l19);
namespace\__storeI328($l11 + 2612, $l23);
namespace\__storeI328($l11 + 2611, $l1);
namespace\__storeF64($l11 + 2568, $l26);
namespace\__storeF64($l11 + 2592, $l38);
namespace\__storeF64($l11 + 2584, $l34);
namespace\__storeF64($l11 + 2576, $l25 * $l22);
namespace\__storeI64($l11 + 2544, (namespace\__loadI64($l11 + 2616)));
namespace\__storeI64($l11 + 2552, (namespace\__loadI64($l11 + 2624)));
namespace\__storeI64($l11 + 2560, (namespace\__loadI64($l11 + 2632)));
namespace\__copy($__bloodpdfEngineM, ($l11 + 2000) & 0xFFFFFFFF, ($l11 + 2880) & 0xFFFFFFFF, 160);
namespace\__copy($__bloodpdfEngineM, ($l11 + 2400) & 0xFFFFFFFF, ($l11 + 2800) & 0xFFFFFFFF, 80);
namespace\__copy($__bloodpdfEngineM, ((($l11 + 2000) & 0xFFFFFFFF) + 160) & 0xFFFFFFFF, ($l11 + 2640) & 0xFFFFFFFF, 160);
namespace\__storeI328($l11 + 2613, $l18);
if (((($l24 & 255) !== 1))) { goto B342; }
if (($l21)) { goto B341; }
F1574::run(($l11 + 2000) & 0xFFFFFFFF);
goto B340;
B342:
if ((($l34 < $l38))) { goto B350; }
if ((($l38 != $l38))) { goto B350; }
if ((($l34 == $l38))) { goto B355; }
$l34 = $l38;
goto B350;
B355:
$l34 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l38))[1]) | (\unpack('q', \pack('e', $l34))[1]))))[1];
B350:
$l3 = 1;
if ((($l34 < (0.999)))) { goto B338; }
namespace\__storeI6432($l11 + 1373, $l30);
namespace\__storeI648((($l11 + 1377) & 0xFFFFFFFF), (($l30 >> 32) & 4294967295));
namespace\__storeI6432($l11 + 1368, $l29);
namespace\__storeI648($l11 + 1372, (($l29 >> 32) & 4294967295));
$l1 = ($l11 + 1368) & 0xFFFFFFFF;
$l16 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l16 === 0))) === 0))) { goto B374; }
$l3 = 0;
goto B338;
B374:
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B380; }
$l3 = 1;
if ((((namespace\__loadI32((($l1 + 1) & 0xFFFFFFFF))) < 4278190080))) { goto B338; }
B380:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l1 = ($l1 + 5) & 0xFFFFFFFF;
continue 1;
}
B341:
namespace\__copy($__bloodpdfEngineM, ($l11 + 136) & 0xFFFFFFFF, ($l11 + 2000) & 0xFFFFFFFF, 616);
if (($l18 & 1)) { goto B395; }
$l1 = $l18 ^ 1;
goto B339;
B395:
F1419::run($l10, ($l11 + 2000) & 0xFFFFFFFF);
B340:
$l1 = 0;
B339:
F1571::run(($l11 + 32) & 0xFFFFFFFF, $l14, $l12, $l2);
$t97 = F1572::run($l0, $l20, ($l11 + 3176) & 0xFFFFFFFF, ($l11 + 3176) & 0xFFFFFFFF, ($l11 + 32) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l34, $l8, $l9, $l10, 4096.0);
if (((($l1 & 255) === 0))) { goto B336; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1384) & 0xFFFFFFFF, ($l11 + 136) & 0xFFFFFFFF, 616);
$l9 = ($l11 + 1384) & 0xFFFFFFFF;
goto B337;
B338:
$l9 = ($l11 + 2000) & 0xFFFFFFFF;
$t99 = namespace\__loadI328U($l2 + 490);
if (((($l21 & ($l7 & ($l3 & $t99))) !== 1))) { goto B337; }
if (($l18 & 1)) { goto B337; }
$l4 = (namespace\__loadI32($l11 + 2520));
$l24 = (namespace\__loadI64($l11 + 2528));
namespace\__zero24($l11 + 3208);
$l0 = (($l24 === 0)) ? 1299392 : $l4;
$l1 = 0;
$l22 = 0.0;
$l12 = 0;
$l25 = 0.0;
$l13 = 0.0;
$l26 = 0.0;
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (int)(($l12 === $l24));
if (($l3)) { goto B438; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B335; }
$l2 = ($l12 & 0xFFFFFFFF);
if (((namespace\__loadI328U((($l4 + ((($l2 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF))))) { goto B437; }
B438:
if (((($l1 & 1) === 0))) { goto B449; }
$l16 = (\is_int($v64 = $l12 - $l29) ? $v64 : namespace\__sub64($l12, $l29));
$l16 = ((($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? 0 : $l16;
$l1 = ($l0 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B449; }
$t110 = namespace\f74(($l11 + 3208) & 0xFFFFFFFF, 56, 530698621);
namespace\__copy($__bloodpdfEngineM, $t110, $l1, 56);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
B449:
if (($l3)) { goto B434; }
$l2 = ($l12 & 0xFFFFFFFF);
$l25 = 0.0;
$l1 = 0;
$l29 = $l12;
$l22 = 0.0;
B437:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l2 = ($l0 + ((($l2 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t113 = (namespace\__loadI328U($l2));
if ($t113 === 0) { goto B477; } elseif ($t113 === 1) { goto B476; } elseif ($t113 === 2) { goto B475; } elseif ($t113 === 3) { continue 1; } else { goto B477; }
B477:
$l26 = (namespace\__loadF64($l2 + 16));
$l13 = (namespace\__loadF64($l2 + 8));
continue 1;
B476:
$l6 = (namespace\__loadF64($l2 + 16)) - $l26;
$l5 = (namespace\__loadF64($l2 + 8)) - $l13;
$l1 = ((int)(((\abs((($l22 * $l6) - ($l25 * $l5)))) > (0.001)))) | $l1;
if (((((int)((((\abs($l5)) + (\abs($l6))) > ((\abs($l25)) + (\abs($l22)))))) === 0))) { continue 1; }
$l22 = $l5;
$l25 = $l6;
continue 1;
B475:
$l1 = 1;
continue 1;
}
B434:
$l16 = (namespace\__loadI64($l11 + 3224));
$l1 = (namespace\__loadI32($l11 + 3208));
$l12 = (namespace\__loadI64($l11 + 3216));
if ((($l12 === 0))) { goto B509; }
$l2 = (namespace\__loadI32($l11 + 3212));
namespace\__copy($__bloodpdfEngineM, ($l11 + 752) & 0xFFFFFFFF, ($l11 + 2000) & 0xFFFFFFFF, 616);
F2058::run(($l11 + 752) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l11 + 1288)) === 0))) { goto B518; }
namespace\f85((namespace\__loadI6432U($l11 + 1272)));
B518:
namespace\__storeI32($l11 + 1358, 0);
namespace\__storeI328($l11 + 1357, 0);
namespace\__storeI64($l11 + 1288, $l16);
namespace\__storeI64($l11 + 1280, $l12);
namespace\__storeI32($l11 + 1276, $l2);
namespace\__storeI32($l11 + 1272, $l1);
if ((((namespace\__loadI328U($l11 + 1152)) !== 1))) { goto B531; }
F137::run(($l11 + 1152) & 0xFFFFFFFF);
B531:
namespace\__storeI328($l11 + 1152, 0);
if ((((namespace\__loadI328U($l11 + 912)) !== 1))) { goto B538; }
F138::run(($l11 + 912) & 0xFFFFFFFF);
B538:
namespace\__storeI328($l11 + 912, 0);
F1419::run($l10, ($l11 + 752) & 0xFFFFFFFF);
goto B508;
B509:
if ((($l16 === 0))) { goto B508; }
namespace\f85($l1);
B508:
namespace\__storeI32($l11 + 2601, 0);
namespace\__storeI328($l11 + 2600, 0);
if ((((namespace\__loadI328U($l11 + 2320)) !== 1))) { goto B554; }
F137::run($l27);
B554:
namespace\__storeI328($l11 + 2320, 0);
if ((((namespace\__loadI328U($l11 + 2000)) !== 1))) { goto B561; }
F138::run(($l11 + 2000) & 0xFFFFFFFF);
B561:
namespace\__storeI328($l11 + 2000, 0);
B337:
F1419::run($l10, $l9);
B336:
if ((($l17 === 0))) { goto B31; }
F1839::run($l10);
goto B31;
B335:
namespace\f48(265349310, 29);
namespace\__trap();
B31:
$__bloodpdfEngineG0 = ($l11 + 3232) & 0xFFFFFFFF;
}
}
