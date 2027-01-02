<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1100 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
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
$l4 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f65(($l4 + 80) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l4 + 368, (namespace\__loadI64($l4 + 96)));
namespace\__storeI64($l4 + 360, (namespace\__loadI64($l4 + 88)));
namespace\__storeI64($l4 + 352, (namespace\__loadI64($l4 + 80)));
F284::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 72));
namespace\__storeI64($l4 + 344, $l5);
namespace\__storeI64($l4 + 336, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l4 + 328, (namespace\__loadI64($l4 + 56)));
$l1 = (namespace\f325(($l4 + 328) & 0xFFFFFFFF, 1225784));
if ((($l5 < 1))) { goto B44; }
namespace\f64(($l4 + 328) & 0xFFFFFFFF);
B44:
$l6 = $l1 & 1;
if ((($l6 === 0))) { goto B51; }
F1088::run(($l4 + 296) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF, 1225784);
if ((((namespace\__loadI64($l4 + 368)) >= 1))) { goto B50; }
goto B49;
B51:
F1088::run(($l4 + 296) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF, 1225520);
if ((((namespace\__loadI64($l4 + 368)) < 1))) { goto B49; }
B50:
namespace\f64(($l4 + 352) & 0xFFFFFFFF);
B49:
$l1 = 0;
if ((((namespace\__loadI328U($l4 + 296)) === 0))) { goto B69; }
namespace\__storeI64($l4 + 288, (namespace\__loadI64($l4 + 320)));
namespace\__storeI64($l4 + 280, (namespace\__loadI64($l4 + 312)));
namespace\__storeI64($l4 + 272, (namespace\__loadI64($l4 + 304)));
F1062::run(($l4 + 248) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l4 + 288)) < 1))) { goto B80; }
namespace\f64(($l4 + 272) & 0xFFFFFFFF);
B80:
$l7 = (namespace\__loadI32($l4 + 248));
$l8 = (namespace\__loadI64($l4 + 256));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B88; }
$t23 = namespace\__loadI64($l4 + 264);
namespace\f315($l7, $l8, $t23);
goto B69;
B88:
$l9 = 0;
namespace\__fill($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, 0, 40);
F2009::run(($l4 + 376) & 0xFFFFFFFF, $l7);
$l10 = (namespace\__loadI328U($l4 + 400));
$l11 = (namespace\__loadI64($l4 + 392));
$l12 = (namespace\__loadI32($l4 + 376));
$l13 = (namespace\__loadI64($l4 + 384));
if ((($l13 === 0))) { goto B110; }
if (((((F1135::run($l12, $l2)) & 255) !== 1))) { goto B109; }
namespace\f315($l12, $l13, $l11);
$l14 = 0.5;
$l15 = 1;
$l9 = 0;
goto B108;
B110:
namespace\f315($l12, 0, $l11);
$l14 = 0.5;
$l15 = 1;
goto B108;
B109:
$l16 = 0;
namespace\__zero24($l4 + 224);
$l15 = ($l4 + 384) & 0xFFFFFFFF;
$l17 = ($l4 + 401) & 0xFFFFFFFF;
$l10 = 0;
$l18 = 3;
$l1 = $l12;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l19;
$l20 = $l10;
$l21 = (int)(($l13 === $l16));
if ((($l21 === 0))) { goto B151; }
$l22 = 1;
goto B150;
B151:
F284::run(($l4 + 32) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l4 + 48));
namespace\__storeI64($l4 + 216, $l5);
$l22 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 208, $l22);
namespace\__storeI32($l4 + 204, (namespace\__loadI32($l4 + 36)));
$l10 = (namespace\__loadI32($l4 + 32));
namespace\__storeI32($l4 + 200, $l10);
$l19 = (int)(($l5 < -6917529027641081856));
if ((((($l19) ? (((($l5 >> 56) & 255)) & 31) : $l22) !== 2))) { goto B149; }
if (((namespace\f21(($l19) ? (($l4 + 200) & 0xFFFFFFFF) : $l10, 1052520, 2)))) { goto B149; }
$l22 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if ((($l5 < 1))) { goto B150; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
B150:
$l5 = (namespace\__loadI64($l4 + 232));
if ((((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B143; }
$t42 = ($l5 & 0xFFFFFFFF);
if ($t42 === 0) { goto B142; } elseif ($t42 === 1) { goto B144; } else { goto B142; }
B149:
$l21 = (namespace\f63(1225568, ($l4 + 200) & 0xFFFFFFFF));
if ((($l5 < 1))) { goto B190; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
B190:
$l10 = 1;
$l19 = 1;
$t45 = $l21;
if ($t45 === 0) { goto B197; } elseif ($t45 === 1) { goto B203; } elseif ($t45 === 2) { goto B202; } elseif ($t45 === 3) { goto B201; } elseif ($t45 === 4) { goto B200; } elseif ($t45 === 5) { goto B199; } else { goto B204; }
B204:
F927::run(($l4 + 376) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l4 + 376)) !== 1))) { goto B198; }
$l10 = (namespace\__loadI328U($l4 + 400));
namespace\__storeI64($l4 + 192, (namespace\__loadI64($l15 + 8)));
namespace\__storeI64($l4 + 184, (namespace\__loadI64($l15)));
namespace\__storeI32($l4 + 176, (namespace\__loadI32($l17)));
namespace\__storeI32($l4 + 179, (namespace\__loadI32($l17 + 3)));
if (((((($l10 + 4294967295) & 0xFFFFFFFF) & 255) >= 2))) { goto B198; }
$l19 = (namespace\f69(($l4 + 224) & 0xFFFFFFFF, 24, 1984780607));
namespace\__storeI328($l19 + 16, $l10);
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l4 + 192)));
namespace\__storeI64($l19, (namespace\__loadI64($l4 + 184)));
namespace\__storeI32($l19 + 17, (namespace\__loadI32($l4 + 176)));
namespace\__storeI32($l19 + 20, (namespace\__loadI32($l4 + 179)));
goto B198;
B203:
$l19 = 0;
$l10 = 1;
goto B197;
B202:
$l18 = 0;
goto B198;
B201:
$l18 = 1;
goto B198;
B200:
$l18 = 2;
goto B198;
B199:
$l18 = 3;
B198:
$l10 = $l20;
$l19 = $l9;
B197:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B144:
$l1 = (namespace\__loadI32($l4 + 224));
$l10 = (namespace\__loadI328U($l1 + 16));
$l23 = (namespace\__loadF64($l1 + 8));
$l14 = (namespace\__loadF64($l1));
if ((((namespace\__loadI64($l4 + 240)) === 0))) { goto B268; }
namespace\f80($l1);
B268:
$l15 = 1;
$l9 = ($l20 & 1) ? $l9 : 1;
$l17 = 0;
$l18 = 4;
if (((($l10 & 255) !== 1))) { goto B278; }
$l15 = 0;
$l24 = $l14;
goto B139;
B278:
$l17 = 1;
$l14 = namespace\__fdiv($l23, (100.0));
$l24 = $l14;
goto B139;
B143:
$l1 = (namespace\__loadI32($l4 + 224));
$l10 = (namespace\__loadI328U((($l1 + 40) & 0xFFFFFFFF)));
$l25 = (namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI328U($l1 + 16));
$l23 = (namespace\__loadF64($l1 + 8));
$l26 = (namespace\__loadF64($l1));
if ((((namespace\__loadI64($l4 + 240)) === 0))) { goto B304; }
namespace\f80($l1);
B304:
$l15 = 1;
$l17 = (int)((($l19 & 255) !== 1));
$l24 = ($l17) ? (namespace\__fdiv($l23, (100.0))) : $l26;
$l9 = ($l20 & 1) ? $l9 : 0;
$l18 = 4;
if (((($l10 & 255) !== 1))) { goto B141; }
$l15 = 0;
goto B139;
B142:
$l14 = 0.5;
$l15 = 1;
if ((((namespace\__loadI64($l4 + 240)) === 0))) { goto B140; }
namespace\f80((namespace\__loadI6432U($l4 + 224)));
goto B140;
B141:
$l14 = namespace\__fdiv($l25, (100.0));
goto B139;
B140:
$l17 = 1;
$l24 = 0.5;
B139:
if (($l21)) { goto B338; }
namespace\__storeI64($l4 + 156, 0);
namespace\__storeI32($l4 + 152, 1098293);
namespace\__storeI64($l4 + 164, 0);
namespace\__storeI32($l4 + 172, 0);
$l5 = (\is_int($v64 = $l13 - $l22) ? $v64 : namespace\__sub64($l13, $l22));
$l16 = ((($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l1 = ($l12 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 !== 0))) { goto B350; }
$l5 = (namespace\__loadI64($l4 + 160));
goto B337;
B350:
F284::run(($l4 + 8) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l4 + 120, $l5);
$l22 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 112, $l22);
namespace\__storeI32($l4 + 108, (namespace\__loadI32($l4 + 12)));
$l19 = (namespace\__loadI32($l4 + 8));
namespace\__storeI32($l4 + 104, $l19);
$l10 = 0;
$l21 = (int)(($l5 < -6917529027641081856));
if ((((($l21) ? (((($l5 >> 56) & 255)) & 31) : $l22) !== 2))) { goto B370; }
$l10 = (int)(((namespace\f21(($l21) ? (($l4 + 104) & 0xFFFFFFFF) : $l19, 1055155, 2)) === 0));
B370:
if ((($l5 < 1))) { goto B377; }
namespace\f64(($l4 + 104) & 0xFFFFFFFF);
B377:
$l5 = (namespace\__loadI64($l4 + 160));
if (($l10)) { goto B337; }
$l22 = (namespace\__loadI64($l4 + 168));
if (((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $l5) === 0))) { goto B386; }
namespace\f179(($l4 + 152) & 0xFFFFFFFF, 1094853, 1, 1984780607);
B386:
$t93 = namespace\__loadI32($l1);
$l5 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$l10 = (int)(($l5 < -6917529027641081856));
$t95 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
F88::run(($l4 + 152) & 0xFFFFFFFF, ($l10) ? $l1 : $t93, ($l10) ? (((($l5 >> 56) & 255)) & 31) : $t95, 1984780607);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B338:
namespace\f315($l12, $l13, $l11);
$l23 = 0.5;
goto B336;
B337:
namespace\f315($l12, $l13, $l11);
$l16 = (namespace\__loadI64($l4 + 168));
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $l5) === 0))) { goto B409; }
F2014::run(($l4 + 376) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF, $l3);
if ((($l16 < 1))) { goto B415; }
namespace\f64(($l4 + 152) & 0xFFFFFFFF);
B415:
$l19 = (namespace\__loadI328U($l4 + 400));
$l23 = (namespace\__loadF64($l4 + 392));
$l21 = (namespace\__loadI328U($l4 + 384));
$l26 = (namespace\__loadF64($l4 + 376));
$l10 = 1;
goto B106;
B409:
$l23 = 0.5;
$l10 = 1;
if ((($l16 < 1))) { goto B335; }
namespace\f64(($l4 + 152) & 0xFFFFFFFF);
B336:
$l10 = 1;
B335:
$l19 = 1;
$l21 = 1;
goto B107;
B108:
$l18 = 3;
$l17 = 1;
$l24 = 0.5;
$l19 = 1;
$l21 = 1;
$l23 = 0.5;
B107:
$l26 = 0.5;
B106:
$l1 = 0;
F2010::run(($l4 + 128) & 0xFFFFFFFF, $l7, $l8, $l10 & 255, $l2, $l3, 0, 1);
$t104 = namespace\__loadI64($l4 + 264);
namespace\f315($l7, $l8, $t104);
$t105 = namespace\__loadI64($l4 + 136);
if ((((1 ^ \PHP_INT_MIN) < ($t105 ^ \PHP_INT_MIN)))) { goto B456; }
if ((((namespace\__loadI64($l4 + 144)) === 0))) { goto B69; }
namespace\f80((namespace\__loadI6432U($l4 + 128)));
goto B69;
B456:
namespace\__storeI328($l0 + 152, 1);
namespace\__storeI328($l0 + 151, $l6);
namespace\__storeI328($l0 + 150, $l18);
namespace\__storeI328($l0 + 149, $l9);
namespace\__storeI328($l0 + 148, $l15);
namespace\__storeI328($l0 + 147, $l17);
namespace\__storeI64($l0 + 136, 0);
namespace\__storeF64($l0 + 128, $l23);
namespace\__storeF64($l0 + 120, $l26);
namespace\__storeF64($l0 + 112, $l14);
namespace\__storeF64($l0 + 104, $l24);
namespace\__storeF64($l0 + 96, $l23);
namespace\__storeF64($l0 + 88, $l26);
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l4 + 128)));
namespace\__storeI64($l0 + 72, (namespace\__loadI64($l4 + 136)));
namespace\__storeI64($l0 + 80, (namespace\__loadI64($l4 + 144)));
namespace\__storeI328($l0 + 146, $l19 & 1);
namespace\__storeI328($l0 + 145, $l21 & 1);
namespace\__storeI328($l0 + 144, $l15 & $l17);
$l1 = 1;
B69:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 416) & 0xFFFFFFFF;
}
}
