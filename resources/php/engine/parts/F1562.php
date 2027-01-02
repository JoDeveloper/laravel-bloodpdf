<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1562 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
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
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l7 = ($__bloodpdfEngineG0 - 8752) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = (namespace\__loadI64($l1 + 736));
$l9 = $l3;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B52; }
$l10 = (namespace\__loadI32($l1 + 728));
$l11 = (($l3 * 3152) & 0xFFFFFFFF);
$l12 = ($l10 + $l11) & 0xFFFFFFFF;
$l13 = (namespace\__loadI328U($l12 + 3132));
$t4 = namespace\__loadI328U($l1 + 1320);
$l14 = ((int)(($l13 !== 0))) & ((int)((($t4 & 255) !== 0)));
if ((($l14 !== 1))) { goto B47; }
$l15 = (namespace\__loadI64($l12 + 2520));
namespace\__storeI64($l7 + 40, $l15);
namespace\__storeI64($l7 + 32, (namespace\__loadI64($l12 + 2512)));
namespace\__storeI64($l7 + 24, (namespace\__loadI64($l12 + 2504)));
if ((($l15 > 0))) { goto B76; }
if ((($l15 !== -5764607523034234880))) { goto B75; }
B76:
namespace\f115(($l7 + 24) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l1 + 736));
B75:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B51; }
$l16 = (namespace\__loadF64((((namespace\__loadI32($l1 + 728)) + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 2832));
$l3 = (namespace\f69(($l1 + 4616) & 0xFFFFFFFF, 56, 3762298777));
namespace\__storeI328($l3 + 52, (int)(($l13 === 2)));
namespace\__storeI32($l3 + 48, $l2);
namespace\__storeF64($l3 + 40, $l16);
namespace\__storeF64($l3 + 32, ($l5 & 255) ? $l6 : (0.0));
namespace\__storeF64($l3 + 24, $l4);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l7 + 40)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l7 + 32)));
namespace\__storeI64($l3, (namespace\__loadI64($l7 + 24)));
$l17 = (namespace\__loadI64($l1 + 4624));
$l12 = (int)(($l17 === 0));
if (($l12)) { goto B48; }
if ((((namespace\__loadI32($l1 + 2488)) > 65535))) { goto B48; }
$l15 = (namespace\__loadI64($l1 + 2648));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B48; }
$l10 = (namespace\__loadI32($l1 + 2640));
$l18 = ($l10 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l18 + 4)) === 4294967295))) { goto B48; }
$l19 = (namespace\__loadI32($l1 + 4616));
$l6 = (namespace\__loadF64($l1 + 4840));
$l4 = (namespace\__loadF64($l1 + 4848));
$l3 = (namespace\__loadI328U($l1));
namespace\__storeI328($l1, 0);
if ((($l3 === 0))) { goto B132; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 1360) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 464);
goto B131;
B132:
if ((((namespace\__loadI328U($l1 + 1320)) === 0))) { goto B48; }
F317::run(($l7 + 1360) & 0xFFFFFFFF, ($l1 + 1328) & 0xFFFFFFFF);
B131:
$l20 = ($l1 + 2496) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l7 + 8288) & 0xFFFFFFFF, ($l7 + 1360) & 0xFFFFFFFF, 464);
$l3 = (namespace\__loadI328U($l1 + 1072));
namespace\__storeI328($l1 + 1072, 0);
if ((($l3 === 0))) { goto B148; }
$l3 = ($l1 + 1080) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l7 + 8048) & 0xFFFFFFFF, $l3, 240);
if ((((namespace\__loadI64($l7 + 8224)) !== $l15))) { goto B50; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 1120) & 0xFFFFFFFF, $l3, 240);
goto B49;
B148:
$t39 = namespace\__loadI328U($l7 + 8744);
$t40 = namespace\__loadI328U($l7 + 8745);
$t41 = namespace\__loadI328U($l7 + 8746);
$t42 = namespace\__loadI328U($l7 + 8747);
F1044::run(($l7 + 1120) & 0xFFFFFFFF, $l20, ($l7 + 8544) & 0xFFFFFFFF, $t39, $t40, $t41, $t42);
goto B49;
B52:
namespace\f48(1881149388, 1);
namespace\__trap();
B51:
namespace\f48(1881149388, 36);
namespace\__trap();
B50:
F2152::run(($l7 + 8048) & 0xFFFFFFFF);
$t43 = namespace\__loadI328U($l7 + 8744);
$t44 = namespace\__loadI328U($l7 + 8745);
$t45 = namespace\__loadI328U($l7 + 8746);
$t46 = namespace\__loadI328U($l7 + 8747);
F1044::run(($l7 + 1120) & 0xFFFFFFFF, $l20, ($l7 + 8544) & 0xFFFFFFFF, $t43, $t44, $t45, $t46);
B49:
namespace\__copy($__bloodpdfEngineM, ($l7 + 7808) & 0xFFFFFFFF, ($l7 + 1120) & 0xFFFFFFFF, 240);
$l21 = (namespace\__loadI328U($l1 + 784));
namespace\__storeI328($l1 + 784, 0);
if ((($l21 === 0))) { goto B184; }
$l5 = ($l1 + 792) & 0xFFFFFFFF;
goto B183;
B184:
namespace\__fill($__bloodpdfEngineM, ($l7 + 7688) & 0xFFFFFFFF, 0, 117);
namespace\__fill($__bloodpdfEngineM, ($l7 + 7528) & 0xFFFFFFFF, 0, 129);
$l5 = ($l7 + 7528) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1 + 1320)) === 0))) { goto B183; }
$l8 = (namespace\__loadI64($l1 + 1432));
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B183; }
$t53 = namespace\__loadI32($l1 + 1424);
namespace\__copy($__bloodpdfEngineM, ($l7 + 2208) & 0xFFFFFFFF, ($t53 + $l3) & 0xFFFFFFFF, 80);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l3 = ($l3 + 80) & 0xFFFFFFFF;
F2153::run(($l7 + 2208) & 0xFFFFFFFF);
F1009::run(($l7 + 7528) & 0xFFFFFFFF, ($l7 + 2208) & 0xFFFFFFFF);
continue 1;
}
B183:
namespace\__copy($__bloodpdfEngineM, ($l7 + 7248) & 0xFFFFFFFF, $l5, 280);
namespace\__storeI64($l7 + 7240, (namespace\__loadI64($l1 + 2416)));
namespace\__storeI64($l7 + 7232, (namespace\__loadI64($l1 + 2408)));
namespace\__storeI64($l7 + 7224, (namespace\__loadI64($l1 + 2400)));
namespace\__storeI64($l7 + 7216, (namespace\__loadI64($l1 + 2392)));
F2154::run(($l7 + 7216) & 0xFFFFFFFF);
namespace\__storeF64($l7 + 7208, (namespace\__loadF64($l1 + 2472)));
namespace\__storeF64($l7 + 7200, (namespace\__loadF64($l1 + 2480)));
namespace\__fill($__bloodpdfEngineM, ($l7 + 7072) & 0xFFFFFFFF, 0, 128);
namespace\__zero24($l7 + 7048);
$l3 = ((F265::run(64, 4, 1377830443)) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, $l3, 255, 256);
namespace\__store24($l7 + 7024, 64, 64, $l3);
namespace\__storeI64($l7 + 7000, 0);
namespace\__storeI64($l7 + 7008, 0);
namespace\__storeI64($l7 + 7016, 0);
namespace\__storeI64($l7 + 6976, 0);
namespace\__storeI64($l7 + 6984, 0);
namespace\__storeI64($l7 + 6992, 0);
namespace\__storeI64($l7 + 6952, 0);
namespace\__storeI64($l7 + 6960, 0);
namespace\__storeI64($l7 + 6968, 0);
namespace\__storeI64($l7 + 6928, 0);
namespace\__storeI64($l7 + 6936, 0);
namespace\__storeI64($l7 + 6944, 0);
namespace\__storeI64($l7 + 6904, 0);
namespace\__storeI64($l7 + 6912, 0);
namespace\__storeI64($l7 + 6920, 0);
namespace\__zero24($l7 + 6880);
namespace\__storeI64($l7 + 6856, 0);
namespace\__storeI64($l7 + 6864, 0);
namespace\__storeI64($l7 + 6872, 0);
namespace\__storeI64($l7 + 6832, 0);
namespace\__storeI64($l7 + 6840, 0);
namespace\__storeI64($l7 + 6848, 0);
namespace\__storeI64($l7 + 6808, 0);
namespace\__storeI64($l7 + 6816, 0);
namespace\__storeI64($l7 + 6824, 0);
namespace\__storeI64($l7 + 6784, 0);
namespace\__storeI64($l7 + 6792, 0);
namespace\__storeI64($l7 + 6800, 0);
namespace\__storeI64($l7 + 6760, 0);
namespace\__storeI64($l7 + 6768, 0);
namespace\__storeI64($l7 + 6776, 0);
namespace\__zero24($l7 + 6736);
namespace\__zero24($l7 + 6712);
namespace\__zero24($l7 + 6688);
namespace\__zero24($l7 + 6664);
namespace\__zero24($l7 + 6640);
namespace\__storeI64($l7 + 6616, 0);
namespace\__storeI64($l7 + 6624, 0);
namespace\__storeI64($l7 + 6632, 0);
if (($l21)) { goto B288; }
namespace\__zero24($l7 + 6592);
$l3 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 4294967295))) { goto B295; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B295; }
namespace\__storeI32((namespace\f69(($l7 + 6592) & 0xFFFFFFFF, 4, 1377830443)), $l3);
$l3 = (namespace\__loadI32((($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
continue 1;
}
B295:
namespace\__copy($__bloodpdfEngineM, ($l7 + 6280) & 0xFFFFFFFF, ($l1 + 472) & 0xFFFFFFFF, 312);
F2155::run(($l7 + 6280) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 6272, (namespace\__loadI64($l1 + 2440)));
namespace\__storeI64($l7 + 6264, (namespace\__loadI64($l1 + 2432)));
namespace\__storeI64($l7 + 6256, (namespace\__loadI64($l1 + 2424)));
F556::run(($l7 + 6256) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l7 + 6128) & 0xFFFFFFFF, 0, 128);
namespace\__fill($__bloodpdfEngineM, ($l7 + 6000) & 0xFFFFFFFF, 0, 128);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5872) & 0xFFFFFFFF, 0, 128);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5744) & 0xFFFFFFFF, 0, 128);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5616) & 0xFFFFFFFF, 0, 128);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5488) & 0xFFFFFFFF, 0, 128);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5360) & 0xFFFFFFFF, 0, 128);
$l22 = ($l1 + 2424) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l7 + 6600));
$l23 = (namespace\__loadI32($l7 + 6592));
$l5 = ((((((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l23) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l24 = (namespace\__loadI3216U($l7 + 8036)) & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B342; }
$l3 = (namespace\__loadI32($l5));
$l25 = $l3;
if ((!(($l25 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B339; }
$l13 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l13 + 26)) !== 1))) { goto B335; }
$l26 = (namespace\__loadI328U($l13 + 27));
$l27 = 0;
$t78 = namespace\__loadI64($l1 + 2432);
if ((!(($l25 ^ \PHP_INT_MIN) < ($t78 ^ \PHP_INT_MIN)))) { goto B357; }
$l27 = (namespace\__loadI32((((namespace\__loadI32($l22)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B357:
$l28 = (namespace\__loadI3216U($l13 + 24));
$l13 = (namespace\__loadI32($l13));
$t84 = namespace\__loadI32($l1 + 728);
$t85 = namespace\__loadI64($l1 + 736);
F554::run(($l7 + 2208) & 0xFFFFFFFF, $t84, $t85, $l27);
if (($l26 & 1)) { goto B338; }
if (((($l28 & 65535) !== $l24))) { goto B341; }
$l29 = (namespace\__loadF64($l7 + 5040));
namespace\__storeF64($l7 + 7208, $l29);
$l16 = (namespace\__loadF64($l7 + 5048));
$l27 = (namespace\__loadI328U($l7 + 5282));
namespace\f888(($l7 + 2208) & 0xFFFFFFFF);
namespace\__storeF64($l7 + 7200, ($l27) ? ($l29 * $l16) : $l16);
goto B336;
B342:
F514::run(0, 0, 0);
namespace\f689(($l7 + 5360) & 0xFFFFFFFF);
namespace\f689(($l7 + 5488) & 0xFFFFFFFF);
namespace\f689(($l7 + 5616) & 0xFFFFFFFF);
namespace\f689(($l7 + 5744) & 0xFFFFFFFF);
namespace\f689(($l7 + 5872) & 0xFFFFFFFF);
namespace\f689(($l7 + 6000) & 0xFFFFFFFF);
namespace\f689(($l7 + 6128) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 6272)) === 0))) { goto B395; }
namespace\f80((namespace\__loadI6432U($l7 + 6256)));
B395:
F475::run(($l7 + 6280) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 6608)) === 0))) { goto B403; }
namespace\f80($l23);
B403:
namespace\f689(($l7 + 7072) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l7 + 7072) & 0xFFFFFFFF, 0, 128);
F1473::run(($l7 + 7048) & 0xFFFFFFFF);
$l8 = 0;
$l3 = (namespace\__loadI32($l7 + 7024));
$l25 = (namespace\__loadI64($l7 + 7032));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 64))) { goto B340; }
if ((($l25 === $l8))) { goto B337; }
namespace\__storeI32($l3, 4294967295);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B341:
namespace\f888(($l7 + 2208) & 0xFFFFFFFF);
goto B336;
B340:
F165::run(($l7 + 7000) & 0xFFFFFFFF);
goto B288;
B339:
namespace\f48(688915221, 249);
namespace\__trap();
B338:
namespace\f888(($l7 + 2208) & 0xFFFFFFFF);
goto B336;
B337:
namespace\f48(688915221, 360);
namespace\__trap();
B336:
namespace\__zero24($l7 + 1088);
namespace\__storeI64($l7 + 1112, 4294967295);
$t100 = F1013::run($l20, ($l7 + 1120) & 0xFFFFFFFF, ($l7 + 1360) & 0xFFFFFFFF, $l3, (($l13 === 4294967295)) ? $l3 : $l13, 4294967295, 1299584, 0, ($l7 + 1088) & 0xFFFFFFFF, 0, ($l7 + 7208) & 0xFFFFFFFF, ($l7 + 7200) & 0xFFFFFFFF, $l6, $l4, ($l7 + 6280) & 0xFFFFFFFF, ($l7 + 6256) & 0xFFFFFFFF, ($l7 + 6128) & 0xFFFFFFFF, ($l7 + 6000) & 0xFFFFFFFF, ($l7 + 5872) & 0xFFFFFFFF, ($l7 + 5744) & 0xFFFFFFFF, ($l7 + 5616) & 0xFFFFFFFF, ($l7 + 5488) & 0xFFFFFFFF, ($l7 + 5360) & 0xFFFFFFFF, ($l7 + 7248) & 0xFFFFFFFF, ($l7 + 7072) & 0xFFFFFFFF, ($l7 + 7048) & 0xFFFFFFFF, ($l7 + 7024) & 0xFFFFFFFF, ($l7 + 7000) & 0xFFFFFFFF, ($l7 + 6976) & 0xFFFFFFFF, ($l7 + 6952) & 0xFFFFFFFF, ($l7 + 6928) & 0xFFFFFFFF, ($l7 + 6904) & 0xFFFFFFFF, ($l7 + 6880) & 0xFFFFFFFF, ($l7 + 6856) & 0xFFFFFFFF, ($l7 + 6832) & 0xFFFFFFFF, ($l7 + 6808) & 0xFFFFFFFF, ($l7 + 6784) & 0xFFFFFFFF, ($l7 + 6760) & 0xFFFFFFFF, ($l7 + 6736) & 0xFFFFFFFF, ($l7 + 6712) & 0xFFFFFFFF, ($l7 + 6688) & 0xFFFFFFFF, ($l7 + 6664) & 0xFFFFFFFF, ($l7 + 6640) & 0xFFFFFFFF, ($l7 + 6616) & 0xFFFFFFFF, ($l7 + 7216) & 0xFFFFFFFF);
B335:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
B288:
$l22 = ($l12) ? 1299584 : $l19;
$l3 = ($l18 + 4) & 0xFFFFFFFF;
$l30 = ($l1 + 1) & 0xFFFFFFFF;
$l31 = ($l1 + 1073) & 0xFFFFFFFF;
$l32 = ($l1 + 1072) & 0xFFFFFFFF;
$l33 = ($l1 + 785) & 0xFFFFFFFF;
$l34 = ($l1 + 784) & 0xFFFFFFFF;
namespace\__zero24($l7 + 2184);
namespace\__storeI64($l7 + 2160, 0);
namespace\__storeI64($l7 + 2168, 0);
namespace\__storeI64($l7 + 2176, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (namespace\__loadI32($l3));
if ((($l3 === 4294967295))) { goto B471; }
namespace\__storeI32((namespace\f69(($l7 + 2160) & 0xFFFFFFFF, 4, 1377830443)), $l3);
if ((!(($l3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B470; }
$l3 = ((($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
B471:
$l8 = (namespace\__loadI64($l7 + 2168));
$l13 = (namespace\__loadI32($l7 + 2160));
$l3 = ((((((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l13) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B491; }
$l5 = (namespace\__loadI32($l3));
$l12 = (namespace\f69(($l7 + 2184) & 0xFFFFFFFF, 16, 1377830443));
namespace\__storeI64($l12 + 8, -4294967295);
namespace\__storeI32($l12 + 4, $l2);
namespace\__storeI32($l12, $l5);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
continue 1;
}
B491:
if ((((namespace\__loadI64($l7 + 2176)) === 0))) { goto B508; }
namespace\f80($l13);
B508:
F474::run(($l7 + 584) & 0xFFFFFFFF);
$l35 = ($l1 + 472) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l7 + 1848) & 0xFFFFFFFF, $l35, 312);
namespace\__copy($__bloodpdfEngineM, $l35, ($l7 + 584) & 0xFFFFFFFF, 312);
$l24 = ($l1 + 2264) & 0xFFFFFFFF;
$l23 = ($l1 + 2136) & 0xFFFFFFFF;
$l36 = ($l1 + 2008) & 0xFFFFFFFF;
$l37 = ($l1 + 1880) & 0xFFFFFFFF;
$l38 = ($l1 + 1752) & 0xFFFFFFFF;
$l39 = ($l1 + 1624) & 0xFFFFFFFF;
$l40 = ($l1 + 1496) & 0xFFFFFFFF;
$l28 = ($l1 + 2424) & 0xFFFFFFFF;
$l41 = ($l7 + 7456) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = (namespace\__loadI64($l7 + 2192));
if ((($l8 === 0))) { goto B537; }
$l12 = (namespace\__loadI32($l1 + 2488));
if ((($l12 <= 65535))) { goto B536; }
if ((((namespace\__loadI64($l7 + 2200)) === 0))) { goto B546; }
namespace\f80((namespace\__loadI6432U($l7 + 2184)));
B546:
$t119 = namespace\__loadI32($l7 + 6616);
$t120 = namespace\__loadI64($l7 + 6624);
$t121 = namespace\__loadI64($l7 + 6632);
F1720::run($t119, $t120, $t121);
$t122 = namespace\__loadI32($l7 + 6640);
$t123 = namespace\__loadI64($l7 + 6648);
$t124 = namespace\__loadI64($l7 + 6656);
F1720::run($t122, $t123, $t124);
$t125 = namespace\__loadI32($l7 + 6664);
$t126 = namespace\__loadI64($l7 + 6672);
$t127 = namespace\__loadI64($l7 + 6680);
F1720::run($t125, $t126, $t127);
$t128 = namespace\__loadI32($l7 + 6688);
$t129 = namespace\__loadI64($l7 + 6696);
$t130 = namespace\__loadI64($l7 + 6704);
F1720::run($t128, $t129, $t130);
$t131 = namespace\__loadI32($l7 + 6712);
$t132 = namespace\__loadI64($l7 + 6720);
$t133 = namespace\__loadI64($l7 + 6728);
F1720::run($t131, $t132, $t133);
$t134 = namespace\__loadI32($l7 + 6736);
$t135 = namespace\__loadI64($l7 + 6744);
$t136 = namespace\__loadI64($l7 + 6752);
F1720::run($t134, $t135, $t136);
$t137 = namespace\__loadI32($l7 + 6760);
$t138 = namespace\__loadI64($l7 + 6768);
$t139 = namespace\__loadI64($l7 + 6776);
F1720::run($t137, $t138, $t139);
$t140 = namespace\__loadI32($l7 + 6784);
$t141 = namespace\__loadI64($l7 + 6792);
$t142 = namespace\__loadI64($l7 + 6800);
F1720::run($t140, $t141, $t142);
if ((((namespace\__loadI64($l7 + 6824)) === 0))) { goto B585; }
namespace\f80((namespace\__loadI6432U($l7 + 6808)));
B585:
if ((((namespace\__loadI64($l7 + 6848)) === 0))) { goto B592; }
namespace\f80((namespace\__loadI6432U($l7 + 6832)));
B592:
if ((((namespace\__loadI64($l7 + 6872)) === 0))) { goto B599; }
namespace\f80((namespace\__loadI6432U($l7 + 6856)));
B599:
if ((((namespace\__loadI64($l7 + 6896)) === 0))) { goto B606; }
namespace\f80((namespace\__loadI6432U($l7 + 6880)));
B606:
if ((((namespace\__loadI64($l7 + 6920)) === 0))) { goto B613; }
namespace\f80((namespace\__loadI6432U($l7 + 6904)));
B613:
if ((((namespace\__loadI64($l7 + 6944)) === 0))) { goto B620; }
namespace\f80((namespace\__loadI6432U($l7 + 6928)));
B620:
if ((((namespace\__loadI64($l7 + 6968)) === 0))) { goto B627; }
namespace\f80((namespace\__loadI6432U($l7 + 6952)));
B627:
if ((((namespace\__loadI64($l7 + 6992)) === 0))) { goto B634; }
namespace\f80((namespace\__loadI6432U($l7 + 6976)));
B634:
$t167 = namespace\__loadI32($l7 + 7000);
$t168 = namespace\__loadI64($l7 + 7008);
$t169 = namespace\__loadI64($l7 + 7016);
F1789::run($t167, $t168, $t169);
if ((((namespace\__loadI64($l7 + 7040)) === 0))) { goto B468; }
goto B469;
B537:
if ((((namespace\__loadI64($l7 + 2200)) === 0))) { goto B650; }
namespace\f80((namespace\__loadI6432U($l7 + 2184)));
B650:
$t175 = namespace\__loadI32($l7 + 6616);
$t176 = namespace\__loadI64($l7 + 6624);
$t177 = namespace\__loadI64($l7 + 6632);
F1720::run($t175, $t176, $t177);
$t178 = namespace\__loadI32($l7 + 6640);
$t179 = namespace\__loadI64($l7 + 6648);
$t180 = namespace\__loadI64($l7 + 6656);
F1720::run($t178, $t179, $t180);
$t181 = namespace\__loadI32($l7 + 6664);
$t182 = namespace\__loadI64($l7 + 6672);
$t183 = namespace\__loadI64($l7 + 6680);
F1720::run($t181, $t182, $t183);
$t184 = namespace\__loadI32($l7 + 6688);
$t185 = namespace\__loadI64($l7 + 6696);
$t186 = namespace\__loadI64($l7 + 6704);
F1720::run($t184, $t185, $t186);
$t187 = namespace\__loadI32($l7 + 6712);
$t188 = namespace\__loadI64($l7 + 6720);
$t189 = namespace\__loadI64($l7 + 6728);
F1720::run($t187, $t188, $t189);
$t190 = namespace\__loadI32($l7 + 6736);
$t191 = namespace\__loadI64($l7 + 6744);
$t192 = namespace\__loadI64($l7 + 6752);
F1720::run($t190, $t191, $t192);
$t193 = namespace\__loadI32($l7 + 6760);
$t194 = namespace\__loadI64($l7 + 6768);
$t195 = namespace\__loadI64($l7 + 6776);
F1720::run($t193, $t194, $t195);
$t196 = namespace\__loadI32($l7 + 6784);
$t197 = namespace\__loadI64($l7 + 6792);
$t198 = namespace\__loadI64($l7 + 6800);
F1720::run($t196, $t197, $t198);
if ((((namespace\__loadI64($l7 + 6824)) === 0))) { goto B689; }
namespace\f80((namespace\__loadI6432U($l7 + 6808)));
B689:
if ((((namespace\__loadI64($l7 + 6848)) === 0))) { goto B696; }
namespace\f80((namespace\__loadI6432U($l7 + 6832)));
B696:
if ((((namespace\__loadI64($l7 + 6872)) === 0))) { goto B703; }
namespace\f80((namespace\__loadI6432U($l7 + 6856)));
B703:
if ((((namespace\__loadI64($l7 + 6896)) === 0))) { goto B710; }
namespace\f80((namespace\__loadI6432U($l7 + 6880)));
B710:
if ((((namespace\__loadI64($l7 + 6920)) === 0))) { goto B717; }
namespace\f80((namespace\__loadI6432U($l7 + 6904)));
B717:
if ((((namespace\__loadI64($l7 + 6944)) === 0))) { goto B724; }
namespace\f80((namespace\__loadI6432U($l7 + 6928)));
B724:
if ((((namespace\__loadI64($l7 + 6968)) === 0))) { goto B731; }
namespace\f80((namespace\__loadI6432U($l7 + 6952)));
B731:
if ((((namespace\__loadI64($l7 + 6992)) === 0))) { goto B738; }
namespace\f80((namespace\__loadI6432U($l7 + 6976)));
B738:
$t223 = namespace\__loadI32($l7 + 7000);
$t224 = namespace\__loadI64($l7 + 7008);
$t225 = namespace\__loadI64($l7 + 7016);
F1789::run($t223, $t224, $t225);
if (((((int)(((namespace\__loadI64($l7 + 7040)) === 0))) === 0))) { goto B469; }
goto B468;
B536:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
namespace\__storeI64($l7 + 2192, $l8);
$l3 = ((namespace\__loadI32($l7 + 2184)) + (((($l8 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32($l3));
$l42 = $l13;
if ((!(($l42 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { continue 1; }
$l27 = (namespace\__loadI32($l3 + 12));
$l26 = (namespace\__loadI32($l3 + 8));
$l18 = (namespace\__loadI32($l3 + 4));
namespace\__storeI32($l1 + 2488, ($l12 + 1) & 0xFFFFFFFF);
$l19 = ($l10 + ((($l13 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 26)) === 1))) { goto B770; }
$l8 = (namespace\__loadI64($l1 + 2432));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B527; }
if ((!(($l42 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B528; }
$l3 = (namespace\__loadI32($l1 + 2424));
$l12 = (namespace\__loadI32((($l3 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B785; }
namespace\__store24($l7 + 584, 0, $l8, $l3);
namespace\f579(($l7 + 584) & 0xFFFFFFFF, $l8, $l8, 1377830443);
$l3 = (namespace\__loadI32($l7 + 584));
$l8 = (namespace\__loadI64($l7 + 592));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l7 + 600)), $l8, $l3);
B785:
namespace\__storeI32((($l3 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
continue 1;
B770:
F597::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 7248) & 0xFFFFFFFF, $l13);
$l8 = (namespace\__loadI64($l7 + 8));
if (((($l8 & 255) !== 1))) { goto B808; }
$l43 = (($l8 >> 32) & 4294967295);
$t248 = namespace\__loadI64($l7 + 7440);
if ((!(($l43 ^ \PHP_INT_MIN) < ($t248 ^ \PHP_INT_MIN)))) { goto B529; }
$t250 = namespace\__loadI32($l7 + 7432);
$l44 = ((($l43 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l45 = (namespace\__loadI6432U((($t250 + $l44) & 0xFFFFFFFF)));
if ((($l45 === 0))) { goto B808; }
$t253 = namespace\__loadI64($l7 + 7416);
if ((!(($l43 ^ \PHP_INT_MIN) < ($t253 ^ \PHP_INT_MIN)))) { goto B530; }
$l3 = (namespace\__loadI32((((namespace\__loadI32($l7 + 7408)) + $l44) & 0xFFFFFFFF)));
$l12 = (($l3 * 24) & 0xFFFFFFFF);
$l8 = 0;
$l25 = $l45;
$l46 = $l3;
$l47 = $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === 0))) { goto B834; }
$l48 = (namespace\__loadI64($l7 + 7464));
if ((!(($l47 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN)))) { goto B531; }
$l3 = (namespace\__loadI32($l7 + 7456));
$l5 = ($l3 + $l12) & 0xFFFFFFFF;
$l49 = (namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF)));
$t262 = namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF));
$l50 = namespace\__add64($l8, ((($l49 < -6917529027641081856)) ? (((($l49 >> 56) & 255)) & 31) : $t262));
if (((($l50 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B532; }
if ((((namespace\__loadI64($l7 + 7472)) !== 0))) { goto B852; }
namespace\__store24($l7 + 584, 0, $l48, $l3);
F1041::run(($l7 + 584) & 0xFFFFFFFF, $l48, $l48, 4052841299);
namespace\__storeI32($l7 + 7460, 0);
namespace\__storeI64($l7 + 7472, (namespace\__loadI64($l7 + 600)));
namespace\__storeI64($l7 + 7464, (namespace\__loadI64($l7 + 592)));
$l3 = (namespace\__loadI32($l7 + 584));
namespace\__storeI32($l7 + 7456, $l3);
$l49 = (namespace\__loadI64((((($l3 + $l12) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF)));
B852:
$l3 = ($l3 + $l12) & 0xFFFFFFFF;
if ((($l49 < 1))) { goto B873; }
namespace\f64($l3);
B873:
namespace\__storeI32($l3, 1098293);
namespace\__storeI64((($l3 + 4) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l3 + 12) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l3 + 20) & 0xFFFFFFFF), 0);
$l25 = (\is_int($v64 = $l25 + -1) ? $v64 : namespace\__add64($l25, -1));
$l47 = (\is_int($v64 = $l47 + 1) ? $v64 : namespace\__add64($l47, 1));
$l12 = ($l12 + 24) & 0xFFFFFFFF;
$l8 = $l50;
continue 1;
}
B834:
$t271 = namespace\__loadI64($l7 + 7464);
if (((((\is_int($v64 = $l46 + $l45) ? $v64 : namespace\__add64($l46, $l45))) !== $t271))) { goto B889; }
F377::run($l41, $l46);
B889:
$l25 = (namespace\__loadI64($l7 + 7512));
$l8 = (\is_int($v64 = $l25 - $l8) ? $v64 : namespace\__sub64($l25, $l8));
namespace\__storeI64($l7 + 7512, ((($l25 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 0 : $l8);
$l8 = (namespace\__loadI64($l7 + 7440));
if ((!(($l43 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B533; }
$l3 = (namespace\__loadI32($l7 + 7432));
if ((((namespace\__loadI64($l7 + 7448)) !== 0))) { goto B905; }
namespace\__store24($l7 + 584, 0, $l8, $l3);
namespace\f579(($l7 + 584) & 0xFFFFFFFF, $l8, $l8, 4052841299);
namespace\__storeI32($l7 + 7436, 0);
namespace\__storeI64($l7 + 7448, (namespace\__loadI64($l7 + 600)));
namespace\__storeI64($l7 + 7440, (namespace\__loadI64($l7 + 592)));
$l3 = (namespace\__loadI32($l7 + 584));
namespace\__storeI32($l7 + 7432, $l3);
B905:
namespace\__storeI32((($l3 + $l44) & 0xFFFFFFFF), 0);
B808:
namespace\__zero24($l7 + 1056);
namespace\__storeI64($l7 + 1080, 4294967295);
$l3 = (F1013::run($l20, ($l7 + 7808) & 0xFFFFFFFF, ($l7 + 8288) & 0xFFFFFFFF, $l13, $l18, $l27, $l22, $l17, ($l7 + 1056) & 0xFFFFFFFF, 0, ($l7 + 7208) & 0xFFFFFFFF, ($l7 + 7200) & 0xFFFFFFFF, $l6, $l4, ($l7 + 1848) & 0xFFFFFFFF, $l28, $l40, $l39, $l38, $l37, $l36, $l23, $l24, ($l7 + 7248) & 0xFFFFFFFF, ($l7 + 7072) & 0xFFFFFFFF, ($l7 + 7048) & 0xFFFFFFFF, ($l7 + 7024) & 0xFFFFFFFF, ($l7 + 7000) & 0xFFFFFFFF, ($l7 + 6976) & 0xFFFFFFFF, ($l7 + 6952) & 0xFFFFFFFF, ($l7 + 6928) & 0xFFFFFFFF, ($l7 + 6904) & 0xFFFFFFFF, ($l7 + 6880) & 0xFFFFFFFF, ($l7 + 6856) & 0xFFFFFFFF, ($l7 + 6832) & 0xFFFFFFFF, ($l7 + 6808) & 0xFFFFFFFF, ($l7 + 6784) & 0xFFFFFFFF, ($l7 + 6760) & 0xFFFFFFFF, ($l7 + 6736) & 0xFFFFFFFF, ($l7 + 6712) & 0xFFFFFFFF, ($l7 + 6688) & 0xFFFFFFFF, ($l7 + 6664) & 0xFFFFFFFF, ($l7 + 6640) & 0xFFFFFFFF, ($l7 + 6616) & 0xFFFFFFFF, ($l7 + 7216) & 0xFFFFFFFF));
if ((($l26 > 127))) { continue 1; }
$t284 = namespace\__loadI64($l1 + 2432);
if ((!(($l42 ^ \PHP_INT_MIN) < ($t284 ^ \PHP_INT_MIN)))) { goto B933; }
$l18 = ($l3 & 1) ? $l13 : $l27;
namespace\__storeI64($l7 + 1824, 0);
namespace\__storeI64($l7 + 1832, 0);
namespace\__storeI64($l7 + 1840, 0);
$l3 = ($l19 + 4) & 0xFFFFFFFF;
$l27 = (namespace\__loadI32((((namespace\__loadI32($l28)) + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (namespace\__loadI32($l3));
if ((($l3 === 4294967295))) { goto B950; }
$l8 = $l3;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B949; }
$l12 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l12 + 26)) !== 1))) { goto B958; }
namespace\__storeI32((namespace\f69(($l7 + 1824) & 0xFFFFFFFF, 4, 1377830443)), $l3);
goto B947;
B958:
$l25 = (namespace\__loadI64($l1 + 2432));
if (((($l8 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B948; }
namespace\f48(688915221, 610);
namespace\__trap();
B950:
$l27 = ($l26 + 1) & 0xFFFFFFFF;
$l26 = (namespace\__loadI32($l7 + 1824));
$l8 = (namespace\__loadI64($l7 + 1832));
$l12 = ((($l26 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B980; }
$l5 = (namespace\__loadI32($l12));
$l3 = (namespace\f69(($l7 + 2184) & 0xFFFFFFFF, 16, 1377830443));
namespace\__storeI32($l3 + 12, $l18);
namespace\__storeI32($l3 + 8, $l27);
namespace\__storeI32($l3 + 4, $l13);
namespace\__storeI32($l3, $l5);
$l12 = ($l12 + 4294967292) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
continue 1;
}
B980:
if ((((namespace\__loadI64($l7 + 1840)) === 0))) { continue 2; }
namespace\f80($l26);
continue 2;
B949:
namespace\f48(688915221, 605);
namespace\__trap();
B948:
$l5 = (namespace\__loadI32($l1 + 2424));
if ((((namespace\__loadI64($l1 + 2440)) !== 0))) { goto B1009; }
namespace\__store24($l7 + 584, 0, $l25, $l5);
namespace\f579(($l7 + 584) & 0xFFFFFFFF, $l25, $l25, 1377830443);
$l5 = (namespace\__loadI32($l7 + 584));
$l8 = (namespace\__loadI64($l7 + 592));
namespace\__store24($l1 + 2424, (namespace\__loadI64($l7 + 600)), $l8, $l5);
B1009:
namespace\__storeI32((($l5 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l27);
B947:
$l3 = ($l12 + 8) & 0xFFFFFFFF;
continue 1;
}
B933:
break;
}
namespace\f48(688915221, 577);
namespace\__trap();
B533:
namespace\f48(2026420649, 77);
namespace\__trap();
B532:
namespace\f45(2026420649, 34);
namespace\__trap();
B531:
namespace\f48(2026420649, 37);
namespace\__trap();
B530:
namespace\f48(2026420649, 21);
namespace\__trap();
B529:
namespace\f48(2026420649, 11);
namespace\__trap();
B528:
namespace\f48(688915221, 489);
namespace\__trap();
B527:
namespace\f48(688915221, 494);
namespace\__trap();
B470:
namespace\f48(688915221, 391);
namespace\__trap();
B469:
namespace\f80((namespace\__loadI6432U($l7 + 7024)));
B468:
$t310 = namespace\__loadI32($l7 + 7048);
$t311 = namespace\__loadI64($l7 + 7056);
$t312 = namespace\__loadI64($l7 + 7064);
F1028::run($t310, $t311, $t312);
namespace\f689(($l7 + 7072) & 0xFFFFFFFF);
$t313 = namespace\__loadI32($l7 + 7216);
$t314 = namespace\__loadI64($l7 + 7224);
$t315 = namespace\__loadI64($l7 + 7232);
F349::run($t313, $t314, $t315);
F475::run($l35);
namespace\__copy($__bloodpdfEngineM, $l35, ($l7 + 1848) & 0xFFFFFFFF, 312);
namespace\__copy($__bloodpdfEngineM, ((($l7 + 584) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l7 + 8288) & 0xFFFFFFFF, 464);
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B1078; }
F551::run($l1);
B1078:
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, $l30, ($l7 + 584) & 0xFFFFFFFF, 471);
namespace\__copy($__bloodpdfEngineM, ((($l7 + 337) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l7 + 7808) & 0xFFFFFFFF, 240);
if ((((namespace\__loadI328U($l1 + 1072)) !== 1))) { goto B1087; }
F552::run($l32);
B1087:
namespace\__storeI328($l1 + 1072, 1);
namespace\__copy($__bloodpdfEngineM, $l31, ($l7 + 337) & 0xFFFFFFFF, 247);
namespace\__storeF64($l1 + 2480, (namespace\__loadF64($l7 + 7200)));
if ((($l21 === 0))) { goto B1097; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 57) & 0xFFFFFFFF, ($l7 + 7248) & 0xFFFFFFFF, 280);
if ((((namespace\__loadI328U($l34)) !== 1))) { goto B1101; }
F553::run($l34);
B1101:
namespace\__storeI328($l34, 1);
namespace\__copy($__bloodpdfEngineM, $l33, ($l7 + 50) & 0xFFFFFFFF, 287);
goto B48;
B1097:
F2156::run(($l7 + 7248) & 0xFFFFFFFF);
B48:
$t324 = namespace\__loadI64($l1 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t324 ^ \PHP_INT_MIN)))) { goto B46; }
$l10 = (namespace\__loadI32($l1 + 728));
B47:
namespace\__storeI32($l0 + 4, (F1352::run($l1, ($l10 + $l11) & 0xFFFFFFFF, $l2)));
namespace\__storeI328($l0, $l14);
$__bloodpdfEngineG0 = ($l7 + 8752) & 0xFFFFFFFF;
return;
B46:
namespace\f48(1881149388, 71);
namespace\__trap();
}
}
