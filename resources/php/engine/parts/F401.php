<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F401 {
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
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
$l14 = 0;
if ((($l6 === 0))) { goto B24; }
namespace\f73(($l12 + 40) & 0xFFFFFFFF, 0, 0, 0, 4, $l6, 0, 2397271191);
$l13 = (namespace\__loadI32($l12 + 40));
$l14 = (namespace\__loadI64($l12 + 56));
B24:
namespace\__store24($l12 + 136, $l14, 0, $l13);
$l15 = ($l1 + 80) & 0xFFFFFFFF;
$l16 = (($l12 + 160) & 0xFFFFFFFF) | 1;
$l17 = (($l12 + 160) & 0xFFFFFFFF) | 2;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l6))) { goto B45; }
$l18 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l19 = ($l5 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF;
$l20 = (namespace\__loadI328U($l19 + 32));
if (($l20)) { goto B44; }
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
$l13 = ($l22 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === $l14))) { goto B81; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l25 = (namespace\__loadI328U($l13));
$l26 = $l25 & 255;
if ((((($l24 | ((int)(($l26 > 32)))) & 1) === 0))) { goto B79; }
if ((($l26 > 13))) { goto B80; }
if ((((((1 << ($l26 & 31)) & 0xFFFFFFFF) & 9728) === 0))) { goto B80; }
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 1;
}
B81:
$l14 = (namespace\__loadI64($l12 + 200));
if (($l24 & 1)) { goto B73; }
if ((($l14 === 0))) { goto B43; }
namespace\f80((namespace\__loadI6432U($l12 + 184)));
goto B43;
B80:
if (($l24 & 1)) { goto B111; }
if ((($l26 === 35))) { goto B114; }
if ((($l26 === 47))) { goto B69; }
if ((($l26 === 58))) { goto B74; }
if ((($l26 === 63))) { goto B114; }
if ((($l26 === 92))) { goto B69; }
goto B110;
B114:
if ((((namespace\__loadI64($l12 + 200)) === 0))) { goto B44; }
namespace\f80((namespace\__loadI6432U($l12 + 184)));
goto B44;
B111:
if (($l23 & 1)) { goto B70; }
if ((($l26 === 35))) { goto B78; }
if ((($l26 === 47))) { goto B78; }
if ((($l26 === 58))) { goto B72; }
if ((($l26 === 63))) { goto B78; }
B110:
namespace\f95(($l12 + 184) & 0xFFFFFFFF, ((((($l25 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l25 | 32) : $l25);
$l24 = 1;
continue 1;
B79:
$l24 = 0;
continue 1;
B78:
break;
}
if ((((namespace\__loadI64($l12 + 200)) === 0))) { goto B44; }
namespace\f80((namespace\__loadI6432U($l12 + 184)));
goto B44;
B74:
$l14 = (namespace\__loadI64($l12 + 200));
if (((($l23 & 1) === 0))) { goto B71; }
B73:
if ((($l14 === 0))) { goto B44; }
namespace\f80((namespace\__loadI6432U($l12 + 184)));
goto B44;
B72:
$l14 = (namespace\__loadI64($l12 + 200));
B71:
$l24 = (namespace\__loadI32($l12 + 184));
$l21 = (namespace\__loadI64($l12 + 192));
F706::run(($l12 + 16) & 0xFFFFFFFF, (($l21 === 0)) ? 1299584 : $l24, $l21);
$l21 = (namespace\__loadI64($l12 + 32));
$l27 = (namespace\__loadI64($l12 + 24));
$l26 = (namespace\__loadI32($l12 + 20));
$l13 = (namespace\__loadI32($l12 + 16));
if ((($l14 === 0))) { goto B188; }
namespace\f80($l24);
B188:
namespace\__storeI32($l12 + 164, $l26);
namespace\__storeI64($l12 + 176, $l21);
namespace\__storeI64($l12 + 168, $l27);
namespace\__storeI32($l12 + 160, $l13);
$l24 = 0;
$l26 = (int)(($l21 < -6917529027641081856));
$l14 = namespace\__add64((($l26) ? (((($l21 >> 56) & 255)) & 31) : $l27), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B199; }
$l25 = ($l26) ? (($l12 + 160) & 0xFFFFFFFF) : $l13;
$t48 = ($l14 & 0xFFFFFFFF);
if ($t48 === 0) { goto B205; } elseif ($t48 === 1) { goto B208; } elseif ($t48 === 2) { goto B207; } elseif ($t48 === 3) { goto B206; } else { goto B205; }
B208:
if ((((namespace\__loadI32($l25)) !== 1886680168))) { goto B199; }
if ((($l21 < 1))) { goto B44; }
namespace\f64(($l12 + 160) & 0xFFFFFFFF);
goto B44;
B207:
$t52 = namespace\__loadI6432U((($l26) ? $l16 : (($l13 + 1) & 0xFFFFFFFF)));
$t53 = namespace\__loadI6432U($l25);
if ((((($t52 << (32 & 63)) | $t53) !== 8318276555205014632))) { goto B199; }
if ((($l21 < 1))) { goto B44; }
namespace\f64(($l12 + 160) & 0xFFFFFFFF);
goto B44;
B206:
$t56 = namespace\__loadI6432U((($l26) ? $l17 : (($l13 + 2) & 0xFFFFFFFF)));
$t57 = namespace\__loadI6432U($l25);
if ((((($t56 << (32 & 63)) | $t57) !== 8031163235554648429))) { goto B199; }
if ((($l21 < 1))) { goto B44; }
namespace\f64(($l12 + 160) & 0xFFFFFFFF);
goto B44;
B205:
$t60 = namespace\__loadI648U((($l26) ? $l16 : (($l13 + 1) & 0xFFFFFFFF)));
$t61 = namespace\__loadI648U($l25);
$t62 = namespace\__loadI648U((($l26) ? $l17 : (($l13 + 2) & 0xFFFFFFFF)));
if (((((($t60 << (8 & 63)) | $t61) | ($t62 << (16 & 63))) === 7103860))) { goto B198; }
$l24 = (int)(((namespace\f21($l25, 1054453, 3)) === 0));
B199:
if ((($l21 < 1))) { goto B246; }
namespace\f64(($l12 + 160) & 0xFFFFFFFF);
B246:
$l14 = $l18;
if ((($l24 === 0))) { continue 2; }
goto B44;
B198:
if ((($l21 < 1))) { goto B44; }
namespace\f64(($l12 + 160) & 0xFFFFFFFF);
goto B44;
B70:
if ((((namespace\__loadI64($l12 + 200)) === 0))) { goto B261; }
namespace\f80((namespace\__loadI6432U($l12 + 184)));
B261:
$l14 = $l18;
if ((($l26 === 47))) { continue 2; }
$l14 = $l18;
if ((($l26 === 92))) { continue 2; }
goto B44;
B69:
$l23 = 1;
continue 1;
}
B45:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l12 + 152)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l12 + 144)));
namespace\__storeI64($l0, (namespace\__loadI64($l12 + 136)));
$__bloodpdfEngineG0 = ($l12 + 208) & 0xFFFFFFFF;
return;
B44:
namespace\__storeI64($l12 + 112, 0);
namespace\__storeI64($l12 + 120, 0);
namespace\__storeI64($l12 + 128, 0);
$l28 = (namespace\__loadF64($l19 + 24));
$l29 = (namespace\__loadF64($l19 + 8));
$l30 = (namespace\__loadF64($l19 + 16));
$l31 = (namespace\__loadF64($l19));
namespace\f94(($l12 + 112) & 0xFFFFFFFF, 1061372, 38);
$l29 = $l7 - $l29;
F1527::run(($l12 + 112) & 0xFFFFFFFF, $l31, $l29 - $l28, $l31 + $l30, $l29, 1248296);
$l13 = ($l19 + 64) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = (namespace\__loadI32($l13));
if ((($l26 === 0))) { goto B304; }
if ((!(($l26 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B304; }
$l13 = ($l2 + ((($l26 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l13 + 16));
$t84 = namespace\__loadI64($l13 + 8);
$l24 = (int)(($l14 < -6917529027641081856));
if ((((($l24) ? (((($l14 >> 56) & 255)) & 31) : $t84) !== 4))) { goto B314; }
$t86 = namespace\__loadI32($l13);
if ((((namespace\f21(($l24) ? $l13 : $t86, 1056306, 4)) === 0))) { goto B313; }
B314:
$l13 = ($l13 + 96) & 0xFFFFFFFF;
continue 1;
B313:
break;
}
$t89 = namespace\__loadI64($l1 + 88);
F414::run(($l12 + 112) & 0xFFFFFFFF, 1245752, $t89);
namespace\f70($l12, 0, 0, 0, 4, 2397271191);
$l14 = (namespace\__loadI64($l12 + 8));
$l24 = (namespace\__loadI32($l12));
namespace\__storeI32($l24, $l26);
$l26 = (namespace\__loadI32($l1 + 200));
$l13 = (namespace\f69($l15, 40, 2397271191));
namespace\__storeI328($l13 + 32, 1);
namespace\__storeI32($l13 + 28, $l26);
namespace\__storeI32($l13 + 24, $l4);
namespace\__store24($l13, $l14, 1, $l24);
B304:
$l13 = ($l19 + 40) & 0xFFFFFFFF;
if (($l20)) { goto B354; }
namespace\f94(($l12 + 112) & 0xFFFFFFFF, 1092636, 11);
$l14 = (namespace\__loadI64((($l19 + 56) & 0xFFFFFFFF)));
$t96 = namespace\__loadI64((($l19 + 48) & 0xFFFFFFFF));
$l26 = (int)(($l14 < -6917529027641081856));
$l21 = ($l26) ? (((($l14 >> 56) & 255)) & 31) : $t96;
if ((($l21 === 0))) { goto B359; }
namespace\__storeI64($l12 + 96, $l21);
namespace\__storeI32($l12 + 92, 0);
$l24 = (int)(($l14 === 0));
namespace\__storeI64($l12 + 104, ($l24) ? 0 : -5764607523034234880);
$t98 = namespace\__loadI32($l13);
namespace\__storeI32($l12 + 88, ($l26) ? $l13 : $t98);
if (($l24)) { goto B358; }
namespace\f115(($l12 + 88) & 0xFFFFFFFF);
goto B358;
B359:
namespace\__store24($l12 + 88, 0, 13, 1056292);
B358:
namespace\__storeI64($l12 + 80, (namespace\__loadI64($l12 + 104)));
namespace\__storeI64($l12 + 72, (namespace\__loadI64($l12 + 96)));
namespace\__storeI64($l12 + 64, (namespace\__loadI64($l12 + 88)));
F1780::run(($l12 + 112) & 0xFFFFFFFF, ($l12 + 64) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l12 + 80)) < 1))) { goto B390; }
namespace\f64(($l12 + 64) & 0xFFFFFFFF);
B390:
namespace\f94(($l12 + 112) & 0xFFFFFFFF, 1094115, 34);
F1782::run(($l12 + 112) & 0xFFFFFFFF, $l13);
namespace\f94(($l12 + 112) & 0xFFFFFFFF, 1068933, 3);
goto B353;
B354:
$l14 = (namespace\__loadI6432U($l13));
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l14 : 0;
if (((($l14 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B401; }
namespace\f48(1198635595, 129);
namespace\__trap();
B401:
$l13 = ($l14 & 0xFFFFFFFF);
$l31 = (namespace\__loadF64((($l10 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l28 = (namespace\__loadF64($l19 + 48));
F414::run(($l12 + 112) & 0xFFFFFFFF, 1248008, (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B416; }
$t110 = namespace\__loadI32((($l8 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F410::run(($l12 + 112) & 0xFFFFFFFF, 1248056, $t110);
namespace\f94(($l12 + 112) & 0xFFFFFFFF, 1093153, 11);
F741::run(($l12 + 112) & 0xFFFFFFFF, $l31 - $l28);
namespace\f94(($l12 + 112) & 0xFFFFFFFF, 1061165, 6);
goto B353;
B416:
namespace\f48(1198635595, 143);
namespace\__trap();
B353:
namespace\f94(($l12 + 112) & 0xFFFFFFFF, 1068933, 3);
$l13 = (F938::run($l1, ($l12 + 112) & 0xFFFFFFFF));
namespace\__storeI32((namespace\f69(($l12 + 136) & 0xFFFFFFFF, 4, 2397271191)), $l13);
B43:
$l14 = $l18;
continue 1;
}
}
}
