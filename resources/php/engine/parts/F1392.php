<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1392 {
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
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l3 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__fill($__bloodpdfEngineM, ($l3 + 112) & 0xFFFFFFFF, 0, 40);
namespace\__fill($__bloodpdfEngineM, ($l3 + 208) & 0xFFFFFFFF, 0, 128);
$l4 = ($l3 + 312) & 0xFFFFFFFF;
$l5 = ($l3 + 288) & 0xFFFFFFFF;
$l6 = ($l3 + 256) & 0xFFFFFFFF;
$l7 = ((($l3 + 72) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l8 = ((($l3 + 112) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = ((($l3 + 152) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l2 + 16));
$l11 = (namespace\__loadI64($l2 + 8));
$l12 = $l11;
$l13 = (namespace\__loadI32($l2));
$l2 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B61; }
namespace\__storeI64($l3 + 176, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l3 + 168, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l3 + 160, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l3 + 152, (namespace\__loadI64($l2)));
if ((($l10 !== 0))) { goto B74; }
namespace\f115($l9);
B74:
$l14 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l15 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l9 + 8, 0);
$l16 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI64($l3 + 184, $l14);
namespace\__storeI64($l3 + 192, $l15);
namespace\__storeI64($l3 + 200, $l16);
$l17 = (namespace\__loadI32($l3 + 152));
F1972::run(($l3 + 72) & 0xFFFFFFFF, $l1, ($l3 + 184) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 200)) < 1))) { goto B94; }
namespace\f64(($l3 + 184) & 0xFFFFFFFF);
B94:
if ((((namespace\__loadI328U($l3 + 112)) !== 1))) { goto B100; }
F2238::run(($l3 + 112) & 0xFFFFFFFF);
B100:
namespace\__copy($__bloodpdfEngineM, ($l3 + 112) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF, 40);
namespace\__copy($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF, 40);
F2239::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l3 + 32)) === 0))) { goto B109; }
$l14 = (namespace\__loadI64($l8));
namespace\__storeI64($l8, 0);
$l15 = (namespace\__loadI64($l8 + 8));
namespace\__storeI64($l8 + 8, 0);
$l16 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l8 + 16, 0);
$l18 = (namespace\__loadI64($l8 + 24));
namespace\__storeI64($l8 + 24, 0);
namespace\__storeI64($l3 + 96, $l18);
namespace\__storeI64($l3 + 88, $l16);
namespace\__storeI64($l3 + 80, $l15);
namespace\__storeI64($l3 + 72, $l14);
if (((($l14 & 0xFFFFFFFF)) & 255)) { goto B129; }
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l7)));
$l14 = namespace\__rotl64((namespace\__mul64($l17, -3372029247567499371)), 32);
$l15 = (namespace\__loadI64($l3 + 216));
if (((($l15 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B139; }
$l16 = (namespace\__loadI64($l3 + 280));
if ((($l16 < 1))) { goto B139; }
$l19 = (namespace\__loadI32($l3 + 208));
$l18 = ((\is_int($v64 = $l15 + -2) ? $v64 : namespace\__add64($l15, -2))) & $l14;
$l20 = ($l19 + (((((((\is_int($v64 = $l15 + 4294967294) ? $v64 : namespace\__add64($l15, 4294967294))) & $l18) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l21 = (namespace\__loadI328U($l20));
$l22 = ((($l14 >> 25) & 549755813887)) & 127;
$l23 = ($l22 & 0xFFFFFFFF);
$l24 = (namespace\__loadI328U($l20 + 1));
$l25 = (namespace\__loadI328U($l20 + 2));
$l26 = (namespace\__loadI328U($l20 + 3));
$l27 = (namespace\__loadI328U($l20 + 4));
$l28 = (namespace\__loadI328U($l20 + 5));
$l29 = (namespace\__loadI328U($l20 + 6));
$l30 = (namespace\__loadI328U($l20 + 7));
$l31 = (namespace\__loadI328U($l20 + 8));
$l32 = (namespace\__loadI328U($l20 + 9));
$l33 = (namespace\__loadI328U($l20 + 10));
$l34 = (namespace\__loadI328U($l20 + 11));
$l35 = (namespace\__loadI328U($l20 + 12));
$l36 = (namespace\__loadI328U($l20 + 13));
$l37 = (namespace\__loadI328U($l20 + 14));
$l38 = (namespace\__loadI328U($l20 + 15));
$l20 = (namespace\f584((0 - ((int)(($l21 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l34 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === $l23)))) & 0xFFFFFFFF, (0 - ((int)(($l38 === $l23)))) & 0xFFFFFFFF));
if ((($l20 === 0))) { goto B148; }
if (($l20 & (($l20 + 4294967295) & 0xFFFFFFFF))) { goto B139; }
$l39 = ($l18 << (3 & 63)) | (((namespace\__ctz32($l20)) & 15));
$t51 = namespace\__loadI64($l3 + 240);
if ((!(($l39 ^ \PHP_INT_MIN) < ($t51 ^ \PHP_INT_MIN)))) { goto B59; }
$t53 = namespace\__loadI64($l3 + 264);
$l20 = (namespace\__loadI32((((namespace\__loadI32($l3 + 232)) + (((($l39 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l39 = $l20;
if ((!(($l39 ^ \PHP_INT_MIN) < ($t53 ^ \PHP_INT_MIN)))) { goto B60; }
if ((((namespace\__loadI32((((namespace\__loadI32($l3 + 256)) + (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) !== (($l14 & 0xFFFFFFFF))))) { goto B148; }
F2240::run(($l3 + 208) & 0xFFFFFFFF, $l17, ($l3 + 8) & 0xFFFFFFFF, $l14, $l39);
goto B109;
B148:
$l20 = (namespace\f584((0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l34 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l38 === 128)))) & 0xFFFFFFFF));
if ((($l20 === 0))) { goto B139; }
namespace\__storeI64($l3 + 280, (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1)));
$l16 = ($l18 << (3 & 63)) | (((namespace\__ctz32($l20)) & 15));
$l18 = (($l16 >> 3) & 2305843009213693951);
if ((!(($l18 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B58; }
$l15 = (namespace\__loadI64($l3 + 296));
$l20 = ($l19 + (((($l18 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI64($l20, (namespace\__loadI64($l20)) ^ (($l22 | 128) << (($l16 << (3 & 63)) & 63)));
$t65 = namespace\__loadI64($l3 + 240);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN)))) { goto B57; }
namespace\__storeI6432((((namespace\__loadI32($l3 + 232)) + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
namespace\__storeI6432((namespace\f69($l6, 4, 543884325)), $l14);
namespace\__storeI32((namespace\f69($l5, 4, 543884325)), $l17);
$l20 = (namespace\f69($l4, 24, 543884325));
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l20, (namespace\__loadI64($l3 + 8)));
goto B109;
B139:
F2240::run(($l3 + 208) & 0xFFFFFFFF, $l17, ($l3 + 8) & 0xFFFFFFFF, $l14, -1);
goto B109;
B129:
F2241::run(($l3 + 72) & 0xFFFFFFFF);
B109:
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l2 = ($l2 + 32) & 0xFFFFFFFF;
continue 1;
}
B61:
$l12 = (namespace\__loadI64(0 + 1299352));
$l14 = $l12 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l12 & -4294967296));
F1394::run($l13, ($l13) ? ((($l10 === 0)) ? $l11 : 0) : $l11, $l10);
namespace\__storeI6432(0 + 1299352, $l12);
namespace\__copy($__bloodpdfEngineM, $l0, ($l3 + 208) & 0xFFFFFFFF, 128);
if ((((namespace\__loadI328U($l3 + 112)) !== 1))) { goto B261; }
F2238::run(($l3 + 112) & 0xFFFFFFFF);
B261:
$__bloodpdfEngineG0 = ($l3 + 336) & 0xFFFFFFFF;
return;
B60:
namespace\f48(685772678, 74);
namespace\__trap();
B59:
namespace\f48(685772678, 66);
namespace\__trap();
B58:
namespace\f48(271942162, 31);
namespace\__trap();
B57:
namespace\f48(271942162, 42);
namespace\__trap();
}
}
