<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F596 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$t0 = namespace\__loadI32($l1 + 84);
$t1 = namespace\__loadI32($l1 + 88);
$l11 = (F772::run($t0, $t1, $l4, $l5, $l7, $l8));
$t3 = namespace\__loadI328U($l1 + 102);
F145::run(($l10 + 336) & 0xFFFFFFFF, $t3, $l2, ($l11 & 0xFFFFFFFF), (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF), 0, 0, $l6);
namespace\__storeI32($l10 + 416, (namespace\__loadI32($l1 + 80)));
$t5 = namespace\__loadI328U($l10 + 439);
$t6 = namespace\__loadI328U($l1 + 103);
namespace\__storeI328($l10 + 439, $t5 | ($t6 & 94));
F146::run(($l10 + 336) & 0xFFFFFFFF, $l3, $l8, $l9);
$l7 = (namespace\__loadI32($l1 + 92));
if ((($l7 === 4294967295))) { goto B45; }
$t9 = namespace\__loadI64($l9 + 8);
$l12 = $l7;
if ((!(($l12 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN)))) { goto B45; }
$l8 = ((namespace\__loadI32($l9)) + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l8 + 464));
$l14 = (namespace\__loadI64($l8 + 488));
$l15 = (namespace\__loadI64((($l8 + 512) & 0xFFFFFFFF)));
$l16 = (namespace\__loadI32($l8 + 672));
$l17 = (namespace\__loadI32($l8 + 668));
$l3 = (namespace\__loadI32($l8 + 656));
$l18 = (namespace\__loadI328U($l8));
if (($l18)) { goto B68; }
$t20 = namespace\__loadI64((($l8 + 200) & 0xFFFFFFFF));
if (((($l15 | (($l13 | $t20) | $l14)) !== 0))) { goto B68; }
if ((($l3 !== 2294967296))) { goto B68; }
if ((($l16 <= $l17))) { goto B45; }
B68:
$l19 = (F147::run(($l10 + 336) & 0xFFFFFFFF, $l9));
$l11 = (namespace\__loadI64($l9 + 8));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B44; }
$l6 = (namespace\__loadI32($l9));
$l8 = ($l6 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 184, (namespace\__loadI64((($l8 + 192) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 192, (namespace\__loadI64((($l8 + 200) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 200, (namespace\__loadI64((($l8 + 208) & 0xFFFFFFFF))));
F773::run(($l10 + 184) & 0xFFFFFFFF);
if ((!(($l19 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B43; }
if ((((namespace\__loadI64($l9 + 16)) !== 0))) { goto B99; }
namespace\__store24($l10 + 440, 0, $l11, $l6);
namespace\f148(($l10 + 440) & 0xFFFFFFFF, $l11, $l11, 3280677989);
$l6 = (namespace\__loadI32($l10 + 440));
$l11 = (namespace\__loadI64($l10 + 448));
namespace\__store24($l9, (namespace\__loadI64($l10 + 456)), $l11, $l6);
B99:
$l20 = ($l19 & 0xFFFFFFFF);
$l8 = ($l6 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = ($l8 + 192) & 0xFFFFFFFF;
$t37 = namespace\__loadI32($l21);
$l22 = ($l8 + 200) & 0xFFFFFFFF;
$t38 = namespace\__loadI64($l22);
$l23 = ($l8 + 208) & 0xFFFFFFFF;
$t39 = namespace\__loadI64($l23);
F495::run($t37, $t38, $t39);
namespace\__storeI64($l23, (namespace\__loadI64($l10 + 200)));
namespace\__storeI64($l22, (namespace\__loadI64($l10 + 192)));
namespace\__storeI64($l21, (namespace\__loadI64($l10 + 184)));
$l22 = ($l6 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 160, (namespace\__loadI64((($l22 + 216) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 168, (namespace\__loadI64((($l22 + 224) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 176, (namespace\__loadI64((($l22 + 232) & 0xFFFFFFFF))));
$l21 = ($l8 + 216) & 0xFFFFFFFF;
F500::run(($l10 + 160) & 0xFFFFFFFF);
if ((((namespace\__loadI64((($l8 + 232) & 0xFFFFFFFF))) === 0))) { goto B142; }
namespace\f85((namespace\__loadI6432U($l21)));
B142:
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l10 + 176)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l10 + 168)));
namespace\__storeI64($l21, (namespace\__loadI64($l10 + 160)));
namespace\__storeI32((($l8 + 672) & 0xFFFFFFFF), $l16);
namespace\__storeI32((($l8 + 668) & 0xFFFFFFFF), $l17);
namespace\__storeI32((($l8 + 656) & 0xFFFFFFFF), $l3);
$l24 = (namespace\__loadF64($l1 + 8));
$l25 = (namespace\__loadF64($l2 + 8));
$t54 = namespace\__loadF64($l2);
$t55 = namespace\__loadF64($l1);
$l26 = $t54 - $t55;
if ((($l18 === 0))) { goto B165; }
if ((((namespace\__loadI328U($l22)) === 0))) { goto B165; }
namespace\__copy($__bloodpdfEngineM, ($l10 + 232) & 0xFFFFFFFF, ($l22 + 8) & 0xFFFFFFFF, 104);
F774::run(($l10 + 232) & 0xFFFFFFFF);
if ((($l26 == (0.0)))) { goto B173; }
$l11 = (namespace\__loadI64($l10 + 240));
if (((((int)(($l11 === 0))) === 0))) { goto B177; }
$l1 = 1298688;
goto B176;
B177:
$l1 = (namespace\__loadI32($l10 + 232));
if ((((namespace\__loadI64($l10 + 248)) !== 0))) { goto B176; }
namespace\__store24($l10 + 440, 0, $l11, $l1);
F775::run(($l10 + 440) & 0xFFFFFFFF, $l11, $l11, 3280677989);
namespace\__storeI32($l10 + 236, 0);
namespace\__storeI64($l10 + 248, (namespace\__loadI64($l10 + 456)));
namespace\__storeI64($l10 + 240, (namespace\__loadI64($l10 + 448)));
$l1 = (namespace\__loadI32($l10 + 440));
namespace\__storeI32($l10 + 232, $l1);
B176:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B173; }
$t69 = namespace\__loadF64($l1);
namespace\__storeF64($l1, $l26 + $t69);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B173:
if (($l4 & 1)) { goto B215; }
$l11 = (namespace\__loadI64($l10 + 264));
if (((((int)(($l11 === 0))) === 0))) { goto B219; }
$l1 = 1298688;
goto B218;
B219:
$l1 = (namespace\__loadI32($l10 + 256));
if ((((namespace\__loadI64($l10 + 272)) !== 0))) { goto B218; }
namespace\__store24($l10 + 440, 0, $l11, $l1);
F776::run(($l10 + 440) & 0xFFFFFFFF, $l11, $l11);
namespace\__storeI32($l10 + 260, 0);
namespace\__storeI64($l10 + 272, (namespace\__loadI64($l10 + 456)));
namespace\__storeI64($l10 + 264, (namespace\__loadI64($l10 + 448)));
$l1 = (namespace\__loadI32($l10 + 440));
namespace\__storeI32($l10 + 256, $l1);
B218:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B215; }
namespace\__storeI64($l1 + 7, 0);
namespace\__storeI64($l1, 0);
namespace\__storeI32((($l1 + 16) & 0xFFFFFFFF), 4294967295);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B215:
if (($l5 & 1)) { goto B258; }
$l11 = (namespace\__loadI64($l10 + 288));
if (((((int)(($l11 === 0))) === 0))) { goto B262; }
$l1 = 1298688;
goto B261;
B262:
$l1 = (namespace\__loadI32($l10 + 280));
if ((((namespace\__loadI64($l10 + 296)) !== 0))) { goto B261; }
namespace\__store24($l10 + 440, 0, $l11, $l1);
F776::run(($l10 + 440) & 0xFFFFFFFF, $l11, $l11);
namespace\__storeI32($l10 + 284, 0);
namespace\__storeI64($l10 + 296, (namespace\__loadI64($l10 + 456)));
namespace\__storeI64($l10 + 288, (namespace\__loadI64($l10 + 448)));
$l1 = (namespace\__loadI32($l10 + 440));
namespace\__storeI32($l10 + 280, $l1);
B261:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B258; }
namespace\__storeI64($l1 + 7, 0);
namespace\__storeI64($l1, 0);
namespace\__storeI32((($l1 + 16) & 0xFFFFFFFF), 4294967295);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B258:
namespace\__copy($__bloodpdfEngineM, ($l10 + 56) & 0xFFFFFFFF, ($l10 + 232) & 0xFFFFFFFF, 104);
$l11 = (namespace\__loadI64($l9 + 8));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B42; }
$l6 = (namespace\__loadI32($l9));
if ((((namespace\__loadI64($l9 + 16)) !== 0))) { goto B308; }
namespace\__store24($l10 + 440, 0, $l11, $l6);
namespace\f148(($l10 + 440) & 0xFFFFFFFF, $l11, $l11, 3280677989);
$l6 = (namespace\__loadI32($l10 + 440));
$l11 = (namespace\__loadI64($l10 + 448));
namespace\__store24($l9, (namespace\__loadI64($l10 + 456)), $l11, $l6);
B308:
$l1 = ($l6 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B327; }
F766::run($l1);
B327:
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l10 + 49) & 0xFFFFFFFF, 111);
B165:
$l24 = $l25 - $l24;
if ((($l15 === 0))) { goto B338; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B41; }
$l1 = ($l6 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 224, (namespace\__loadI64((($l1 + 520) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 216, (namespace\__loadI64((($l1 + 512) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 208, (namespace\__loadI64((($l1 + 504) & 0xFFFFFFFF))));
F777::run(($l10 + 208) & 0xFFFFFFFF);
if ((($l26 != (0.0)))) { goto B352; }
if ((($l24 == (0.0)))) { goto B351; }
B352:
$l11 = (namespace\__loadI64($l10 + 216));
if (((((int)(($l11 === 0))) === 0))) { goto B359; }
$l1 = 1298688;
goto B358;
B359:
$l1 = (namespace\__loadI32($l10 + 208));
if ((((namespace\__loadI64($l10 + 224)) !== 0))) { goto B358; }
namespace\__store24($l10 + 440, 0, $l11, $l1);
F778::run(($l10 + 440) & 0xFFFFFFFF, $l11, $l11, 3280677989);
namespace\__storeI32($l10 + 212, 0);
namespace\__storeI64($l10 + 224, (namespace\__loadI64($l10 + 456)));
namespace\__storeI64($l10 + 216, (namespace\__loadI64($l10 + 448)));
$l1 = (namespace\__loadI32($l10 + 440));
namespace\__storeI32($l10 + 208, $l1);
B358:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B386; }
$t116 = namespace\__loadF64($l1);
namespace\__storeF64($l1, $l26 + $t116);
$l8 = ($l1 + 8) & 0xFFFFFFFF;
$t117 = namespace\__loadF64($l8);
namespace\__storeF64($l8, $l24 + $t117);
$l8 = ($l1 + 32) & 0xFFFFFFFF;
$t118 = namespace\__loadF64($l8);
namespace\__storeF64($l8, $l26 + $t118);
$l8 = ($l1 + 40) & 0xFFFFFFFF;
$t119 = namespace\__loadF64($l8);
namespace\__storeF64($l8, $l24 + $t119);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l1 = ($l1 + 80) & 0xFFFFFFFF;
continue 1;
}
B386:
$l11 = (namespace\__loadI64($l9 + 8));
$l6 = (namespace\__loadI32($l9));
B351:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B40; }
if ((((namespace\__loadI64($l9 + 16)) !== 0))) { goto B414; }
namespace\__store24($l10 + 440, 0, $l11, $l6);
namespace\f148(($l10 + 440) & 0xFFFFFFFF, $l11, $l11, 3280677989);
$l6 = (namespace\__loadI32($l10 + 440));
$l11 = (namespace\__loadI64($l10 + 448));
namespace\__store24($l9, (namespace\__loadI64($l10 + 456)), $l11, $l6);
B414:
$l8 = ($l6 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = ($l8 + 504) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l8 + 520) & 0xFFFFFFFF))) === 0))) { goto B435; }
namespace\f85((namespace\__loadI6432U($l1)));
B435:
$l11 = (namespace\__loadI64($l10 + 208));
$l15 = (namespace\__loadI64($l10 + 216));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l10 + 224)));
namespace\__storeI64($l1 + 8, $l15);
namespace\__storeI64($l1, $l11);
B338:
if ((($l13 === 0))) { goto B451; }
$l1 = 0;
$l11 = 0;
namespace\f78(($l10 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l13, 0, 3280677989);
$l15 = (namespace\__loadI64($l9 + 8));
$l8 = (namespace\__loadI32($l10 + 24));
$l27 = (namespace\__loadI64($l10 + 40));
$l4 = (namespace\__loadI32($l9));
$l5 = ($l4 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = ($l5 + 464) & 0xFFFFFFFF;
$l5 = ($l5 + 456) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l11))) { goto B468; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B39; }
$t141 = namespace\__loadI64($l2);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t141 ^ \PHP_INT_MIN)))) { goto B38; }
$t144 = namespace\__loadF64((((namespace\__loadI32($l5)) + $l1) & 0xFFFFFFFF));
namespace\__storeF64((($l8 + $l1) & 0xFFFFFFFF), $l26 + $t144);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B468:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B37; }
if ((((namespace\__loadI64($l9 + 16)) !== 0))) { goto B488; }
namespace\__store24($l10 + 440, 0, $l15, $l4);
namespace\f148(($l10 + 440) & 0xFFFFFFFF, $l15, $l15, 3280677989);
$l4 = (namespace\__loadI32($l10 + 440));
$l11 = (namespace\__loadI64($l10 + 448));
namespace\__store24($l9, (namespace\__loadI64($l10 + 456)), $l11, $l4);
B488:
$l1 = ($l4 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = ($l1 + 472) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l2)) === 0))) { goto B507; }
namespace\f85((namespace\__loadI6432U((($l1 + 456) & 0xFFFFFFFF))));
B507:
namespace\__storeI64($l2, $l27);
namespace\__storeI64((($l1 + 464) & 0xFFFFFFFF), $l13);
namespace\__storeI32((($l1 + 460) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l1 + 456) & 0xFFFFFFFF), $l8);
B451:
if ((($l14 === 0))) { goto B45; }
$l1 = 0;
$l11 = 0;
namespace\f78($l10, 0, 0, 0, 24, $l14, 0, 3280677989);
$l13 = (namespace\__loadI64($l9 + 8));
$l2 = (namespace\__loadI32($l10));
$l15 = (namespace\__loadI64($l10 + 16));
$l6 = (namespace\__loadI32($l9));
$l8 = ($l6 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = ($l8 + 488) & 0xFFFFFFFF;
$l4 = ($l8 + 480) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l11))) { goto B537; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B36; }
$t161 = namespace\__loadI64($l5);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t161 ^ \PHP_INT_MIN)))) { goto B35; }
$l8 = ((namespace\__loadI32($l4)) + $l1) & 0xFFFFFFFF;
$l25 = (namespace\__loadF64((($l8 + 8) & 0xFFFFFFFF)));
$l28 = (namespace\__loadF64((($l8 + 16) & 0xFFFFFFFF)));
$l7 = ($l2 + $l1) & 0xFFFFFFFF;
$t166 = namespace\__loadF64($l8);
namespace\__storeF64($l7, $l26 + $t166);
namespace\__storeF64((($l7 + 16) & 0xFFFFFFFF), $l24 + $l28);
namespace\__storeF64((($l7 + 8) & 0xFFFFFFFF), $l24 + $l25);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B537:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B34; }
if ((((namespace\__loadI64($l9 + 16)) !== 0))) { goto B565; }
namespace\__store24($l10 + 440, 0, $l13, $l6);
namespace\f148(($l10 + 440) & 0xFFFFFFFF, $l13, $l13, 3280677989);
$l6 = (namespace\__loadI32($l10 + 440));
$l11 = (namespace\__loadI64($l10 + 448));
namespace\__store24($l9, (namespace\__loadI64($l10 + 456)), $l11, $l6);
B565:
$l1 = ($l6 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = ($l1 + 496) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l9)) === 0))) { goto B584; }
namespace\f85((namespace\__loadI6432U((($l1 + 480) & 0xFFFFFFFF))));
B584:
namespace\__storeI64($l9, $l15);
namespace\__storeI64((($l1 + 488) & 0xFFFFFFFF), $l14);
namespace\__storeI32((($l1 + 484) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l1 + 480) & 0xFFFFFFFF), $l2);
B45:
namespace\__copy($__bloodpdfEngineM, $l0, ($l10 + 336) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l10 + 464) & 0xFFFFFFFF;
return;
B44:
namespace\f48(1640338994, 144);
namespace\__trap();
B43:
namespace\f48(1640338994, 139);
namespace\__trap();
B42:
namespace\f48(1640338994, 241);
namespace\__trap();
B41:
namespace\f48(1640338994, 253);
namespace\__trap();
B40:
namespace\f48(1640338994, 311);
namespace\__trap();
B39:
namespace\f48(1640338994, 337);
namespace\__trap();
B38:
namespace\f48(1640338994, 333);
namespace\__trap();
B37:
namespace\f48(1640338994, 340);
namespace\__trap();
B36:
namespace\f48(1640338994, 364);
namespace\__trap();
B35:
namespace\f48(1640338994, 360);
namespace\__trap();
B34:
namespace\f48(1640338994, 381);
namespace\__trap();
}
}
