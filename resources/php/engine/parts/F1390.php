<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1390 {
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
if ((($l12 === 0))) { goto B60; }
namespace\__storeI64($l3 + 176, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l3 + 168, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l3 + 160, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l3 + 152, (namespace\__loadI64($l2)));
if ((($l10 !== 0))) { goto B73; }
namespace\f73($l9);
B73:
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
F1944::run(($l3 + 72) & 0xFFFFFFFF, $l1, ($l3 + 184) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 200)) < 1))) { goto B93; }
namespace\f64(($l3 + 184) & 0xFFFFFFFF);
B93:
if ((((namespace\__loadI328U($l3 + 112)) !== 1))) { goto B99; }
F2187::run(($l3 + 112) & 0xFFFFFFFF);
B99:
namespace\__copy($__bloodpdfEngineM, ($l3 + 112) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF, 40);
namespace\__copy($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF, 40);
F2188::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l3 + 32)) === 0))) { goto B108; }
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
if (((($l14 & 0xFFFFFFFF)) & 255)) { goto B128; }
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l7)));
$l14 = namespace\__rotl64((namespace\__mul64($l17, -3372029247567499371)), 32);
$l15 = (namespace\__loadI64($l3 + 216));
if (((($l15 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B138; }
$l18 = (namespace\__loadI64($l3 + 280));
if ((($l18 < 1))) { goto B138; }
$l19 = ((($l14 >> 25) & 549755813887)) & 127;
$l20 = ($l19 & 0xFFFFFFFF);
$l21 = (namespace\__loadI32($l3 + 208));
$l22 = ((\is_int($v64 = $l15 + -2) ? $v64 : namespace\__add64($l15, -2))) & $l14;
$l23 = ($l21 + (((((((\is_int($v64 = $l15 + 4294967294) ? $v64 : namespace\__add64($l15, 4294967294))) & $l22) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l23));
$l24 = ($l16 & 0xFFFFFFFF);
$l25 = $l24 & 255;
$l26 = ($l24 & 65280) >> (8 & 31);
$l27 = $l24 >> (24 & 31);
$l28 = ($l24 >> (16 & 31)) & 255;
$l24 = (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l29 = $l24 & 255;
$l30 = ($l24 & 65280) >> (8 & 31);
$l31 = (((($l16 >> 56) & 255)) & 0xFFFFFFFF);
$l32 = ((((($l16 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l16 = (namespace\__loadI64((($l23 + 8) & 0xFFFFFFFF)));
$l24 = (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l23 = $l24 & 255;
$l33 = ($l24 & 65280) >> (8 & 31);
$l34 = (((($l16 >> 56) & 255)) & 0xFFFFFFFF);
$l35 = ((((($l16 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l24 = ($l16 & 0xFFFFFFFF);
$l36 = $l24 & 255;
$l37 = ($l24 & 65280) >> (8 & 31);
$l38 = $l24 >> (24 & 31);
$l24 = ($l24 >> (16 & 31)) & 255;
$l20 = ((((((int)(($l20 === $l25))) | ((((int)(($l20 === $l26))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l20 === $l27))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === $l28))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l20 === $l29))) | ((((int)(($l20 === $l30))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l20 === $l31))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === $l32))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l20 === $l23))) | ((((int)(($l20 === $l33))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l20 === $l34))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === $l35))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l20 === $l36))) | ((((int)(($l20 === $l37))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l20 === $l38))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
if ((($l20 === 0))) { goto B147; }
if (($l20 & (($l20 + 4294967295) & 0xFFFFFFFF))) { goto B138; }
$l16 = ($l22 << (3 & 63)) | ((namespace\__ctz32($l20)));
$t36 = namespace\__loadI64($l3 + 240);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t36 ^ \PHP_INT_MIN)))) { goto B58; }
$t38 = namespace\__loadI64($l3 + 264);
$l20 = (namespace\__loadI32((((namespace\__loadI32($l3 + 232)) + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l16 = $l20;
if ((!(($l16 ^ \PHP_INT_MIN) < ($t38 ^ \PHP_INT_MIN)))) { goto B59; }
if ((((namespace\__loadI32((((namespace\__loadI32($l3 + 256)) + (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) !== (($l14 & 0xFFFFFFFF))))) { goto B147; }
F2189::run(($l3 + 208) & 0xFFFFFFFF, $l17, ($l3 + 8) & 0xFFFFFFFF, $l14, $l16);
goto B108;
B147:
$l20 = (((((int)(($l25 === 128))) | ((((int)(($l26 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l27 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l28 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l29 === 128))) | ((((int)(($l30 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l31 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l32 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l23 === 128))) | ((((int)(($l33 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l34 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l35 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l36 === 128))) | ((((int)(($l37 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l38 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
if (((($l20 & 65535) === 0))) { goto B138; }
namespace\__storeI64($l3 + 280, (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1)));
$l16 = ($l22 << (3 & 63)) | ((namespace\__ctz32($l20)));
$l18 = (($l16 >> 3) & 2305843009213693951);
if ((!(($l18 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B57; }
$l15 = (namespace\__loadI64($l3 + 296));
$l20 = ($l21 + (((($l18 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI64($l20, (namespace\__loadI64($l20)) ^ (($l19 | 128) << (($l16 << (3 & 63)) & 63)));
$t49 = namespace\__loadI64($l3 + 240);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t49 ^ \PHP_INT_MIN)))) { goto B56; }
namespace\__storeI6432((((namespace\__loadI32($l3 + 232)) + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
namespace\__storeI6432((namespace\f74($l6, 4, 543884325)), $l14);
namespace\__storeI32((namespace\f74($l5, 4, 543884325)), $l17);
$l20 = (namespace\f74($l4, 24, 543884325));
namespace\__storeI64($l20 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l20 + 8, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l20, (namespace\__loadI64($l3 + 8)));
goto B108;
B138:
F2189::run(($l3 + 208) & 0xFFFFFFFF, $l17, ($l3 + 8) & 0xFFFFFFFF, $l14, -1);
goto B108;
B128:
F2190::run(($l3 + 72) & 0xFFFFFFFF);
B108:
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l2 = ($l2 + 32) & 0xFFFFFFFF;
continue 1;
}
B60:
$l12 = (namespace\__loadI64(0 + 1298456));
$l14 = $l12 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l12 & -4294967296));
F1392::run($l13, ($l13) ? ((($l10 === 0)) ? $l11 : 0) : $l11, $l10);
namespace\__storeI6432(0 + 1298456, $l12);
namespace\__copy($__bloodpdfEngineM, $l0, ($l3 + 208) & 0xFFFFFFFF, 128);
if ((((namespace\__loadI328U($l3 + 112)) !== 1))) { goto B250; }
F2187::run(($l3 + 112) & 0xFFFFFFFF);
B250:
$__bloodpdfEngineG0 = ($l3 + 336) & 0xFFFFFFFF;
return;
B59:
namespace\f48(685772678, 74);
namespace\__trap();
B58:
namespace\f48(685772678, 66);
namespace\__trap();
B57:
namespace\f48(271942162, 31);
namespace\__trap();
B56:
namespace\f48(271942162, 42);
namespace\__trap();
}
}
