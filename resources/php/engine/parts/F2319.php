<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2319 {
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
$l44 = 0;
$l2 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l0 + 3088));
if ((($l3 === 0))) { goto B50; }
$l4 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B57; }
namespace\__store24($l2 + 120, 0, $l3, $l4);
F767::run(($l2 + 120) & 0xFFFFFFFF, $l3, $l3, 148654141);
$l4 = (namespace\__loadI32($l2 + 120));
$l3 = (namespace\__loadI64($l2 + 128));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l2 + 136)), $l3, $l4);
B57:
if ((((namespace\__loadI328U($l4 + 2850)) !== 1))) { goto B50; }
$l3 = (namespace\__loadI64($l4 + 1152));
$l5 = (\is_int($v64 = $l3 - $l1) ? $v64 : namespace\__sub64($l3, $l1));
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l6 = ($l4 + 1640) & 0xFFFFFFFF;
$l7 = ($l4 + 1616) & 0xFFFFFFFF;
$l8 = ($l4 + 1584) & 0xFFFFFFFF;
$l9 = ($l4 + 1536) & 0xFFFFFFFF;
$l10 = ($l4 + 1000) & 0xFFFFFFFF;
$l0 = (((($l1 * 28) & 0xFFFFFFFF)) + 26) & 0xFFFFFFFF;
$l11 = ($l2 + 128) & 0xFFFFFFFF;
$l12 = (($l2 + 72) & 0xFFFFFFFF) | 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B50; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l4 + 1144)) + $l0) & 0xFFFFFFFF))) !== 1))) { goto B95; }
F285::run(($l2 + 120) & 0xFFFFFFFF, $l10, $l1, 1235160);
if ((((namespace\__loadI328U($l2 + 120)) === 0))) { goto B95; }
namespace\__storeI64($l2 + 168, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l2 + 160, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l2 + 152, (namespace\__loadI64($l11)));
namespace\f65(($l2 + 24) & 0xFFFFFFFF, ($l2 + 152) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 112, $l5);
$l13 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 104, $l13);
namespace\__storeI64($l2 + 96, (namespace\__loadI64($l2 + 24)));
if ((((namespace\__loadI64($l2 + 168)) < 1))) { goto B119; }
namespace\f64(($l2 + 152) & 0xFFFFFFFF);
B119:
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l13) === 0))) { goto B125; }
namespace\__storeI64($l12, 0);
namespace\__storeI64($l12 + 8, 0);
namespace\__storeI32($l12 + 16, 0);
namespace\__storeI32($l2 + 72, 1098293);
F525::run($l10, $l1, ($l2 + 72) & 0xFFFFFFFF, 0);
$l13 = (namespace\__loadI64($l2 + 112));
namespace\__storeI64($l2 + 64, $l13);
namespace\__storeI64($l2 + 56, (namespace\__loadI64($l2 + 104)));
namespace\__storeI64($l2 + 48, (namespace\__loadI64($l2 + 96)));
if ((($l13 > 0))) { goto B141; }
if ((($l13 !== -5764607523034234880))) { goto B140; }
B141:
namespace\f115(($l2 + 48) & 0xFFFFFFFF);
B140:
if ((($l5 < 1))) { goto B149; }
namespace\f64(($l2 + 96) & 0xFFFFFFFF);
B149:
namespace\f65($l2, ($l2 + 72) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l2 + 16));
$l15 = (namespace\__loadI64($l2 + 8));
$l16 = (namespace\__loadI32($l2 + 4));
$l17 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 88)) < 1))) { goto B163; }
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
B163:
$l18 = (namespace\__loadI32($l2 + 48));
$l19 = (namespace\__loadI32($l2 + 52));
$l13 = (namespace\__loadI64($l2 + 56));
$l20 = (namespace\__loadI64($l2 + 64));
namespace\__storeI64($l2 + 192, $l20);
namespace\__storeI64($l2 + 184, $l13);
namespace\__storeI32($l2 + 180, $l19);
namespace\__storeI32($l2 + 176, $l18);
$l5 = namespace\__rotl64((namespace\__mul64((F855::run(($l2 + 176) & 0xFFFFFFFF)), -3372029247567499371)), 32);
$l21 = (namespace\__loadI64($l4 + 1544));
if (((($l21 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B183; }
$l22 = (namespace\__loadI64($l4 + 1608));
if ((($l22 < 1))) { goto B183; }
$l23 = (namespace\__loadI32($l9));
$l24 = ((\is_int($v64 = $l21 + -2) ? $v64 : namespace\__add64($l21, -2))) & $l5;
$l25 = ($l23 + (((((((\is_int($v64 = $l21 + 4294967294) ? $v64 : namespace\__add64($l21, 4294967294))) & $l24) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l26 = (namespace\__loadI328U($l25));
$l27 = ((($l5 >> 25) & 549755813887)) & 127;
$l28 = ($l27 & 0xFFFFFFFF);
$l29 = (namespace\__loadI328U($l25 + 1));
$l30 = (namespace\__loadI328U($l25 + 2));
$l31 = (namespace\__loadI328U($l25 + 3));
$l32 = (namespace\__loadI328U($l25 + 4));
$l33 = (namespace\__loadI328U($l25 + 5));
$l34 = (namespace\__loadI328U($l25 + 6));
$l35 = (namespace\__loadI328U($l25 + 7));
$l36 = (namespace\__loadI328U($l25 + 8));
$l37 = (namespace\__loadI328U($l25 + 9));
$l38 = (namespace\__loadI328U($l25 + 10));
$l39 = (namespace\__loadI328U($l25 + 11));
$l40 = (namespace\__loadI328U($l25 + 12));
$l41 = (namespace\__loadI328U($l25 + 13));
$l42 = (namespace\__loadI328U($l25 + 14));
$l43 = (namespace\__loadI328U($l25 + 15));
$l25 = (namespace\f584((0 - ((int)(($l26 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l34 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l38 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l39 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l40 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l41 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l42 === $l28)))) & 0xFFFFFFFF, (0 - ((int)(($l43 === $l28)))) & 0xFFFFFFFF));
if ((($l25 === 0))) { goto B192; }
if (($l25 & (($l25 + 4294967295) & 0xFFFFFFFF))) { goto B183; }
$l44 = ($l24 << (3 & 63)) | (((namespace\__ctz32($l25)) & 15));
$t67 = namespace\__loadI64($l4 + 1568);
if ((!(($l44 ^ \PHP_INT_MIN) < ($t67 ^ \PHP_INT_MIN)))) { goto B48; }
$t69 = namespace\__loadI64($l4 + 1592);
$l25 = (namespace\__loadI32((((namespace\__loadI32($l4 + 1560)) + (((($l44 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l44 = $l25;
if ((!(($l44 ^ \PHP_INT_MIN) < ($t69 ^ \PHP_INT_MIN)))) { goto B49; }
if ((((namespace\__loadI32((((namespace\__loadI32($l8)) + (($l25 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) !== (($l5 & 0xFFFFFFFF))))) { goto B192; }
$t76 = F2355::run($l9, $l18, $l19, $l13, $l20, $l17, $l16, $l15, $l14, $l5, $l44);
goto B95;
B192:
$l25 = (namespace\f584((0 - ((int)(($l26 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l34 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l38 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l39 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l40 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l41 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l42 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l43 === 128)))) & 0xFFFFFFFF));
if ((($l25 === 0))) { goto B183; }
namespace\__storeI64($l4 + 1608, (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1)));
$l22 = ($l24 << (3 & 63)) | (((namespace\__ctz32($l25)) & 15));
$l24 = (($l22 >> 3) & 2305843009213693951);
if ((!(($l24 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B47; }
$l44 = (namespace\__loadI64($l4 + 1624));
$l25 = ((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64((($l23 + $l25) & 0xFFFFFFFF))) ^ (($l27 | 128) << (($l22 << (3 & 63)) & 63));
if ((((namespace\__loadI64($l4 + 1552)) !== 0))) { goto B269; }
namespace\__store24($l2 + 200, 0, $l21, $l23);
F586::run(($l2 + 200) & 0xFFFFFFFF, $l21, $l21, 543884325);
$l23 = (namespace\__loadI32($l2 + 200));
$l21 = (namespace\__loadI64($l2 + 208));
namespace\__store24($l4 + 1536, (namespace\__loadI64($l2 + 216)), $l21, $l23);
B269:
namespace\__storeI64((($l23 + $l25) & 0xFFFFFFFF), $l24);
$l21 = (namespace\__loadI64($l4 + 1568));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B46; }
$l25 = (namespace\__loadI32($l4 + 1560));
if ((((namespace\__loadI64($l4 + 1576)) !== 0))) { goto B295; }
namespace\__store24($l2 + 200, 0, $l21, $l25);
namespace\f579(($l2 + 200) & 0xFFFFFFFF, $l21, $l21, 543884325);
$l25 = (namespace\__loadI32($l2 + 200));
$l21 = (namespace\__loadI64($l2 + 208));
namespace\__store24($l4 + 1560, (namespace\__loadI64($l2 + 216)), $l21, $l25);
B295:
namespace\__storeI6432((($l25 + (((($l22 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l44);
namespace\__storeI6432((namespace\f69($l8, 4, 543884325)), $l5);
$l25 = (namespace\f69($l7, 24, 543884325));
namespace\__storeI64($l25 + 16, $l20);
namespace\__storeI64($l25 + 8, $l13);
namespace\__storeI32($l25 + 4, $l19);
namespace\__storeI32($l25, $l18);
$l25 = (namespace\f69($l6, 24, 543884325));
namespace\__storeI64($l25 + 16, $l14);
namespace\__storeI64($l25 + 8, $l15);
namespace\__storeI32($l25 + 4, $l16);
namespace\__storeI32($l25, $l17);
goto B95;
B183:
$t98 = F2355::run($l9, $l18, $l19, $l13, $l20, $l17, $l16, $l15, $l14, $l5, -1);
goto B95;
B125:
if ((($l5 < 1))) { goto B95; }
namespace\f64(($l2 + 96) & 0xFFFFFFFF);
B95:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l0 = ($l0 + 28) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B50:
$__bloodpdfEngineG0 = ($l2 + 224) & 0xFFFFFFFF;
return;
B49:
namespace\f48(685772678, 74);
namespace\__trap();
B48:
namespace\f48(685772678, 66);
namespace\__trap();
B47:
namespace\f48(271942162, 31);
namespace\__trap();
B46:
namespace\f48(271942162, 42);
namespace\__trap();
}
}
