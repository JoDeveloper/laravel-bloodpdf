<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2273 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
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
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l2 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l0 + 2864));
if ((($l3 === 0))) { goto B49; }
$l4 = (namespace\__loadI32($l0 + 2856));
if ((((namespace\__loadI64($l0 + 2872)) !== 0))) { goto B56; }
namespace\__store24($l2 + 120, 0, $l3, $l4);
F749::run(($l2 + 120) & 0xFFFFFFFF, $l3, $l3, 148654141);
$l4 = (namespace\__loadI32($l2 + 120));
$l3 = (namespace\__loadI64($l2 + 128));
namespace\__store24($l0 + 2856, (namespace\__loadI64($l2 + 136)), $l3, $l4);
B56:
if ((((namespace\__loadI328U($l4 + 2794)) !== 1))) { goto B49; }
$l3 = (namespace\__loadI64($l4 + 1128));
$l5 = (\is_int($v64 = $l3 - $l1) ? $v64 : namespace\__sub64($l3, $l1));
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l6 = ($l4 + 1616) & 0xFFFFFFFF;
$l7 = ($l4 + 1592) & 0xFFFFFFFF;
$l8 = ($l4 + 1560) & 0xFFFFFFFF;
$l9 = ($l4 + 1512) & 0xFFFFFFFF;
$l10 = ($l4 + 976) & 0xFFFFFFFF;
$l0 = (((($l1 * 28) & 0xFFFFFFFF)) + 26) & 0xFFFFFFFF;
$l11 = ((($l2 + 120) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = (($l2 + 72) & 0xFFFFFFFF) | 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B49; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l4 + 1120)) + $l0) & 0xFFFFFFFF))) !== 1))) { goto B94; }
F666::run(($l2 + 120) & 0xFFFFFFFF, $l10, $l1, 1234920);
if ((((namespace\__loadI328U($l2 + 120)) === 0))) { goto B94; }
namespace\__storeI64($l2 + 168, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l2 + 160, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l2 + 152, (namespace\__loadI64($l11)));
namespace\f65(($l2 + 24) & 0xFFFFFFFF, ($l2 + 152) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 112, $l5);
$l13 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 104, $l13);
namespace\__storeI64($l2 + 96, (namespace\__loadI64($l2 + 24)));
if ((((namespace\__loadI64($l2 + 168)) < 1))) { goto B118; }
namespace\f64(($l2 + 152) & 0xFFFFFFFF);
B118:
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l13) === 0))) { goto B124; }
namespace\__storeI64($l12, 0);
namespace\__storeI64($l12 + 8, 0);
namespace\__storeI32($l12 + 16, 0);
namespace\__storeI32($l2 + 72, 1097352);
F470::run($l10, $l1, ($l2 + 72) & 0xFFFFFFFF, 0);
$l13 = (namespace\__loadI64($l2 + 112));
namespace\__storeI64($l2 + 64, $l13);
namespace\__storeI64($l2 + 56, (namespace\__loadI64($l2 + 104)));
namespace\__storeI64($l2 + 48, (namespace\__loadI64($l2 + 96)));
if ((($l13 > 0))) { goto B140; }
if ((($l13 !== -5764607523034234880))) { goto B139; }
B140:
namespace\f73(($l2 + 48) & 0xFFFFFFFF);
B139:
if ((($l5 < 1))) { goto B148; }
namespace\f64(($l2 + 96) & 0xFFFFFFFF);
B148:
namespace\f65($l2, ($l2 + 72) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l2 + 16));
$l15 = (namespace\__loadI64($l2 + 8));
$l16 = (namespace\__loadI32($l2 + 4));
$l17 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 88)) < 1))) { goto B162; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
B162:
$l18 = (namespace\__loadI32($l2 + 48));
$l19 = (namespace\__loadI32($l2 + 52));
$l13 = (namespace\__loadI64($l2 + 56));
$l20 = (namespace\__loadI64($l2 + 64));
namespace\__storeI64($l2 + 192, $l20);
namespace\__storeI64($l2 + 184, $l13);
namespace\__storeI32($l2 + 180, $l19);
namespace\__storeI32($l2 + 176, $l18);
$l5 = namespace\__rotl64((namespace\__mul64((F833::run(($l2 + 176) & 0xFFFFFFFF)), -3372029247567499371)), 32);
$l21 = (namespace\__loadI64($l4 + 1520));
if (((($l21 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B182; }
$l22 = (namespace\__loadI64($l4 + 1584));
if ((($l22 < 1))) { goto B182; }
$l23 = ((($l5 >> 25) & 549755813887)) & 127;
$l24 = ($l23 & 0xFFFFFFFF);
$l25 = (namespace\__loadI32($l9));
$l26 = ((\is_int($v64 = $l21 + -2) ? $v64 : namespace\__add64($l21, -2))) & $l5;
$l27 = ($l25 + (((((((\is_int($v64 = $l21 + 4294967294) ? $v64 : namespace\__add64($l21, 4294967294))) & $l26) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l28 = (namespace\__loadI64($l27));
$l29 = ($l28 & 0xFFFFFFFF);
$l30 = $l29 & 255;
$l31 = ($l29 & 65280) >> (8 & 31);
$l32 = $l29 >> (24 & 31);
$l33 = ($l29 >> (16 & 31)) & 255;
$l29 = (((($l28 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l34 = $l29 & 255;
$l35 = ($l29 & 65280) >> (8 & 31);
$l36 = (((($l28 >> 56) & 255)) & 0xFFFFFFFF);
$l37 = ((((($l28 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l28 = (namespace\__loadI64((($l27 + 8) & 0xFFFFFFFF)));
$l29 = (((($l28 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l27 = $l29 & 255;
$l38 = ($l29 & 65280) >> (8 & 31);
$l39 = (((($l28 >> 56) & 255)) & 0xFFFFFFFF);
$l40 = ((((($l28 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l29 = ($l28 & 0xFFFFFFFF);
$l41 = $l29 & 255;
$l42 = ($l29 & 65280) >> (8 & 31);
$l43 = $l29 >> (24 & 31);
$l29 = ($l29 >> (16 & 31)) & 255;
$l24 = ((((((int)(($l24 === $l30))) | ((((int)(($l24 === $l31))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l24 === $l32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === $l33))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l24 === $l34))) | ((((int)(($l24 === $l35))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l24 === $l36))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === $l37))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l24 === $l27))) | ((((int)(($l24 === $l38))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l24 === $l39))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === $l40))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l24 === $l41))) | ((((int)(($l24 === $l42))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l24 === $l43))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === $l29))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
if ((($l24 === 0))) { goto B191; }
if (($l24 & (($l24 + 4294967295) & 0xFFFFFFFF))) { goto B182; }
$l28 = ($l26 << (3 & 63)) | ((namespace\__ctz32($l24)));
$t52 = namespace\__loadI64($l4 + 1544);
if ((!(($l28 ^ \PHP_INT_MIN) < ($t52 ^ \PHP_INT_MIN)))) { goto B47; }
$t54 = namespace\__loadI64($l4 + 1568);
$l24 = (namespace\__loadI32((((namespace\__loadI32($l4 + 1536)) + (((($l28 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l28 = $l24;
if ((!(($l28 ^ \PHP_INT_MIN) < ($t54 ^ \PHP_INT_MIN)))) { goto B48; }
if ((((namespace\__loadI32((((namespace\__loadI32($l8)) + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) !== (($l5 & 0xFFFFFFFF))))) { goto B191; }
$t61 = F2296::run($l9, $l18, $l19, $l13, $l20, $l17, $l16, $l15, $l14, $l5, $l28);
goto B94;
B191:
$l24 = (((((int)(($l30 === 128))) | ((((int)(($l31 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l32 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l33 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l34 === 128))) | ((((int)(($l35 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l36 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l37 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l27 === 128))) | ((((int)(($l38 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l39 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l40 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l41 === 128))) | ((((int)(($l42 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l43 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l29 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
if (((($l24 & 65535) === 0))) { goto B182; }
namespace\__storeI64($l4 + 1584, (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1)));
$l28 = ($l26 << (3 & 63)) | ((namespace\__ctz32($l24)));
$l22 = (($l28 >> 3) & 2305843009213693951);
if ((!(($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B46; }
$l26 = (namespace\__loadI64($l4 + 1600));
$l24 = ((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64((($l25 + $l24) & 0xFFFFFFFF))) ^ (($l23 | 128) << (($l28 << (3 & 63)) & 63));
if ((((namespace\__loadI64($l4 + 1528)) !== 0))) { goto B258; }
namespace\__store24($l2 + 200, 0, $l21, $l25);
F534::run(($l2 + 200) & 0xFFFFFFFF, $l21, $l21, 543884325);
$l25 = (namespace\__loadI32($l2 + 200));
$l21 = (namespace\__loadI64($l2 + 208));
namespace\__store24($l4 + 1512, (namespace\__loadI64($l2 + 216)), $l21, $l25);
B258:
namespace\__storeI64((($l25 + $l24) & 0xFFFFFFFF), $l22);
$l21 = (namespace\__loadI64($l4 + 1544));
if ((!(($l28 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B45; }
$l24 = (namespace\__loadI32($l4 + 1536));
if ((((namespace\__loadI64($l4 + 1552)) !== 0))) { goto B284; }
namespace\__store24($l2 + 200, 0, $l21, $l24);
F527::run(($l2 + 200) & 0xFFFFFFFF, $l21, $l21, 543884325);
$l24 = (namespace\__loadI32($l2 + 200));
$l21 = (namespace\__loadI64($l2 + 208));
namespace\__store24($l4 + 1536, (namespace\__loadI64($l2 + 216)), $l21, $l24);
B284:
namespace\__storeI6432((($l24 + (((($l28 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l26);
namespace\__storeI6432((namespace\f74($l8, 4, 543884325)), $l5);
$l24 = (namespace\f74($l7, 24, 543884325));
namespace\__storeI64($l24 + 16, $l20);
namespace\__storeI64($l24 + 8, $l13);
namespace\__storeI32($l24 + 4, $l19);
namespace\__storeI32($l24, $l18);
$l24 = (namespace\f74($l6, 24, 543884325));
namespace\__storeI64($l24 + 16, $l14);
namespace\__storeI64($l24 + 8, $l15);
namespace\__storeI32($l24 + 4, $l16);
namespace\__storeI32($l24, $l17);
goto B94;
B182:
$t82 = F2296::run($l9, $l18, $l19, $l13, $l20, $l17, $l16, $l15, $l14, $l5, -1);
goto B94;
B124:
if ((($l5 < 1))) { goto B94; }
namespace\f64(($l2 + 96) & 0xFFFFFFFF);
B94:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l0 = ($l0 + 28) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B49:
$__bloodpdfEngineG0 = ($l2 + 224) & 0xFFFFFFFF;
return;
B48:
namespace\f48(685772678, 74);
namespace\__trap();
B47:
namespace\f48(685772678, 66);
namespace\__trap();
B46:
namespace\f48(271942162, 31);
namespace\__trap();
B45:
namespace\f48(271942162, 42);
namespace\__trap();
}
}
