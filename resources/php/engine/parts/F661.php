<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F661 {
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
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$t0 = namespace\__loadI32($l1 + 84);
$t1 = namespace\__loadI32($l1 + 88);
$l11 = (F786::run($t0, $t1, $l4, $l5, $l7, $l8));
$t3 = namespace\__loadI328U($l1 + 106);
F141::run(($l10 + 344) & 0xFFFFFFFF, $t3, $l2, ($l11 & 0xFFFFFFFF), (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF), 0, 0, $l6);
namespace\__storeI32($l10 + 424, (namespace\__loadI32($l1 + 80)));
namespace\__storeI32($l10 + 440, (namespace\__loadI32($l1 + 96)));
$t6 = namespace\__loadI328U($l10 + 451);
$t7 = namespace\__loadI328U($l1 + 107);
namespace\__storeI328($l10 + 451, $t6 | ($t7 & 94));
$t8 = namespace\__loadI32($l8 + 128);
$t9 = namespace\__loadI64($l8 + 136);
F142::run(($l10 + 344) & 0xFFFFFFFF, $l3, $t8, $t9, $l9);
$l7 = (namespace\__loadI32($l1 + 92));
if ((($l7 === 4294967295))) { goto B48; }
$t12 = namespace\__loadI64($l9 + 8);
$l12 = $l7;
if ((!(($l12 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B48; }
$l8 = ((namespace\__loadI32($l9)) + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l8 + 464));
$l14 = (namespace\__loadI64($l8 + 488));
$l15 = (namespace\__loadI64((($l8 + 512) & 0xFFFFFFFF)));
$l16 = (namespace\__loadI32($l8 + 672));
$l17 = (namespace\__loadI32($l8 + 668));
$l3 = (namespace\__loadI32($l8 + 656));
$l18 = (namespace\__loadI328U($l8));
if (($l18)) { goto B71; }
$t23 = namespace\__loadI64($l8 + 200);
if (((($l15 | (($l13 | $t23) | $l14)) !== 0))) { goto B71; }
if ((($l3 !== 2294967296))) { goto B71; }
if ((($l16 <= $l17))) { goto B48; }
B71:
$l19 = (F143::run(($l10 + 344) & 0xFFFFFFFF, $l9));
$l11 = (namespace\__loadI64($l9 + 8));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B47; }
$l6 = (namespace\__loadI32($l9));
$l8 = ($l6 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 192, (namespace\__loadI64($l8 + 192)));
namespace\__storeI64($l10 + 200, (namespace\__loadI64($l8 + 200)));
namespace\__storeI64($l10 + 208, (namespace\__loadI64($l8 + 208)));
F787::run(($l10 + 192) & 0xFFFFFFFF);
if ((!(($l19 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B46; }
if ((((namespace\__loadI64($l9 + 16)) !== 0))) { goto B102; }
namespace\__store24($l10 + 456, 0, $l11, $l6);
namespace\f144(($l10 + 456) & 0xFFFFFFFF, $l11, $l11, 3280677989);
$l6 = (namespace\__loadI32($l10 + 456));
$l11 = (namespace\__loadI64($l10 + 464));
namespace\__store24($l9, (namespace\__loadI64($l10 + 472)), $l11, $l6);
B102:
$l20 = ($l19 & 0xFFFFFFFF);
$l8 = ($l6 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t40 = namespace\__loadI32($l8 + 192);
$t41 = namespace\__loadI64($l8 + 200);
$t42 = namespace\__loadI64($l8 + 208);
F550::run($t40, $t41, $t42);
namespace\__storeI64($l8 + 208, (namespace\__loadI64($l10 + 208)));
namespace\__storeI64($l8 + 200, (namespace\__loadI64($l10 + 200)));
namespace\__storeI64($l8 + 192, (namespace\__loadI64($l10 + 192)));
$l21 = ($l6 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 168, (namespace\__loadI64($l21 + 216)));
namespace\__storeI64($l10 + 176, (namespace\__loadI64($l21 + 224)));
namespace\__storeI64($l10 + 184, (namespace\__loadI64($l21 + 232)));
$l22 = ($l8 + 216) & 0xFFFFFFFF;
F556::run(($l10 + 168) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 232)) === 0))) { goto B142; }
namespace\f80((namespace\__loadI6432U($l22)));
B142:
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l10 + 184)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l10 + 176)));
namespace\__storeI64($l22, (namespace\__loadI64($l10 + 168)));
namespace\__storeI32($l8 + 672, $l16);
namespace\__storeI32($l8 + 668, $l17);
namespace\__storeI32($l8 + 656, $l3);
$l23 = (namespace\__loadF64($l1 + 8));
$l24 = (namespace\__loadF64($l2 + 8));
$t57 = namespace\__loadF64($l2);
$t58 = namespace\__loadF64($l1);
$l25 = $t57 - $t58;
if ((($l18 === 0))) { goto B165; }
if ((((namespace\__loadI328U($l21)) === 0))) { goto B165; }
namespace\__copy($__bloodpdfEngineM, ($l10 + 240) & 0xFFFFFFFF, ($l21 + 8) & 0xFFFFFFFF, 104);
F788::run(($l10 + 240) & 0xFFFFFFFF);
if ((($l25 == (0.0)))) { goto B173; }
$l11 = (namespace\__loadI64($l10 + 248));
if (((((int)(($l11 === 0))) === 0))) { goto B177; }
$l1 = 1299584;
goto B176;
B177:
$l1 = (namespace\__loadI32($l10 + 240));
if ((((namespace\__loadI64($l10 + 256)) !== 0))) { goto B176; }
namespace\__store24($l10 + 456, 0, $l11, $l1);
F789::run(($l10 + 456) & 0xFFFFFFFF, $l11, $l11, 3280677989);
namespace\__storeI32($l10 + 244, 0);
namespace\__storeI64($l10 + 256, (namespace\__loadI64($l10 + 472)));
namespace\__storeI64($l10 + 248, (namespace\__loadI64($l10 + 464)));
$l1 = (namespace\__loadI32($l10 + 456));
namespace\__storeI32($l10 + 240, $l1);
B176:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B173; }
$t72 = namespace\__loadF64($l1);
namespace\__storeF64($l1, $l25 + $t72);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B173:
if (($l4 & 1)) { goto B215; }
$l11 = (namespace\__loadI64($l10 + 272));
if (((((int)(($l11 === 0))) === 0))) { goto B219; }
$l1 = 1299584;
goto B218;
B219:
$l1 = (namespace\__loadI32($l10 + 264));
if ((((namespace\__loadI64($l10 + 280)) !== 0))) { goto B218; }
namespace\__store24($l10 + 456, 0, $l11, $l1);
F790::run(($l10 + 456) & 0xFFFFFFFF, $l11, $l11);
namespace\__storeI32($l10 + 268, 0);
namespace\__storeI64($l10 + 280, (namespace\__loadI64($l10 + 472)));
namespace\__storeI64($l10 + 272, (namespace\__loadI64($l10 + 464)));
$l1 = (namespace\__loadI32($l10 + 456));
namespace\__storeI32($l10 + 264, $l1);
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
$l11 = (namespace\__loadI64($l10 + 296));
if (((((int)(($l11 === 0))) === 0))) { goto B262; }
$l1 = 1299584;
goto B261;
B262:
$l1 = (namespace\__loadI32($l10 + 288));
if ((((namespace\__loadI64($l10 + 304)) !== 0))) { goto B261; }
namespace\__store24($l10 + 456, 0, $l11, $l1);
F790::run(($l10 + 456) & 0xFFFFFFFF, $l11, $l11);
namespace\__storeI32($l10 + 292, 0);
namespace\__storeI64($l10 + 304, (namespace\__loadI64($l10 + 472)));
namespace\__storeI64($l10 + 296, (namespace\__loadI64($l10 + 464)));
$l1 = (namespace\__loadI32($l10 + 456));
namespace\__storeI32($l10 + 288, $l1);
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
namespace\__copy($__bloodpdfEngineM, ($l10 + 64) & 0xFFFFFFFF, ($l10 + 240) & 0xFFFFFFFF, 104);
$l11 = (namespace\__loadI64($l9 + 8));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B45; }
$l6 = (namespace\__loadI32($l9));
if ((((namespace\__loadI64($l9 + 16)) !== 0))) { goto B308; }
namespace\__store24($l10 + 456, 0, $l11, $l6);
namespace\f144(($l10 + 456) & 0xFFFFFFFF, $l11, $l11, 3280677989);
$l6 = (namespace\__loadI32($l10 + 456));
$l11 = (namespace\__loadI64($l10 + 464));
namespace\__store24($l9, (namespace\__loadI64($l10 + 472)), $l11, $l6);
B308:
$l1 = ($l6 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B327; }
F791::run($l1);
B327:
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l10 + 57) & 0xFFFFFFFF, 111);
B165:
$l23 = $l24 - $l23;
if ((($l15 === 0))) { goto B338; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B44; }
$l1 = ($l6 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 232, (namespace\__loadI64($l1 + 520)));
namespace\__storeI64($l10 + 224, (namespace\__loadI64($l1 + 512)));
namespace\__storeI64($l10 + 216, (namespace\__loadI64($l1 + 504)));
F792::run(($l10 + 216) & 0xFFFFFFFF);
if ((((((int)(($l25 != (0.0)))) | ((int)(($l23 != (0.0))))) !== 1))) { goto B351; }
$l11 = (namespace\__loadI64($l10 + 224));
if (((((int)(($l11 === 0))) === 0))) { goto B355; }
$l1 = 1299584;
goto B354;
B355:
$l1 = (namespace\__loadI32($l10 + 216));
if ((((namespace\__loadI64($l10 + 232)) !== 0))) { goto B354; }
namespace\__store24($l10 + 456, 0, $l11, $l1);
F793::run(($l10 + 456) & 0xFFFFFFFF, $l11, $l11, 3280677989);
namespace\__storeI32($l10 + 220, 0);
namespace\__storeI64($l10 + 232, (namespace\__loadI64($l10 + 472)));
namespace\__storeI64($l10 + 224, (namespace\__loadI64($l10 + 464)));
$l1 = (namespace\__loadI32($l10 + 456));
namespace\__storeI32($l10 + 216, $l1);
B354:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B382; }
$t118 = namespace\__loadF64($l1 + 8);
namespace\__storeF64($l1 + 8, $l23 + $t118);
$t119 = namespace\__loadF64($l1);
namespace\__storeF64($l1, $l25 + $t119);
$l8 = ($l1 + 40) & 0xFFFFFFFF;
$t120 = namespace\__loadF64($l8);
namespace\__storeF64($l8, $l23 + $t120);
$l8 = ($l1 + 32) & 0xFFFFFFFF;
$t121 = namespace\__loadF64($l8);
namespace\__storeF64($l8, $l25 + $t121);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l1 = ($l1 + 80) & 0xFFFFFFFF;
continue 1;
}
B382:
$l11 = (namespace\__loadI64($l9 + 8));
$l6 = (namespace\__loadI32($l9));
B351:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B43; }
if ((((namespace\__loadI64($l9 + 16)) !== 0))) { goto B409; }
namespace\__store24($l10 + 456, 0, $l11, $l6);
namespace\f144(($l10 + 456) & 0xFFFFFFFF, $l11, $l11, 3280677989);
$l6 = (namespace\__loadI32($l10 + 456));
$l11 = (namespace\__loadI64($l10 + 464));
namespace\__store24($l9, (namespace\__loadI64($l10 + 472)), $l11, $l6);
B409:
$l8 = ($l6 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = ($l8 + 504) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 520)) === 0))) { goto B430; }
namespace\f80((namespace\__loadI6432U($l1)));
B430:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l10 + 232)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l10 + 224)));
namespace\__storeI64($l1, (namespace\__loadI64($l10 + 216)));
B338:
if ((($l13 === 0))) { goto B444; }
$l1 = 0;
$l11 = 0;
namespace\f73(($l10 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l13, 0, 3280677989);
$l5 = (namespace\__loadI32($l9));
$l8 = ($l5 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l9 + 8));
$l2 = (namespace\__loadI32($l10 + 32));
$l26 = (namespace\__loadI64($l10 + 48));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l11))) { goto B459; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B42; }
$t143 = namespace\__loadI64($l8 + 464);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t143 ^ \PHP_INT_MIN)))) { goto B41; }
$t146 = namespace\__loadF64((((namespace\__loadI32($l8 + 456)) + $l1) & 0xFFFFFFFF));
namespace\__storeF64((($l2 + $l1) & 0xFFFFFFFF), $l25 + $t146);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B459:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B40; }
if ((((namespace\__loadI64($l9 + 16)) !== 0))) { goto B479; }
namespace\__store24($l10 + 456, 0, $l15, $l5);
namespace\f144(($l10 + 456) & 0xFFFFFFFF, $l15, $l15, 3280677989);
$l5 = (namespace\__loadI32($l10 + 456));
$l11 = (namespace\__loadI64($l10 + 464));
namespace\__store24($l9, (namespace\__loadI64($l10 + 472)), $l11, $l5);
B479:
$l1 = ($l5 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1 + 472)) === 0))) { goto B498; }
namespace\f80((namespace\__loadI6432U($l1 + 456)));
B498:
namespace\__store24($l1 + 456, $l26, $l13, $l2);
B444:
if ((($l14 === 0))) { goto B48; }
$l1 = 0;
$l11 = 0;
namespace\f73(($l10 + 8) & 0xFFFFFFFF, 0, 0, 0, 24, $l14, 0, 3280677989);
$l4 = (namespace\__loadI32($l9));
$l2 = ($l4 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l9 + 8));
$l5 = (namespace\__loadI32($l10 + 8));
$l15 = (namespace\__loadI64($l10 + 24));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l11))) { goto B525; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B39; }
$t163 = namespace\__loadI64($l2 + 488);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t163 ^ \PHP_INT_MIN)))) { goto B38; }
$l8 = ((namespace\__loadI32($l2 + 480)) + $l1) & 0xFFFFFFFF;
$l24 = (namespace\__loadF64((($l8 + 16) & 0xFFFFFFFF)));
$l27 = (namespace\__loadF64($l8));
$l7 = ($l5 + $l1) & 0xFFFFFFFF;
$t168 = namespace\__loadF64($l8 + 8);
namespace\__storeF64($l7 + 8, $l23 + $t168);
namespace\__storeF64($l7, $l25 + $l27);
namespace\__storeF64((($l7 + 16) & 0xFFFFFFFF), $l23 + $l24);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B525:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B37; }
if ((((namespace\__loadI64($l9 + 16)) !== 0))) { goto B553; }
namespace\__store24($l10 + 456, 0, $l13, $l4);
namespace\f144(($l10 + 456) & 0xFFFFFFFF, $l13, $l13, 3280677989);
$l4 = (namespace\__loadI32($l10 + 456));
$l11 = (namespace\__loadI64($l10 + 464));
namespace\__store24($l9, (namespace\__loadI64($l10 + 472)), $l11, $l4);
B553:
$l1 = ($l4 + ((($l20 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1 + 496)) === 0))) { goto B572; }
namespace\f80((namespace\__loadI6432U($l1 + 480)));
B572:
namespace\__store24($l1 + 480, $l15, $l14, $l5);
B48:
namespace\__copy($__bloodpdfEngineM, $l0, ($l10 + 344) & 0xFFFFFFFF, 112);
$__bloodpdfEngineG0 = ($l10 + 480) & 0xFFFFFFFF;
return;
B47:
namespace\f48(1640338994, 149);
namespace\__trap();
B46:
namespace\f48(1640338994, 144);
namespace\__trap();
B45:
namespace\f48(1640338994, 246);
namespace\__trap();
B44:
namespace\f48(1640338994, 258);
namespace\__trap();
B43:
namespace\f48(1640338994, 316);
namespace\__trap();
B42:
namespace\f48(1640338994, 342);
namespace\__trap();
B41:
namespace\f48(1640338994, 338);
namespace\__trap();
B40:
namespace\f48(1640338994, 345);
namespace\__trap();
B39:
namespace\f48(1640338994, 369);
namespace\__trap();
B38:
namespace\f48(1640338994, 365);
namespace\__trap();
B37:
namespace\f48(1640338994, 386);
namespace\__trap();
}
}
