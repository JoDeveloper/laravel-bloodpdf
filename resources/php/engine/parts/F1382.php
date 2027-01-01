<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1382 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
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
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l4 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l6 >= (0.0)))) { goto B36; }
namespace\__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
goto B35;
B36:
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B48; }
if (($addr = $l1 + 300) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 1)) { goto B48; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B48; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B48; }
if (($addr = $l1 + 298) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 1)) { goto B48; }
if (($addr = $l1 + 303) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 1)) { goto B48; }
if (($addr = $l1 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) == (0.0)))) { goto B47; }
B48:
$l8 = (namespace\__loadF64($l1 + 232));
$t17 = namespace\__loadF64($l1 + 264);
$l9 = $l8 + $t17;
$l10 = 1;
goto B46;
B47:
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\ord($__bloodpdfEngineM[$addr])) | ((int)(($l9 > (0.0))));
$l9 = ($l10) ? ($l8 + $l9) : (0.0);
B46:
if (($addr = $l1 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1348::run(($l4 + 176) & 0xFFFFFFFF, $l3, $t21);
$l11 = namespace\__fdiv($l8, (1000.0));
$t22 = namespace\__loadI3216S($l4 + 206);
$l12 = $l11 * ((float)($t22 >= 0x80000000 ? $t22 - 0x100000000 : $t22));
if ((($l12 > $l8))) { goto B100; }
if ((($l8 != $l8))) { goto B100; }
$l13 = $l8;
if ((($l12 != $l8))) { goto B99; }
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
goto B99;
B100:
$l13 = $l12;
B99:
$t26 = namespace\__loadI3216S($l4 + 202);
$l14 = $l11 * (-((float)($t26 >= 0x80000000 ? $t26 - 0x100000000 : $t26)));
$l12 = $l8 * (0.5);
if ((($l14 > $l12))) { goto B116; }
if ((($l12 != $l12))) { goto B116; }
if ((($l14 == $l12))) { goto B124; }
$l14 = $l12;
goto B116;
B124:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l12))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
B116:
$l12 = 0.0;
$t30 = namespace\__loadI3216S($l4 + 200);
$l15 = $l11 * (-((float)($t30 >= 0x80000000 ? $t30 - 0x100000000 : $t30)));
$l15 = (($l15 > (0.0))) ? $l15 : (0.0);
$t31 = namespace\__loadI3216S($l4 + 204);
$l11 = $l11 * ((float)($t31 >= 0x80000000 ? $t31 - 0x100000000 : $t31));
if ((($l11 > $l8))) { goto B136; }
if ((($l8 != $l8))) { goto B136; }
if ((($l11 == $l8))) { goto B143; }
$l11 = $l8;
goto B136;
B143:
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l11))[1]))))[1];
B136:
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l8 = ($l16 - $l13) - $l9;
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l13 = ($l17 - $l15) - $l9;
if (($addr = $l1 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B159; }
$l12 = $l15;
if ((($l15 != (0.0)))) { goto B159; }
$l12 = 0.0;
B159:
$l7 = 1;
$l11 = $l9 + ($l11 + ($l17 + $l12));
$l9 = $l9 + ($l14 + $l16);
if (((((F1383::run($l2, $l13, $l8, $l11, $l9)) & 1) === 0))) { goto B171; }
namespace\__copy($__bloodpdfEngineM, $l5, $l1, 312);
goto B35;
B171:
if (((((F1384::run($l2, $l13, $l8, $l11, $l9)) & 1) === 0))) { goto B180; }
if (($l10)) { goto B185; }
$l7 = (namespace\__loadI32($l1 + 280));
if ((($l7 < 14))) { goto B185; }
$l18 = (namespace\__loadI64($l1 + 152));
if ((($l18 === 0))) { goto B185; }
$t49 = namespace\__loadI64($l3 + 32);
if ((namespace\__ltu64(((($l7 + 4294967282) & 0xFFFFFFFF)), $t49))) { goto B184; }
B185:
namespace\__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
goto B35;
B184:
$l19 = ($l1 + 144) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 280, 0);
namespace\__storeI64($l4 + 288, 0);
namespace\__storeI64($l4 + 296, 0);
namespace\__storeI64($l4 + 272, 0);
$l20 = ($l1 + 120) & 0xFFFFFFFF;
$t51 = namespace\__loadI32($l1 + 120);
$l21 = (namespace\__loadI64($l1 + 136));
$l7 = (int)(($l21 < -6917529027641081856));
namespace\__storeI32($l4 + 256, ($l7) ? $l20 : $t51);
$t53 = namespace\__loadI64($l1 + 128);
namespace\__storeI64($l4 + 264, ($l7) ? (((($l21 >> 56) & 255)) & 31) : $t53);
$l8 = (namespace\__loadF64($l1 + 232));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (F703::run(($l4 + 256) & 0xFFFFFFFF));
if ((($l7 === 1114112))) { goto B219; }
namespace\__storeI32((namespace\f74(($l4 + 280) & 0xFFFFFFFF, 4, 2846310129)), $l7);
continue 1;
}
B219:
$l9 = (namespace\__loadF64($l1 + 248));
$l22 = (namespace\__loadI64($l4 + 288));
$l7 = 0;
$l23 = 0;
namespace\f78(($l4 + 80) & 0xFFFFFFFF, 0, 0, 0, 8, (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1)), 0, 2846310129);
namespace\__storeI64($l4 + 240, 0);
namespace\__storeI32($l4 + 236, 0);
namespace\__storeI64($l4 + 248, (namespace\__loadI64($l4 + 96)));
namespace\__storeI6432($l4 + 232, (namespace\__loadI64($l4 + 80)));
$l24 = (int)(($l22 === $l18));
$l25 = ($l24 & ((int)(($l9 != (0.0))))) & ((int)(($l8 > (0.0))));
$l26 = ($l1 + 168) & 0xFFFFFFFF;
$l9 = namespace\__fdiv($l8, (1000.0));
$l17 = (namespace\__loadF64($l2 + 8));
$t63 = namespace\__loadF64($l2 + 24);
$l27 = $l17 + $t63;
$l15 = (namespace\__loadF64($l2));
$l16 = $l15 + $l6;
$l8 = (namespace\__loadF64($l1 + 216));
$l10 = 0;
$l28 = (namespace\__loadI32($l4 + 280));
$l29 = $l28;
$l30 = 0;
$l31 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = $l23;
if ((($l18 === $l21))) { goto B268; }
$t68 = namespace\__loadI64($l1 + 152);
if ((!(($l21 ^ \PHP_INT_MIN) < ($t68 ^ \PHP_INT_MIN)))) { goto B267; }
$t70 = namespace\__loadI32($l1 + 280);
$t72 = namespace\__loadI3216U((((namespace\__loadI32($l1 + 144)) + $l7) & 0xFFFFFFFF));
F1385::run(($l4 + 176) & 0xFFFFFFFF, $l3, $t70, $t72);
if ((((namespace\__loadI328U($l4 + 176)) !== 1))) { goto B281; }
$l12 = (namespace\__loadF64($l4 + 216));
$l14 = (namespace\__loadF64($l4 + 208));
$l13 = (namespace\__loadF64($l4 + 200));
$l6 = (namespace\__loadF64($l4 + 192));
$l11 = (namespace\__loadF64($l4 + 184));
$l32 = (namespace\__loadI328U($l4 + 224));
namespace\__storeF64((namespace\f74(($l4 + 232) & 0xFFFFFFFF, 8, 2846310129)), $l8);
if (($l32 & 1)) { goto B300; }
if (((((int)(($l8 >= $l15))) === 0))) { goto B299; }
if (((((int)(($l8 <= $l16))) === 0))) { goto B299; }
$l12 = (namespace\__loadF64($l1 + 224));
if (((((int)(($l12 >= $l17))) === 0))) { goto B299; }
if (((((int)(($l12 <= $l27))) === 0))) { goto B299; }
$l31 = (($l31 === $l18)) ? $l21 : $l31;
$l30 = $l21;
goto B299;
B300:
$t88 = namespace\__loadF64($l1 + 224);
$t89 = $l8 + ($l9 * $l6);
$l6 = $t88;
$l32 = (F1384::run($l2, $t89, $l6 - ($l9 * $l12), $l8 + ($l9 * $l14), $l6 - ($l9 * $l13))) & 1;
$l31 = ($l32) ? ((($l31 === $l18)) ? $l21 : $l31) : $l31;
$l30 = ($l32) ? $l21 : $l30;
B299:
$t91 = namespace\__loadF64($l1 + 240);
$l8 = ($l8 + ($l9 * $l11)) + $t91;
$l23 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B327; }
$t93 = namespace\__loadI64($l1 + 176);
if ((!(($l21 ^ \PHP_INT_MIN) < ($t93 ^ \PHP_INT_MIN)))) { goto B331; }
$t96 = namespace\__loadF64((((namespace\__loadI32($l26)) + $l10) & 0xFFFFFFFF));
$l8 = $l8 + ($l9 * $t96);
B331:
if ((($l25 === 0))) { goto B327; }
if ((((namespace\__loadI32($l29)) !== 32))) { goto B327; }
$t100 = namespace\__loadF64($l1 + 248);
$l8 = $l8 + $t100;
B327:
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l29 = ($l29 + 4) & 0xFFFFFFFF;
continue 1;
B281:
break;
}
if ((((namespace\__loadI64($l4 + 248)) === 0))) { goto B354; }
namespace\f85((namespace\__loadI6432U($l4 + 232)));
B354:
if ((((namespace\__loadI64($l4 + 296)) === 0))) { goto B361; }
namespace\f85($l28);
B361:
namespace\__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
goto B35;
B268:
namespace\__storeF64((namespace\f74(($l4 + 232) & 0xFFFFFFFF, 8, 2846310129)), $l8);
if ((($l31 !== $l18))) { goto B373; }
if ((((namespace\__loadI64($l4 + 248)) === 0))) { goto B376; }
namespace\f85((namespace\__loadI6432U($l4 + 232)));
B376:
if ((((namespace\__loadI64($l4 + 296)) === 0))) { goto B180; }
namespace\f85($l28);
goto B180;
B373:
$l23 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if ((($l31 !== 0))) { goto B390; }
if ((($l23 !== $l18))) { goto B390; }
if ((((namespace\__loadI64($l4 + 248)) === 0))) { goto B395; }
namespace\f85((namespace\__loadI6432U($l4 + 232)));
B395:
if ((((namespace\__loadI64($l4 + 296)) === 0))) { goto B402; }
namespace\f85($l28);
B402:
namespace\__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
goto B35;
B390:
if (($l24)) { goto B412; }
$l21 = (namespace\__loadI64($l1 + 136));
$t122 = namespace\__loadI64($l1 + 128);
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t122) === 0))) { goto B412; }
if ((((namespace\__loadI64($l4 + 248)) === 0))) { goto B420; }
namespace\f85((namespace\__loadI6432U($l4 + 232)));
B420:
if ((((namespace\__loadI64($l4 + 296)) === 0))) { goto B427; }
namespace\f85($l28);
B427:
namespace\__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
goto B35;
B412:
$l21 = (\is_int($v64 = $l23 - $l31) ? $v64 : namespace\__sub64($l23, $l31));
if (((($l23 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B266; }
$l33 = 0;
$l2 = 0;
$l7 = 0;
$l34 = 0;
if ((($l21 === 0))) { goto B444; }
namespace\f78(($l4 + 56) & 0xFFFFFFFF, 0, 0, 0, 2, $l21, 0, 2846310129);
$l7 = (namespace\__loadI32($l4 + 56));
$l34 = (namespace\__loadI64($l4 + 72));
B444:
namespace\__store24($l4 + 152, $l34, 0, $l7);
namespace\__storeI64($l4 + 128, 0);
namespace\__storeI64($l4 + 136, 0);
namespace\__storeI64($l4 + 144, 0);
if ((($l23 === $l31))) { goto B460; }
namespace\f78(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 4, $l21, 0, 2846310129);
$l2 = (namespace\__loadI32($l4 + 32));
$l33 = (namespace\__loadI64($l4 + 48));
B460:
namespace\__store24($l4 + 104, $l33, 0, $l2);
$l29 = ($l31 & 0xFFFFFFFF);
$l2 = ($l29 << (1 & 31)) & 0xFFFFFFFF;
$l7 = ($l29 << (3 & 31)) & 0xFFFFFFFF;
$l3 = ($l28 + (($l29 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l21 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l30 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B483; }
$t137 = namespace\__loadI64($l1 + 152);
if (((($l21 ^ \PHP_INT_MIN) < ($t137 ^ \PHP_INT_MIN)))) { goto B482; }
namespace\f48(1423155064, 337);
namespace\__trap();
B483:
if ((((namespace\__loadI64($l4 + 296)) === 0))) { goto B492; }
namespace\f85($l28);
B492:
$l21 = (namespace\__loadI64($l4 + 240));
if ((!(($l31 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B264; }
$l2 = (namespace\__loadI32($l4 + 232));
$l8 = (namespace\__loadF64((($l2 + (($l29 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
namespace\__storeF64($l1 + 216, $l8);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B263; }
$l9 = (namespace\__loadF64((($l2 + (((($l23 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l4 + 248)) === 0))) { goto B511; }
namespace\f85($l2);
B511:
namespace\__storeF64($l1 + 256, $l9 - $l8);
if ((((namespace\__loadI64($l1 + 160)) === 0))) { goto B518; }
namespace\f85((namespace\__loadI6432U($l19)));
B518:
namespace\__storeI64($l19 + 16, (namespace\__loadI64($l4 + 168)));
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l4 + 160)));
namespace\__storeI64($l19, (namespace\__loadI64($l4 + 152)));
if ((((namespace\__loadI64($l1 + 184)) === 0))) { goto B531; }
namespace\f85((namespace\__loadI6432U($l26)));
B531:
namespace\__storeI64($l26 + 16, (namespace\__loadI64($l4 + 144)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l4 + 136)));
namespace\__storeI64($l26, (namespace\__loadI64($l4 + 128)));
if ((($l22 !== $l18))) { goto B479; }
$l7 = (namespace\__loadI32($l4 + 104));
$t163 = namespace\__loadI64($l4 + 112);
F1036::run(($l4 + 8) & 0xFFFFFFFF, $l7, $t163);
$l21 = (namespace\__loadI64($l4 + 24));
$l18 = (namespace\__loadI64($l4 + 16));
$l2 = (namespace\__loadI32($l4 + 8));
if ((((namespace\__loadI64($l4 + 120)) === 0))) { goto B556; }
namespace\f85($l7);
B556:
if ((((namespace\__loadI64($l1 + 136)) < 1))) { goto B562; }
namespace\f64($l20);
B562:
namespace\__store24($l1 + 120, $l21, $l18, $l2);
goto B478;
B482:
$l10 = (namespace\__loadI3216U((((namespace\__loadI32($l1 + 144)) + $l2) & 0xFFFFFFFF)));
namespace\__storeI3216((namespace\f74(($l4 + 152) & 0xFFFFFFFF, 2, 2846310129)), $l10);
$t174 = namespace\__loadI64($l1 + 176);
if ((!(($l21 ^ \PHP_INT_MIN) < ($t174 ^ \PHP_INT_MIN)))) { goto B579; }
$l8 = (namespace\__loadF64((((namespace\__loadI32($l26)) + $l7) & 0xFFFFFFFF)));
namespace\__storeF64((namespace\f74(($l4 + 128) & 0xFFFFFFFF, 8, 2846310129)), $l8);
B579:
if ((($l22 !== $l18))) { goto B589; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B265; }
$l10 = (namespace\__loadI32($l3));
namespace\__storeI32((namespace\f74(($l4 + 104) & 0xFFFFFFFF, 4, 2846310129)), $l10);
B589:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
B479:
if ((((namespace\__loadI64($l4 + 120)) === 0))) { goto B478; }
namespace\f85((namespace\__loadI6432U($l4 + 104)));
B478:
namespace\__copy($__bloodpdfEngineM, $l5, $l1, 312);
$l7 = 1;
goto B35;
B267:
namespace\f48(1423155064, 161);
namespace\__trap();
B266:
namespace\f45(1423155064, 314);
namespace\__trap();
B265:
namespace\f48(1423155064, 358);
namespace\__trap();
B264:
namespace\f48(1423155064, 365);
namespace\__trap();
B263:
namespace\f48(1423155064, 372);
namespace\__trap();
B180:
F126::run($l1);
$l7 = 0;
B35:
namespace\__storeI328($l0, $l7);
$__bloodpdfEngineG0 = ($l4 + 304) & 0xFFFFFFFF;
}
}
