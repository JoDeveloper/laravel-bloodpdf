<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2264 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
$l14 = 0;
if ((($l6 === 0))) { goto B23; }
namespace\f78(($l12 + 40) & 0xFFFFFFFF, 0, 0, 0, 4, $l6, 0, 2397271191);
$l13 = (namespace\__loadI32($l12 + 40));
$l14 = (namespace\__loadI64($l12 + 56));
B23:
namespace\__store24($l12 + 136, $l14, 0, $l13);
$l15 = ($l1 + 80) & 0xFFFFFFFF;
$l16 = (($l12 + 160) & 0xFFFFFFFF) | 1;
$l17 = (($l12 + 160) & 0xFFFFFFFF) | 2;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l6))) { goto B44; }
$l18 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l19 = ($l5 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF;
$l20 = (namespace\__loadI328U($l19 + 32));
if (($l20)) { goto B43; }
$l14 = 0;
namespace\__storeI64($l12 + 184, 0);
namespace\__storeI64($l12 + 192, 0);
namespace\__storeI64($l12 + 200, 0);
$t6 = namespace\__loadI32($l19 + 40);
$l21 = (namespace\__loadI64($l19 + 56));
$l13 = (int)(($l21 < -6917529027641081856));
$l22 = ($l13) ? (($l19 + 40) & 0xFFFFFFFF) : $t6;
$t8 = namespace\__loadI64($l19 + 48);
$l21 = ($l13) ? (((($l21 >> 56) & 255)) & 31) : $t8;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l24 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l25 = ($l22 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === $l14))) { goto B80; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l13 = (namespace\__loadI328U($l25));
if ((((($l24 | ((int)(($l13 > 32)))) & 1) === 0))) { goto B78; }
if ((($l13 > 13))) { goto B79; }
if ((((((1 << ($l13 & 31)) & 0xFFFFFFFF) & 9728) === 0))) { goto B79; }
$l25 = ($l25 + 1) & 0xFFFFFFFF;
continue 1;
}
B80:
$l14 = (namespace\__loadI64($l12 + 200));
if (($l24 & 1)) { goto B72; }
if ((($l14 === 0))) { goto B42; }
namespace\f85((namespace\__loadI6432U($l12 + 184)));
goto B42;
B79:
if (($l24 & 1)) { goto B109; }
if ((($l13 === 35))) { goto B112; }
if ((($l13 === 47))) { goto B68; }
if ((($l13 === 58))) { goto B73; }
if ((($l13 === 63))) { goto B112; }
if ((($l13 === 92))) { goto B68; }
goto B108;
B112:
if ((((namespace\__loadI64($l12 + 200)) === 0))) { goto B43; }
namespace\f85((namespace\__loadI6432U($l12 + 184)));
goto B43;
B109:
if (($l23 & 1)) { goto B69; }
if ((($l13 === 35))) { goto B77; }
if ((($l13 === 47))) { goto B77; }
if ((($l13 === 58))) { goto B71; }
if ((($l13 === 63))) { goto B77; }
B108:
namespace\f99(($l12 + 184) & 0xFFFFFFFF, ((((($l13 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l13 | 32) : $l13);
$l24 = 1;
continue 1;
B78:
$l24 = 0;
continue 1;
B77:
break;
}
if ((((namespace\__loadI64($l12 + 200)) === 0))) { goto B43; }
namespace\f85((namespace\__loadI6432U($l12 + 184)));
goto B43;
B73:
$l14 = (namespace\__loadI64($l12 + 200));
if (((($l23 & 1) === 0))) { goto B70; }
B72:
if ((($l14 === 0))) { goto B43; }
namespace\f85((namespace\__loadI6432U($l12 + 184)));
goto B43;
B71:
$l14 = (namespace\__loadI64($l12 + 200));
B70:
$l24 = (namespace\__loadI32($l12 + 184));
$l21 = (namespace\__loadI64($l12 + 192));
F639::run(($l12 + 16) & 0xFFFFFFFF, (($l21 === 0)) ? 1298688 : $l24, $l21);
$l21 = (namespace\__loadI64($l12 + 32));
$l26 = (namespace\__loadI64($l12 + 24));
$l25 = (namespace\__loadI32($l12 + 20));
$l13 = (namespace\__loadI32($l12 + 16));
if ((($l14 === 0))) { goto B186; }
namespace\f85($l24);
B186:
namespace\__storeI32($l12 + 164, $l25);
namespace\__storeI64($l12 + 176, $l21);
namespace\__storeI64($l12 + 168, $l26);
namespace\__storeI32($l12 + 160, $l13);
$l24 = 0;
$l25 = (int)(($l21 < -6917529027641081856));
$l14 = namespace\__add64((($l25) ? (((($l21 >> 56) & 255)) & 31) : $l26), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B197; }
$l22 = ($l25) ? (($l12 + 160) & 0xFFFFFFFF) : $l13;
$t48 = ($l14 & 0xFFFFFFFF);
if ($t48 === 0) { goto B203; } elseif ($t48 === 1) { goto B206; } elseif ($t48 === 2) { goto B205; } elseif ($t48 === 3) { goto B204; } else { goto B203; }
B206:
if ((((namespace\__loadI32($l22)) !== 1886680168))) { goto B197; }
if ((($l21 < 1))) { goto B43; }
namespace\f64(($l12 + 160) & 0xFFFFFFFF);
goto B43;
B205:
$t52 = namespace\__loadI6432U((($l25) ? $l16 : (($l13 + 1) & 0xFFFFFFFF)));
$t53 = namespace\__loadI6432U($l22);
if ((((($t52 << (32 & 63)) | $t53) !== 8318276555205014632))) { goto B197; }
if ((($l21 < 1))) { goto B43; }
namespace\f64(($l12 + 160) & 0xFFFFFFFF);
goto B43;
B204:
$t56 = namespace\__loadI6432U((($l25) ? $l17 : (($l13 + 2) & 0xFFFFFFFF)));
$t57 = namespace\__loadI6432U($l22);
if ((((($t56 << (32 & 63)) | $t57) !== 8031163235554648429))) { goto B197; }
if ((($l21 < 1))) { goto B43; }
namespace\f64(($l12 + 160) & 0xFFFFFFFF);
goto B43;
B203:
$t60 = namespace\__loadI648U((($l25) ? $l16 : (($l13 + 1) & 0xFFFFFFFF)));
$t61 = namespace\__loadI648U($l22);
$t62 = namespace\__loadI648U((($l25) ? $l17 : (($l13 + 2) & 0xFFFFFFFF)));
if (((((($t60 << (8 & 63)) | $t61) | ($t62 << (16 & 63))) === 7103860))) { goto B196; }
$l24 = (int)(((namespace\f21($l22, 1054132, 3)) === 0));
B197:
if ((($l21 < 1))) { goto B244; }
namespace\f64(($l12 + 160) & 0xFFFFFFFF);
B244:
$l14 = $l18;
if ((($l24 === 0))) { continue 2; }
goto B43;
B196:
if ((($l21 < 1))) { goto B43; }
namespace\f64(($l12 + 160) & 0xFFFFFFFF);
goto B43;
B69:
if ((((namespace\__loadI64($l12 + 200)) === 0))) { goto B259; }
namespace\f85((namespace\__loadI6432U($l12 + 184)));
B259:
$l14 = $l18;
if ((($l13 === 47))) { continue 2; }
$l14 = $l18;
if ((($l13 === 92))) { continue 2; }
goto B43;
B68:
$l23 = 1;
continue 1;
}
B44:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l12 + 152)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l12 + 144)));
namespace\__storeI64($l0, (namespace\__loadI64($l12 + 136)));
$__bloodpdfEngineG0 = ($l12 + 208) & 0xFFFFFFFF;
return;
B43:
namespace\__storeI64($l12 + 112, 0);
namespace\__storeI64($l12 + 120, 0);
namespace\__storeI64($l12 + 128, 0);
$l27 = (namespace\__loadF64($l19 + 24));
$l28 = (namespace\__loadF64($l19 + 8));
$l29 = (namespace\__loadF64($l19 + 16));
$l30 = (namespace\__loadF64($l19));
namespace\f98(($l12 + 112) & 0xFFFFFFFF, 1060568, 38);
$l28 = $l7 - $l28;
F1448::run(($l12 + 112) & 0xFFFFFFFF, $l30, $l28 - $l27, $l30 + $l29, $l28, 1247352);
$l13 = ($l19 + 64) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l25 = (namespace\__loadI32($l13));
if ((($l25 === 0))) { goto B302; }
if ((!(($l25 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B302; }
$l13 = ($l2 + ((($l25 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l13 + 16));
$t84 = namespace\__loadI64($l13 + 8);
$l24 = (int)(($l14 < -6917529027641081856));
if ((((($l24) ? (((($l14 >> 56) & 255)) & 31) : $t84) !== 4))) { goto B312; }
$t86 = namespace\__loadI32($l13);
if ((((namespace\__loadI32((($l24) ? $l13 : $t86))) === 1802398028))) { goto B311; }
B312:
$l13 = ($l13 + 96) & 0xFFFFFFFF;
continue 1;
B311:
break;
}
$t89 = namespace\__loadI64($l1 + 88);
F1422::run(($l12 + 112) & 0xFFFFFFFF, 1244808, $t89);
namespace\f75($l12, 0, 0, 0, 4, 2397271191);
$l14 = (namespace\__loadI64($l12 + 8));
$l24 = (namespace\__loadI32($l12));
namespace\__storeI32($l24, $l25);
$l25 = (namespace\__loadI32($l1 + 200));
$l13 = (namespace\f74($l15, 40, 2397271191));
namespace\__storeI328($l13 + 32, 1);
namespace\__storeI32($l13 + 28, $l25);
namespace\__storeI32($l13 + 24, $l4);
namespace\__store24($l13, $l14, 1, $l24);
B302:
$l13 = ($l19 + 40) & 0xFFFFFFFF;
if (($l20)) { goto B352; }
namespace\f98(($l12 + 112) & 0xFFFFFFFF, 1091695, 11);
$l14 = (namespace\__loadI64((($l19 + 56) & 0xFFFFFFFF)));
$t96 = namespace\__loadI64((($l19 + 48) & 0xFFFFFFFF));
$l25 = (int)(($l14 < -6917529027641081856));
$l21 = ($l25) ? (((($l14 >> 56) & 255)) & 31) : $t96;
if ((($l21 === 0))) { goto B357; }
namespace\__storeI64($l12 + 96, $l21);
namespace\__storeI32($l12 + 92, 0);
$l24 = (int)(($l14 === 0));
namespace\__storeI64($l12 + 104, ($l24) ? 0 : -5764607523034234880);
$t98 = namespace\__loadI32($l13);
namespace\__storeI32($l12 + 88, ($l25) ? $l13 : $t98);
if (($l24)) { goto B356; }
namespace\f73(($l12 + 88) & 0xFFFFFFFF);
goto B356;
B357:
namespace\__store24($l12 + 88, 0, 13, 1055909);
B356:
namespace\__storeI64($l12 + 80, (namespace\__loadI64($l12 + 104)));
namespace\__storeI64($l12 + 72, (namespace\__loadI64($l12 + 96)));
namespace\__storeI64($l12 + 64, (namespace\__loadI64($l12 + 88)));
F1774::run(($l12 + 112) & 0xFFFFFFFF, ($l12 + 64) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l12 + 80)) < 1))) { goto B388; }
namespace\f64(($l12 + 64) & 0xFFFFFFFF);
B388:
namespace\f98(($l12 + 112) & 0xFFFFFFFF, 1093174, 34);
F1776::run(($l12 + 112) & 0xFFFFFFFF, $l13);
namespace\f98(($l12 + 112) & 0xFFFFFFFF, 1068101, 3);
goto B351;
B352:
$l14 = (namespace\__loadI6432U($l13));
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l14 : 0;
if (((($l14 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B399; }
namespace\f48(1198635595, 129);
namespace\__trap();
B399:
$l13 = ($l14 & 0xFFFFFFFF);
$l30 = (namespace\__loadF64((($l10 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l27 = (namespace\__loadF64($l19 + 48));
F1422::run(($l12 + 112) & 0xFFFFFFFF, 1247064, (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B414; }
$t110 = namespace\__loadI32((($l8 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F904::run(($l12 + 112) & 0xFFFFFFFF, 1247112, $t110);
namespace\f98(($l12 + 112) & 0xFFFFFFFF, 1092212, 11);
F729::run(($l12 + 112) & 0xFFFFFFFF, $l30 - $l27);
namespace\f98(($l12 + 112) & 0xFFFFFFFF, 1060361, 6);
goto B351;
B414:
namespace\f48(1198635595, 143);
namespace\__trap();
B351:
namespace\f98(($l12 + 112) & 0xFFFFFFFF, 1068101, 3);
$l13 = (F903::run($l1, ($l12 + 112) & 0xFFFFFFFF));
namespace\__storeI32((namespace\f74(($l12 + 136) & 0xFFFFFFFF, 4, 2397271191)), $l13);
B42:
$l14 = $l18;
continue 1;
}
}
}
